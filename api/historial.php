<?php
/**
 * api/historial.php - Log de movimientos
 * GET → últimos 50 movimientos con nombre del operario
 * POST {tipo, seccion, descripcion} → registrar movimiento
 */

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../session_check.php';

$method = $_SERVER['REQUEST_METHOD'];

// ── GET: Timeline de historial ─────────────────────────
if ($method === 'GET') {
    $db    = getDB();
    $limit = (int) ($_GET['limit'] ?? 50);
    $limit = min($limit, 200); // máximo 200

    $stmt = $db->prepare("
        SELECT
            h.id,
            h.tipo,
            h.seccion,
            h.descripcion,
            h.fecha_hora,
            h.operador_id,
            u.nombre_completo AS operador,
            u.avatar          AS operador_avatar,
            u.rol             AS operador_rol
        FROM historial_movimientos h
        LEFT JOIN usuarios u ON u.id = h.operador_id
        ORDER BY h.fecha_hora DESC
        LIMIT :limit
    ");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $data = $stmt->fetchAll();

    jsonResponse(['success' => true, 'data' => $data]);
}

// ── POST: Registrar movimiento ─────────────────────────
if ($method === 'POST') {
    $body       = getJsonBody();
    $tipo       = trim($body['tipo']        ?? 'stock');
    $seccion    = trim($body['seccion']     ?? '');
    $descripcion= trim($body['descripcion'] ?? '');

    if (!$seccion || !$descripcion) {
        jsonResponse(['success' => false, 'error' => 'Sección y descripción son requeridas.'], 400);
    }

    registrarHistorial($session_id_user, $tipo, $seccion, $descripcion);
    jsonResponse(['success' => true, 'message' => 'Movimiento registrado.']);
}

jsonResponse(['success' => false, 'error' => 'Método no permitido.'], 405);

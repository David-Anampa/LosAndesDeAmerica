<?php
/**
 * api/celdas.php - Plano 2D del almacén
 * GET ?almacen=A → todas las celdas del almacén con estado y cliente
 * POST {almacen_codigo, fila, sub_fila, columna, status, cliente_ruc, producto, cantidad, tipo_carga} → actualizar celda
 * DELETE ?id=X → liberar celda
 */

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../session_check.php';

$method = $_SERVER['REQUEST_METHOD'];

// ── GET: Celdas de un almacén ──────────────────────────
if ($method === 'GET') {
    $almacen = strtoupper(trim($_GET['almacen'] ?? ''));
    if (!$almacen) {
        jsonResponse(['success' => false, 'error' => 'Parámetro almacen requerido.'], 400);
    }

    $db   = getDB();
    $stmt = $db->prepare("
        SELECT
            ce.id,
            ce.almacen_codigo,
            ce.fila,
            ce.sub_fila,
            ce.columna,
            ce.status,
            ce.cliente_ruc,
            cl.razon_social AS cliente,
            ce.producto,
            ce.cantidad,
            ce.tipo_carga,
            ce.fecha_arriendo,
            ce.vencimiento_arriendo
        FROM celdas ce
        LEFT JOIN clientes cl ON cl.ruc = ce.cliente_ruc
        WHERE ce.almacen_codigo = :almacen
        ORDER BY ce.fila, ce.sub_fila, ce.columna
    ");
    $stmt->execute([':almacen' => $almacen]);
    $celdas = $stmt->fetchAll();

    // Convertir a mapa indexado por coordenada para lookup rápido en JS
    $mapa = [];
    foreach ($celdas as &$c) {
        $c['cantidad'] = (int) $c['cantidad'];
        $key = "{$c['fila']}-{$c['sub_fila']}-{$c['columna']}";
        $mapa[$key] = $c;
    }

    jsonResponse(['success' => true, 'data' => $celdas, 'mapa' => $mapa]);
}

// ── POST: Crear/actualizar celda ───────────────────────
if ($method === 'POST') {
    $body = getJsonBody();

    $almacen_codigo     = strtoupper(trim($body['almacen_codigo'] ?? ''));
    $fila               = strtoupper(trim($body['fila']          ?? ''));
    $sub_fila           = (int) ($body['sub_fila']               ?? 0);
    $columna            = (int) ($body['columna']                ?? 0);
    $status             = trim($body['status']                   ?? 'libre');
    $cliente_ruc        = trim($body['cliente_ruc']              ?? '') ?: null;
    $razon_social       = trim($body['razon_social']             ?? '') ?: null;
    $producto           = trim($body['producto']                 ?? '');
    $cantidad           = (int) ($body['cantidad']               ?? 0);
    $tipo_carga         = trim($body['tipo_carga']               ?? 'Pallet Estándar');
    $fecha_arriendo     = trim($body['fecha_arriendo']           ?? '') ?: null;
    $vencimiento_arriendo = trim($body['vencimiento_arriendo']   ?? '') ?: null;

    if (!$almacen_codigo || !$fila) {
        jsonResponse(['success' => false, 'error' => 'almacen_codigo y fila son obligatorios.'], 400);
    }

    $estados_validos = ['libre', 'parcial', 'lleno', 'vacio'];
    if (!in_array($status, $estados_validos)) {
        jsonResponse(['success' => false, 'error' => 'Status inválido.'], 400);
    }

    $db = getDB();

    // Si se libera la celda, limpiar datos de cliente
    if ($status === 'libre' || $status === 'vacio') {
        $cliente_ruc = null;
        $producto    = '';
        $cantidad    = 0;
        $fecha_arriendo = null;
        $vencimiento_arriendo = null;
    } else {
        // Asignar fechas por defecto si no vienen
        if (!$fecha_arriendo) {
            $fecha_arriendo = date('Y-m-d');
        }
        if (!$vencimiento_arriendo) {
            $vencimiento_arriendo = date('Y-m-d', strtotime('+30 days'));
        }
    }

    // Upsert de cliente si viene razon_social y cliente_ruc
    if ($cliente_ruc && $razon_social) {
        $stmtC = $db->prepare("
            INSERT INTO clientes (ruc, razon_social)
            VALUES (:ruc, :razon_social)
            ON DUPLICATE KEY UPDATE razon_social = VALUES(razon_social)
        ");
        $stmtC->execute([':ruc' => $cliente_ruc, ':razon_social' => $razon_social]);
    }

    $stmt = $db->prepare("
        INSERT INTO celdas
            (almacen_codigo, fila, sub_fila, columna, status, cliente_ruc, producto, cantidad, tipo_carga, fecha_arriendo, vencimiento_arriendo)
        VALUES
            (:almacen_codigo, :fila, :sub_fila, :columna, :status, :cliente_ruc, :producto, :cantidad, :tipo_carga, :fecha_arriendo, :vencimiento_arriendo)
        ON DUPLICATE KEY UPDATE
            status               = VALUES(status),
            cliente_ruc          = VALUES(cliente_ruc),
            producto             = VALUES(producto),
            cantidad             = VALUES(cantidad),
            tipo_carga           = VALUES(tipo_carga),
            fecha_arriendo       = VALUES(fecha_arriendo),
            vencimiento_arriendo = VALUES(vencimiento_arriendo)
    ");
    $stmt->execute([
        ':almacen_codigo'      => $almacen_codigo,
        ':fila'                => $fila,
        ':sub_fila'            => $sub_fila,
        ':columna'             => $columna,
        ':status'              => $status,
        ':cliente_ruc'         => $cliente_ruc,
        ':producto'            => $producto,
        ':cantidad'            => $cantidad,
        ':tipo_carga'          => $tipo_carga,
        ':fecha_arriendo'      => $fecha_arriendo,
        ':vencimiento_arriendo'=> $vencimiento_arriendo,
    ]);

    // Registrar en historial
    $seccion = "Almacén {$almacen_codigo} · Fila {$fila}{$sub_fila} Col.{$columna}";
    $desc    = "Celda actualizada a [{$status}]" . ($producto ? " · Producto: {$producto}" : '');
    registrarHistorial($session_id_user, $status === 'libre' ? 'salida' : 'ingreso', $seccion, $desc);

    jsonResponse(['success' => true, 'message' => 'Celda actualizada correctamente.']);
}

// ── DELETE: Liberar celda ──────────────────────────────
if ($method === 'DELETE') {
    $id = (int) ($_GET['id'] ?? 0);
    if (!$id) {
        jsonResponse(['success' => false, 'error' => 'ID requerido.'], 400);
    }

    $db   = getDB();
    $stmt = $db->prepare("
        UPDATE celdas
        SET status='libre', cliente_ruc=NULL, producto='', cantidad=0
        WHERE id = :id
    ");
    $stmt->execute([':id' => $id]);

    jsonResponse(['success' => true, 'message' => 'Celda liberada.']);
}

jsonResponse(['success' => false, 'error' => 'Método no permitido.'], 405);

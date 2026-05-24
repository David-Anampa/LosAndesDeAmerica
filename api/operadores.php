<?php
/**
 * api/operadores.php - Lista de operarios (para selects en formularios de admin)
 * GET → lista de usuarios con rol almacenero
 */

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../session_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['success' => false, 'error' => 'Método no permitido.'], 405);
}

$db   = getDB();
$stmt = $db->query("SELECT id, nombre_completo, username, avatar FROM usuarios WHERE rol = 'almacenero' ORDER BY nombre_completo");
$data = $stmt->fetchAll();

jsonResponse(['success' => true, 'data' => $data]);

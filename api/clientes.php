<?php
/**
 * api/clientes.php - Gestión de clientes
 * GET → lista de clientes
 * POST {ruc, razon_social, contacto} → crear cliente
 */

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../session_check.php';

$method = $_SERVER['REQUEST_METHOD'];

// ── GET: Lista de clientes ─────────────────────────────
if ($method === 'GET') {
    $db   = getDB();
    $stmt = $db->query("SELECT ruc, razon_social, contacto FROM clientes ORDER BY razon_social ASC");
    $clientes = $stmt->fetchAll();
    jsonResponse(['success' => true, 'data' => $clientes]);
}

// ── POST: Crear cliente ────────────────────────────────
if ($method === 'POST') {
    $body = getJsonBody();
    $ruc          = trim($body['ruc'] ?? '');
    $razon_social = trim($body['razon_social'] ?? '');
    $contacto     = trim($body['contacto'] ?? '');

    if (!$ruc || !$razon_social) {
        jsonResponse(['success' => false, 'error' => 'RUC y Razón Social son obligatorios.'], 400);
    }
    if (!preg_match('/^\d{11}$/', $ruc)) {
        jsonResponse(['success' => false, 'error' => 'El RUC debe tener exactamente 11 dígitos.'], 400);
    }

    $db = getDB();
    // Upsert: si ya existe actualiza, si no crea
    $stmt = $db->prepare("
        INSERT INTO clientes (ruc, razon_social, contacto)
        VALUES (:ruc, :razon_social, :contacto)
        ON DUPLICATE KEY UPDATE razon_social = VALUES(razon_social), contacto = VALUES(contacto)
    ");
    $stmt->execute([
        ':ruc'          => $ruc,
        ':razon_social' => strtoupper($razon_social),
        ':contacto'     => $contacto,
    ]);

    jsonResponse(['success' => true, 'message' => 'Cliente guardado correctamente.']);
}

jsonResponse(['success' => false, 'error' => 'Método no permitido.'], 405);

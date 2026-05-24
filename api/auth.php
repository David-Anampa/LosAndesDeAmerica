<?php
/**
 * api/auth.php - Autenticación de usuarios
 * POST: {username, password} → {success, rol, user}
 * GET ?action=logout → destruye sesión
 */

require_once __DIR__ . '/../db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$method = $_SERVER['REQUEST_METHOD'];

// ── LOGOUT ─────────────────────────────────────────────
if ($method === 'GET' && ($_GET['action'] ?? '') === 'logout') {
    session_destroy();
    header('Location: ../login.php');
    exit;
}

// ── LOGIN ──────────────────────────────────────────────
if ($method === 'POST') {
    // Soportar tanto form-data como JSON body
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (strpos($contentType, 'application/json') !== false) {
        $body = getJsonBody();
        $username = trim($body['username'] ?? '');
        $password = trim($body['password'] ?? '');
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
    }

    if (!$username || !$password) {
        jsonResponse(['success' => false, 'error' => 'Ingrese usuario y contraseña.'], 400);
    }

    $db   = getDB();
    $stmt = $db->prepare("SELECT id, username, password, nombre_completo, rol, avatar FROM usuarios WHERE username = :username LIMIT 1");
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        jsonResponse(['success' => false, 'error' => 'Credenciales incorrectas. Verifique su usuario y contraseña.'], 401);
    }

    // Crear sesión
    $_SESSION['user'] = [
        'id'             => (int) $user['id'],
        'username'       => $user['username'],
        'nombre_completo'=> $user['nombre_completo'],
        'rol'            => $user['rol'],
        'avatar'         => $user['avatar'],
    ];

    jsonResponse([
        'success' => true,
        'rol'     => $user['rol'],
        'nombre'  => $user['nombre_completo'],
        'redirect'=> $user['rol'] === 'admin' ? 'admin_inicio.php' : 'dashboard.php',
    ]);
}

jsonResponse(['success' => false, 'error' => 'Método no permitido.'], 405);

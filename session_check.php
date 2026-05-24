<?php
/**
 * session_check.php - Guardia de sesión
 * Incluir al inicio de cada página protegida.
 * Devuelve 401 JSON si es una llamada AJAX, o redirige si es una página normal.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    $isAjax = (
        !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
    ) || (
        isset($_SERVER['HTTP_ACCEPT']) &&
        strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false
    );

    if ($isAjax) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'Sesión expirada. Por favor inicie sesión.']);
        exit;
    } else {
        header('Location: login.php');
        exit;
    }
}

// Exponemos variables de sesión para las vistas PHP
$session_user    = $_SESSION['user'];
$session_id_user = $session_user['id'];
$session_rol     = $session_user['rol'];
$session_nombre  = $session_user['nombre_completo'];
$session_avatar  = $session_user['avatar'] ?? '';

// Verificar que el rol coincida con la página
$current_page = basename($_SERVER['PHP_SELF']);
$is_admin_page = (strpos($current_page, 'admin_') === 0);

if ($is_admin_page && $session_rol !== 'admin') {
    header('Location: dashboard.php');
    exit;
}
if (!$is_admin_page && $current_page !== 'login.php' && $current_page !== 'api' && $session_rol === 'admin') {
    // Admin tratando de entrar a páginas de almacenero
    // Permitido sólo en páginas generales, redirigir si es página exclusiva de operador
    $almacenero_only = ['encargos.php'];
    if (in_array($current_page, $almacenero_only)) {
        header('Location: admin_inicio.php');
        exit;
    }
}

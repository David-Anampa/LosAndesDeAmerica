<?php
/**
 * db.php - Conexión PDO a MySQL/MariaDB
 * Los Andes de América E.I.R.L. - WMS v3.0
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'los_andes_wms');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'error'   => 'Error de conexión a la base de datos.',
                'detail'  => $e->getMessage()
            ]);
            exit;
        }
    }
    return $pdo;
}

/**
 * Registra un movimiento en historial_movimientos
 */
function registrarHistorial(int $operador_id, string $tipo, string $seccion, string $descripcion): void {
    $db = getDB();
    $stmt = $db->prepare("
        INSERT INTO historial_movimientos (operador_id, tipo, seccion, descripcion)
        VALUES (:operador_id, :tipo, :seccion, :descripcion)
    ");
    $stmt->execute([
        ':operador_id' => $operador_id,
        ':tipo'        => $tipo,
        ':seccion'     => $seccion,
        ':descripcion' => $descripcion,
    ]);
}

/**
 * Devuelve respuesta JSON y termina ejecución
 */
function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Obtiene cuerpo JSON del request (para PUT/POST con body JSON)
 */
function getJsonBody(): array {
    $raw = file_get_contents('php://input');
    if (!$raw) return [];
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

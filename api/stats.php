<?php
/**
 * api/stats.php - KPIs del sistema para admin_reporte.php
 * GET → métricas calculadas en tiempo real desde la BD
 */

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../session_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['success' => false, 'error' => 'Método no permitido.'], 405);
}

$db = getDB();

// 1. Total de SKUs únicos en inventario activo
$stmtSku = $db->query("SELECT COUNT(*) FROM celdas WHERE status IN ('lleno', 'parcial')");
$totalSkus = (int) $stmtSku->fetchColumn();

// 2. Operadores con tareas activas hoy (en estado 'proceso' o 'pendiente')
$stmtOps = $db->query("
    SELECT COUNT(DISTINCT operador_id)
    FROM tareas
    WHERE estado IN ('pendiente', 'proceso')
");
$operadoresActivos = (int) $stmtOps->fetchColumn();

// 3. Ocupación total del almacén (% de celdas ocupadas vs total)
$stmtTotal = $db->query("SELECT COUNT(*) FROM celdas");
$totalCeldas = (int) $stmtTotal->fetchColumn();

$stmtOcup = $db->query("SELECT COUNT(*) FROM celdas WHERE status IN ('lleno', 'parcial')");
$celdasOcupadas = (int) $stmtOcup->fetchColumn();

$ocupacion = $totalCeldas > 0 ? round(($celdasOcupadas / $totalCeldas) * 100, 1) : 0;

// 4. Tareas pendientes total
$stmtPend = $db->query("SELECT COUNT(*) FROM tareas WHERE estado = 'pendiente'");
$tareasPendientes = (int) $stmtPend->fetchColumn();

// 5. Tareas completadas hoy
$stmtComp = $db->query("SELECT COUNT(*) FROM tareas WHERE estado = 'completado' AND DATE(created_at) = CURDATE()");
$tareasCompletadas = (int) $stmtComp->fetchColumn();

// 6. Arribos programados próximos 7 días
$stmtArr = $db->query("SELECT COUNT(*) FROM arribos WHERE eta BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 7 DAY)");
$arribosSemana = (int) $stmtArr->fetchColumn();

// 7. Clientes activos (con celdas ocupadas)
$stmtCli = $db->query("SELECT COUNT(DISTINCT cliente_ruc) FROM celdas WHERE cliente_ruc IS NOT NULL AND status IN ('lleno','parcial')");
$clientesActivos = (int) $stmtCli->fetchColumn();

// 8. Distribución de celdas por almacén
$stmtDist = $db->query("
    SELECT
        almacen_codigo,
        COUNT(*) AS total,
        SUM(CASE WHEN status IN ('lleno','parcial') THEN 1 ELSE 0 END) AS ocupadas
    FROM celdas
    GROUP BY almacen_codigo
    ORDER BY almacen_codigo
");
$distribucion = $stmtDist->fetchAll();

// 9. Resumen de tareas por tipo
$stmtTipos = $db->query("
    SELECT tipo, COUNT(*) AS total
    FROM tareas
    GROUP BY tipo
");
$tareasPorTipo = $stmtTipos->fetchAll();

jsonResponse([
    'success' => true,
    'data'    => [
        'total_skus'         => $totalSkus,
        'operadores_activos' => $operadoresActivos,
        'ocupacion_pct'      => $ocupacion,
        'celdas_ocupadas'    => $celdasOcupadas,
        'total_celdas'       => $totalCeldas,
        'tareas_pendientes'  => $tareasPendientes,
        'tareas_completadas' => $tareasCompletadas,
        'arribos_semana'     => $arribosSemana,
        'clientes_activos'   => $clientesActivos,
        'distribucion'       => $distribucion,
        'tareas_por_tipo'    => $tareasPorTipo,
    ]
]);

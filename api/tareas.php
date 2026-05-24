<?php
/**
 * api/tareas.php - Encargos y Tareas para los Operarios
 * GET ?operador_id=X → tareas del operario (o todas si es admin)
 * POST {producto, sku, cantidad, tipo, prioridad, origen, dest, operador_id, hora, desc, notas} → crear
 * PUT {id, estado} → cambiar estado
 * DELETE ?id=X → eliminar tarea
 */

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../session_check.php';

$method = $_SERVER['REQUEST_METHOD'];

// ── GET: Tareas ────────────────────────────────────────
if ($method === 'GET') {
    $db = getDB();

    if ($session_rol === 'admin') {
        // Admin ve todas las tareas
        $stmt = $db->query("
            SELECT
                t.id,
                t.producto,
                t.sku,
                t.cantidad,
                t.tipo,
                t.prioridad,
                t.origen,
                t.dest,
                t.estado,
                t.hora,
                t.desc,
                t.notas,
                t.created_at,
                t.operador_id,
                t.supervisor_id,
                op.nombre_completo AS operador,
                op.avatar AS operador_avatar,
                sv.nombre_completo AS supervisor
            FROM tareas t
            LEFT JOIN usuarios op ON op.id = t.operador_id
            LEFT JOIN usuarios sv ON sv.id = t.supervisor_id
            ORDER BY
                FIELD(t.prioridad, 'alta', 'media', 'baja'),
                FIELD(t.estado, 'pendiente', 'proceso', 'completado'),
                t.hora ASC
        ");
    } else {
        // Almacenero solo ve sus tareas
        $stmt = $db->prepare("
            SELECT
                t.id,
                t.producto,
                t.sku,
                t.cantidad,
                t.tipo,
                t.prioridad,
                t.origen,
                t.dest,
                t.estado,
                t.hora,
                t.desc,
                t.notas,
                t.created_at,
                t.operador_id,
                t.supervisor_id,
                sv.nombre_completo AS supervisor
            FROM tareas t
            LEFT JOIN usuarios sv ON sv.id = t.supervisor_id
            WHERE t.operador_id = :uid
            ORDER BY
                FIELD(t.prioridad, 'alta', 'media', 'baja'),
                FIELD(t.estado, 'pendiente', 'proceso', 'completado'),
                t.hora ASC
        ");
        $stmt->execute([':uid' => $session_id_user]);
    }

    $tareas = $stmt->fetchAll();
    jsonResponse(['success' => true, 'data' => $tareas]);
}

// ── POST: Crear tarea ──────────────────────────────────
if ($method === 'POST') {
    // Solo admin puede crear tareas
    if ($session_rol !== 'admin') {
        jsonResponse(['success' => false, 'error' => 'Sin permisos para crear tareas.'], 403);
    }

    $body       = getJsonBody();
    $producto   = trim($body['producto']    ?? '');
    $sku        = trim($body['sku']         ?? '');
    $cantidad   = trim($body['cantidad']    ?? '');
    $tipo       = trim($body['tipo']        ?? 'recepcion');
    $prioridad  = trim($body['prioridad']   ?? 'media');
    $origen     = trim($body['origen']      ?? '');
    $dest       = trim($body['dest']        ?? '');
    $operador_id= (int) ($body['operador_id'] ?? 0);
    $hora       = trim($body['hora']        ?? date('H:i:s'));
    $desc       = trim($body['desc']        ?? '');
    $notas      = trim($body['notas']       ?? '');

    if (!$producto || !$sku || !$cantidad || !$origen || !$dest || !$operador_id) {
        jsonResponse(['success' => false, 'error' => 'Faltan campos obligatorios.'], 400);
    }

    $db   = getDB();
    $stmt = $db->prepare("
        INSERT INTO tareas
            (producto, sku, cantidad, tipo, prioridad, origen, dest, estado, operador_id, supervisor_id, hora, `desc`, notas)
        VALUES
            (:producto, :sku, :cantidad, :tipo, :prioridad, :origen, :dest, 'pendiente', :operador_id, :supervisor_id, :hora, :desc, :notas)
    ");
    $stmt->execute([
        ':producto'    => $producto,
        ':sku'         => $sku,
        ':cantidad'    => $cantidad,
        ':tipo'        => $tipo,
        ':prioridad'   => $prioridad,
        ':origen'      => $origen,
        ':dest'        => $dest,
        ':operador_id' => $operador_id,
        ':supervisor_id' => $session_id_user,
        ':hora'        => $hora,
        ':desc'        => $desc,
        ':notas'       => $notas,
    ]);

    $newId = $db->lastInsertId();

    // Obtener nombre del operador para historial
    $stmtOp = $db->prepare("SELECT nombre_completo FROM usuarios WHERE id = :id");
    $stmtOp->execute([':id' => $operador_id]);
    $opName = $stmtOp->fetchColumn() ?? 'Operario';

    registrarHistorial($session_id_user, 'stock', 'Encargos', "Nueva tarea #{$newId} asignada a {$opName}: {$producto}.");

    jsonResponse(['success' => true, 'id' => (int) $newId, 'message' => 'Tarea creada correctamente.']);
}

// ── PUT: Actualizar estado de tarea ────────────────────
if ($method === 'PUT') {
    $body   = getJsonBody();
    $id     = (int) ($body['id']     ?? 0);
    $estado = trim($body['estado']   ?? '');
    $notas  = trim($body['notas']    ?? '');

    if (!$id || !$estado) {
        jsonResponse(['success' => false, 'error' => 'ID y estado requeridos.'], 400);
    }

    $estados_validos = ['pendiente', 'proceso', 'completado'];
    if (!in_array($estado, $estados_validos)) {
        jsonResponse(['success' => false, 'error' => 'Estado inválido.'], 400);
    }

    $db = getDB();

    // Verificar que la tarea pertenezca al operario (a menos que sea admin)
    if ($session_rol !== 'admin') {
        $stmtCheck = $db->prepare("SELECT operador_id FROM tareas WHERE id = :id");
        $stmtCheck->execute([':id' => $id]);
        $tarea = $stmtCheck->fetch();
        if (!$tarea || (int) $tarea['operador_id'] !== $session_id_user) {
            jsonResponse(['success' => false, 'error' => 'Sin permisos para modificar esta tarea.'], 403);
        }
    }

    $stmt = $db->prepare("UPDATE tareas SET estado = :estado, notas = :notas WHERE id = :id");
    $stmt->execute([':estado' => $estado, ':notas' => $notas, ':id' => $id]);

    // Historial
    $tipoH = $estado === 'completado' ? 'stock' : 'reubicacion';
    registrarHistorial($session_id_user, $tipoH, 'Encargos', "Tarea #{$id} actualizada a [{$estado}]." . ($notas ? " Nota: {$notas}" : ''));

    jsonResponse(['success' => true, 'message' => 'Tarea actualizada.']);
}

// ── DELETE: Eliminar tarea ─────────────────────────────
if ($method === 'DELETE') {
    if ($session_rol !== 'admin') {
        jsonResponse(['success' => false, 'error' => 'Sin permisos.'], 403);
    }
    $id = (int) ($_GET['id'] ?? 0);
    if (!$id) {
        jsonResponse(['success' => false, 'error' => 'ID requerido.'], 400);
    }

    $db   = getDB();
    $stmt = $db->prepare("DELETE FROM tareas WHERE id = :id");
    $stmt->execute([':id' => $id]);

    jsonResponse(['success' => true, 'message' => 'Tarea eliminada.']);
}

jsonResponse(['success' => false, 'error' => 'Método no permitido.'], 405);

<?php
/**
 * api/inventario.php - Gestión de Inventario Diario
 * GET → lista con JOIN a clientes y operador asignado
 * POST multipart → crear con archivo adjunto
 * POST json → crear sin archivo
 * PUT {id, operador_asignado_id} → asignar almacenero
 * DELETE ?id=X → eliminar
 */

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../session_check.php';

$method = $_SERVER['REQUEST_METHOD'];

// ── GET: Lista de registros de inventario ──────────────
if ($method === 'GET') {
    $db   = getDB();
    $stmt = $db->query("
        SELECT
            ir.id,
            ir.producto,
            ir.cliente_ruc,
            c.razon_social       AS cliente,
            ir.embarcacion,
            ir.fecha,
            ir.turno,
            ir.rango_hora,
            ir.documento,
            ir.operador_asignado_id,
            u.nombre_completo    AS operador_nombre,
            u.avatar             AS operador_avatar,
            ir.created_at
        FROM inventario_registros ir
        LEFT JOIN clientes c ON c.ruc = ir.cliente_ruc
        LEFT JOIN usuarios u ON u.id  = ir.operador_asignado_id
        ORDER BY ir.fecha DESC, ir.id DESC
    ");
    $data = $stmt->fetchAll();
    jsonResponse(['success' => true, 'data' => $data]);
}

// ── POST: Crear registro de inventario ─────────────────
if ($method === 'POST') {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    $isMultipart = strpos($contentType, 'multipart/form-data') !== false;

    if ($isMultipart) {
        $cliente_ruc  = trim($_POST['cliente_ruc']  ?? '');
        $razon_social = trim($_POST['razon_social']  ?? '');
        $embarcacion  = trim($_POST['embarcacion']   ?? '');
        $producto     = trim($_POST['producto']      ?? '');
        $fecha        = trim($_POST['fecha']         ?? '');
        $turno        = trim($_POST['turno']         ?? 'mañana');
        $rango_hora   = trim($_POST['rango_hora']    ?? '');
    } else {
        $body = getJsonBody();
        $cliente_ruc  = trim($body['cliente_ruc']  ?? '');
        $razon_social = trim($body['razon_social']  ?? '');
        $embarcacion  = trim($body['embarcacion']   ?? '');
        $producto     = trim($body['producto']      ?? '');
        $fecha        = trim($body['fecha']         ?? '');
        $turno        = trim($body['turno']         ?? 'mañana');
        $rango_hora   = trim($body['rango_hora']    ?? '');
    }

    if (!$cliente_ruc || !$producto || !$fecha || !$rango_hora) {
        jsonResponse(['success' => false, 'error' => 'Producto, Cliente, Fecha, Rango de hora son obligatorios.'], 400);
    }

    // ── Procesar archivo adjunto ───────────────────────
    $documento = null;
    if ($isMultipart && isset($_FILES['documento']) && $_FILES['documento']['error'] === UPLOAD_ERR_OK) {
        $allowedExt = ['pdf', 'xml', 'xls', 'xlsx', 'txt'];
        $ext = strtolower(pathinfo($_FILES['documento']['name'], PATHINFO_EXTENSION));

        if ($_FILES['documento']['size'] > 10 * 1024 * 1024) {
            jsonResponse(['success' => false, 'error' => 'El archivo supera el límite de 10MB.'], 400);
        }
        if (!in_array($ext, $allowedExt)) {
            jsonResponse(['success' => false, 'error' => 'Formato no permitido. Use PDF, XML, XLS o TXT.'], 400);
        }

        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $safeProd  = preg_replace('/[^A-Za-z0-9\-_]/', '_', $producto);
        $documento = 'INV_' . substr($safeProd, 0, 15) . '_' . time() . '.' . $ext;

        if (!move_uploaded_file($_FILES['documento']['tmp_name'], $uploadDir . $documento)) {
            jsonResponse(['success' => false, 'error' => 'Error al guardar el archivo.'], 500);
        }
    }

    $db = getDB();

    // Upsert cliente
    if ($razon_social && $cliente_ruc) {
        $stmtC = $db->prepare("
            INSERT INTO clientes (ruc, razon_social)
            VALUES (:ruc, :rs)
            ON DUPLICATE KEY UPDATE razon_social = VALUES(razon_social)
        ");
        $stmtC->execute([':ruc' => $cliente_ruc, ':rs' => strtoupper($razon_social)]);
    }

    $stmt = $db->prepare("
        INSERT INTO inventario_registros (producto, cliente_ruc, embarcacion, fecha, turno, rango_hora, documento)
        VALUES (:producto, :cliente_ruc, :embarcacion, :fecha, :turno, :rango_hora, :documento)
    ");
    $stmt->execute([
        ':producto'    => $producto,
        ':cliente_ruc' => $cliente_ruc,
        ':embarcacion' => $embarcacion ?: null,
        ':fecha'       => $fecha,
        ':turno'       => $turno,
        ':rango_hora'  => $rango_hora,
        ':documento'   => $documento,
    ]);

    $newId = $db->lastInsertId();

    // Registrar historial
    registrarHistorial(
        $session_id_user,
        'stock',
        'Inventario',
        "Registro de inventario programado: {$producto} · Turno: {$turno} · Rango: {$rango_hora}"
    );

    jsonResponse([
        'success'   => true,
        'id'        => (int) $newId,
        'documento' => $documento,
        'message'   => 'Registro de inventario guardado correctamente.'
    ]);
}

// ── PUT: Asignar operador ──────────────────────────────
if ($method === 'PUT') {
    $body = getJsonBody();
    $id   = (int) ($body['id'] ?? 0);

    if (!$id) jsonResponse(['success' => false, 'error' => 'ID requerido.'], 400);

    $db = getDB();

    // Asignar operador
    if (array_key_exists('operador_asignado_id', $body)) {
        $opId = $body['operador_asignado_id'] ? (int) $body['operador_asignado_id'] : null;

        // Obtener datos del registro para crear tarea
        $stmtReg = $db->prepare("
            SELECT ir.*, c.razon_social FROM inventario_registros ir
            LEFT JOIN clientes c ON c.ruc = ir.cliente_ruc
            WHERE ir.id = :id
        ");
        $stmtReg->execute([':id' => $id]);
        $reg = $stmtReg->fetch();

        if (!$reg) jsonResponse(['success' => false, 'error' => 'Registro no encontrado.'], 404);

        $db->prepare("UPDATE inventario_registros SET operador_asignado_id = :op WHERE id = :id")
           ->execute([':op' => $opId, ':id' => $id]);

        // Auto-crear tarea de auditoría/conteo si se asigna un operador
        if ($opId) {
            // Extraer hora para la tarea
            $horaTask = '08:00:00';
            if ($reg['turno'] === 'tarde') {
                $horaTask = '13:00:00';
            }
            
            $desc = "Inventario Diario programado. Turno: " . ucfirst($reg['turno']) . " ({$reg['rango_hora']}). "
                  . "Embarcación: " . ($reg['embarcacion'] ?: 'N/A') . ". "
                  . "Producto: {$reg['producto']}. Realizar el conteo físico, revisar estado de embalajes e indicar observaciones.";
            
            try {
                $db->prepare("
                    INSERT INTO tareas (producto, sku, cantidad, tipo, prioridad, origen, dest, estado, operador_id, supervisor_id, hora, `desc`, notas)
                    VALUES (:prod, :sku, '1 lote', 'auditoria', 'media', :orig, 'Zona de Inventario / Racks', 'pendiente', :op, :sup, :hora, :desc, '')
                ")->execute([
                    ':prod'  => $reg['producto'],
                    ':sku'   => 'INV-DIARIO',
                    ':orig'  => "Turno " . ucfirst($reg['turno']) . " · " . $reg['rango_hora'],
                    ':op'    => $opId,
                    ':sup'   => $session_id_user,
                    ':hora'  => $horaTask,
                    ':desc'  => $desc,
                ]);
            } catch (Exception $ex) {
                error_log("Error creando tarea de inventario: " . $ex->getMessage());
            }

            $opNombre = $db->prepare("SELECT nombre_completo FROM usuarios WHERE id = :id");
            $opNombre->execute([':id' => $opId]);
            $nombre = $opNombre->fetchColumn() ?: 'Operario';

            registrarHistorial($session_id_user, 'stock', 'Inventario',
                "Registro de inventario #{$id} asignado a {$nombre} como tarea de auditoría.");
        }

        jsonResponse(['success' => true, 'message' => 'Operador asignado e inventario actualizado.']);
    }

    jsonResponse(['success' => false, 'error' => 'operador_asignado_id requerido.'], 400);
}

// ── DELETE ─────────────────────────────────────────────
if ($method === 'DELETE') {
    $id = (int) ($_GET['id'] ?? 0);
    if (!$id) jsonResponse(['success' => false, 'error' => 'ID requerido.'], 400);

    $db   = getDB();

    // Eliminar archivo si existe
    $doc = $db->prepare("SELECT documento FROM inventario_registros WHERE id = :id");
    $doc->execute([':id' => $id]);
    $docName = $doc->fetchColumn();
    if ($docName) {
        $path = __DIR__ . '/../uploads/' . $docName;
        if (file_exists($path)) unlink($path);
    }

    $db->prepare("DELETE FROM inventario_registros WHERE id = :id")->execute([':id' => $id]);
    jsonResponse(['success' => true, 'message' => 'Registro de inventario eliminado.']);
}

jsonResponse(['success' => false, 'error' => 'Método no permitido.'], 405);

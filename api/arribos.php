<?php
/**
 * api/arribos.php - Planificación de arribos
 * GET → lista con JOIN a clientes y operador asignado
 * POST multipart → crear con archivo adjunto
 * POST json → crear sin archivo
 * PUT {id, estado} → actualizar estado
 * PUT {id, operador_asignado_id} → asignar almacenero
 * DELETE ?id=X → eliminar
 */

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../session_check.php';

$method = $_SERVER['REQUEST_METHOD'];

// ── GET: Lista de arribos ──────────────────────────────
if ($method === 'GET') {
    $db   = getDB();
    $stmt = $db->query("
        SELECT
            a.id,
            a.cliente_ruc,
            c.razon_social       AS cliente,
            a.embarcacion,
            a.manifiesto,
            a.eta,
            a.sku,
            a.cantidad,
            a.estado,
            a.documento,
            a.operador_asignado_id,
            u.nombre_completo    AS operador_nombre,
            u.avatar             AS operador_avatar,
            a.created_at
        FROM arribos a
        LEFT JOIN clientes c ON c.ruc = a.cliente_ruc
        LEFT JOIN usuarios u ON u.id  = a.operador_asignado_id
        ORDER BY a.eta ASC
    ");
    $data = $stmt->fetchAll();
    foreach ($data as &$row) {
        $row['cantidad'] = (int) $row['cantidad'];
    }
    jsonResponse(['success' => true, 'data' => $data]);
}

// ── POST: Crear arribo ─────────────────────────────────
if ($method === 'POST') {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    $isMultipart = strpos($contentType, 'multipart/form-data') !== false;

    if ($isMultipart) {
        $cliente_ruc  = trim($_POST['cliente_ruc']  ?? '');
        $razon_social = trim($_POST['razon_social']  ?? '');
        $embarcacion  = trim($_POST['embarcacion']   ?? '');
        $manifiesto   = strtoupper(trim($_POST['manifiesto'] ?? ''));
        $eta          = trim($_POST['eta']           ?? '');
        $sku          = trim($_POST['sku']           ?? '');
        $cantidad     = max(1, (int) ($_POST['cantidad'] ?? 1));
        $estado       = trim($_POST['estado']        ?? 'alta_mar');
    } else {
        $body = getJsonBody();
        $cliente_ruc  = trim($body['cliente_ruc']  ?? '');
        $razon_social = trim($body['razon_social']  ?? '');
        $embarcacion  = trim($body['embarcacion']   ?? '');
        $manifiesto   = strtoupper(trim($body['manifiesto'] ?? ''));
        $eta          = trim($body['eta']           ?? '');
        $sku          = trim($body['sku']           ?? '');
        $cantidad     = max(1, (int) ($body['cantidad'] ?? 1));
        $estado       = trim($body['estado']        ?? 'alta_mar');
    }

    if (!$cliente_ruc || !$eta || !$sku) {
        jsonResponse(['success' => false, 'error' => 'Producto, Cliente y Fecha/Hora son obligatorios.'], 400);
    }

    // Auto-generar manifiesto si no viene
    if (!$manifiesto) {
        $manifiesto = 'MAN-' . date('Y') . '-' . strtoupper(substr(uniqid(), -6));
    }

    $estados_validos = ['alta_mar', 'aduana', 'camino', 'recibido'];
    if (!in_array($estado, $estados_validos)) $estado = 'alta_mar';

    // ── Procesar archivo adjunto ───────────────────────
    $documento = null;
    if ($isMultipart && isset($_FILES['documento']) && $_FILES['documento']['error'] === UPLOAD_ERR_OK) {
        $allowedExt = ['pdf', 'xml', 'xls', 'xlsx', 'txt'];
        $ext = strtolower(pathinfo($_FILES['documento']['name'], PATHINFO_EXTENSION));

        if ($_FILES['documento']['size'] > 10 * 1024 * 1024) {
            jsonResponse(['success' => false, 'error' => 'El archivo supera el límite de 10MB.'], 400);
        }
        if (!in_array($ext, $allowedExt)) {
            jsonResponse(['success' => false, 'error' => 'Formato no permitido. Use PDF, XML o XLS.'], 400);
        }

        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $safeMan   = preg_replace('/[^A-Za-z0-9\-_]/', '_', $manifiesto);
        $documento = $safeMan . '_' . time() . '.' . $ext;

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
        INSERT INTO arribos (cliente_ruc, embarcacion, manifiesto, eta, sku, cantidad, estado, documento)
        VALUES (:cliente_ruc, :embarcacion, :manifiesto, :eta, :sku, :cantidad, :estado, :documento)
    ");
    try {
        $stmt->execute([
            ':cliente_ruc' => $cliente_ruc,
            ':embarcacion' => $embarcacion ?: null,
            ':manifiesto'  => $manifiesto,
            ':eta'         => $eta,
            ':sku'         => $sku,
            ':cantidad'    => $cantidad,
            ':estado'      => $estado,
            ':documento'   => $documento,
        ]);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            jsonResponse(['success' => false, 'error' => 'El número de manifiesto ya existe.'], 409);
        }
        throw $e;
    }

    $newId = $db->lastInsertId();

    // Registrar historial
    registrarHistorial(
        $session_id_user,
        'ingreso',
        'Planificación',
        "Arribo programado: {$sku} · {$manifiesto} · " . ($embarcacion ?: 'S/E')
    );

    jsonResponse([
        'success'   => true,
        'id'        => (int) $newId,
        'manifiesto'=> $manifiesto,
        'documento' => $documento,
        'message'   => 'Arribo programado correctamente.'
    ]);
}

// ── PUT: Actualizar estado / asignar operador ──────────
if ($method === 'PUT') {
    $body = getJsonBody();
    $id   = (int) ($body['id'] ?? 0);

    if (!$id) jsonResponse(['success' => false, 'error' => 'ID requerido.'], 400);

    $db = getDB();

    // Asignar operador
    if (array_key_exists('operador_asignado_id', $body)) {
        $opId = $body['operador_asignado_id'] ? (int) $body['operador_asignado_id'] : null;

        // Obtener datos del arribo para crear tarea
        $arribo = $db->prepare("
            SELECT a.*, c.razon_social FROM arribos a
            LEFT JOIN clientes c ON c.ruc = a.cliente_ruc
            WHERE a.id = :id
        ");
        $arribo->execute([':id' => $id]);
        $arr = $arribo->fetch();

        if (!$arr) jsonResponse(['success' => false, 'error' => 'Arribo no encontrado.'], 404);

        $db->prepare("UPDATE arribos SET operador_asignado_id = :op WHERE id = :id")
           ->execute([':op' => $opId, ':id' => $id]);

        // Auto-crear tarea de recepción si se asigna un operador
        if ($opId) {
            $horaTask = date('H:i:s');
            if ($arr['eta']) {
                $t = strtotime($arr['eta']);
                if ($t) $horaTask = date('H:i:s', $t);
            }
            $desc = "Recibir arribo programado. Embarcación: " . ($arr['embarcacion'] ?: 'N/A')
                  . ". SKU: {$arr['sku']}. Verificar precinto y registrar en almacén.";
            try {
                $db->prepare("
                    INSERT INTO tareas (producto, sku, cantidad, tipo, prioridad, origen, dest, estado, operador_id, supervisor_id, hora, `desc`, notas)
                    VALUES (:prod, :sku, :cant, 'recepcion', :prio, :orig, 'Zona de Recepción Principal', 'pendiente', :op, :sup, :hora, :desc, '')
                ")->execute([
                    ':prod'  => $arr['sku'],
                    ':sku'   => $arr['sku'],
                    ':cant'  => "{$arr['cantidad']} unidades",
                    ':prio'  => in_array($arr['estado'], ['camino','aduana']) ? 'alta' : 'media',
                    ':orig'  => "Manifiesto " . $arr['manifiesto'] . ($arr['embarcacion'] ? " · " . $arr['embarcacion'] : ''),
                    ':op'    => $opId,
                    ':sup'   => $session_id_user,
                    ':hora'  => $horaTask,
                    ':desc'  => $desc,
                ]);
            } catch (Exception $ex) {
                error_log("Error creando tarea: " . $ex->getMessage());
            }

            $opNombre = $db->prepare("SELECT nombre_completo FROM usuarios WHERE id = :id");
            $opNombre->execute([':id' => $opId]);
            $nombre = $opNombre->fetchColumn() ?: 'Operario';

            registrarHistorial($session_id_user, 'ingreso', 'Planificación',
                "Arribo #{$id} asignado a {$nombre} como tarea de recepción.");
        }

        jsonResponse(['success' => true, 'message' => 'Operador asignado.']);
    }

    // Actualizar estado
    $estado = trim($body['estado'] ?? '');
    if (!$estado) jsonResponse(['success' => false, 'error' => 'estado o operador_asignado_id requeridos.'], 400);

    $db->prepare("UPDATE arribos SET estado = :estado WHERE id = :id")
       ->execute([':estado' => $estado, ':id' => $id]);

    registrarHistorial($session_id_user, 'stock', 'Planificación', "Estado de arribo #{$id} → {$estado}.");
    jsonResponse(['success' => true, 'message' => 'Estado actualizado.']);
}

// ── DELETE ─────────────────────────────────────────────
if ($method === 'DELETE') {
    $id = (int) ($_GET['id'] ?? 0);
    if (!$id) jsonResponse(['success' => false, 'error' => 'ID requerido.'], 400);

    $db   = getDB();

    // Eliminar archivo si existe
    $doc = $db->prepare("SELECT documento FROM arribos WHERE id = :id");
    $doc->execute([':id' => $id]);
    $docName = $doc->fetchColumn();
    if ($docName) {
        $path = __DIR__ . '/../uploads/' . $docName;
        if (file_exists($path)) unlink($path);
    }

    $db->prepare("DELETE FROM arribos WHERE id = :id")->execute([':id' => $id]);
    jsonResponse(['success' => true, 'message' => 'Arribo eliminado.']);
}

jsonResponse(['success' => false, 'error' => 'Método no permitido.'], 405);

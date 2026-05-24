<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/session_check.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$db = getDB();
$stmt = $db->prepare("
    SELECT
        ce.id,
        ce.almacen_codigo,
        al.nombre AS almacen_nombre,
        ce.fila,
        ce.sub_fila,
        ce.columna,
        ce.status,
        ce.cliente_ruc,
        cl.razon_social AS cliente,
        ce.producto AS sku,
        ce.cantidad,
        ce.tipo_carga,
        ce.fecha_arriendo,
        ce.vencimiento_arriendo
    FROM celdas ce
    LEFT JOIN clientes cl ON cl.ruc = ce.cliente_ruc
    LEFT JOIN almacenes al ON al.codigo = ce.almacen_codigo
    WHERE ce.id = :id
");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();

if (!$item) {
    header("Location: inventario.php");
    exit;
}

$page_title = "Detalle de Mercadería | Los Andes de América";
include 'includes/header.php';
include 'includes/sidebar.php';

// Map variables
$sku = htmlspecialchars($item['sku'] ?? 'SIN SKU');
$cliente = htmlspecialchars($item['cliente'] ?? 'SIN PROPIETARIO');
$ruc = htmlspecialchars($item['cliente_ruc'] ?? '—');
$almacen = htmlspecialchars($item['almacen_nombre'] ?? ("Almacén " . $item['almacen_codigo']));
$ubicacion = htmlspecialchars($item['almacen_codigo'] . "-" . $item['fila'] . $item['sub_fila'] . "-" . str_pad($item['columna'], 2, '0', STR_PAD_LEFT));
$cantidad = (int) $item['cantidad'];
$tipo_carga = htmlspecialchars($item['tipo_carga'] ?? 'Pallet Estándar');
$fecha_arriendo = $item['fecha_arriendo'] ? date('d/m/Y', strtotime($item['fecha_arriendo'])) : '—';
$vencimiento = $item['vencimiento_arriendo'] ? date('d/m/Y', strtotime($item['vencimiento_arriendo'])) : '—';

// Check expiration
$is_expired = false;
if ($item['vencimiento_arriendo']) {
    $is_expired = (strtotime($item['vencimiento_arriendo']) < time());
}
$estado_label = $is_expired ? 'OBSERVADO (VENCIDO)' : 'VERIFICADO (ACTIVO)';
$estado_class = $is_expired 
    ? 'bg-red-100 dark:bg-red-950/40 text-red-600 dark:text-red-400' 
    : 'bg-green-100 dark:bg-green-950/40 text-green-600 dark:text-green-400';

// Assign supervisor name based on warehouse region
$supervisor = ($item['almacen_codigo'] === 'A' || $item['almacen_codigo'] === 'B') ? 'Ahmed Akhtar' : 'Carlos Ruiz';
?>
<style>
    .detail-card {
        background: white;
        border: 1px solid #dbe0e6;
        border-radius: 0.75rem;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: box-shadow 0.2s;
        position: relative;
    }
    .dark .detail-card {
        background: #101822;
        border-color: #1f2937;
    }
    .detail-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
    .help-icon {
        position: absolute;
        top: 1rem;
        right: 1rem;
        color: #617289;
        cursor: help;
        transition: color 0.2s;
    }
    .help-icon:hover { color: #1162d4; }
</style>

<!-- Main Content -->
<main class="flex-1 overflow-y-auto bg-background-light dark:bg-[#0c121a] transition-colors duration-300">
    <div class="max-w-4xl mx-auto px-6 py-8">

        <!-- Breadcrumb -->
        <div class="flex flex-wrap gap-2 mb-5">
            <a class="text-[#617289] text-sm font-medium hover:text-primary transition-colors" href="dashboard.php">Inicio</a>
            <span class="text-[#617289] text-sm">/</span>
            <a class="text-[#617289] text-sm font-medium hover:text-primary transition-colors" href="inventario.php">Inventario</a>
            <span class="text-[#617289] text-sm">/</span>
            <span class="text-[#111418] dark:text-white text-sm font-bold">Detalle de Mercadería</span>
        </div>

        <!-- Page Heading -->
        <div class="flex flex-wrap justify-between items-start gap-4 mb-8">
            <div class="flex flex-col gap-2">
                <h1 class="text-[#111418] dark:text-white text-3xl font-black leading-tight tracking-tight">Detalle de Mercadería y Ubicación</h1>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 bg-primary/10 text-primary text-xs font-bold rounded-full">UBICACIÓN: <?php echo $ubicacion; ?></span>
                    <span class="px-3 py-1 text-xs font-bold rounded-full <?php echo $estado_class; ?>">ESTADO: <?php echo $estado_label; ?></span>
                </div>
            </div>
            <div class="flex gap-3">
                <a href="inventario.php" class="flex items-center gap-2 rounded-lg h-10 px-4 bg-white dark:bg-gray-800 border border-[#dbe0e6] dark:border-gray-700 text-[#617289] dark:text-gray-300 text-sm font-bold hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Volver</span>
                </a>
                <?php if ($session_rol === 'admin'): ?>
                    <a href="admin_inventario.php" class="flex items-center gap-2 rounded-lg h-10 px-5 bg-primary hover:bg-[#0f55b8] text-white text-sm font-bold transition-colors shadow-md shadow-primary/20">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                        <span>Gestionar (Jefe)</span>
                    </a>
                <?php else: ?>
                    <button onclick="alert('Función disponible a través de la sección de Encargos de Auditoría asignados por el administrador.')" class="flex items-center gap-2 rounded-lg h-10 px-5 bg-primary hover:bg-[#0f55b8] text-white text-sm font-bold transition-colors shadow-md shadow-primary/20">
                        <span class="material-symbols-outlined text-[18px]">lock</span>
                        <span>Editar Datos</span>
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Detail Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Card: SKU del Producto -->
            <div class="detail-card">
                <span class="material-symbols-outlined help-icon" title="Código de referencia SKU de la mercadería">help_outline</span>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-primary flex-shrink-0">
                        <span class="material-symbols-outlined text-2xl">inventory_2</span>
                    </div>
                    <div>
                        <p class="text-[#617289] text-xs font-bold uppercase tracking-widest mb-1">Producto (SKU)</p>
                        <p class="text-[#111418] dark:text-white text-xl font-mono font-black uppercase"><?php echo $sku; ?></p>
                    </div>
                </div>
            </div>

            <!-- Card: Nombre del Almacén -->
            <div class="detail-card">
                <span class="material-symbols-outlined help-icon" title="Almacén físico donde está depositada la mercadería">help_outline</span>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-900/20 flex items-center justify-center text-purple-600 flex-shrink-0">
                        <span class="material-symbols-outlined text-2xl">warehouse</span>
                    </div>
                    <div>
                        <p class="text-[#617289] text-xs font-bold uppercase tracking-widest mb-1">Ubicación del Almacén</p>
                        <p class="text-[#111418] dark:text-white text-xl font-black"><?php echo $almacen; ?></p>
                    </div>
                </div>
            </div>

            <!-- Card: Cliente / Razón Social -->
            <div class="detail-card">
                <span class="material-symbols-outlined help-icon" title="Razón Social del importador aduanero propietario">help_outline</span>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-teal-50 dark:bg-teal-900/20 flex items-center justify-center text-teal-600 flex-shrink-0">
                        <span class="material-symbols-outlined text-2xl">corporate_fare</span>
                    </div>
                    <div>
                        <p class="text-[#617289] text-xs font-bold uppercase tracking-widest mb-1">Cliente Propietario</p>
                        <p class="text-[#111418] dark:text-white text-base font-black uppercase mb-0.5"><?php echo $cliente; ?></p>
                        <p class="text-[10px] text-[#617289] font-bold">RUC: <?php echo $ruc; ?></p>
                    </div>
                </div>
            </div>

            <!-- Card: Cantidad Total -->
            <div class="detail-card">
                <span class="material-symbols-outlined help-icon" title="Cantidad de unidades registradas en el sistema">help_outline</span>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-green-50 dark:bg-green-900/20 flex items-center justify-center text-green-600 flex-shrink-0">
                        <span class="material-symbols-outlined text-2xl">inventory</span>
                    </div>
                    <div>
                        <p class="text-[#617289] text-xs font-bold uppercase tracking-widest mb-1">Cantidad Almacenada</p>
                        <p class="text-[#111418] dark:text-white text-2xl font-black"><?php echo number_format($cantidad, 0, ',', '.'); ?> <span class="text-sm font-medium text-[#617289]"><?php echo $tipo_carga; ?>s</span></p>
                    </div>
                </div>
            </div>

            <!-- Card: Vigencia Arriendo -->
            <div class="detail-card">
                <span class="material-symbols-outlined help-icon" title="Período de alquiler y estancia de la celda de depósito">help_outline</span>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-orange-50 dark:bg-orange-900/20 flex items-center justify-center text-orange-600 flex-shrink-0">
                        <span class="material-symbols-outlined text-2xl">calendar_today</span>
                    </div>
                    <div>
                        <p class="text-[#617289] text-xs font-bold uppercase tracking-widest mb-1">Vigencia de Depósito</p>
                        <p class="text-sm font-bold text-[#111418] dark:text-white">Ingreso: <span class="font-normal text-xs font-mono"><?php echo $fecha_arriendo; ?></span></p>
                        <p class="text-sm font-bold text-[#111418] dark:text-white">Vence: <span class="font-bold text-xs font-mono <?php echo $is_expired ? 'text-red-500' : 'text-green-500'; ?>"><?php echo $vencimiento; ?></span></p>
                    </div>
                </div>
            </div>

            <!-- Card: Supervisor Encargado -->
            <div class="detail-card">
                <span class="material-symbols-outlined help-icon" title="Supervisor de patio responsable asignado a este sector">help_outline</span>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-yellow-50 dark:bg-yellow-900/20 flex items-center justify-center text-yellow-600 flex-shrink-0">
                        <span class="material-symbols-outlined text-2xl">person</span>
                    </div>
                    <div>
                        <p class="text-[#617289] text-xs font-bold uppercase tracking-widest mb-1">Supervisor de Patio</p>
                        <p class="text-[#111418] dark:text-white text-xl font-black"><?php echo $supervisor; ?></p>
                        <p class="text-[10px] text-[#617289] font-bold">Consola WMS Los Andes de América</p>
                    </div>
                </div>
            </div>

            <!-- Card: Notas de la Ubicación (full width) -->
            <div class="detail-card md:col-span-2">
                <span class="material-symbols-outlined help-icon" title="Observaciones físicas registradas para esta ubicación">help_outline</span>
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-gray-150 dark:bg-gray-800 flex items-center justify-center text-[#617289] flex-shrink-0">
                        <span class="material-symbols-outlined text-2xl">description</span>
                    </div>
                    <div class="flex-1">
                        <p class="text-[#617289] text-xs font-bold uppercase tracking-widest mb-3">Descripción Física de la Celda</p>
                        <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg border border-dashed border-gray-200 dark:border-gray-700">
                            <p class="text-[#111418] dark:text-white text-sm leading-relaxed">
                                Celda física con dimensiones estándar para apilamiento vertical. Capacidad de carga máxima autorizada: 2.500 kg. Mantener pasillo de tránsito despejado conforme a regulaciones de seguridad industrial y aduanera de Zofratacna.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <?php if ($is_expired): ?>
            <!-- Safety Observation Banner for Expired arriendo -->
            <div class="mt-6 flex flex-col md:flex-row gap-4 items-center justify-between p-5 bg-red-50 dark:bg-red-950/20 border border-red-200 dark:border-red-900/30 rounded-xl">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-red-600 text-3xl flex-shrink-0">warning</span>
                    <div>
                        <p class="text-red-800 dark:text-red-300 font-bold text-sm">Alerta de Vigencia Expirada</p>
                        <p class="text-red-700 dark:text-red-400 text-sm">El tiempo de permanencia contratado ha finalizado. Notifique al cliente para renovación de espacio aduanero.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Footer Signature -->
        <div class="mt-10 flex flex-wrap justify-between items-center text-[#617289] text-[10px] uppercase font-bold tracking-wider gap-2 border-t border-[#dbe0e6] dark:border-gray-800 pt-6">
            <p>Operador actual: <?php echo htmlspecialchars($session_nombre); ?></p>
            <p>Última sincronización: Hoy, <?php echo date('H:i'); ?></p>
            <p>Consola de Almacén · Zofratacna</p>
        </div>

    </div>
</main>

<?php include 'includes/footer.php'; ?>

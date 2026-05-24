<?php
$page_title = "Inicio | Los Andes de América";
include 'includes/header.php';
include 'includes/sidebar.php';

// Fetch stats and timeline dynamically from the database
$db = getDB();

// 1. Total activities
$stmtTotal = $db->query("SELECT COUNT(*) FROM historial_movimientos");
$totalActividades = (int) $stmtTotal->fetchColumn();

// 2. Activities completed today
$stmtHoy = $db->query("SELECT COUNT(*) FROM historial_movimientos WHERE DATE(fecha_hora) = CURDATE()");
$actividadesHoy = (int) $stmtHoy->fetchColumn();

// 3. Pending tasks for currently logged operator
$stmtPendientes = $db->prepare("SELECT COUNT(*) FROM tareas WHERE estado = 'pendiente' AND operador_id = :op_id");
$stmtPendientes->execute([':op_id' => $session_id_user]);
$pendientes = (int) $stmtPendientes->fetchColumn();

// 4. Fetch last 4 movements
$stmtRecent = $db->query("
    SELECT h.*, u.nombre_completo AS operador_nombre 
    FROM historial_movimientos h
    LEFT JOIN usuarios u ON u.id = h.operador_id
    ORDER BY h.fecha_hora DESC
    LIMIT 4
");
$recentActivities = $stmtRecent->fetchAll(PDO::FETCH_ASSOC);
?>
<!-- Main Content -->
<main class="flex-1 overflow-y-auto bg-background-light dark:bg-[#0c121a] transition-colors duration-300">
    <div class="max-w-6xl mx-auto px-6 py-8">
        
        <!-- Page Heading -->
        <div class="flex flex-wrap justify-between items-end gap-4 mb-8">
            <div class="flex flex-col gap-1">
                <h2 class="text-[#111418] dark:text-white text-3xl font-black leading-tight tracking-tight">Resumen</h2>
                <p class="text-[#617289] text-sm font-normal">Panel de Actividades y Tareas del Operario</p>
            </div>
        </div>
        
        <!-- Stats Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
            <!-- Stat: Total Activities -->
            <div class="flex flex-col gap-2 rounded-xl p-5 bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start">
                    <p class="text-[#617289] text-xs font-bold uppercase tracking-wider">Total de actividades</p>
                    <span class="material-symbols-outlined text-green-500">trending_up</span>
                </div>
                <p class="text-[#111418] dark:text-white text-3xl font-bold leading-tight"><?= $totalActividades ?></p>
                <p class="text-green-600 dark:text-green-400 text-xs font-bold">En el recinto fiscal</p>
            </div>
            
            <!-- Stat: Completed Activities Today -->
            <div class="flex flex-col gap-2 rounded-xl p-5 bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start">
                    <p class="text-[#617289] text-xs font-bold uppercase tracking-wider">Actividades de Hoy</p>
                    <span class="material-symbols-outlined text-blue-500">calendar_today</span>
                </div>
                <p class="text-[#111418] dark:text-white text-3xl font-bold leading-tight"><?= $actividadesHoy ?></p>
                <p class="text-blue-600 dark:text-blue-400 text-xs font-bold">Registradas hoy</p>
            </div>
            
            <!-- Stat: Pending Tasks -->
            <div class="flex flex-col gap-2 rounded-xl p-5 bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start">
                    <p class="text-[#617289] text-[#617289] text-xs font-bold uppercase tracking-wider">Mis Tareas Pendientes</p>
                    <span class="material-symbols-outlined text-primary dark:text-[#60a5fa]">swap_horiz</span>
                </div>
                <p class="text-[#111418] dark:text-white text-3xl font-bold leading-tight"><?= $pendientes ?></p>
                <p class="text-green-600 dark:text-green-400 text-xs font-bold">Asignadas a mi persona</p>
            </div>
        </div>
        
        <!-- Timeline Section -->
        <div class="bg-white dark:bg-[#101822] rounded-xl border border-[#dbe0e6] dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-[#dbe0e6] dark:border-gray-800 flex flex-wrap justify-between items-center gap-2">
                <h3 class="text-[#111418] dark:text-white text-lg font-bold">Últimas actividades del sistema</h3>
                <span class="text-xs text-[#617289] font-semibold bg-gray-100 dark:bg-gray-800 px-3 py-1 rounded-full">Actualizado en tiempo real</span>
            </div>
            
            <div class="flex flex-col divide-y divide-[#f0f2f4] dark:divide-gray-800">
                <?php if (empty($recentActivities)): ?>
                    <div class="p-8 text-center text-xs text-[#617289] font-bold">No se han registrado actividades aún.</div>
                <?php else: ?>
                    <?php foreach ($recentActivities as $act): 
                        $tipo = strtolower($act['tipo']);
                        $icon = 'sync_alt';
                        $bg = 'bg-blue-100 dark:bg-blue-900/30';
                        $color = 'text-primary dark:text-blue-400';
                        
                        if ($tipo === 'ingreso') {
                            $icon = 'login';
                            $bg = 'bg-green-100 dark:bg-green-900/30';
                            $color = 'text-green-600 dark:text-green-400';
                        } elseif ($tipo === 'salida') {
                            $icon = 'logout';
                            $bg = 'bg-red-100 dark:bg-red-900/30';
                            $color = 'text-red-600 dark:text-red-400';
                        } elseif ($tipo === 'auditoria' || $tipo === 'stock') {
                            $icon = 'fact_check';
                            $bg = 'bg-purple-100 dark:bg-purple-900/30';
                            $color = 'text-purple-600 dark:text-purple-400';
                        }
                    ?>
                    <!-- Dynamic Movement Row -->
                    <div class="p-6 hover:bg-[#f6f7f8] dark:hover:bg-gray-800/40 transition-colors flex items-start sm:items-center gap-6">
                        <div class="size-12 rounded-full <?= $bg ?> flex items-center justify-center <?= $color ?> flex-shrink-0">
                            <span class="material-symbols-outlined text-2xl font-fill"><?= $icon ?></span>
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-wrap justify-between items-start mb-1 gap-2">
                                <h4 class="text-sm font-bold text-[#111418] dark:text-white capitalize"><?= htmlspecialchars($tipo) ?> - <?= htmlspecialchars($act['seccion']) ?></h4>
                                <span class="text-xs text-[#617289] bg-[#f0f2f4] dark:bg-gray-800 px-2 py-1 rounded font-mono font-bold"><?= date('H:i A', strtotime($act['fecha_hora'])) ?></span>
                            </div>
                            <p class="text-sm text-[#617289] dark:text-gray-400">
                                <?= htmlspecialchars($act['descripcion']) ?>
                            </p>
                            <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1">
                                <span class="text-[10px] font-extrabold <?= $color ?> uppercase tracking-wide">Tipo: <?= htmlspecialchars($tipo) ?></span>
                                <span class="text-[10px] text-[#617289] font-bold uppercase tracking-wide flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">person</span> <?= htmlspecialchars($act['operador_nombre'] ?? 'Sistema') ?>
                                </span>
                                <span class="text-[10px] text-[#94a3b8] dark:text-gray-500 font-mono">Fecha: <?= date('d/m/Y', strtotime($act['fecha_hora'])) ?></span>
                            </div>
                        </div>
                        <a href="historial.php" class="p-2 text-[#617289] hover:text-primary transition-colors self-center">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </a>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <div class="p-4 bg-gray-50 dark:bg-gray-850 text-center border-t border-[#dbe0e6] dark:border-gray-800">
                <a href="historial.php" class="text-sm font-bold text-primary dark:text-[#60a5fa] hover:underline transition-all">Ver más actividades</a>
            </div>
        </div>
        
    </div>
</main>
<?php include 'includes/footer.php'; ?>

<?php
// session_check is already included by header.php
$current_page = basename($_SERVER['PHP_SELF']);
$is_admin = ($session_rol === 'admin');
?>
<!-- SideNavBar -->
<aside class="w-64 flex-shrink-0 bg-white dark:bg-[#101822] border-r border-[#dbe0e6] dark:border-gray-800 p-4 hidden md:flex flex-col justify-between sticky top-[65px] h-[calc(100vh-65px)]">
    <div class="flex flex-col gap-6">
        <div class="px-2">
            <p class="text-[10px] font-extrabold text-[#617289] uppercase tracking-widest mb-1">Menú Principal</p>
            <p class="text-[#617289] text-xs font-semibold"><?php echo htmlspecialchars($session_nombre); ?></p>
            <p class="text-[9px] text-[#617289]/70 font-semibold"><?php echo $is_admin ? 'Jefe · Administración' : 'Operador · Zofratacna'; ?></p>
        </div>
        
        <div class="flex flex-col gap-1">
            <?php if ($is_admin): ?>
                <!-- Admin: Inicio (Planificación de Arribos) -->
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?php echo ($current_page == 'admin_inicio.php') ? 'bg-primary/10 text-primary font-bold shadow-sm' : 'text-[#617289] hover:bg-[#f0f2f4] dark:hover:bg-gray-800 hover:text-[#111418] dark:hover:text-white'; ?>" href="admin_inicio.php">
                    <span class="material-symbols-outlined">pending_actions</span>
                    <p class="text-sm">Inicio</p>
                </a>

                <!-- Admin: Almacenes -->
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?php echo ($current_page == 'admin_almacenes.php') ? 'bg-primary/10 text-primary font-bold shadow-sm' : 'text-[#617289] hover:bg-[#f0f2f4] dark:hover:bg-gray-800 hover:text-[#111418] dark:hover:text-white'; ?>" href="admin_almacenes.php">
                    <span class="material-symbols-outlined">warehouse</span>
                    <p class="text-sm">Almacenes</p>
                </a>

                <!-- Admin: Inventario -->
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?php echo ($current_page == 'admin_inventario.php') ? 'bg-primary/10 text-primary font-bold shadow-sm' : 'text-[#617289] hover:bg-[#f0f2f4] dark:hover:bg-gray-800 hover:text-[#111418] dark:hover:text-white'; ?>" href="admin_inventario.php">
                    <span class="material-symbols-outlined">inventory_2</span>
                    <p class="text-sm">Inventario</p>
                </a>

                <!-- Admin: Reporte -->
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?php echo ($current_page == 'admin_reporte.php') ? 'bg-primary/10 text-primary font-bold shadow-sm' : 'text-[#617289] hover:bg-[#f0f2f4] dark:hover:bg-gray-800 hover:text-[#111418] dark:hover:text-white'; ?>" href="admin_reporte.php">
                    <span class="material-symbols-outlined">assessment</span>
                    <p class="text-sm">Reporte</p>
                </a>
            <?php else: ?>
                <!-- Operator: Inicio -->
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?php echo ($current_page == 'dashboard.php') ? 'bg-primary/10 text-primary font-bold shadow-sm' : 'text-[#617289] hover:bg-[#f0f2f4] dark:hover:bg-gray-800 hover:text-[#111418] dark:hover:text-white'; ?>" href="dashboard.php">
                    <span class="material-symbols-outlined">dashboard</span>
                    <p class="text-sm">Inicio</p>
                </a>

                <!-- Operator: Almacenes -->
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?php echo ($current_page == 'almacenes.php') ? 'bg-primary/10 text-primary font-bold shadow-sm' : 'text-[#617289] hover:bg-[#f0f2f4] dark:hover:bg-gray-800 hover:text-[#111418] dark:hover:text-white'; ?>" href="almacenes.php">
                    <span class="material-symbols-outlined">warehouse</span>
                    <p class="text-sm">Almacenes</p>
                </a>

                <!-- Operator: Inventario -->
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?php echo ($current_page == 'inventario.php') ? 'bg-primary/10 text-primary font-bold shadow-sm' : 'text-[#617289] hover:bg-[#f0f2f4] dark:hover:bg-gray-800 hover:text-[#111418] dark:hover:text-white'; ?>" href="inventario.php">
                    <span class="material-symbols-outlined">inventory_2</span>
                    <p class="text-sm">Inventario</p>
                </a>

                <!-- Operator: Historial -->
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?php echo ($current_page == 'historial.php') ? 'bg-primary/10 text-primary font-bold shadow-sm' : 'text-[#617289] hover:bg-[#f0f2f4] dark:hover:bg-gray-800 hover:text-[#111418] dark:hover:text-white'; ?>" href="historial.php">
                    <span class="material-symbols-outlined">history</span>
                    <p class="text-sm">Historial</p>
                </a>

                <!-- Operator: Encargos -->
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?php echo ($current_page == 'encargos.php') ? 'bg-primary/10 text-primary font-bold shadow-sm' : 'text-[#617289] hover:bg-[#f0f2f4] dark:hover:bg-gray-800 hover:text-[#111418] dark:hover:text-white'; ?>" href="encargos.php">
                    <span class="material-symbols-outlined">assignment</span>
                    <p class="text-sm">Encargos</p>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="flex flex-col gap-3">
        <!-- Physical Location -->
        <div class="p-3 bg-primary/5 rounded-lg border border-primary/10 dark:border-primary/20">
            <span class="text-[9px] text-[#617289] uppercase font-extrabold tracking-wider block mb-1">Ubicación del Depósito</span>
            <div class="flex items-center gap-1.5 text-primary dark:text-[#60a5fa] text-xs font-bold">
                <span class="material-symbols-outlined text-[16px]">location_on</span>
                <span>Zofratacna, Tacna, PE</span>
            </div>
        </div>

        <!-- Network Status -->
        <div class="p-3 bg-[#f0f2f4] dark:bg-gray-800/40 rounded-lg border border-transparent dark:border-gray-800">
            <p class="text-[9px] text-[#617289] uppercase font-extrabold mb-1 tracking-wider">Estado del Sistema</p>
            <div class="flex items-center gap-2">
                <span class="size-2 bg-green-500 rounded-full animate-pulse"></span>
                <p class="text-xs font-bold text-[#111418] dark:text-gray-300">Conectado - Servidor Sur</p>
            </div>
        </div>

        <!-- Logout Button -->
        <a href="api/auth.php?action=logout" class="flex items-center justify-center gap-2 rounded-lg h-10 px-4 border border-red-200 dark:border-red-900/40 text-red-600 dark:text-red-400 text-sm font-bold hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
            <span class="material-symbols-outlined text-lg">logout</span>
            <span>Cerrar Sesión</span>
        </a>
    </div>
</aside>

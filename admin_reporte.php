<?php
$page_title = "Reporte Operativo | Los Andes de América (Jefe)";
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<script>
const SESSION_USER_ID = <?php echo json_encode($session_id_user); ?>;
const SESSION_ROL     = <?php echo json_encode($session_rol); ?>;
</script>
<style>
    .status-dot { width:8px; height:8px; border-radius:50%; display:inline-block; }
</style>

<main class="flex-grow overflow-y-auto bg-background-light dark:bg-[#0c121a] transition-colors duration-300">
    <div class="max-w-6xl mx-auto px-6 py-8">

        <div class="flex flex-wrap gap-2 mb-5">
            <span class="text-[#111418] dark:text-white text-sm font-bold">Consola Administrador</span>
            <span class="text-[#617289] text-sm">/</span>
            <span class="text-[#617289] text-sm font-medium">Logística &amp; Reporte</span>
        </div>

        <header class="mb-8 flex justify-between items-start flex-wrap gap-4">
            <div>
                <h1 class="text-[#111418] dark:text-white text-3xl font-black uppercase tracking-tight">Reporte de Operaciones</h1>
                <p class="text-sm text-[#617289]">Monitoreo analítico e indicadores clave de rendimiento (KPI) en tiempo real.</p>
            </div>
            <button onclick="loadAll()" class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-gray-800 border border-[#dbe0e6] dark:border-gray-700 rounded-lg text-xs font-bold text-[#617289] hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[16px]">refresh</span>
                Actualizar
            </button>
        </header>

        <!-- KPI Cards -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-5 shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-primary/10 rounded-xl group-hover:bg-primary group-hover:text-white transition-colors text-primary">
                        <span class="material-symbols-outlined text-xl">inventory_2</span>
                    </div>
                </div>
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289] mb-1">TOTAL SKU (Celdas Activas)</p>
                <h3 class="text-2xl font-black text-[#111418] dark:text-white" id="kpi-sku">—</h3>
            </div>
            <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-5 shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-xl group-hover:bg-[#1162d4] group-hover:text-white transition-colors text-blue-600 dark:text-blue-400">
                        <span class="material-symbols-outlined text-xl">engineering</span>
                    </div>
                    <span class="flex items-center text-xs font-bold text-green-600 dark:text-green-400">
                        <span class="status-dot bg-green-500 animate-pulse mr-1.5"></span> EN LÍNEA
                    </span>
                </div>
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289] mb-1">OPERADORES CON TAREAS ACTIVAS</p>
                <h3 class="text-2xl font-black text-[#111418] dark:text-white" id="kpi-operadores">—</h3>
            </div>
            <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-5 shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-xl group-hover:bg-yellow-500 group-hover:text-white transition-colors text-yellow-600">
                        <span class="material-symbols-outlined text-xl">warehouse</span>
                    </div>
                    <span class="text-yellow-600 text-xs font-bold bg-yellow-50 dark:bg-yellow-950/20 px-2 py-0.5 rounded-full" id="kpi-ocupacion-badge">...</span>
                </div>
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289] mb-1">OCUPACIÓN ALMACÉN</p>
                <h3 class="text-2xl font-black text-[#111418] dark:text-white" id="kpi-ocupacion">—</h3>
                <div class="w-full bg-gray-100 dark:bg-gray-800 h-1.5 rounded-full mt-3 overflow-hidden">
                    <div class="bg-primary h-full transition-all duration-700" id="kpi-ocupacion-bar" style="width:0%"></div>
                </div>
            </div>
            <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-5 shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-gray-100 dark:bg-gray-800 rounded-xl text-gray-500">
                        <span class="material-symbols-outlined text-xl">assignment_turned_in</span>
                    </div>
                </div>
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289] mb-1">TAREAS PENDIENTES</p>
                <h3 class="text-2xl font-black text-[#111418] dark:text-white" id="kpi-pendientes">—</h3>
            </div>
        </section>

        <!-- History + Side Panel -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- History Table -->
            <section class="lg:col-span-2 bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 border-b border-[#dbe0e6] dark:border-gray-800 flex justify-between items-center bg-gray-50/50 dark:bg-gray-900/30">
                    <h2 class="text-[#111418] dark:text-white text-base font-bold">Historial de Actividad Reciente</h2>
                    <span class="text-[#617289] text-xs font-semibold" id="historial-count">Cargando...</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#f6f7f8] dark:bg-gray-900/40 text-[#617289] font-extrabold text-[10px] uppercase tracking-wider border-b border-[#dbe0e6] dark:border-gray-800">
                                <th class="px-6 py-3">Fecha / Hora</th>
                                <th class="px-6 py-3">Operador</th>
                                <th class="px-6 py-3">Acción</th>
                                <th class="px-6 py-3">Sección</th>
                                <th class="px-6 py-3 text-center">Estado</th>
                            </tr>
                        </thead>
                        <tbody id="historial-tbody" class="divide-y divide-[#f0f2f4] dark:divide-gray-800">
                            <tr><td colspan="5" class="p-6 text-center text-xs text-[#617289]">Cargando historial...</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 bg-gray-50 dark:bg-gray-900/30 border-t border-[#dbe0e6] dark:border-gray-800 text-center" id="historial-footer">
                    <p class="text-xs text-[#617289] italic">Cargando...</p>
                </div>
            </section>

            <!-- Side Panel -->
            <section class="flex flex-col gap-6">
                <!-- Warehouse Occupancy by Zone -->
                <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-5 shadow-sm">
                    <h2 class="text-[#111418] dark:text-white text-base font-bold mb-4">Ocupación por Almacén</h2>
                    <div class="space-y-3" id="ocupacion-zonas">
                        <p class="text-xs text-[#617289]">Cargando...</p>
                    </div>
                </div>
                <!-- Visual Card -->
                <div class="relative bg-[#f0f2f4] dark:bg-gray-800 rounded-xl h-52 overflow-hidden group border border-[#dbe0e6] dark:border-gray-700 shadow-sm">
                    <img alt="Terminal de Carga Visual" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                        src="assets/logistics_bg.png"
                        onerror="this.src='https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=400&q=80'">
                    <div class="absolute inset-0 bg-gradient-to-t from-primary/90 to-transparent flex flex-col justify-end p-4">
                        <p class="text-white font-black text-sm uppercase tracking-tighter">Terminal Norte - Sector A</p>
                        <p class="text-blue-200 text-[10px] font-bold uppercase tracking-wider mt-0.5">Vista aérea de operaciones activas · Sede Tacna</p>
                    </div>
                </div>
            </section>
        </div>

    </div>
</main>

<script>
// ── Cargar KPIs ────────────────────────────────────────
async function loadStats() {
    try {
        const res  = await fetch('api/stats.php');
        const data = await res.json();
        if (!data.success) return;
        const d = data.data;

        document.getElementById('kpi-sku').textContent        = Number(d.total_skus).toLocaleString('es-PE');
        document.getElementById('kpi-operadores').textContent = d.operadores_activos;
        document.getElementById('kpi-ocupacion').textContent  = d.ocupacion_pct + '%';
        document.getElementById('kpi-pendientes').textContent = d.tareas_pendientes;
        document.getElementById('kpi-ocupacion-bar').style.width = d.ocupacion_pct + '%';

        const badge = document.getElementById('kpi-ocupacion-badge');
        badge.textContent = d.ocupacion_pct > 80 ? 'ALTA CARGA' : d.ocupacion_pct > 50 ? 'CARGA MEDIA' : 'BAJA CARGA';

        // Ocupación por almacén
        const zonas = document.getElementById('ocupacion-zonas');
        if (d.distribucion && d.distribucion.length > 0) {
            zonas.innerHTML = d.distribucion.map(z => {
                const pct = z.total > 0 ? Math.round((z.ocupadas / z.total) * 100) : 0;
                const color = pct > 80 ? 'bg-yellow-500' : pct > 50 ? 'bg-primary' : 'bg-green-500';
                return `
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-[#111418] dark:text-white font-semibold">Almacén ${z.almacen_codigo}</span>
                            <span class="text-[#617289] font-bold">${z.ocupadas}/${z.total} · ${pct}%</span>
                        </div>
                        <div class="w-full bg-gray-100 dark:bg-gray-800 h-1.5 rounded-full overflow-hidden">
                            <div class="${color} h-full transition-all duration-700" style="width:${pct}%"></div>
                        </div>
                    </div>`;
            }).join('');
        } else {
            zonas.innerHTML = '<p class="text-xs text-[#617289]">Sin datos de almacenes.</p>';
        }
    } catch (e) { console.error('Error cargando stats:', e); }
}

// ── Cargar Historial ───────────────────────────────────
async function loadHistorial() {
    try {
        const res  = await fetch('api/historial.php?limit=10');
        const data = await res.json();
        if (!data.success) return;

        const tbody  = document.getElementById('historial-tbody');
        const footer = document.getElementById('historial-footer');
        const count  = document.getElementById('historial-count');

        if (!data.data.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="p-6 text-center text-xs text-[#617289]">Sin movimientos registrados.</td></tr>';
            return;
        }

        count.textContent = `Últimos ${data.data.length} movimientos`;

        const tipoConfig = {
            ingreso:     { label: 'Ingreso de Producto', color: 'text-primary bg-blue-50 dark:bg-blue-900/30' },
            salida:      { label: 'Salida / Despacho',   color: 'text-red-600 bg-red-50 dark:bg-red-950/20' },
            reubicacion: { label: 'Reubicación',         color: 'text-yellow-600 bg-yellow-50 dark:bg-yellow-950/20' },
            auditoria:   { label: 'Auditoría',           color: 'text-purple-600 bg-purple-50 dark:bg-purple-950/20' },
            stock:       { label: 'Stock / Inventario',  color: 'text-primary bg-primary/10' },
        };

        tbody.innerHTML = data.data.map(h => {
            const tc   = tipoConfig[h.tipo] || tipoConfig['stock'];
            const fecha = new Date(h.fecha_hora);
            const diff  = Math.round((Date.now() - fecha.getTime()) / 60000);
            const diffLabel = diff < 1 ? 'Ahora mismo' : diff < 60 ? `Hace ${diff} min` : `Hace ${Math.round(diff/60)}h`;
            const avatarStyle = h.operador_avatar
                ? `background-image:url('${h.operador_avatar}')`
                : 'background-color:#1162d4';

            return `
                <tr class="hover:bg-[#f6f7f8] dark:hover:bg-gray-800/40 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="font-bold text-[#111418] dark:text-white text-xs">${fecha.toLocaleString('es-PE', {hour:'2-digit', minute:'2-digit'})}</span>
                            <span class="text-[10px] text-[#617289]">${diffLabel}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="size-6 bg-cover bg-center rounded-full" style="${avatarStyle}"></div>
                            <span class="text-[#111418] dark:text-white text-xs font-semibold">${h.operador || '—'}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="${tc.color} text-[9px] font-black rounded px-2 py-0.5 uppercase tracking-wide">${tc.label}</span>
                    </td>
                    <td class="px-6 py-4 font-mono text-[11px] text-[#617289] font-bold">${h.seccion}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="text-green-600 dark:text-green-400 flex items-center justify-center font-bold text-xs uppercase">
                            <span class="material-symbols-outlined text-sm mr-1">check_circle</span> Completado
                        </span>
                    </td>
                </tr>`;
        }).join('');

        if (footer) footer.innerHTML = `<p class="text-xs text-[#617289] italic">Mostrando los últimos ${data.data.length} movimientos registrados en Zofratacna.</p>`;
    } catch (e) { console.error('Error cargando historial:', e); }
}

async function loadAll() {
    await Promise.all([loadStats(), loadHistorial()]);
}

document.addEventListener('DOMContentLoaded', loadAll);
</script>

<?php include 'includes/footer.php'; ?>

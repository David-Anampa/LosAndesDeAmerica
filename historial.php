<?php
require_once __DIR__ . '/session_check.php';
$page_title = "Historial | Los Andes de América";
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<!-- Main Content -->
<main class="flex-1 overflow-y-auto bg-background-light dark:bg-[#0c121a] transition-colors duration-300">
    <div class="max-w-6xl mx-auto px-6 py-8">

        <!-- Breadcrumb -->
        <div class="flex flex-wrap gap-2 mb-5">
            <a class="text-[#617289] text-sm font-medium hover:text-primary transition-colors" href="dashboard.php">Inicio</a>
            <span class="text-[#617289] text-sm">/</span>
            <span class="text-[#111418] dark:text-white text-sm font-bold">Historial de Movimientos</span>
        </div>

        <!-- Page Heading -->
        <div class="flex flex-wrap justify-between items-start gap-4 mb-8">
            <div class="flex flex-col gap-1">
                <h1 class="text-[#111418] dark:text-white text-3xl font-black leading-tight tracking-tight">Historial de Movimientos</h1>
                <p class="text-[#617289] text-sm font-normal">Registro completo de actividades del almacén · Zofratacna</p>
            </div>
            <button onclick="exportHistory()" class="flex items-center gap-2 rounded-lg h-10 px-4 bg-white dark:bg-gray-800 border border-[#dbe0e6] dark:border-gray-700 text-[#111418] dark:text-gray-300 text-sm font-bold hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[18px]">download</span>
                <span>Exportar Historial</span>
            </button>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-4 mb-6 shadow-sm">
            <div class="flex flex-wrap gap-3 items-end">
                <!-- Type Filter -->
                <div class="flex flex-col gap-1">
                    <label class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289]">Tipo de Movimiento</label>
                    <select id="filter-tipo" class="bg-[#f0f2f4] dark:bg-gray-800 border-none rounded-lg text-sm h-9 px-3 text-[#111418] dark:text-white outline-none focus:ring-2 focus:ring-primary/30">
                        <option value="">Todos</option>
                        <option value="ingreso">Ingreso</option>
                        <option value="salida">Salida</option>
                        <option value="reubicacion">Reubicación</option>
                        <option value="auditoria">Auditoría / Conteo</option>
                        <option value="stock">Modificación Stock</option>
                    </select>
                </div>
                <!-- Search Filter -->
                <div class="flex flex-col gap-1 flex-grow min-w-[200px]">
                    <label class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289]">Buscar</label>
                    <input type="text" id="search-input" placeholder="Buscar por sección, descripción u operador..." class="bg-[#f0f2f4] dark:bg-gray-800 border-none rounded-lg text-sm h-9 px-3 text-[#111418] dark:text-white placeholder-[#617289] outline-none focus:ring-2 focus:ring-primary/30">
                </div>
                <button onclick="applyFilters()" class="h-9 px-5 bg-primary text-white text-sm font-bold rounded-lg hover:bg-[#0f55b8] transition-colors shadow-sm">
                    Filtrar
                </button>
                <button onclick="clearFilters()" class="h-9 px-4 bg-[#f0f2f4] dark:bg-gray-800 text-[#617289] text-sm font-bold rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                    Limpiar
                </button>
            </div>
        </div>

        <!-- Summary Counters -->
        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-4 shadow-sm flex items-center gap-4">
                <div class="w-10 h-10 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center text-green-600 dark:text-green-400 flex-shrink-0">
                    <span class="material-symbols-outlined text-xl">login</span>
                </div>
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289]">Ingresos</p>
                    <p id="counter-ingresos" class="text-2xl font-black text-[#111418] dark:text-white">0</p>
                </div>
            </div>
            <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-4 shadow-sm flex items-center gap-4">
                <div class="w-10 h-10 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center text-red-600 dark:text-red-400 flex-shrink-0">
                    <span class="material-symbols-outlined text-xl">logout</span>
                </div>
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289]">Salidas</p>
                    <p id="counter-salidas" class="text-2xl font-black text-[#111418] dark:text-white">0</p>
                </div>
            </div>
            <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-4 shadow-sm flex items-center gap-4">
                <div class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-primary dark:text-blue-400 flex-shrink-0">
                    <span class="material-symbols-outlined text-xl">sync_alt</span>
                </div>
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289]">Reubicaciones / Otros</p>
                    <p id="counter-reubicaciones" class="text-2xl font-black text-[#111418] dark:text-white">0</p>
                </div>
            </div>
        </div>

        <!-- Movement Timeline -->
        <div class="bg-white dark:bg-[#101822] rounded-xl border border-[#dbe0e6] dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-[#dbe0e6] dark:border-gray-800">
                <h3 class="text-[#111418] dark:text-white text-lg font-bold">Bitácora de Operaciones Recientes</h3>
            </div>

            <div id="history-timeline" class="flex flex-col divide-y divide-[#f0f2f4] dark:divide-gray-800">
                <!-- Filled via JS -->
            </div>

            <!-- Empty State -->
            <div id="history-empty-state" class="hidden flex-col items-center justify-center p-12 text-center text-gray-500">
                <span class="material-symbols-outlined text-4xl text-[#617289] mb-3">history</span>
                <h4 class="text-base font-bold text-[#111418] dark:text-white">Sin movimientos registrados</h4>
                <p class="text-xs text-[#617289] mt-1">No se encontraron operaciones en el historial para los filtros seleccionados.</p>
            </div>

            <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/30 border-t border-[#dbe0e6] dark:border-gray-800 flex flex-wrap justify-between items-center gap-3">
                <p id="table-pagination-label" class="text-xs text-[#617289] font-semibold">Cargando movimientos...</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-8 flex flex-wrap justify-between items-center text-[#617289] text-[10px] uppercase font-bold tracking-wider gap-2">
            <p>Operador: <?php echo htmlspecialchars($session_nombre); ?> · Sede Tacna</p>
            <p id="sync-time-label">Última sincronización: Hoy</p>
            <p>Consola de Almacén · Zofratacna</p>
        </div>

    </div>
</main>

<script>
let historyData = [];

async function loadHistory() {
    try {
        const res = await fetch('api/historial.php?limit=200');
        const json = await res.json();
        if (!json.success) throw new Error(json.error);
        historyData = json.data;
        renderHistory();
        updateCounters();
        
        const now = new Date();
        document.getElementById('sync-time-label').textContent = `Última sincronización: Hoy, ${now.toLocaleTimeString('es-PE')}`;
    } catch (e) {
        console.error(e);
        document.getElementById('history-timeline').innerHTML = 
            `<div class="p-8 text-center text-red-500 font-bold text-xs">Error al conectar con la base de datos: ${e.message}</div>`;
    }
}

function renderHistory() {
    const container = document.getElementById('history-timeline');
    container.innerHTML = '';

    const filterTipo = document.getElementById('filter-tipo').value;
    const searchVal = document.getElementById('search-input').value.toLowerCase().trim();

    const filtered = historyData.filter(h => {
        const matchesTipo = !filterTipo || h.tipo === filterTipo;
        const matchesSearch = !searchVal || 
                              (h.seccion || '').toLowerCase().includes(searchVal) ||
                              (h.descripcion || '').toLowerCase().includes(searchVal) ||
                              (h.operador || '').toLowerCase().includes(searchVal);
        return matchesTipo && matchesSearch;
    });

    const emptyState = document.getElementById('history-empty-state');
    if (filtered.length === 0) {
        emptyState.classList.remove('hidden');
        emptyState.classList.add('flex');
    } else {
        emptyState.classList.add('hidden');
        emptyState.classList.remove('flex');
    }

    document.getElementById('table-pagination-label').textContent = `Mostrando ${filtered.length} de ${historyData.length} registros`;

    filtered.forEach(h => {
        let bgClass = 'bg-gray-100 dark:bg-gray-800 text-gray-500';
        let textClass = 'text-gray-500';
        let labelClass = 'text-gray-500';
        let icon = 'history';

        if (h.tipo === 'ingreso') {
            bgClass = 'bg-green-100 dark:bg-green-950/40 text-green-600 dark:text-green-400';
            textClass = 'text-green-600 dark:text-green-400';
            labelClass = 'text-green-600 dark:text-green-450';
            icon = 'login';
        } else if (h.tipo === 'salida') {
            bgClass = 'bg-red-100 dark:bg-red-950/40 text-red-600 dark:text-red-400';
            textClass = 'text-red-600 dark:text-red-400';
            labelClass = 'text-red-600 dark:text-red-450';
            icon = 'logout';
        } else if (h.tipo === 'reubicacion') {
            bgClass = 'bg-blue-100 dark:bg-blue-950/40 text-primary dark:text-blue-400';
            textClass = 'text-primary dark:text-blue-400';
            labelClass = 'text-primary dark:text-blue-450';
            icon = 'sync_alt';
        } else if (h.tipo === 'auditoria') {
            bgClass = 'bg-purple-100 dark:bg-purple-950/40 text-purple-600 dark:text-purple-400';
            textClass = 'text-purple-600 dark:text-purple-400';
            labelClass = 'text-purple-600 dark:text-purple-450';
            icon = 'assignment_turned_in';
        } else if (h.tipo === 'stock') {
            bgClass = 'bg-yellow-100 dark:bg-yellow-950/40 text-yellow-600 dark:text-yellow-450';
            textClass = 'text-yellow-600 dark:text-yellow-450';
            labelClass = 'text-yellow-600 dark:text-yellow-500';
            icon = 'edit_note';
        }

        // Format Date/Time
        const dt = new Date(h.fecha_hora);
        const timeStr = dt.toLocaleTimeString('es-PE', { hour: '2-digit', minute: '2-digit' });
        const dateStr = dt.toLocaleDateString('es-PE', { day: 'numeric', month: 'short' });

        const row = document.createElement('div');
        row.className = "p-5 hover:bg-[#f6f7f8] dark:hover:bg-gray-800/40 transition-colors flex items-start gap-5";
        row.innerHTML = `
            <div class="size-11 rounded-full ${bgClass} flex items-center justify-center flex-shrink-0 mt-0.5 animate-fade-in">
                <span class="material-symbols-outlined text-xl">${icon}</span>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap justify-between items-start mb-1 gap-2">
                    <h4 class="text-sm font-bold text-[#111418] dark:text-white uppercase">${h.seccion || 'Sistema'}</h4>
                    <span class="text-xs text-[#617289] bg-[#f0f2f4] dark:bg-gray-800 px-2 py-1 rounded font-bold flex-shrink-0 font-mono">${dateStr} · ${timeStr}</span>
                </div>
                <p class="text-sm text-[#617289] dark:text-gray-400 mb-2">${h.descripcion}</p>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                    <span class="text-[10px] font-extrabold ${labelClass} uppercase tracking-wide">Tipo: ${h.tipo}</span>
                    <span class="text-[10px] text-[#617289] font-bold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[13px]">person</span>${h.operador || 'Sistema'}
                    </span>
                </div>
            </div>
        `;
        container.appendChild(row);
    });
}

function updateCounters() {
    let ingresos = 0;
    let salidas = 0;
    let reubicaciones = 0;

    historyData.forEach(h => {
        if (h.tipo === 'ingreso') ingresos++;
        else if (h.tipo === 'salida') salidas++;
        else reubicaciones++;
    });

    document.getElementById('counter-ingresos').textContent = ingresos;
    document.getElementById('counter-salidas').textContent = salidas;
    document.getElementById('counter-reubicaciones').textContent = reubicaciones;
}

function applyFilters() {
    renderHistory();
}

function clearFilters() {
    document.getElementById('filter-tipo').value = '';
    document.getElementById('search-input').value = '';
    renderHistory();
}

function exportHistory() {
    // Generate CSV for download
    let csv = 'ID,Fecha/Hora,Tipo,Seccion,Descripcion,Operador\n';
    historyData.forEach(h => {
        csv += `"${h.id}","${h.fecha_hora}","${h.tipo}","${(h.seccion||'').replace(/"/g, '""')}","${(h.descripcion||'').replace(/"/g, '""')}","${(h.operador||'').replace(/"/g, '""')}"\n`;
    });
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.setAttribute('download', `WMS_Historial_LosAndes_${new Date().toISOString().split('T')[0]}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

document.addEventListener('DOMContentLoaded', loadHistory);
</script>

<?php include 'includes/footer.php'; ?>

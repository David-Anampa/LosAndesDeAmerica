<?php
require_once __DIR__ . '/session_check.php';
$page_title = "Inventario | Los Andes de América";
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
            <span class="text-[#111418] dark:text-white text-sm font-bold">Inventario</span>
        </div>

        <!-- Page Heading -->
        <div class="flex flex-wrap justify-between items-start gap-4 mb-8">
            <div class="flex flex-col gap-2">
                <h1 class="text-[#111418] dark:text-white text-3xl font-black leading-tight tracking-tight">Inventario del Almacén</h1>
                <p class="text-[#617289] text-sm font-normal">Lista de mercaderías almacenadas en Zofratacna · Actualizado en tiempo real</p>
            </div>
            <div class="flex gap-3">
                <button onclick="initInventory()" class="flex items-center gap-2 rounded-lg h-10 px-4 bg-white dark:bg-gray-800 border border-[#dbe0e6] dark:border-gray-700 text-[#111418] dark:text-gray-300 text-sm font-bold hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">sync</span>
                    <span>Sincronizar</span>
                </button>
            </div>
        </div>

        <!-- Summary Stats -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
            <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-4 shadow-sm text-center">
                <p class="text-[#617289] text-xs font-bold uppercase tracking-wider mb-1">Total Items</p>
                <p id="stat-total" class="text-[#111418] dark:text-white text-2xl font-black">0</p>
            </div>
            <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-4 shadow-sm text-center">
                <p class="text-[#617289] text-xs font-bold uppercase tracking-wider mb-1">Verificados</p>
                <p id="stat-verificados" class="text-green-600 dark:text-green-400 text-2xl font-black">0</p>
            </div>
            <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-4 shadow-sm text-center">
                <p class="text-[#617289] text-xs font-bold uppercase tracking-wider mb-1">Parciales / Pend.</p>
                <p id="stat-pendientes" class="text-yellow-500 text-2xl font-black">0</p>
            </div>
            <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-4 shadow-sm text-center">
                <p class="text-[#617289] text-xs font-bold uppercase tracking-wider mb-1">Observados (Vencidos)</p>
                <p id="stat-observados" class="text-red-500 text-2xl font-black">0</p>
            </div>
        </div>

        <!-- Inventory Table -->
        <div class="bg-white dark:bg-[#101822] rounded-xl border border-[#dbe0e6] dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-[#dbe0e6] dark:border-gray-800 flex flex-wrap justify-between items-center gap-3">
                <h3 class="text-[#111418] dark:text-white text-lg font-bold">Lista de Mercadería</h3>
                <!-- Search Bar -->
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#617289] text-[18px]">search</span>
                    <input type="text" id="search-input" oninput="renderInventory()" placeholder="Buscar mercadería..." class="bg-[#f0f2f4] dark:bg-gray-800 border-none rounded-lg pl-9 pr-4 py-2 text-sm text-[#111418] dark:text-white placeholder-[#617289] outline-none focus:ring-2 focus:ring-primary/30 w-56 transition-all">
                </div>
            </div>

            <!-- Table Header -->
            <div class="hidden sm:grid grid-cols-12 gap-4 px-6 py-3 bg-[#f6f7f8] dark:bg-gray-900/40 border-b border-[#dbe0e6] dark:border-gray-800 text-[10px] font-extrabold uppercase tracking-wider text-[#617289]">
                <div class="col-span-3">Producto (SKU) / Cliente</div>
                <div class="col-span-2">Ubicación</div>
                <div class="col-span-2">Cantidad</div>
                <div class="col-span-2">Supervisor Cargo</div>
                <div class="col-span-2">Estado Depósito</div>
                <div class="col-span-1"></div>
            </div>

            <!-- Inventory Rows -->
            <div id="inventory-container" class="flex flex-col divide-y divide-[#f0f2f4] dark:divide-gray-800">
                <!-- Filled via JS -->
            </div>

            <!-- Empty State -->
            <div id="inventory-empty-state" class="hidden flex-col items-center justify-center p-12 text-center text-gray-500">
                <span class="material-symbols-outlined text-4xl text-[#617289] mb-3">inventory_2</span>
                <h4 class="text-base font-bold text-[#111418] dark:text-white">No se encontraron registros</h4>
                <p class="text-xs text-[#617289] mt-1">Pruebe a cambiar el criterio de búsqueda o sincronizar.</p>
            </div>

            <!-- Footer Pagination -->
            <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/30 border-t border-[#dbe0e6] dark:border-gray-800 flex flex-wrap justify-between items-center gap-3">
                <p id="table-footer-label" class="text-xs text-[#617289] font-semibold">Mostrando 0 registros</p>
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
let inventory = [];

async function initInventory() {
    try {
        const res = await fetch('api/inventario.php');
        const data = await res.json();
        if (!data.success) throw new Error(data.error);
        inventory = data.data;
        renderInventory();
        updateStats();
        
        // Update sync label
        const now = new Date();
        document.getElementById('sync-time-label').textContent = `Última sincronización: Hoy, ${now.toLocaleTimeString('es-PE', { hour: '2-digit', minute: '2-digit', second: '2-digit' })}`;
    } catch (e) {
        console.error('Error cargando inventario:', e);
        document.getElementById('inventory-container').innerHTML = 
            `<div class="p-8 text-center text-red-500 font-bold text-xs">Error al conectar con el servidor: ${e.message}</div>`;
    }
}

function renderInventory() {
    const container = document.getElementById('inventory-container');
    container.innerHTML = '';

    const query = document.getElementById('search-input').value.toLowerCase().trim();

    const filtered = inventory.filter(item => {
        return (item.sku || '').toLowerCase().includes(query) || 
               (item.cliente || '').toLowerCase().includes(query) || 
               (item.cliente_ruc || '').toLowerCase().includes(query) ||
               (item.ubicacion || '').toLowerCase().includes(query) ||
               (item.almacen_codigo || '').toLowerCase().includes(query);
    });

    const emptyState = document.getElementById('inventory-empty-state');
    if (filtered.length === 0) {
        emptyState.classList.remove('hidden');
        emptyState.classList.add('flex');
    } else {
        emptyState.classList.add('hidden');
        emptyState.classList.remove('flex');
    }

    document.getElementById('table-footer-label').textContent = `Mostrando ${filtered.length} de ${inventory.length} registros`;

    filtered.forEach(item => {
        const row = document.createElement('div');
        row.className = "grid grid-cols-12 gap-4 items-center px-6 py-4 hover:bg-[#f6f7f8] dark:hover:bg-gray-800/40 transition-colors";
        
        // Determine arriendo vencimiento
        let isExpired = false;
        if (item.vencimiento_arriendo) {
            isExpired = (new Date(item.vencimiento_arriendo) < new Date());
        }

        let statusClass = 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400';
        let statusText = 'Verificado';
        
        if (isExpired) {
            statusClass = 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400';
            statusText = 'Observado';
        } else if (item.status === 'parcial') {
            statusClass = 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400';
            statusText = 'Parcial';
        }

        // Supervisor name mapped based on zone
        const supervisor = (item.almacen_codigo === 'A' || item.almacen_codigo === 'B') ? 'Ahmed Akhtar' : 'Carlos Ruiz';

        // Ubicacion text clean up: e.g. A-Fila A0 Col 1 => A-A0-01
        const cleanUbicacion = `${item.almacen_codigo}-${item.fila}${item.sub_fila}-${String(item.columna).padStart(2, '0')}`;

        row.innerHTML = `
            <div class="col-span-12 sm:col-span-3">
                <p class="text-sm font-bold text-[#111418] dark:text-white uppercase">${item.sku || 'SIN SKU'}</p>
                <p class="text-[11px] text-[#617289] font-semibold mt-0.5 uppercase">${item.cliente || 'Sin Cliente'}</p>
            </div>
            <div class="col-span-6 sm:col-span-2">
                <span class="inline-block px-2 py-1 bg-primary/10 text-primary text-[11px] font-bold rounded-md font-mono">${cleanUbicacion}</span>
            </div>
            <div class="col-span-6 sm:col-span-2">
                <p class="text-sm font-bold text-[#111418] dark:text-white">${item.cantidad} <span class="text-[11px] font-normal text-[#617289]">${item.tipo_carga || 'Pallet'}</span></p>
            </div>
            <div class="col-span-6 sm:col-span-2">
                <p class="text-xs text-[#617289] font-semibold">${supervisor}</p>
            </div>
            <div class="col-span-6 sm:col-span-2">
                <span class="px-2 py-1 ${statusClass} text-[10px] font-extrabold rounded-full uppercase">${statusText}</span>
            </div>
            <div class="col-span-12 sm:col-span-1 flex justify-end">
                <a href="inventario_detalle.php?id=${item.id}" class="p-1.5 text-[#617289] hover:text-primary transition-colors rounded-lg hover:bg-primary/10">
                    <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                </a>
            </div>
        `;
        container.appendChild(row);
    });
}

function updateStats() {
    const now = new Date();
    const total = inventory.length;
    
    let verificados = 0;
    let pendientes = 0;
    let observados = 0;

    inventory.forEach(item => {
        let isExpired = false;
        if (item.vencimiento_arriendo) {
            isExpired = (new Date(item.vencimiento_arriendo) < now);
        }

        if (isExpired) {
            observados++;
        } else if (item.status === 'parcial') {
            pendientes++;
        } else {
            verificados++;
        }
    });

    document.getElementById('stat-total').textContent = total;
    document.getElementById('stat-verificados').textContent = verificados;
    document.getElementById('stat-pendientes').textContent = pendientes;
    document.getElementById('stat-observados').textContent = observados;
}

document.addEventListener('DOMContentLoaded', () => {
    initInventory();
});
</script>

<?php include 'includes/footer.php'; ?>

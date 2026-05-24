<?php
$page_title = "Encargos y Tareas | Los Andes de América";
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<script>
const SESSION_USER_ID = <?php echo json_encode($session_id_user); ?>;
const SESSION_ROL     = <?php echo json_encode($session_rol); ?>;
const SESSION_NOMBRE  = <?php echo json_encode($session_nombre); ?>;
</script>

<style>
    /* Premium visual effects */
    .task-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .task-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.06);
    }
    .dark .task-card:hover {
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
    }
    .task-card.selected {
        border-color: #1162d4 !important;
        outline: 2px solid rgba(17, 98, 212, 0.15);
    }
    /* Side panel sliding transition */
    #task-detail-panel {
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
    }
</style>

<!-- Main Content -->
<main class="flex-1 overflow-y-auto bg-background-light dark:bg-[#0c121a] transition-colors duration-300">
    <div class="flex h-full min-h-[calc(100vh-65px)]">

        <!-- ════════════ TASK LIST AREA ════════════ -->
        <div class="flex-1 p-6 md:p-8 min-w-0 overflow-y-auto">
            
            <!-- Breadcrumb -->
            <div class="flex flex-wrap gap-2 mb-5">
                <a class="text-[#617289] text-sm font-medium hover:text-primary transition-colors" href="dashboard.php">Inicio</a>
                <span class="text-[#617289] text-sm">/</span>
                <span class="text-[#111418] dark:text-white text-sm font-bold">Encargos y Tareas</span>
            </div>

            <!-- Page Heading -->
            <div class="flex flex-wrap justify-between items-start gap-4 mb-8">
                <div class="flex flex-col gap-1">
                    <h1 class="text-[#111418] dark:text-white text-3xl font-black leading-tight tracking-tight">Tareas Asignadas</h1>
                    <p class="text-[#617289] text-sm font-normal">Planificación y control de actividades del operario para hoy · Sede Zofratacna</p>
                </div>
                <div class="flex items-center gap-3">
                    <button onclick="resetAllTasks()" class="flex items-center gap-2 rounded-lg h-10 px-4 bg-white dark:bg-gray-800 border border-[#dbe0e6] dark:border-gray-700 text-[#617289] dark:text-gray-300 text-sm font-bold hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">restore</span>
                        <span>Reiniciar Demo</span>
                    </button>
                </div>
            </div>

            <!-- Summary Stats (Updated in real-time) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <!-- Stat: Total -->
                <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-4 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
                        <span class="material-symbols-outlined text-xl">assignment</span>
                    </div>
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289]">Total Tareas</p>
                        <p class="text-2xl font-black text-[#111418] dark:text-white" id="stat-total">5</p>
                    </div>
                </div>
                
                <!-- Stat: Pendiente -->
                <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-4 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 rounded-xl bg-red-100 dark:bg-red-900/20 flex items-center justify-center text-red-600 dark:text-red-400 flex-shrink-0">
                        <span class="material-symbols-outlined text-xl">pending_actions</span>
                    </div>
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289]">Por Hacer</p>
                        <p class="text-2xl font-black text-[#111418] dark:text-white" id="stat-pendiente">2</p>
                    </div>
                </div>

                <!-- Stat: En Proceso -->
                <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-4 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 rounded-xl bg-yellow-100 dark:bg-yellow-900/20 flex items-center justify-center text-yellow-600 dark:text-yellow-400 flex-shrink-0">
                        <span class="material-symbols-outlined text-xl">progress_activity</span>
                    </div>
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289]">En Proceso</p>
                        <p class="text-2xl font-black text-[#111418] dark:text-white" id="stat-proceso">1</p>
                    </div>
                </div>

                <!-- Stat: Completado -->
                <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-4 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 rounded-xl bg-green-100 dark:bg-green-900/20 flex items-center justify-center text-green-600 dark:text-green-400 flex-shrink-0">
                        <span class="material-symbols-outlined text-xl">task_alt</span>
                    </div>
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289]">Completadas</p>
                        <p class="text-2xl font-black text-[#111418] dark:text-white" id="stat-completado">2</p>
                    </div>
                </div>
            </div>

            <!-- Filter Controls -->
            <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-4 mb-6 shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 items-end">
                    
                    <!-- Search Input -->
                    <div class="flex flex-col gap-1 md:col-span-2">
                        <label class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289]">Buscar por Producto / SKU</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#617289] text-[16px]">search</span>
                            <input type="text" id="search-input" oninput="applyFilters()" placeholder="Ej: Televisores, Cables..." class="w-full bg-[#f0f2f4] dark:bg-gray-800 border-none rounded-lg text-xs h-9 pl-9 pr-3 text-[#111418] dark:text-white outline-none focus:ring-2 focus:ring-primary/30">
                        </div>
                    </div>

                    <!-- Priority Selector -->
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289]">Prioridad</label>
                        <select id="filter-prioridad" onchange="applyFilters()" class="w-full bg-[#f0f2f4] dark:bg-gray-800 border-none rounded-lg text-xs h-9 px-3 text-[#111418] dark:text-white outline-none focus:ring-2 focus:ring-primary/30">
                            <option value="">Todas</option>
                            <option value="alta">Alta</option>
                            <option value="media">Media</option>
                            <option value="baja">Baja</option>
                        </select>
                    </div>

                    <!-- Task Type Selector -->
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289]">Tipo de Tarea</label>
                        <select id="filter-tipo" onchange="applyFilters()" class="w-full bg-[#f0f2f4] dark:bg-gray-800 border-none rounded-lg text-xs h-9 px-3 text-[#111418] dark:text-white outline-none focus:ring-2 focus:ring-primary/30">
                            <option value="">Todos</option>
                            <option value="recepcion">Recepción</option>
                            <option value="despacho">Despacho</option>
                            <option value="reubicacion">Reubicación</option>
                            <option value="auditoria">Auditoría</option>
                        </select>
                    </div>

                    <!-- Task Status Selector -->
                    <div class="flex flex-col gap-1">
                        <label class="text-[10px] font-extrabold uppercase tracking-wider text-[#617289]">Estado</label>
                        <select id="filter-estado" onchange="applyFilters()" class="w-full bg-[#f0f2f4] dark:bg-gray-800 border-none rounded-lg text-xs h-9 px-3 text-[#111418] dark:text-white outline-none focus:ring-2 focus:ring-primary/30">
                            <option value="">Todos</option>
                            <option value="pendiente">Por Hacer</option>
                            <option value="proceso">En Proceso</option>
                            <option value="completado">Completado</option>
                        </select>
                    </div>

                </div>
            </div>

            <!-- Task Cards Grid/List -->
            <div class="flex flex-col gap-4" id="tasks-container">
                <!-- Dynamically populated by JS -->
            </div>

            <!-- Empty search state -->
            <div id="tasks-empty-state" class="hidden flex-col items-center justify-center p-12 bg-white dark:bg-[#101822] rounded-xl border border-[#dbe0e6] dark:border-gray-800 text-center">
                <span class="material-symbols-outlined text-4xl text-[#617289] mb-3">search_off</span>
                <h4 class="text-base font-bold text-[#111418] dark:text-white">Sin resultados</h4>
                <p class="text-[#617289] text-xs mt-1">No hay tareas que coincidan con los filtros seleccionados.</p>
            </div>

            <!-- Footer Sign -->
            <div class="mt-8 flex flex-wrap justify-between items-center text-[#617289] text-[10px] uppercase font-bold tracking-wider gap-2">
                <p>Operador: Juan Pérez · Sede Tacna</p>
                <p>Sincronización de tareas: En tiempo real</p>
                <p>Consola de Almacén · Zofratacna</p>
            </div>

        </div><!-- /task list area -->


        <!-- ════════════ TASK DETAIL SIDE PANEL ════════════ -->
        <div id="task-detail-panel" class="w-80 bg-white dark:bg-[#101822] border-l border-[#dbe0e6] dark:border-gray-800 flex flex-col flex-shrink-0 relative overflow-hidden transition-all duration-300">
            
            <!-- Empty State -->
            <div id="panel-empty" class="flex-1 flex flex-col items-center justify-center p-6 text-center">
                <div class="w-14 h-14 rounded-full bg-[#f0f2f4] dark:bg-gray-800 flex items-center justify-center text-[#617289] mb-3">
                    <span class="material-symbols-outlined text-3xl">touch_app</span>
                </div>
                <p class="text-[#617289] text-sm font-bold">Selecciona una tarea</p>
                <p class="text-[#617289] text-xs mt-1">Haz clic en cualquier tarjeta de la lista para ver sus detalles e instrucciones.</p>
            </div>

            <!-- Detailed Content (Hidden by default) -->
            <div id="panel-detail" class="hidden flex-col h-full overflow-y-auto">
                
                <!-- Panel Header -->
                <div class="p-5 border-b border-[#dbe0e6] dark:border-gray-800">
                    <div class="flex items-center justify-between mb-2">
                        <span id="panel-badge" class="px-2 py-0.5 bg-primary/10 text-primary text-[10px] font-black rounded uppercase">Tarea Detalle</span>
                        <button onclick="clearSelection()" class="text-[#617289] hover:text-[#111418] dark:hover:text-white transition-colors">
                            <span class="material-symbols-outlined text-xl">close</span>
                        </button>
                    </div>
                    <h3 id="panel-title" class="text-lg font-black text-[#111418] dark:text-white leading-snug">–</h3>
                    <div class="flex items-center gap-2 mt-2">
                        <span id="panel-priority-badge" class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wide">–</span>
                        <span id="panel-type-badge" class="px-2 py-0.5 rounded bg-gray-150 dark:bg-gray-800 text-[10px] text-[#617289] dark:text-gray-400 font-bold uppercase tracking-wide">–</span>
                    </div>
                </div>

                <!-- Panel Body -->
                <div class="p-5 flex flex-col gap-5">
                    
                    <!-- Info Blocks -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <span class="text-[9px] font-black text-[#617289] uppercase tracking-wider block">Código / SKU</span>
                            <p id="panel-sku" class="text-xs font-bold text-[#111418] dark:text-white font-mono bg-gray-50 dark:bg-gray-900/60 p-2 rounded border border-transparent dark:border-gray-800">–</p>
                        </div>
                        <div class="space-y-1">
                            <span class="text-[9px] font-black text-[#617289] uppercase tracking-wider block">Cantidad</span>
                            <p id="panel-qty" class="text-xs font-bold text-[#111418] dark:text-white bg-gray-50 dark:bg-gray-900/60 p-2 rounded border border-transparent dark:border-gray-800">–</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <span class="text-[9px] font-black text-[#617289] uppercase tracking-wider block">Origen</span>
                            <div class="flex items-center gap-1.5 text-xs text-[#111418] dark:text-white font-bold bg-[#f0f2f4] dark:bg-gray-800/40 p-2 rounded">
                                <span class="material-symbols-outlined text-[15px] text-[#617289]">location_on</span>
                                <span id="panel-origin">–</span>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <span class="text-[9px] font-black text-[#617289] uppercase tracking-wider block">Destino</span>
                            <div class="flex items-center gap-1.5 text-xs text-[#111418] dark:text-white font-bold bg-[#f0f2f4] dark:bg-gray-800/40 p-2 rounded">
                                <span class="material-symbols-outlined text-[15px] text-[#617289]">location_on</span>
                                <span id="panel-dest">–</span>
                            </div>
                        </div>
                    </div>

                    <!-- Task Description -->
                    <div class="space-y-2">
                        <span class="text-[9px] font-black text-[#617289] uppercase tracking-wider block">Instrucciones del Supervisor</span>
                        <div class="p-3 bg-blue-50/50 dark:bg-blue-900/10 border border-blue-100 dark:border-blue-900/30 rounded-lg">
                            <p id="panel-desc" class="text-xs text-[#111418] dark:text-gray-300 leading-relaxed font-medium">–</p>
                        </div>
                        <div class="flex items-center justify-between text-[10px] text-[#617289] font-bold">
                            <span id="panel-supervisor">Supervisor: –</span>
                            <span id="panel-time">Asignado: –</span>
                        </div>
                    </div>

                    <hr class="border-[#f0f2f4] dark:border-gray-800 my-1">

                    <!-- Update Action Form -->
                    <div class="space-y-4">
                        <span class="text-[10px] font-black text-[#617289] uppercase tracking-wider block">Actualizar Estado de la Tarea</span>
                        
                        <!-- State Selection Buttons -->
                        <div class="flex flex-col gap-2">
                            <!-- Pendiente Option -->
                            <button onclick="setTaskState('pendiente')" id="btn-state-pendiente" class="flex items-center justify-between p-2.5 rounded-lg border text-xs font-bold transition-all w-full">
                                <div class="flex items-center gap-2 text-red-700 dark:text-red-400">
                                    <span class="material-symbols-outlined text-[18px]">pending_actions</span>
                                    <span>Por Hacer</span>
                                </div>
                                <span class="material-symbols-outlined text-sm hidden" id="check-pendiente">check</span>
                            </button>

                            <!-- Proceso Option -->
                            <button onclick="setTaskState('proceso')" id="btn-state-proceso" class="flex items-center justify-between p-2.5 rounded-lg border text-xs font-bold transition-all w-full">
                                <div class="flex items-center gap-2 text-yellow-700 dark:text-yellow-400">
                                    <span class="material-symbols-outlined text-[18px]">progress_activity</span>
                                    <span>En Proceso</span>
                                </div>
                                <span class="material-symbols-outlined text-sm hidden" id="check-proceso">check</span>
                            </button>

                            <!-- Completado Option -->
                            <button onclick="setTaskState('completado')" id="btn-state-completado" class="flex items-center justify-between p-2.5 rounded-lg border text-xs font-bold transition-all w-full">
                                <div class="flex items-center gap-2 text-green-700 dark:text-green-400">
                                    <span class="material-symbols-outlined text-[18px]">task_alt</span>
                                    <span>Completado</span>
                                </div>
                                <span class="material-symbols-outlined text-sm hidden" id="check-completado">check</span>
                            </button>
                        </div>

                        <!-- Notes Field -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-[#111418] dark:text-white block">Notas del Almacenero / Incidencias</label>
                            <textarea id="panel-notes" rows="3" placeholder="Ingresa notas de discrepancias o estado de la mercadería aquí..." class="w-full bg-[#f0f2f4] dark:bg-gray-800 border-none rounded-lg text-xs p-3 text-[#111418] dark:text-white placeholder-[#617289] outline-none focus:ring-2 focus:ring-primary/30 resize-none"></textarea>
                        </div>

                        <!-- Action Submit Button -->
                        <button onclick="saveTaskDetails()" id="btn-save-task" class="w-full bg-primary hover:bg-[#0f55b8] text-white font-bold py-3 rounded-xl shadow-lg shadow-primary/20 transition-all text-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">save</span>
                            <span>Guardar Estado</span>
                        </button>
                    </div>

                </div><!-- /panel-body -->
            </div><!-- /panel-detail -->
        </div><!-- /task detail side panel -->

    </div>
</main>


<script>
let tasks = [];
let selectedTaskId = null;
let currentSelectedState = null;

// ── Init & API Load ──────────────────────────────────────────────────────────
async function initTasks() {
    try {
        const res = await fetch('api/tareas.php');
        const data = await res.json();
        if (!data.success) throw new Error(data.error);
        tasks = data.data;
        selectedTaskId = null;
        clearSelection();
        renderTasks();
        updateStats();
    } catch (e) {
        console.error('Error cargando tareas:', e);
        document.getElementById('tasks-container').innerHTML = 
            `<div class="p-8 text-center text-red-500 font-bold text-xs">Error al conectar con la base de datos: ${e.message}</div>`;
    }
}

function resetAllTasks() {
    initTasks();
}

// ── Rendering Tasks ──────────────────────────────────────────────────────────
function renderTasks() {
    const container = document.getElementById('tasks-container');
    container.innerHTML = '';

    const query = document.getElementById('search-input').value.toLowerCase();
    const filterPri = document.getElementById('filter-prioridad').value;
    const filterTipo = document.getElementById('filter-tipo').value;
    const filterEst = document.getElementById('filter-estado').value;

    const filtered = tasks.filter(t => {
        const matchesQuery = (t.producto || '').toLowerCase().includes(query) || 
                             (t.sku || '').toLowerCase().includes(query) || 
                             String(t.id).includes(query);
        const matchesPri   = !filterPri || t.prioridad === filterPri;
        const matchesTipo  = !filterTipo || t.tipo === filterTipo;
        const matchesEst   = !filterEst || t.estado === filterEst;

        return matchesQuery && matchesPri && matchesTipo && matchesEst;
    });

    if (filtered.length === 0) {
        document.getElementById('tasks-empty-state').classList.remove('hidden');
        document.getElementById('tasks-empty-state').classList.add('flex');
    } else {
        document.getElementById('tasks-empty-state').classList.add('hidden');
        document.getElementById('tasks-empty-state').classList.remove('flex');
    }

    // Sort order: alta priority first, then status (pendiente > proceso > completado)
    filtered.sort((a, b) => {
        const prioVal = { alta: 3, media: 2, baja: 1 };
        const stateVal = { proceso: 3, pendiente: 2, completado: 1 };
        
        if (stateVal[a.estado] !== stateVal[b.estado]) {
            return stateVal[b.estado] - stateVal[a.estado]; // En Proceso, then Pendiente, then Completed
        }
        return prioVal[b.prioridad] - prioVal[a.prioridad]; // Higher priority first
    });

    filtered.forEach(t => {
        const card = document.createElement('div');
        
        // Border left depending on priority
        let borderClass = 'border-l-4 border-l-[#e0e5eb]';
        if (t.prioridad === 'alta') borderClass = 'border-l-4 border-l-red-500';
        if (t.prioridad === 'media') borderClass = 'border-l-4 border-l-yellow-500';
        if (t.prioridad === 'baja') borderClass = 'border-l-4 border-l-blue-400';

        // Type color circle icon
        let typeBg = 'bg-gray-100 dark:bg-gray-800 text-gray-500';
        let typeIcon = 'assignment';
        if (t.tipo === 'recepcion') {
            typeBg = 'bg-green-100 dark:bg-green-950/40 text-green-600 dark:text-green-400';
            typeIcon = 'login';
        } else if (t.tipo === 'despacho') {
            typeBg = 'bg-red-100 dark:bg-red-950/40 text-red-600 dark:text-red-400';
            typeIcon = 'logout';
        } else if (t.tipo === 'reubicacion') {
            typeBg = 'bg-blue-100 dark:bg-blue-950/40 text-primary dark:text-blue-400';
            typeIcon = 'sync_alt';
        } else if (t.tipo === 'auditoria') {
            typeBg = 'bg-purple-100 dark:bg-purple-950/40 text-purple-600 dark:text-purple-400';
            typeIcon = 'inventory';
        }

        // Status badges
        let statusBadge = '';
        if (t.estado === 'pendiente') {
            statusBadge = `<span class="px-2 py-0.5 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 text-[10px] font-black rounded uppercase">Por Hacer</span>`;
        } else if (t.estado === 'proceso') {
            statusBadge = `<span class="px-2 py-0.5 bg-yellow-50 dark:bg-yellow-900/20 text-yellow-600 dark:text-yellow-400 text-[10px] font-black rounded uppercase animate-pulse">En Proceso</span>`;
        } else if (t.estado === 'completado') {
            statusBadge = `<span class="px-2 py-0.5 bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 text-[10px] font-black rounded uppercase">✓ Completada</span>`;
        }

        // Selected state styling
        const isSelected = selectedTaskId === t.id ? 'selected' : '';

        card.className = `task-card bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl p-5 cursor-pointer ${borderClass} ${isSelected} flex items-start gap-4`;
        
        card.innerHTML = `
            <div class="size-10 rounded-full ${typeBg} flex items-center justify-center flex-shrink-0 mt-0.5">
                <span class="material-symbols-outlined text-lg">${typeIcon}</span>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap justify-between items-start mb-1 gap-2">
                    <div>
                        <h4 class="text-sm font-bold text-[#111418] dark:text-white flex items-center gap-2">
                            <span>${t.producto}</span>
                            <span class="text-[10px] font-bold text-[#617289] font-mono">[T-${t.id}]</span>
                        </h4>
                        <p class="text-[11px] text-[#617289] dark:text-gray-400 font-semibold mt-0.5">
                            SKU: <span class="font-mono text-xs">${t.sku}</span>
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5 flex-shrink-0">
                        ${statusBadge}
                        <span class="text-xs text-[#617289] bg-[#f0f2f4] dark:bg-gray-800 px-2 py-1 rounded font-bold">${t.hora}</span>
                    </div>
                </div>
                <p class="text-xs text-[#617289] dark:text-gray-400 line-clamp-2 mt-1 leading-relaxed">${t.desc || ''}</p>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-3">
                    <span class="text-[10px] text-primary dark:text-[#60a5fa] font-black uppercase tracking-wider flex items-center gap-1">
                        <span class="material-symbols-outlined text-[13px]">location_on</span> Destino: ${t.dest}
                    </span>
                    <span class="text-[10px] text-[#617289] font-bold uppercase tracking-wider">Cantidad: ${t.cantidad}</span>
                    <span class="text-[10px] text-[#617289] font-bold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[13px]">person</span> ${t.supervisor || 'Supervisor'}
                    </span>
                </div>
            </div>
            <div class="self-center flex-shrink-0 p-1 rounded hover:bg-[#f0f2f4] dark:hover:bg-gray-800 transition-colors">
                <span class="material-symbols-outlined text-lg text-[#617289]">chevron_right</span>
            </div>
        `;

        card.addEventListener('click', () => selectTask(t.id));
        container.appendChild(card);
    });
}

function applyFilters() {
    renderTasks();
}

// ── Stats Calculation ────────────────────────────────────────────────────────
function updateStats() {
    const total = tasks.length;
    const pendiente = tasks.filter(t => t.estado === 'pendiente').length;
    const proceso = tasks.filter(t => t.estado === 'proceso').length;
    const completado = tasks.filter(t => t.estado === 'completado').length;

    document.getElementById('stat-total').textContent = total;
    document.getElementById('stat-pendiente').textContent = pendiente;
    document.getElementById('stat-proceso').textContent = proceso;
    document.getElementById('stat-completado').textContent = completado;
}

// ── Task Selection ───────────────────────────────────────────────────────────
function selectTask(id) {
    selectedTaskId = id;
    
    // Highlight active card
    document.querySelectorAll('.task-card').forEach(card => {
        card.classList.remove('selected');
    });
    
    document.querySelectorAll('.task-card').forEach(card => {
        if (card.innerHTML.includes(`[T-${id}]`)) {
            card.classList.add('selected');
        }
    });

    const task = tasks.find(t => t.id === id);
    if (!task) return;

    // Show Detail Drawer
    document.getElementById('panel-empty').classList.add('hidden');
    const detailPanel = document.getElementById('panel-detail');
    detailPanel.classList.remove('hidden');
    detailPanel.classList.add('flex');

    // Populate Details
    document.getElementById('panel-title').textContent = task.producto;
    document.getElementById('panel-badge').textContent = `Tarea T-${task.id}`;
    
    const priBadge = document.getElementById('panel-priority-badge');
    const priLabels = { alta: 'Prioridad Alta', media: 'Prioridad Media', baja: 'Prioridad Baja' };
    priBadge.textContent = priLabels[task.prioridad] || 'Prioridad Media';
    if (task.prioridad === 'alta') {
        priBadge.className = "px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wide bg-red-100 dark:bg-red-950/40 text-red-600 dark:text-red-400";
    } else if (task.prioridad === 'media') {
        priBadge.className = "px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wide bg-yellow-100 dark:bg-yellow-950/40 text-yellow-600 dark:text-yellow-400";
    } else {
        priBadge.className = "px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wide bg-blue-100 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400";
    }

    const typeLabels = { recepcion: 'Recepción', despacho: 'Despacho', reubicacion: 'Reubicación', auditoria: 'Auditoría / Conteo' };
    document.getElementById('panel-type-badge').textContent = typeLabels[task.tipo] || 'Tarea';
    document.getElementById('panel-sku').textContent = task.sku;
    document.getElementById('panel-qty').textContent = task.cantidad;
    document.getElementById('panel-origin').textContent = task.origen;
    document.getElementById('panel-dest').textContent = task.dest;
    document.getElementById('panel-desc').textContent = task.desc || '';
    document.getElementById('panel-supervisor').textContent = `Asignado por: ${task.supervisor || 'Supervisor'}`;
    document.getElementById('panel-time').textContent = `Asignado: ${task.hora}`;
    document.getElementById('panel-notes').value = task.notas || '';

    currentSelectedState = task.estado;
    updateStateSelectorButtons(task.estado);
}

function clearSelection() {
    selectedTaskId = null;
    currentSelectedState = null;
    document.querySelectorAll('.task-card').forEach(card => card.classList.remove('selected'));
    
    document.getElementById('panel-empty').classList.remove('hidden');
    document.getElementById('panel-detail').classList.add('hidden');
    document.getElementById('panel-detail').classList.remove('flex');
}

// ── State updates ────────────────────────────────────────────────────────────
function updateStateSelectorButtons(activeState) {
    const states = ['pendiente', 'proceso', 'completado'];
    
    states.forEach(st => {
        const btn = document.getElementById(`btn-state-${st}`);
        const check = document.getElementById(`check-${st}`);
        
        if (st === activeState) {
            check.classList.remove('hidden');
            if (st === 'pendiente') {
                btn.className = "flex items-center justify-between p-2.5 rounded-lg border border-red-200 dark:border-red-900/40 bg-red-50 dark:bg-red-950/20 text-xs font-bold w-full ring-2 ring-red-400";
            } else if (st === 'proceso') {
                btn.className = "flex items-center justify-between p-2.5 rounded-lg border border-yellow-250 dark:border-yellow-900/40 bg-yellow-50 dark:bg-yellow-950/20 text-xs font-bold w-full ring-2 ring-yellow-450";
            } else if (st === 'completado') {
                btn.className = "flex items-center justify-between p-2.5 rounded-lg border border-green-200 dark:border-green-900/40 bg-green-50 dark:bg-green-950/20 text-xs font-bold w-full ring-2 ring-green-400";
            }
        } else {
            check.classList.add('hidden');
            btn.className = "flex items-center justify-between p-2.5 rounded-lg border border-[#dbe0e6] dark:border-gray-800 bg-[#f6f7f8]/50 dark:bg-gray-900/20 hover:bg-[#f6f7f8] dark:hover:bg-gray-800 text-xs font-bold text-gray-500 dark:text-gray-400 w-full transition-colors";
        }
    });
}

function setTaskState(state) {
    currentSelectedState = state;
    updateStateSelectorButtons(state);
}

async function saveTaskDetails() {
    if (!selectedTaskId) return;
    
    const task = tasks.find(t => t.id === selectedTaskId);
    if (!task) return;

    const notesVal = document.getElementById('panel-notes').value;

    const btn = document.getElementById('btn-save-task');
    btn.disabled = true;
    btn.textContent = 'Guardando...';

    try {
        const res = await fetch('api/tareas.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: selectedTaskId, estado: currentSelectedState, notas: notesVal })
        });
        const data = await res.json();
        if (!data.success) throw new Error(data.error);

        task.estado = currentSelectedState;
        task.notas = notesVal;

        updateStats();
        renderTasks();

        // Trigger visual save confirm on the button
        const origText = btn.innerHTML;
        btn.innerHTML = '<span class="material-symbols-outlined text-[18px]">check</span><span>¡Guardado Exitosamente!</span>';
        btn.className = "w-full bg-green-600 text-white font-bold py-3 rounded-xl shadow-lg shadow-green-200/20 transition-all text-sm flex items-center justify-center gap-2";
        
        setTimeout(() => {
            btn.innerHTML = origText;
            btn.className = "w-full bg-primary hover:bg-[#0f55b8] text-white font-bold py-3 rounded-xl shadow-lg shadow-primary/20 transition-all text-sm flex items-center justify-center gap-2";
            btn.disabled = false;
            selectTask(selectedTaskId);
        }, 1500);
    } catch (e) {
        alert('Error de red al guardar tarea: ' + e.message);
        btn.disabled = false;
        btn.textContent = 'Guardar Estado';
    }
}

// ── Document Loaded Init ──────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    initTasks();
});
</script>

<?php include 'includes/footer.php'; ?>

<?php
$page_title = "Inventario Diario | Los Andes de América (Jefe)";
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<script>
const SESSION_USER_ID = <?php echo json_encode($session_id_user); ?>;
const SESSION_ROL     = <?php echo json_encode($session_rol); ?>;
</script>

<style>
/* Shimmer loading animation */
@keyframes shimmer { 0%{background-position:-400px 0} 100%{background-position:400px 0} }
.shimmer {
    background: linear-gradient(90deg,#f0f2f4 25%,#e8eaed 50%,#f0f2f4 75%);
    background-size: 400px 100%;
    animation: shimmer 1.4s infinite;
    border-radius: 6px;
}
.dark .shimmer {
    background: linear-gradient(90deg,#1f2937 25%,#374151 50%,#1f2937 75%);
    background-size: 400px 100%;
}

/* Detail panel slide in */
#detail-panel {
    transition: transform 0.25s cubic-bezier(.4,0,.2,1), opacity 0.25s;
}
#detail-panel.hidden-panel {
    transform: translateX(24px);
    opacity: 0;
    pointer-events: none;
}

/* File preview iframe */
#doc-iframe { border: none; width: 100%; height: 420px; border-radius: 8px; background: #f0f2f4; }

/* Drag active state on drop zone */
.drag-active { border-color: #1162d4 !important; background-color: rgba(17,98,212,0.05) !important; }
</style>

<main class="flex-grow overflow-y-auto bg-background-light dark:bg-[#0c121a] transition-colors duration-300">
<div class="max-w-7xl mx-auto px-6 py-8">

    <!-- Breadcrumb + Header -->
    <div class="flex flex-wrap gap-2 mb-5">
        <span class="text-[#111418] dark:text-white text-sm font-bold">Consola Administrador</span>
        <span class="text-[#617289] text-sm">/</span>
        <span class="text-[#617289] text-sm font-medium">Gestión de Inventario Diario</span>
    </div>

    <div class="flex flex-wrap justify-between items-start gap-4 mb-8">
        <div>
            <h1 class="text-[#111418] dark:text-white text-3xl font-black leading-tight tracking-tight">Inventario Diario</h1>
            <p class="text-[#617289] text-sm mt-1">Planificación y control de conteos de stock por turnos · Zofratacna</p>
        </div>
        <button onclick="openNewModal()"
            class="flex items-center gap-2 px-5 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/20 hover:bg-[#0f55b8] transition-all active:scale-95 text-sm">
            <span class="material-symbols-outlined text-[18px]">add</span>
            Nuevo Registro
        </button>
    </div>

    <!-- Main two-column layout -->
    <div class="flex gap-6 items-start">

        <!-- ══ LEFT: Inventory Feed ══ -->
        <div class="flex-1 min-w-0">
            <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-[#dbe0e6] dark:border-gray-800 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <h2 class="text-[#111418] dark:text-white text-base font-bold">Registros Diarios</h2>
                        <span id="total-badge" class="px-2 py-0.5 bg-primary/10 text-primary text-[10px] font-black rounded uppercase">Cargando...</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-[#617289]">
                        <span class="material-symbols-outlined text-[14px]">schedule</span>
                        <span id="last-update">—</span>
                    </div>
                </div>

                <!-- Feed list -->
                <div id="inventario-feed" class="divide-y divide-[#f0f2f4] dark:divide-gray-800">
                    <!-- Loading skeleton -->
                    <div class="p-5 space-y-3" id="feed-skeleton">
                        <?php for($i=0;$i<3;$i++): ?>
                        <div class="flex items-center gap-4">
                            <div class="shimmer w-10 h-10 rounded-xl flex-shrink-0"></div>
                            <div class="flex-1 space-y-2">
                                <div class="shimmer h-3 w-2/3"></div>
                                <div class="shimmer h-2 w-1/2"></div>
                            </div>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══ RIGHT: Detail Panel ══ -->
        <div id="detail-panel" class="w-96 flex-shrink-0 hidden-panel">
            <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 rounded-xl shadow-sm overflow-hidden sticky top-6">

                <!-- Panel header -->
                <div class="bg-gradient-to-r from-[#0d2b6e] to-[#1162d4] px-5 py-4 flex items-center justify-between">
                    <div>
                        <p class="text-white/60 text-[9px] font-black uppercase tracking-widest">Detalle del Registro</p>
                        <h3 id="dp-title" class="text-white text-sm font-black mt-0.5">—</h3>
                    </div>
                    <button onclick="closeDetail()" class="w-7 h-7 bg-white/20 hover:bg-white/30 rounded-lg flex items-center justify-center text-white transition-colors">
                        <span class="material-symbols-outlined text-[16px]">close</span>
                    </button>
                </div>

                <div class="p-5 space-y-4">

                    <!-- Info fields -->
                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-primary text-[15px]">inventory_2</span>
                            </div>
                            <div>
                                <p class="text-[9px] font-black text-[#617289] uppercase tracking-wider">Producto</p>
                                <p id="dp-producto" class="text-sm font-bold text-[#111418] dark:text-white">—</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-blue-600 text-[15px]">business</span>
                            </div>
                            <div>
                                <p class="text-[9px] font-black text-[#617289] uppercase tracking-wider">Cliente</p>
                                <p id="dp-cliente" class="text-sm font-bold text-[#111418] dark:text-white">—</p>
                                <p id="dp-ruc" class="text-[11px] text-[#617289] font-mono">—</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-900/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-cyan-600 text-[15px]">directions_boat</span>
                            </div>
                            <div>
                                <p class="text-[9px] font-black text-[#617289] uppercase tracking-wider">Embarcación</p>
                                <p id="dp-embarcacion" class="text-sm font-bold text-[#111418] dark:text-white">—</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-orange-50 dark:bg-orange-900/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-orange-500 text-[15px]">calendar_today</span>
                            </div>
                            <div>
                                <p class="text-[9px] font-black text-[#617289] uppercase tracking-wider">Día / Fecha</p>
                                <p id="dp-fecha" class="text-sm font-bold text-[#111418] dark:text-white">—</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-purple-50 dark:bg-purple-900/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-purple-600 text-[15px]">schedule</span>
                            </div>
                            <div>
                                <p class="text-[9px] font-black text-[#617289] uppercase tracking-wider">Turno y Rango de Hora</p>
                                <p id="dp-turno-hora" class="text-sm font-bold text-[#111418] dark:text-white">—</p>
                            </div>
                        </div>
                    </div>

                    <!-- ── Documento adjunto ── -->
                    <div class="border-t border-[#f0f2f4] dark:border-gray-800 pt-4">
                        <p class="text-[9px] font-black text-[#617289] uppercase tracking-wider mb-3">Documento Adjunto</p>

                        <!-- Si hay documento -->
                        <div id="dp-has-doc" class="hidden space-y-2">
                            <div class="flex items-center gap-2 p-3 bg-green-50 dark:bg-green-900/10 rounded-lg border border-green-200 dark:border-green-900/30">
                                <span class="material-symbols-outlined text-green-600 text-lg">description</span>
                                <span id="dp-doc-name" class="text-xs font-bold text-green-700 dark:text-green-400 truncate flex-1">—</span>
                            </div>
                            <div class="flex gap-2">
                                <button onclick="previewDoc()" class="flex-1 flex items-center justify-center gap-1.5 h-9 rounded-lg bg-primary/10 hover:bg-primary/20 text-primary font-bold text-xs transition-colors">
                                    <span class="material-symbols-outlined text-[15px]">visibility</span>
                                    Previsualizar
                                </button>
                                <a id="dp-doc-download" href="#" download class="flex-1 flex items-center justify-center gap-1.5 h-9 rounded-lg bg-[#f0f2f4] dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-[#617289] font-bold text-xs transition-colors">
                                    <span class="material-symbols-outlined text-[15px]">download</span>
                                    Descargar
                                </a>
                            </div>
                        </div>

                        <!-- Si no hay documento -->
                        <div id="dp-no-doc" class="hidden">
                            <p class="text-xs text-[#617289] text-center py-2">Sin documento adjunto</p>
                        </div>
                    </div>

                    <!-- ── Asignar Almacenero ── -->
                    <div class="border-t border-[#f0f2f4] dark:border-gray-800 pt-4">
                        <p class="text-[9px] font-black text-[#617289] uppercase tracking-wider mb-3">Asignar a Almacenero</p>

                        <!-- Ya asignado -->
                        <div id="dp-assigned" class="hidden mb-3">
                            <div class="flex items-center gap-2 p-3 bg-purple-50 dark:bg-purple-900/10 rounded-lg border border-purple-200 dark:border-purple-900/30">
                                <img id="dp-assigned-avatar" src="" alt="" class="w-7 h-7 rounded-full object-cover" onerror="this.src='https://ui-avatars.com/api/?name=OP&background=1162d4&color=fff&size=40'">
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-black text-purple-700 dark:text-purple-400">Tarea asignada</p>
                                    <p id="dp-assigned-name" class="text-[11px] text-purple-600 dark:text-purple-400 truncate">—</p>
                                </div>
                                <button onclick="clearAssignment()" title="Quitar asignación" class="text-gray-400 hover:text-red-500 transition-colors">
                                    <span class="material-symbols-outlined text-[16px]">remove_circle</span>
                                </button>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <select id="dp-op-select"
                                class="flex-1 bg-[#f0f2f4] dark:bg-gray-800 border-none rounded-lg text-xs h-9 px-3 text-[#111418] dark:text-white outline-none focus:ring-2 focus:ring-primary/30">
                                <option value="">— Seleccionar almacenero —</option>
                            </select>
                            <button onclick="assignOperador()"
                                class="h-9 px-3 rounded-lg bg-primary hover:bg-[#0f55b8] text-white font-bold text-xs transition-colors shadow-md shadow-primary/20">
                                Asignar
                            </button>
                        </div>
                        <p class="text-[10px] text-[#617289] mt-2">
                            Al asignar, el almacenero verá este conteo como tarea de auditoría en su panel de control.
                        </p>
                    </div>

                    <!-- Delete button -->
                    <button onclick="deleteCurrentRecord()" class="w-full flex items-center justify-center gap-1.5 h-9 rounded-lg border border-red-200 dark:border-red-900/30 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/10 font-bold text-xs transition-colors">
                        <span class="material-symbols-outlined text-[15px]">delete</span>
                        Eliminar Registro
                    </button>
                </div>
            </div>
        </div>

    </div><!-- /two-column -->

</div><!-- /max-w -->
</main>

<!-- ════ Modal: Nuevo Registro de Inventario ════ -->
<div id="new-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden">
    <div class="bg-white dark:bg-[#101822] border border-[#dbe0e6] dark:border-gray-800 w-full max-w-md rounded-2xl overflow-hidden shadow-2xl mx-4">

        <!-- Header -->
        <div class="bg-gradient-to-r from-[#0d2b6e] to-[#1162d4] px-6 py-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-white/20 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-white text-[18px]">inventory</span>
                </div>
                <div>
                    <p class="text-white/60 text-[9px] font-black uppercase tracking-widest">Zofratacna · WMS</p>
                    <h3 class="text-white text-sm font-black">Nuevo Registro de Inventario</h3>
                </div>
            </div>
            <button onclick="closeNewModal()" class="w-8 h-8 bg-white/20 hover:bg-white/30 rounded-lg flex items-center justify-center text-white transition-colors">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>

        <div class="p-6 space-y-4">

            <!-- Nombre del Producto -->
            <div class="space-y-1.5">
                <label class="text-xs font-black text-[#617289] uppercase tracking-wider">
                    <span class="material-symbols-outlined text-[12px] align-middle mr-1">inventory_2</span>Nombre del Producto
                </label>
                <input type="text" id="in-producto" placeholder="Ej: Televisores LED 55&quot;, Bobinas de Red..."
                    class="w-full bg-[#f0f2f4] dark:bg-gray-800 border-2 border-transparent focus:border-primary/40 rounded-xl text-sm h-10 px-4 text-[#111418] dark:text-white outline-none transition-colors placeholder-[#adb5bd]">
            </div>

            <!-- Cliente -->
            <div class="space-y-1.5">
                <label class="text-xs font-black text-[#617289] uppercase tracking-wider">
                    <span class="material-symbols-outlined text-[12px] align-middle mr-1">business</span>Nombre del Cliente
                </label>
                <input type="text" id="in-cliente" placeholder="Razón Social del Importador"
                    class="w-full bg-[#f0f2f4] dark:bg-gray-800 border-2 border-transparent focus:border-primary/40 rounded-xl text-sm h-10 px-4 text-[#111418] dark:text-white outline-none transition-colors placeholder-[#adb5bd]"
                    autocomplete="off">
                <input type="hidden" id="in-ruc" value="">
            </div>

            <!-- Embarcación -->
            <div class="space-y-1.5">
                <label class="text-xs font-black text-[#617289] uppercase tracking-wider">
                    <span class="material-symbols-outlined text-[12px] align-middle mr-1">directions_boat</span>Embarcación / Código de Nave
                </label>
                <input type="text" id="in-embarcacion" placeholder="Ej: MV Pacific Star · IMO1234567"
                    class="w-full bg-[#f0f2f4] dark:bg-gray-800 border-2 border-transparent focus:border-primary/40 rounded-xl text-sm h-10 px-4 text-[#111418] dark:text-white outline-none transition-colors placeholder-[#adb5bd]">
            </div>

            <!-- Fecha (Día) -->
            <div class="space-y-1.5">
                <label class="text-xs font-black text-[#617289] uppercase tracking-wider">
                    <span class="material-symbols-outlined text-[12px] align-middle mr-1">calendar_today</span>Día / Fecha de Registro
                </label>
                <input type="date" id="in-fecha"
                    class="w-full bg-[#f0f2f4] dark:bg-gray-800 border-2 border-transparent focus:border-primary/40 rounded-xl text-sm h-10 px-3 text-[#111418] dark:text-white outline-none transition-colors">
            </div>

            <!-- Turno y Rango de Hora -->
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1.5">
                    <label class="text-xs font-black text-[#617289] uppercase tracking-wider">
                        <span class="material-symbols-outlined text-[12px] align-middle mr-1">wb_sunny</span>Turno
                    </label>
                    <select id="in-turno" class="w-full bg-[#f0f2f4] dark:bg-gray-800 border-2 border-transparent focus:border-primary/40 rounded-xl text-sm h-10 px-3 text-[#111418] dark:text-white outline-none transition-colors">
                        <option value="mañana">Mañana</option>
                        <option value="tarde">Tarde</option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs font-black text-[#617289] uppercase tracking-wider">
                        <span class="material-symbols-outlined text-[12px] align-middle mr-1">schedule</span>Rango de Hora
                    </label>
                    <input type="text" id="in-rango-hora" placeholder="Ej: 1pm - 3pm o 08:00 - 10:00"
                        class="w-full bg-[#f0f2f4] dark:bg-gray-800 border-2 border-transparent focus:border-primary/40 rounded-xl text-sm h-10 px-3 text-[#111418] dark:text-white outline-none transition-colors placeholder-[#adb5bd]">
                </div>
            </div>

            <!-- Adjuntar Documento -->
            <div class="space-y-1.5">
                <label class="text-xs font-black text-[#617289] uppercase tracking-wider">
                    <span class="material-symbols-outlined text-[12px] align-middle mr-1">attach_file</span>Documento adjunto
                </label>
                <div id="modal-drop-zone"
                     class="flex items-center gap-3 p-3 border-2 border-dashed border-[#dbe0e6] dark:border-gray-700 rounded-xl cursor-pointer hover:border-primary dark:hover:border-primary/50 transition-colors group"
                     onclick="document.getElementById('in-file').click()"
                     ondragover="event.preventDefault(); this.classList.add('drag-active')"
                     ondragleave="this.classList.remove('drag-active')"
                     ondrop="handleModalDrop(event)">
                    <input type="file" id="in-file" class="hidden" accept=".pdf,.xml,.xls,.xlsx,.txt" onchange="handleModalFile(event)">
                    <span id="modal-file-icon" class="material-symbols-outlined text-2xl text-[#617289] group-hover:text-primary transition-colors">upload_file</span>
                    <div class="flex-1 min-w-0">
                        <p id="modal-file-label" class="text-xs font-bold text-[#617289] group-hover:text-primary transition-colors">Adjuntar PDF, XML, XLS o TXT (opcional)</p>
                        <p id="modal-file-name" class="text-[10px] text-[#617289] hidden"></p>
                    </div>
                    <button id="modal-file-clear" onclick="clearModalFile(event)" class="hidden w-6 h-6 rounded-full bg-red-100 dark:bg-red-900/20 hover:bg-red-200 text-red-500 flex items-center justify-center transition-colors flex-shrink-0">
                        <span class="material-symbols-outlined text-[14px]">close</span>
                    </button>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 pt-2">
                <button onclick="closeNewModal()" class="flex-1 h-11 rounded-xl bg-[#f0f2f4] dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-[#617289] font-bold text-sm transition-colors">Cancelar</button>
                <button id="new-submit-btn" onclick="submitNewRecord()"
                    class="flex-2 flex-grow-[2] h-11 rounded-xl bg-primary hover:bg-[#0f55b8] text-white font-black text-sm transition-colors shadow-lg shadow-primary/20 flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[16px]">save</span>
                    Guardar Registro
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ════ Modal: Previsualización de Documento ════ -->
<div id="preview-modal" class="fixed inset-0 z-[60] flex items-center justify-center bg-black/70 backdrop-blur-sm hidden">
    <div class="bg-white dark:bg-[#101822] w-full max-w-3xl rounded-2xl overflow-hidden shadow-2xl mx-4 max-h-[90vh] flex flex-col">
        <div class="bg-gradient-to-r from-[#0d2b6e] to-[#1162d4] px-5 py-3 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-white text-lg">description</span>
                <p id="preview-title" class="text-white font-black text-sm">Documento</p>
            </div>
            <div class="flex items-center gap-2">
                <a id="preview-dl-btn" href="#" download class="flex items-center gap-1 px-3 py-1.5 bg-white/20 hover:bg-white/30 text-white text-xs font-bold rounded-lg transition-colors">
                    <span class="material-symbols-outlined text-[14px]">download</span>Descargar
                </a>
                <button onclick="closePreviewModal()" class="w-7 h-7 bg-white/20 hover:bg-white/30 rounded-lg flex items-center justify-center text-white transition-colors">
                    <span class="material-symbols-outlined text-[16px]">close</span>
                </button>
            </div>
        </div>
        <!-- Preview content -->
        <div class="overflow-auto flex-1 p-4 bg-[#f0f2f4] dark:bg-gray-900">
            <iframe id="doc-iframe" src="" title="Documento adjunto"></iframe>
            <div id="doc-no-preview" class="hidden flex flex-col items-center justify-center h-64 gap-3">
                <span class="material-symbols-outlined text-5xl text-[#617289]">description</span>
                <p class="text-sm font-bold text-[#617289]">Vista previa no disponible para este formato</p>
                <a id="doc-dl-fallback" href="#" download class="flex items-center gap-1.5 px-4 py-2 bg-primary text-white font-bold text-sm rounded-lg hover:bg-[#0f55b8] transition-colors">
                    <span class="material-symbols-outlined text-[16px]">download</span>Descargar archivo
                </a>
            </div>
        </div>
    </div>
</div>

<script>
// ════════════════════════════════════════════════════════
// admin_inventario.php – Gestión de Inventario Diaria
// ════════════════════════════════════════════════════════

let inventory = [];
let operadores= [];
let currentId = null;
let modalFile = null;

// ── Inicialización ────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    initInventory();
    loadOperadores();
    loadClientes();
    // Default fecha/hora en modal
    setDefaultDateTime();
    // Cerrar modales al fondo
    document.getElementById('new-modal').addEventListener('click', e => { if (e.target === e.currentTarget) closeNewModal(); });
    document.getElementById('preview-modal').addEventListener('click', e => { if (e.target === e.currentTarget) closePreviewModal(); });
});

function setDefaultDateTime() {
    const today = new Date();
    document.getElementById('in-fecha').value = today.toISOString().slice(0,10);
    document.getElementById('in-rango-hora').value  = '08:00 - 10:00';
}

// ── Cargar operadores ────────────────────────────────
async function loadOperadores() {
    try {
        const res  = await fetch('api/operadores.php');
        const data = await res.json();
        if (!data.success) return;
        operadores = data.data;
        const sel = document.getElementById('dp-op-select');
        sel.innerHTML = '<option value="">— Seleccionar almacenero —</option>';
        operadores.forEach(op => {
            sel.innerHTML += `<option value="${op.id}">${op.nombre_completo}</option>`;
        });
    } catch(e) { console.error(e); }
}

// ── Cargar clientes (autocompletar) ──────────────────
let clientesData = [];
async function loadClientes() {
    try {
        const res  = await fetch('api/clientes.php');
        const data = await res.json();
        if (!data.success) return;
        clientesData = data.data;

        // Datalist
        let dl = document.getElementById('clientes-dl') || (() => {
            const d = document.createElement('datalist');
            d.id = 'clientes-dl';
            document.body.appendChild(d);
            return d;
        })();
        dl.innerHTML = '';
        clientesData.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c.razon_social;
            dl.appendChild(opt);
        });
        document.getElementById('in-cliente').setAttribute('list','clientes-dl');

        // Autofill RUC
        document.getElementById('in-cliente').addEventListener('input', onClienteInput);
    } catch(e) { console.error(e); }
}

function onClienteInput() {
    const val = document.getElementById('in-cliente').value.trim().toLowerCase();
    const match = clientesData.find(c => c.razon_social.toLowerCase() === val);
    if (match) {
        document.getElementById('in-ruc').value = match.ruc;
    } else {
        document.getElementById('in-ruc').value = '';
    }
}

// ── Cargar y renderizar registros de inventario ───────
async function initInventory() {
    try {
        const res  = await fetch('api/inventario.php');
        const data = await res.json();
        if (!data.success) throw new Error(data.error);
        inventory = data.data;
        renderInventory();
    } catch(e) {
        document.getElementById('inventario-feed').innerHTML =
            `<div class="p-8 text-center text-red-500 text-sm">${e.message}</div>`;
    }
}

function renderInventory() {
    const feed = document.getElementById('inventario-feed');
    feed.innerHTML = '';

    const sorted = [...inventory].sort((a,b) => new Date(b.fecha) - new Date(a.fecha));
    const badge  = document.getElementById('total-badge');
    badge.textContent = `${sorted.length} registro${sorted.length !== 1 ? 's' : ''}`;

    const now = new Date();
    document.getElementById('last-update').textContent =
        now.toLocaleTimeString('es-PE', {hour:'2-digit', minute:'2-digit'});

    if (!sorted.length) {
        feed.innerHTML = `
            <div class="p-12 text-center">
                <span class="material-symbols-outlined text-5xl text-[#617289] block mb-3">inventory</span>
                <p class="text-sm font-bold text-[#617289]">No hay registros de inventario programados</p>
                <p class="text-xs text-[#617289] mt-1">Usa "Nuevo Registro" para registrar el primero.</p>
            </div>`;
        return;
    }

    sorted.forEach(item => {
        const rawDate = new Date(item.fecha + 'T00:00:00');
        const dateStr = rawDate.toLocaleDateString('es-PE', {day:'2-digit', month:'2-digit', year:'numeric'});
        const isSelected = item.id === currentId;
        const hasDoc = !!(item.documento && item.documento.trim());

        const div = document.createElement('div');
        div.className = `px-5 py-4 flex items-center gap-4 cursor-pointer transition-colors hover:bg-[#f6f7f8] dark:hover:bg-gray-800/40 ${isSelected ? 'bg-primary/5 border-l-4 border-primary dark:bg-primary/10' : ''}`;
        div.dataset.id = item.id;
        div.onclick = () => openDetail(item.id);
        div.innerHTML = `
            <div class="w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-[18px]">fact_check</span>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-[#111418] dark:text-white truncate">${item.producto}</p>
                        <p class="text-xs text-[#617289] truncate">${item.cliente || item.cliente_ruc}${item.embarcacion ? ' · ' + item.embarcacion : ''}</p>
                    </div>
                    <div class="flex flex-col items-end gap-1 flex-shrink-0">
                        <span class="text-[10px] font-black px-2 py-0.5 rounded-full bg-primary/10 text-primary capitalize">${item.turno}</span>
                        <span class="text-[10px] text-[#617289] font-bold">${dateStr} (${item.rango_hora})</span>
                    </div>
                </div>
                ${item.operador_nombre ? `<p class="text-[10px] text-purple-600 dark:text-purple-400 font-bold mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[11px]">person</span>Asignado: ${item.operador_nombre}</p>` : ''}
                ${hasDoc ? `<p class="text-[10px] text-primary font-bold mt-0.5 flex items-center gap-0.5"><span class="material-symbols-outlined text-[11px]">attach_file</span>Documento adjunto</p>` : ''}
            </div>
            <span class="material-symbols-outlined text-[#617289] text-lg flex-shrink-0">chevron_right</span>
        `;
        feed.appendChild(div);
    });
}

// ── Detail Panel ──────────────────────────────────────
function openDetail(id) {
    currentId = id;
    const item = inventory.find(i => i.id == id);
    if (!item) return;

    const panel = document.getElementById('detail-panel');
    panel.classList.remove('hidden-panel');

    const rawDate = new Date(item.fecha + 'T00:00:00');
    const dateStr = rawDate.toLocaleDateString('es-PE', {weekday:'short', day:'2-digit', month:'long', year:'numeric'});

    document.getElementById('dp-title').textContent       = 'Inventario #' + item.id;
    document.getElementById('dp-producto').textContent    = item.producto;
    document.getElementById('dp-cliente').textContent     = item.cliente || item.cliente_ruc;
    document.getElementById('dp-ruc').textContent         = 'RUC: ' + item.cliente_ruc;
    document.getElementById('dp-embarcacion').textContent = item.embarcacion || '—';
    document.getElementById('dp-fecha').textContent       = dateStr;
    document.getElementById('dp-turno-hora').textContent  = 'Turno ' + item.turno.toUpperCase() + ' (' + item.rango_hora + ')';

    // Documento
    const hasDoc = !!(item.documento && item.documento.trim());
    document.getElementById('dp-has-doc').classList.toggle('hidden', !hasDoc);
    document.getElementById('dp-no-doc').classList.toggle('hidden', hasDoc);
    if (hasDoc) {
        document.getElementById('dp-doc-name').textContent        = item.documento;
        document.getElementById('dp-doc-download').href           = 'uploads/' + item.documento;
        document.getElementById('dp-doc-download').download       = item.documento;
        document.getElementById('preview-title').textContent      = item.documento;
        document.getElementById('preview-dl-btn').href            = 'uploads/' + item.documento;
        document.getElementById('preview-dl-btn').download        = item.documento;
    }

    // Asignación
    const hasAssign = !!(item.operador_asignado_id);
    document.getElementById('dp-assigned').classList.toggle('hidden', !hasAssign);
    if (hasAssign) {
        document.getElementById('dp-assigned-name').textContent   = item.operador_nombre || '—';
        document.getElementById('dp-assigned-avatar').src         = item.operador_avatar || '';
        document.getElementById('dp-op-select').value             = item.operador_asignado_id || '';
    } else {
        document.getElementById('dp-op-select').value = '';
    }

    // Highlight en lista
    renderInventory();
}

function closeDetail() {
    currentId = null;
    document.getElementById('detail-panel').classList.add('hidden-panel');
    renderInventory();
}

// ── Previsualización de documento ─────────────────────
function previewDoc() {
    const item = inventory.find(i => i.id == currentId);
    if (!item || !item.documento) return;

    const ext = item.documento.split('.').pop().toLowerCase();
    const url = 'uploads/' + item.documento;
    const iframe = document.getElementById('doc-iframe');
    const noPreview = document.getElementById('doc-no-preview');

    if (['pdf'].includes(ext)) {
        iframe.src = url;
        iframe.classList.remove('hidden');
        noPreview.classList.add('hidden');
    } else {
        iframe.src = '';
        iframe.classList.add('hidden');
        noPreview.classList.remove('hidden');
        document.getElementById('doc-dl-fallback').href     = url;
        document.getElementById('doc-dl-fallback').download = item.documento;
    }

    document.getElementById('preview-modal').classList.remove('hidden');
}

function closePreviewModal() {
    document.getElementById('preview-modal').classList.add('hidden');
    document.getElementById('doc-iframe').src = '';
}

// ── Asignar operador ──────────────────────────────────
async function assignOperador() {
    const opId = document.getElementById('dp-op-select').value;
    if (!opId || !currentId) { alert('Selecciona un almacenero.'); return; }

    try {
        const res  = await fetch('api/inventario.php', {
            method: 'PUT',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify({ id: currentId, operador_asignado_id: parseInt(opId) }),
        });
        const data = await res.json();
        if (!data.success) throw new Error(data.error);
        await initInventory();
        openDetail(currentId);
    } catch(e) { alert('Error: ' + e.message); }
}

async function clearAssignment() {
    if (!currentId) return;
    if (!confirm('¿Quitar la asignación de este almacenero?')) return;
    try {
        const res  = await fetch('api/inventario.php', {
            method: 'PUT',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify({ id: currentId, operador_asignado_id: null }),
        });
        const data = await res.json();
        if (!data.success) throw new Error(data.error);
        await initInventory();
        openDetail(currentId);
    } catch(e) { alert('Error: ' + e.message); }
}

// ── Eliminar registro de inventario ───────────────────
async function deleteCurrentRecord() {
    if (!currentId) return;
    if (!confirm('¿Confirma eliminar este registro? También se borrará el archivo adjunto.')) return;
    try {
        const res  = await fetch(`api/inventario.php?id=${currentId}`, { method: 'DELETE' });
        const data = await res.json();
        if (!data.success) throw new Error(data.error);
        closeDetail();
        await initInventory();
    } catch(e) { alert('Error: ' + e.message); }
}

// ── Modal Nuevo Registro ──────────────────────────────
function openNewModal() {
    setDefaultDateTime();
    document.getElementById('new-modal').classList.remove('hidden');
}
function closeNewModal() {
    document.getElementById('new-modal').classList.add('hidden');
    clearModalFile(null, true);
    ['in-producto','in-cliente','in-embarcacion','in-rango-hora','in-ruc'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = '';
    });
}

// ── Archivo en modal ──────────────────────────────────
function handleModalFile(e) {
    const file = e.target.files[0];
    if (file) setModalFile(file);
}
function handleModalDrop(e) {
    e.preventDefault();
    document.getElementById('modal-drop-zone').classList.remove('drag-active');
    const file = e.dataTransfer.files[0];
    if (file) setModalFile(file);
}
function setModalFile(file) {
    const allowed = ['pdf','xml','xls','xlsx','txt'];
    const ext = file.name.split('.').pop().toLowerCase();
    if (!allowed.includes(ext)) { alert('Formato no permitido. Use PDF, XML, XLS o TXT.'); return; }
    if (file.size > 10*1024*1024) { alert('El archivo supera el límite de 10MB.'); return; }
    modalFile = file;
    document.getElementById('modal-file-icon').textContent = 'description';
    document.getElementById('modal-file-icon').classList.add('text-primary');
    document.getElementById('modal-file-label').textContent = 'Archivo seleccionado:';
    document.getElementById('modal-file-name').textContent  = file.name;
    document.getElementById('modal-file-name').classList.remove('hidden');
    document.getElementById('modal-file-clear').classList.remove('hidden');
    document.getElementById('modal-drop-zone').onclick = null;
}
function clearModalFile(e, silent = false) {
    if (e) e.stopPropagation();
    modalFile = null;
    document.getElementById('in-file').value = '';
    document.getElementById('modal-file-icon').textContent  = 'upload_file';
    document.getElementById('modal-file-icon').classList.remove('text-primary');
    document.getElementById('modal-file-label').textContent = 'Adjuntar PDF, XML, XLS o TXT (opcional)';
    document.getElementById('modal-file-name').classList.add('hidden');
    document.getElementById('modal-file-clear').classList.add('hidden');
    document.getElementById('modal-drop-zone').onclick = () => document.getElementById('in-file').click();
}

// ── Guardar nuevo registro ────────────────────────────
async function submitNewRecord() {
    const producto   = document.getElementById('in-producto').value.trim();
    const cliente    = document.getElementById('in-cliente').value.trim();
    let ruc          = document.getElementById('in-ruc').value.trim();
    const embarcacion= document.getElementById('in-embarcacion').value.trim();
    const fecha      = document.getElementById('in-fecha').value;
    const turno      = document.getElementById('in-turno').value;
    const rango_hora = document.getElementById('in-rango-hora').value.trim();

    if (!producto)   { alert('Ingresa el nombre del Producto.'); return; }
    if (!cliente)    { alert('Ingresa el nombre del Cliente.'); return; }
    if (!fecha)      { alert('Selecciona la Fecha del inventario.'); return; }
    if (!rango_hora) { alert('Ingresa el rango de hora (Ej: 1pm - 3pm).'); return; }

    // Generar RUC ficticio si es nuevo
    if (!ruc) {
        ruc = '20' + Math.floor(100000000 + Math.random() * 900000000);
    }

    const btn = document.getElementById('new-submit-btn');
    btn.disabled = true;
    btn.innerHTML = '<span class="material-symbols-outlined text-[16px] animate-spin">progress_activity</span> Guardando...';

    try {
        let res, data;

        if (modalFile) {
            const fd = new FormData();
            fd.append('documento', modalFile);
            fd.append('cliente_ruc', ruc);
            fd.append('razon_social', cliente);
            fd.append('embarcacion', embarcacion);
            fd.append('producto', producto);
            fd.append('fecha', fecha);
            fd.append('turno', turno);
            fd.append('rango_hora', rango_hora);
            res  = await fetch('api/inventario.php', { method: 'POST', body: fd });
        } else {
            res = await fetch('api/inventario.php', {
                method: 'POST',
                headers: {'Content-Type':'application/json'},
                body: JSON.stringify({ cliente_ruc: ruc, razon_social: cliente, embarcacion, producto, fecha, turno, rango_hora }),
            });
        }

        data = await res.json();
        if (!data.success) throw new Error(data.error);

        closeNewModal();
        await initInventory();
        if (data.id) openDetail(data.id);

    } catch(e) {
        alert('Error: ' + e.message);
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<span class="material-symbols-outlined text-[16px]">save</span> Guardar Registro';
    }
}
</script>
<?php include 'includes/footer.php'; ?>

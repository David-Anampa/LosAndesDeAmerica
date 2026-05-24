<?php
$page_title = "Almacenes | Los Andes de América (Jefe)";
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<style>
    /* ── Grid layout ── */
    .wh-grid-wrapper {
        display: flex;
        gap: 0;
        user-select: none;
    }
    /* Row-letter column */
    .wh-row-labels {
        display: flex;
        flex-direction: column;
        gap: 2px;
        margin-top: 28px; /* align with grid rows */
        margin-right: 6px;
    }
    .wh-row-label {
        display: flex;
        align-items: center;
        justify-content: center;
        height: calc(4 * 22px + 3 * 2px); /* 4 sub-rows + gaps */
        font-size: 12px;
        font-weight: 800;
        color: #617289;
        text-transform: uppercase;
    }
    /* Main grid area */
    .wh-main {
        display: flex;
        flex-direction: column;
        gap: 0;
    }
    /* Column headers row */
    .wh-col-headers {
        display: flex;
        align-items: center;
        gap: 0;
        margin-bottom: 4px;
        height: 24px;
    }
    .wh-col-label {
        font-size: 11px;
        font-weight: 800;
        color: #617289;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    /* The actual cell grid */
    .wh-cell-grid {
        display: grid;
        /* 7 left cells | 1 pasillo | 7 right cells = 15 col-tracks */
        grid-template-columns: repeat(7, 22px) 28px repeat(7, 22px);
        grid-template-rows: repeat(20, 22px); /* 5 rows × 4 sub-rows */
        gap: 2px;
    }
    .wh-cell {
        width: 22px;
        height: 22px;
        border-radius: 3px;
        cursor: pointer;
        transition: transform 0.1s, filter 0.1s, box-shadow 0.1s;
        border: 1.5px solid rgba(0,0,0,0.18);
        box-sizing: border-box;
    }
    .wh-cell:hover {
        transform: scale(1.12);
        filter: brightness(0.88);
        z-index: 10;
        position: relative;
    }
    .wh-cell.selected {
        outline: 2.5px solid #1162d4;
        outline-offset: 1px;
        z-index: 20;
        position: relative;
    }
    .wh-cell.libre    { background-color: #07883b; border-color: #055c28; }
    .wh-cell.parcial  { background-color: #f59e0b; border-color: #b97300; }
    .wh-cell.lleno    { background-color: #e73908; border-color: #a32805; }
    .wh-cell.vacio    { background-color: #e0e5eb; border-color: #c0c9d5; }

    /* Pasillo cell (spans all 20 rows) */
    .wh-pasillo {
        grid-column: 8;
        grid-row: 1 / span 20;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
    }
    .dark .wh-pasillo { background: #0c121a; }
    .wh-pasillo-text {
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        font-size: 10px;
        font-weight: 800;
        color: #617289;
        letter-spacing: 0.15em;
        text-transform: uppercase;
    }

    /* PUERTA label */
    .wh-puerta-row {
        display: flex;
        align-items: center;
        margin-top: 6px;
    }
    .wh-puerta-label {
        background: #374151;
        color: white;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        padding: 4px 20px;
        border-radius: 4px;
    }
    .dark .wh-puerta-label {
        background: #4b5563;
    }

    /* Paint mode cursor */
    .paint-mode .wh-cell { cursor: crosshair; }

    /* Side panel */
    #cell-panel { transition: all 0.2s ease; }
</style>

<main class="flex-grow overflow-y-auto bg-background-light dark:bg-[#0c121a] transition-colors duration-300">
    <div class="flex h-full min-h-[calc(100vh-65px)]">

        <!-- ════════════ MAP AREA ════════════ -->
        <div class="flex-1 flex flex-col p-6 min-w-0 overflow-x-auto">

            <!-- Breadcrumb -->
            <div class="flex flex-wrap gap-2 mb-4">
                <span class="text-[#111418] dark:text-white text-sm font-bold">Consola Administrador</span>
                <span class="text-[#617289] text-sm">/</span>
                <span class="text-[#617289] text-sm font-medium">Almacenes</span>
            </div>

            <!-- Title + Controls -->
            <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
                <div>
                    <h1 class="text-[#111418] dark:text-white text-2xl font-black tracking-tight">Control de Ocupación</h1>
                    <p class="text-[#617289] text-sm mt-0.5">Auditoría del plano general de estiba y arriendos aduaneros</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <!-- Warehouse Selector -->
                    <div class="flex items-center gap-2">
                        <label class="text-xs font-extrabold text-[#617289] uppercase tracking-widest">Almacén:</label>
                        <div class="flex bg-[#f0f2f4] dark:bg-gray-800 rounded-lg p-1 gap-1">
                            <?php foreach (['A','B','C','D'] as $wh): ?>
                            <button onclick="switchWarehouse('<?= $wh ?>')"
                                    id="wh-btn-<?= $wh ?>"
                                    class="wh-selector-btn w-9 h-8 rounded-md text-sm font-extrabold transition-colors <?= $wh === 'A' ? 'bg-white dark:bg-gray-700 text-primary shadow-sm' : 'text-[#617289] hover:text-primary' ?>">
                                <?= $wh ?>
                            </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <!-- View/Paint toggle -->
                    <div class="flex bg-[#f0f2f4] dark:bg-gray-800 rounded-lg p-1 gap-1">
                        <button id="btn-view" onclick="setMode('view')" class="flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-white dark:bg-gray-700 shadow-sm text-sm font-bold text-primary transition-all">
                            <span class="material-symbols-outlined text-[16px]">visibility</span>
                            <span>Ver</span>
                        </button>
                        <button id="btn-paint" onclick="setMode('paint')" class="flex items-center gap-1.5 px-3 py-1.5 rounded-md text-[#617289] text-sm font-bold hover:text-primary transition-all">
                            <span class="material-symbols-outlined text-[16px]">brush</span>
                            <span>Pintar</span>
                        </button>
                    </div>
                    <!-- Paint color picker -->
                    <div id="paint-colors" class="hidden flex items-center gap-1.5">
                        <span class="text-[10px] font-extrabold text-[#617289] uppercase tracking-widest">Color:</span>
                        <button onclick="setPaintColor('libre')"   id="pc-libre"   class="paint-color-btn w-7 h-7 rounded-md bg-[#07883b] border-2 border-[#07883b] hover:scale-110 transition-transform selected-color"></button>
                        <button onclick="setPaintColor('parcial')" id="pc-parcial" class="paint-color-btn w-7 h-7 rounded-md bg-[#f59e0b] border-2 border-transparent hover:scale-110 transition-transform"></button>
                        <button onclick="setPaintColor('lleno')"   id="pc-lleno"   class="paint-color-btn w-7 h-7 rounded-md bg-[#e73908] border-2 border-transparent hover:scale-110 transition-transform"></button>
                        <button onclick="setPaintColor('vacio')"   id="pc-vacio"   class="paint-color-btn w-7 h-7 rounded-md bg-[#e0e5eb] border-2 border-transparent hover:scale-110 transition-transform"></button>
                    </div>
                    <!-- Save button -->
                    <button onclick="saveDistribution()" class="flex items-center gap-2 bg-primary text-white px-4 py-2 rounded-lg font-bold text-sm shadow-md shadow-primary/20 hover:bg-[#0f55b8] transition-colors">
                        <span class="material-symbols-outlined text-[16px]">save</span>
                        <span>Guardar</span>
                    </button>
                </div>
            </div>

            <!-- Legend -->
            <div class="flex flex-wrap items-center gap-5 mb-5">
                <div class="flex items-center gap-2">
                    <div class="size-4 rounded bg-[#07883b]"></div>
                    <span class="text-xs font-bold text-[#617289]">Libre</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="size-4 rounded bg-[#f59e0b]"></div>
                    <span class="text-xs font-bold text-[#617289]">Parcial</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="size-4 rounded bg-[#e73908]"></div>
                    <span class="text-xs font-bold text-[#617289]">Lleno</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="size-4 rounded bg-[#e0e5eb]"></div>
                    <span class="text-xs font-bold text-[#617289]">Vacío</span>
                </div>
                <div class="ml-auto text-[10px] font-bold text-[#617289] uppercase tracking-wide" id="stats-label">
                    Cargando...
                </div>
            </div>

            <!-- ── Warehouse Grid Card ── -->
            <div class="bg-white dark:bg-[#101822] rounded-xl border border-[#dbe0e6] dark:border-gray-800 p-5 shadow-sm inline-block">

                <!-- Column number headers -->
                <div class="flex mb-1" style="margin-left: 36px;">
                    <div class="wh-col-label" style="width: calc(7 * 22px + 6 * 2px);">Sector Oeste (Celdas 1-7)</div>
                    <div style="width: 30px;"></div>
                    <div class="wh-col-label" style="width: calc(7 * 22px + 6 * 2px);">Sector Este (Celdas 8-14)</div>
                </div>

                <div style="margin-left: 36px;" class="flex items-start">
                    <!-- Row labels -->
                    <div class="wh-row-labels" id="row-labels">
                        <?php foreach (['A','B','C','D','E'] as $r): ?>
                        <div class="wh-row-label"><?= $r ?></div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Main grid -->
                    <div class="wh-main">
                        <div class="wh-cell-grid" id="warehouse-grid">
                            <!-- Cells generated by JavaScript -->
                        </div>
                    </div>
                </div>

                <!-- PUERTA label -->
                <div class="wh-puerta-row" style="margin-left: 36px;">
                    <div style="width: calc(3 * 22px + 2 * 2px + 10px);"></div>
                    <div class="wh-puerta-label">ZONA DE EMBARQUE / PORTÓN PRINCIPAL</div>
                </div>

                <!-- Footer row -->
                <div class="flex justify-between items-center mt-4 pt-3 border-t border-[#f0f2f4] dark:border-gray-800 text-[10px] font-bold text-[#617289] uppercase tracking-widest" style="margin-left: 36px;">
                    <span>Sincronización en tiempo real</span>
                    <span id="current-warehouse-label">Almacén A · Consola Jefe</span>
                </div>

            </div><!-- /grid card -->

        </div><!-- /map area -->

        <!-- ════════════ SIDE PANEL ════════════ -->
        <div id="cell-panel" class="w-80 bg-white dark:bg-[#101822] border-l border-[#dbe0e6] dark:border-gray-800 flex flex-col flex-shrink-0">
            <!-- Empty state -->
            <div id="panel-empty" class="flex-1 flex flex-col items-center justify-center p-6 text-center">
                <div class="w-14 h-14 rounded-full bg-[#f0f2f4] dark:bg-gray-800 flex items-center justify-center text-[#617289] mb-3">
                    <span class="material-symbols-outlined text-3xl">touch_app</span>
                </div>
                <p class="text-[#617289] text-sm font-bold">Selecciona una celda</p>
                <p class="text-[#617289] text-xs mt-1">Haz clic en una ubicación para auditar y controlar arriendos aduaneros.</p>
            </div>

            <!-- Selected cell detail -->
            <div id="panel-detail" class="hidden flex-col h-full overflow-y-auto">
                <div class="p-5 border-b border-[#dbe0e6] dark:border-gray-800">
                    <div class="flex items-center justify-between mb-2">
                        <span id="panel-badge" class="px-2 py-0.5 bg-primary/10 text-primary text-[10px] font-black rounded uppercase">Detalle Administrativo</span>
                        <button onclick="clearSelection()" class="text-[#617289] hover:text-[#111418] dark:hover:text-white transition-colors">
                            <span class="material-symbols-outlined text-xl">close</span>
                        </button>
                    </div>
                    <h3 id="panel-title" class="text-lg font-black text-[#111418] dark:text-white">–</h3>
                    <p id="panel-subtitle" class="text-xs text-[#617289]">–</p>
                </div>

                <div class="p-5 flex flex-col gap-5">
                    <!-- Current status -->
                    <div class="space-y-2">
                        <p class="text-[10px] font-black text-[#617289] uppercase tracking-wider">Estado de Ocupación</p>
                        <div id="panel-status-card" class="p-3 rounded-lg border">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="material-symbols-outlined text-sm" id="panel-status-icon">check_circle</span>
                                <span class="text-xs font-bold" id="panel-status-text">–</span>
                            </div>
                            <p class="text-[11px]" id="panel-status-sub">–</p>
                        </div>
                    </div>

                    <!-- Client Lease Details (EXCLUSIVE ADMIN INFO) -->
                    <div class="space-y-2.5 bg-gray-50 dark:bg-gray-900/40 p-4 rounded-lg border border-[#dbe0e6] dark:border-gray-800">
                        <p class="text-[10px] font-black text-[#617289] uppercase tracking-wider">Contrato de Arriendo</p>
                        <div class="space-y-1">
                            <label class="text-[9px] text-[#617289] font-bold block uppercase">Cliente Asignado</label>
                            <input type="text" id="panel-input-client" placeholder="Razón Social del Importador" class="w-full bg-white dark:bg-gray-850 border border-gray-200 dark:border-gray-750 rounded-lg text-xs h-8 px-2 text-[#111418] dark:text-white outline-none focus:ring-1 focus:ring-primary">
                        </div>
                        <div class="grid grid-cols-2 gap-2 mt-2">
                            <div class="space-y-1">
                                <label class="text-[9px] text-[#617289] font-bold block uppercase">RUC Cliente</label>
                                <input type="text" id="panel-input-ruc" placeholder="11 dígitos" maxlength="11" class="w-full bg-white dark:bg-gray-850 border border-gray-200 dark:border-gray-750 rounded-lg text-xs h-8 px-2 font-mono text-[#111418] dark:text-white outline-none focus:ring-1 focus:ring-primary">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[9px] text-[#617289] font-bold block uppercase">Vencimiento</label>
                                <input type="date" id="panel-input-expires" class="w-full bg-white dark:bg-gray-850 border border-gray-200 dark:border-gray-750 rounded-lg text-xs h-8 px-2 text-[#111418] dark:text-white outline-none focus:ring-1 focus:ring-primary">
                            </div>
                        </div>
                    </div>

                    <!-- Change status -->
                    <div class="space-y-2">
                        <p class="text-[10px] font-black text-[#617289] uppercase tracking-wider">Modificar Capacidad</p>
                        <div class="grid grid-cols-2 gap-2">
                            <button onclick="setCellStatus('libre')"   class="flex items-center gap-2 p-2.5 rounded-lg border border-green-200 dark:border-green-900/40 bg-green-50 dark:bg-green-900/10 text-green-750 text-[11px] font-bold hover:bg-green-100 transition-colors">
                                <div class="size-2 rounded-sm bg-[#07883b]"></div> Libre
                            </button>
                            <button onclick="setCellStatus('parcial')" class="flex items-center gap-2 p-2.5 rounded-lg border border-yellow-200 dark:border-yellow-900/40 bg-yellow-50 dark:bg-yellow-900/10 text-yellow-755 text-[11px] font-bold hover:bg-yellow-100 transition-colors">
                                <div class="size-2 rounded-sm bg-[#f59e0b]"></div> Parcial
                            </button>
                            <button onclick="setCellStatus('lleno')"   class="flex items-center gap-2 p-2.5 rounded-lg border border-red-200 dark:border-red-900/40 bg-red-50 dark:bg-red-900/10 text-red-755 text-[11px] font-bold hover:bg-red-100 transition-colors">
                                <div class="size-2 rounded-sm bg-[#e73908]"></div> Lleno
                            </button>
                            <button onclick="setCellStatus('vacio')"   class="flex items-center gap-2 p-2.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 text-[#617289] text-[11px] font-bold hover:bg-gray-100 transition-colors">
                                <div class="size-2 rounded-sm bg-[#e0e5eb]"></div> Vacío
                            </button>
                        </div>
                    </div>

                    <!-- Assign Product Fields -->
                    <div class="space-y-3">
                        <p class="text-[10px] font-black text-[#617289] uppercase tracking-wider block">Asignar Inventario / Lote</p>
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-bold text-[#111418] dark:text-white">Producto / Detalle</label>
                            <input type="text" id="panel-input-prod" placeholder="Ej: Televisores LED 55&quot;" class="w-full bg-[#f0f2f4] dark:bg-gray-800 border-none rounded-lg text-xs h-9 px-3 text-[#111418] dark:text-white outline-none focus:ring-2 focus:ring-primary/30">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-[#111418] dark:text-white">Cantidad</label>
                                <input type="number" id="panel-input-qty" value="0" min="0" class="w-full bg-[#f0f2f4] dark:bg-gray-800 border-none rounded-lg text-xs h-9 px-3 text-[#111418] dark:text-white outline-none focus:ring-2 focus:ring-primary/30">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-[#111418] dark:text-white">Tipo Carga</label>
                                <select id="panel-input-type" class="w-full bg-[#f0f2f4] dark:bg-gray-800 border-none rounded-lg text-xs h-9 px-3 text-[#111418] dark:text-white outline-none focus:ring-2 focus:ring-primary/30">
                                    <option>Pallet Estándar</option>
                                    <option>Cajas Sueltas</option>
                                    <option>Carga Frágil</option>
                                    <option>Pesado</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <button onclick="saveCell()" class="w-full bg-primary text-white font-bold py-3 rounded-xl shadow-lg shadow-primary/20 hover:bg-[#0f55b8] transition-colors text-sm">
                        Aplicar Cambios Almacén
                    </button>
                </div>
            </div><!-- /panel-detail -->
        </div><!-- /side panel -->

    </div><!-- /flex wrapper -->
</main>

<script>
// ── State ──────────────────────────────────────────────────────────────────
const ROWS       = ['A', 'B', 'C', 'D', 'E'];
const SUB_ROWS   = 4;   
const LEFT_COLS  = 7;   
const RIGHT_COLS = 7;   
const TOTAL_COLS = LEFT_COLS + RIGHT_COLS;

let currentWarehouse = 'A';
let warehouseData    = {};   
let selectedCellId   = null;
let mode             = 'view';   
let paintColor       = 'libre';
let isPainting       = false;

function cellId(wh, row, sr, col) {
    return `${wh}-${row}-${sr}-${col}`;
}

// ── Data init ──────────────────────────────────────────────────────────────
async function initWarehouse(wh) {
    try {
        const res = await fetch(`api/celdas.php?almacen=${wh}`);
        const data = await res.json();
        if (!data.success) throw new Error(data.error);

        const mapa = data.mapa || {};
        warehouseData[wh] = {};

        ROWS.forEach(row => {
            for (let sr = 0; sr < SUB_ROWS; sr++) {
                for (let c = 0; c < TOTAL_COLS; c++) {
                    const id = cellId(wh, row, sr, c);
                    const dbKey = `${row}-${sr}-${c}`;
                    const cell = mapa[dbKey];

                    if (cell) {
                        warehouseData[wh][id] = {
                            id: cell.id,
                            status: cell.status,
                            client: cell.cliente || 'Ninguno (Disponible)',
                            ruc: cell.cliente_ruc || '',
                            expires: cell.vencimiento_arriendo || '',
                            producto: cell.producto || '',
                            qty: parseInt(cell.cantidad) || 0,
                            type: cell.tipo_carga || 'Pallet Estándar'
                        };
                    } else {
                        warehouseData[wh][id] = {
                            id: null,
                            status: 'libre',
                            client: 'Ninguno (Disponible)',
                            ruc: '',
                            expires: '',
                            producto: '',
                            qty: 0,
                            type: 'Pallet Estándar'
                        };
                    }
                }
            }
        });
    } catch (e) {
        console.error('Error cargando almacén:', e);
    }
}

// ── Build Grid ─────────────────────────────────────────────────────────────
async function buildGrid(wh) {
    const grid = document.getElementById('warehouse-grid');
    grid.innerHTML = '<div class="col-span-15 py-10 text-center text-xs text-[#617289] font-bold">Cargando celdas...</div>';

    await initWarehouse(wh);

    grid.innerHTML = '';

    const pasillo = document.createElement('div');
    pasillo.className = 'wh-pasillo';
    pasillo.style.gridColumn = '8';
    pasillo.style.gridRow = `1 / span ${ROWS.length * SUB_ROWS}`;
    pasillo.innerHTML = '<span class="wh-pasillo-text">Pasillo</span>';
    grid.appendChild(pasillo);

    ROWS.forEach((row, rowIdx) => {
        for (let sr = 0; sr < SUB_ROWS; sr++) {
            const gridRow = rowIdx * SUB_ROWS + sr + 1;
            for (let c = 0; c < TOTAL_COLS; c++) {
                const id     = cellId(wh, row, sr, c);
                const cellMeta = warehouseData[wh][id];
                const gridCol = c < LEFT_COLS ? c + 1 : c + 2; 

                const cell = document.createElement('div');
                cell.className = `wh-cell ${cellMeta.status}`;
                cell.dataset.id  = id;
                cell.dataset.row = row;
                cell.dataset.sr  = sr;
                cell.dataset.col = c;
                cell.style.gridColumn = gridCol;
                cell.style.gridRow    = gridRow;

                cell.addEventListener('click',       () => onCellClick(cell, id));
                cell.addEventListener('mousedown',   () => { isPainting = true; onCellPaint(cell, id); });
                cell.addEventListener('mouseenter',  () => { if (isPainting) onCellPaint(cell, id); });

                grid.appendChild(cell);
            }
        }
    });

    updateStats();
}

// ── Interactions ──────────────────────────────────────────────────────────
document.addEventListener('mouseup', () => { isPainting = false; });

function onCellClick(cell, id) {
    if (mode === 'paint') return; 
    if (selectedCellId) {
        const prev = document.querySelector(`.wh-cell.selected`);
        if (prev) prev.classList.remove('selected');
    }
    selectedCellId = id;
    cell.classList.add('selected');
    showPanel(id);
}

async function onCellPaint(cell, id) {
    if (mode !== 'paint') return;
    const wh = currentWarehouse;
    
    const parts  = id.split('-');    
    const row    = parts[1];
    const sr     = parseInt(parts[2]);
    const col    = parseInt(parts[3]);

    // Save locally
    warehouseData[wh][id].status = paintColor;
    if (paintColor === 'vacio' || paintColor === 'libre') {
        warehouseData[wh][id].client = 'Ninguno (Disponible)';
        warehouseData[wh][id].ruc = '';
        warehouseData[wh][id].expires = '';
        warehouseData[wh][id].producto = '';
        warehouseData[wh][id].qty = 0;
    }

    cell.className = `wh-cell ${paintColor}`;
    
    // Save to DB in real-time
    try {
        await fetch('api/celdas.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                almacen_codigo: wh,
                fila: row,
                sub_fila: sr,
                columna: col,
                status: paintColor,
                cliente_ruc: warehouseData[wh][id].ruc,
                razon_social: warehouseData[wh][id].client,
                producto: warehouseData[wh][id].producto,
                cantidad: warehouseData[wh][id].qty,
                tipo_carga: warehouseData[wh][id].type
            })
        });
    } catch (e) {
        console.error('Error al guardar pintura de celda:', e);
    }

    if (id === selectedCellId) showPanel(id);
    updateStats();
}

// ── Side Panel ────────────────────────────────────────────────────────────
function showPanel(id) {
    const parts  = id.split('-');    
    const wh     = parts[0];
    const row    = parts[1];
    const sr     = parseInt(parts[2]);
    const col    = parseInt(parts[3]);
    
    const cellMeta = warehouseData[wh][id];
    
    const side   = col < LEFT_COLS ? 'Izquierda' : 'Derecha';
    const colNum = col < LEFT_COLS ? col + 1 : col - LEFT_COLS + 1;
    const pos    = `${row}${sr + 1}-${col < LEFT_COLS ? 'L' : 'R'}${colNum}`;

    document.getElementById('panel-empty').classList.add('hidden');
    const detail = document.getElementById('panel-detail');
    detail.classList.remove('hidden');
    detail.classList.add('flex');

    document.getElementById('panel-badge').textContent = `Almacén ${wh}`;
    document.getElementById('panel-title').textContent = `Ubicación ${pos}`;
    document.getElementById('panel-subtitle').textContent = `Fila ${row} · Sub-fila ${sr + 1} · Sector ${side}`;

    const statusConfig = {
        libre:   { cls: 'bg-green-50 dark:bg-green-900/10 border-green-200 dark:border-green-900/30 text-green-600', icon: 'check_circle', text: 'Libre (disponible)', sub: 'Espacio vacío listo para estibar nuevos arribos.' },
        parcial: { cls: 'bg-yellow-50 dark:bg-yellow-900/10 border-yellow-200 dark:border-yellow-900/30 text-yellow-600', icon: 'warning', text: 'Parcialmente ocupado', sub: 'Queda volumen libre disponible.' },
        lleno:   { cls: 'bg-red-50 dark:bg-red-900/10 border-red-200 dark:border-red-900/30 text-red-600', icon: 'error', text: 'Lleno (100%)', sub: 'Capacidad máxima de estiba alcanzada.' },
        vacio:   { cls: 'bg-gray-50 dark:bg-gray-900/20 border-gray-200 dark:border-gray-700 text-gray-500', icon: 'do_not_disturb_on', text: 'Vacío / No habilitado', sub: 'Sector de tránsito o mantención.' },
    };
    const cfg = statusConfig[cellMeta.status] || statusConfig.vacio;
    const card = document.getElementById('panel-status-card');
    card.className = `p-3 rounded-lg border ${cfg.cls}`;
    document.getElementById('panel-status-icon').textContent = cfg.icon;
    document.getElementById('panel-status-text').textContent = cfg.text;
    document.getElementById('panel-status-sub').textContent  = cfg.sub;

    // Fill inputs
    document.getElementById('panel-input-client').value = cellMeta.client === 'Ninguno (Disponible)' ? '' : cellMeta.client;
    document.getElementById('panel-input-ruc').value = cellMeta.ruc;
    document.getElementById('panel-input-expires').value = cellMeta.expires || '';
    
    document.getElementById('panel-input-prod').value = cellMeta.producto;
    document.getElementById('panel-input-qty').value = cellMeta.qty;
    document.getElementById('panel-input-type').value = cellMeta.type || "Pallet Estándar";
}

function clearSelection() {
    if (selectedCellId) {
        const prev = document.querySelector('.wh-cell.selected');
        if (prev) prev.classList.remove('selected');
        selectedCellId = null;
    }
    document.getElementById('panel-empty').classList.remove('hidden');
    const detail = document.getElementById('panel-detail');
    detail.classList.add('hidden');
    detail.classList.remove('flex');
}

function setCellStatus(status) {
    if (!selectedCellId) return;
    
    warehouseData[currentWarehouse][selectedCellId].status = status;
    if (status === 'vacio' || status === 'libre') {
        warehouseData[currentWarehouse][selectedCellId].client = 'Ninguno (Disponible)';
        warehouseData[currentWarehouse][selectedCellId].ruc = '';
        warehouseData[currentWarehouse][selectedCellId].expires = '';
        warehouseData[currentWarehouse][selectedCellId].producto = '';
        warehouseData[currentWarehouse][selectedCellId].qty = 0;
    }

    const cell = document.querySelector(`.wh-cell[data-id="${selectedCellId}"]`);
    if (cell) {
        cell.className = `wh-cell ${status} selected`;
    }
    showPanel(selectedCellId);
    updateStats();
}

async function saveCell() {
    if (!selectedCellId) return;

    const wh = currentWarehouse;
    const parts  = selectedCellId.split('-');    
    const row    = parts[1];
    const sr     = parseInt(parts[2]);
    const col    = parseInt(parts[3]);

    const btn = event.target;
    btn.disabled = true;
    btn.textContent = 'Guardando...';

    // Get input values
    const client = document.getElementById('panel-input-client').value.trim();
    const ruc = document.getElementById('panel-input-ruc').value.trim();
    const expires = document.getElementById('panel-input-expires').value;
    const prod = document.getElementById('panel-input-prod').value.trim();
    const qty = parseInt(document.getElementById('panel-input-qty').value) || 0;
    const type = document.getElementById('panel-input-type').value;

    const status = warehouseData[wh][selectedCellId].status;

    try {
        const res = await fetch('api/celdas.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                almacen_codigo: wh,
                fila: row,
                sub_fila: sr,
                columna: col,
                status: status,
                cliente_ruc: ruc,
                razon_social: client,
                producto: prod,
                cantidad: qty,
                tipo_carga: type,
                fecha_arriendo: new Date().toISOString().split('T')[0],
                vencimiento_arriendo: expires
            })
        });
        const data = await res.json();
        if (!data.success) throw new Error(data.error);

        // Reload data
        await initWarehouse(wh);
        
        btn.textContent = '✓ Guardado';
        btn.classList.add('bg-green-600');
        setTimeout(() => {
            btn.disabled = false;
            btn.textContent = 'Aplicar Cambios Almacén';
            btn.classList.remove('bg-green-600');
            showPanel(selectedCellId);
        }, 1500);
    } catch (e) {
        alert('Error: ' + e.message);
        btn.disabled = false;
        btn.textContent = 'Aplicar Cambios Almacén';
    }
}

// ── Warehouse Switch ───────────────────────────────────────────────────────
function switchWarehouse(wh) {
    currentWarehouse = wh;
    clearSelection();
    buildGrid(wh);
    document.querySelectorAll('.wh-selector-btn').forEach(btn => {
        btn.className = 'wh-selector-btn w-9 h-8 rounded-md text-sm font-extrabold transition-colors ' +
            (btn.textContent.trim() === wh
                ? 'bg-white dark:bg-gray-700 text-primary shadow-sm'
                : 'text-[#617289] hover:text-primary');
    });
    document.getElementById('current-warehouse-label').textContent = `Almacén ${wh} · Consola Jefe`;
}

// ── Mode Toggle ────────────────────────────────────────────────────────────
function setMode(m) {
    mode = m;
    const grid = document.getElementById('warehouse-grid');
    const paintColors = document.getElementById('paint-colors');
    const btnView  = document.getElementById('btn-view');
    const btnPaint = document.getElementById('btn-paint');

    const activeClass   = 'flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-white dark:bg-gray-700 shadow-sm text-sm font-bold text-primary transition-all';
    const inactiveClass = 'flex items-center gap-1.5 px-3 py-1.5 rounded-md text-[#617289] text-sm font-bold hover:text-primary transition-all';

    if (m === 'paint') {
        grid.classList.add('paint-mode');
        paintColors.classList.remove('hidden');
        paintColors.classList.add('flex');
        btnPaint.className = activeClass;
        btnView.className  = inactiveClass;
    } else {
        grid.classList.remove('paint-mode');
        paintColors.classList.add('hidden');
        paintColors.classList.remove('flex');
        btnView.className  = activeClass;
        btnPaint.className = inactiveClass;
    }
}

// ── Paint Color ───────────────────────────────────────────────────────────
function setPaintColor(color) {
    paintColor = color;
    document.querySelectorAll('.paint-color-btn').forEach(btn => {
        btn.style.borderColor = btn.id === `pc-${color}` ? '#1162d4' : 'transparent';
    });
}

// ── Stats ─────────────────────────────────────────────────────────────────
function updateStats() {
    const data  = warehouseData[currentWarehouse];
    const total = Object.keys(data).length;
    const libre = Object.values(data).filter(c => c.status === 'libre').length;
    const lleno = Object.values(data).filter(c => c.status === 'lleno').length;
    const parcial = Object.values(data).filter(c => c.status === 'parcial').length;
    document.getElementById('stats-label').textContent =
        `Total: ${total} | Libre: ${libre} | Parcial: ${parcial} | Lleno: ${lleno}`;
}

// ── Save Distribution ─────────────────────────────────────────────────────
function saveDistribution() {
    const btn = event.currentTarget;
    const orig = btn.innerHTML;
    btn.innerHTML = '<span class="material-symbols-outlined text-[16px]">check</span><span>✓ Sincronizado</span>';
    btn.classList.add('bg-green-600');
    setTimeout(() => {
        btn.innerHTML = orig;
        btn.classList.remove('bg-green-600');
    }, 1800);
}

// ── Init ──────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    buildGrid('A');
});
</script>

<?php include 'includes/footer.php'; ?>

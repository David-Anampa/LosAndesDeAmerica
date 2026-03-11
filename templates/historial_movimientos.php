<!DOCTYPE html>
<html lang="es" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Movimientos - WMS ZOFRATACNA</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#0d6efd",
                        "success": "#198754",
                        "danger": "#dc3545",
                        "info": "#0dcaf0",
                        "background-light": "#f8f9fa",
                        "background-dark": "#101822",
                        "neutral-100": "#f8f9fa",
                        "neutral-200": "#e9ecef",
                        "neutral-300": "#dee2e6",
                        "neutral-700": "#495057",
                        "neutral-900": "#212529",
                    },
                    fontFamily: {
                        "display": ["Public Sans", "sans-serif"]
                    },
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Public Sans', sans-serif;
        }
        .material-symbols-outlined {
          font-variation-settings:
          'FILL' 0,
          'wght' 400,
          'GRAD' 0,
          'opsz' 24
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-neutral-900 dark:text-white">

<div class="flex h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-white dark:bg-neutral-900 border-r border-neutral-200 dark:border-neutral-800 flex flex-col flex-shrink-0">
        <div class="p-4">
            <h2 class="text-lg font-bold">GESTIÓN DE ALMACÉN</h2>
            <p class="text-sm text-neutral-700 dark:text-neutral-300">Operador de Zona Especial</p>
        </div>
        <nav class="flex-1 px-2 space-y-1">
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-neutral-700 dark:text-neutral-300 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800">
                <span class="material-symbols-outlined">dashboard</span>
                Tablero
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-neutral-700 dark:text-neutral-300 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800">
                <span class="material-symbols-outlined">input</span>
                Ingresos
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-neutral-700 dark:text-neutral-300 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800">
                <span class="material-symbols-outlined">output</span>
                Salidas
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-primary bg-primary/10 rounded-lg font-semibold">
                <span class="material-symbols-outlined">history</span>
                Historial
            </a>
        </nav>
        <div class="p-4 border-t border-neutral-200 dark:border-neutral-800">
            <p class="text-xs font-semibold text-neutral-700 dark:text-neutral-300">ESTADO DEL SISTEMA</p>
            <div class="flex items-center gap-2 mt-1 text-sm text-success">
                <span class="w-2 h-2 bg-success rounded-full"></span>
                Conectado - Servidor Sur
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Header -->
        <header class="bg-white dark:bg-neutral-900/80 backdrop-blur-sm sticky top-0 z-40 border-b border-neutral-200 dark:border-neutral-800">
            <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center gap-8">
                        <h1 class="text-lg font-bold text-neutral-900 dark:text-white">WMS ZOFRATACNA</h1>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-neutral-700 dark:text-neutral-300">search</span>
                            <input type="text" class="w-64 pl-10 pr-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:ring-primary focus:border-primary" placeholder="Buscar manifiesto o SKU">
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <nav class="hidden md:flex gap-6">
                            <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Inventario</a>
                            <a href="#" class="text-sm font-bold text-primary border-b-2 border-primary">Movimientos</a>
                            <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Reportes</a>
                            <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Configuración</a>
                        </nav>
                        <button class="p-2 rounded-full hover:bg-neutral-200 dark:hover:bg-neutral-700">
                            <span class="material-symbols-outlined">notifications</span>
                        </button>
                        <button class="p-2 rounded-full hover:bg-neutral-200 dark:hover:bg-neutral-700">
                            <span class="material-symbols-outlined">settings</span>
                        </button>
                        <div class="w-10 h-10 rounded-full bg-cover bg-center" style="background-image: url('https://i.pravatar.cc/150?u=a042581f4e29026704d')"></div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
            <div class="max-w-screen-2xl mx-auto space-y-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-3xl font-extrabold text-neutral-900 dark:text-white">Historial de Movimientos Recientes</h2>
                        <p class="text-neutral-700 dark:text-neutral-300 mt-1">Registro cronológico de actividades en el almacén de ZOFRATACNA</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-neutral-700 border border-neutral-300 dark:border-neutral-600 rounded-lg font-semibold text-sm hover:bg-neutral-100 dark:hover:bg-neutral-600 transition-colors">
                            <span class="material-symbols-outlined text-lg">filter_alt</span>
                            Filtros
                        </button>
                        <button class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg font-semibold text-sm hover:bg-primary/90 transition-colors shadow-lg shadow-primary/20">
                            <span class="material-symbols-outlined text-lg">download</span>
                            Exportar Reporte
                        </button>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                        <div class="flex justify-between items-start">
                            <div class="text-sm font-semibold text-neutral-700 dark:text-neutral-300 uppercase">Total Ingresos Hoy</div>
                            <span class="material-symbols-outlined text-success">trending_up</span>
                        </div>
                        <div class="text-5xl font-extrabold mt-2">124</div>
                        <div class="text-sm text-success font-semibold">+12% vs ayer</div>
                    </div>
                    <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                        <div class="flex justify-between items-start">
                            <div class="text-sm font-semibold text-neutral-700 dark:text-neutral-300 uppercase">Total Salidas Hoy</div>
                            <span class="material-symbols-outlined text-danger">trending_down</span>
                        </div>
                        <div class="text-5xl font-extrabold mt-2">86</div>
                        <div class="text-sm text-danger font-semibold">-5% vs ayer</div>
                    </div>
                    <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                        <div class="flex justify-between items-start">
                            <div class="text-sm font-semibold text-neutral-700 dark:text-neutral-300 uppercase">Movimientos Internos</div>
                            <span class="material-symbols-outlined text-info">sync_alt</span>
                        </div>
                        <div class="text-5xl font-extrabold mt-2">42</div>
                        <div class="text-sm text-info font-semibold">+2% vs ayer</div>
                    </div>
                </div>

                <!-- Activity Timeline -->
                <div class="bg-white dark:bg-neutral-800/50 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                    <div class="p-4 border-b border-neutral-200 dark:border-neutral-700 flex justify-between items-center">
                        <h3 class="font-bold text-lg">Línea de Tiempo de Actividades</h3>
                        <p class="text-sm text-neutral-700 dark:text-neutral-300">Actualizado: hace 1 minuto</p>
                    </div>
                    <div class="p-6 space-y-4">
                        <?php
                        $movModel = new \App\Model\Movimiento();
                        $movs = $movModel->getAll();
                        if (empty($movs)): ?>
                            <div class="text-center py-8 text-gray-500">No hay movimientos registrados hoy</div>
                        <?php else:
                            foreach ($movs as $m): 
                                $icon = "sync_alt";
                                $color = "info";
                                if ($m['tipo_movimiento'] === 'Ingreso') { $icon = "arrow_forward"; $color = "success"; }
                                if ($m['tipo_movimiento'] === 'Salida') { $icon = "arrow_back"; $color = "danger"; }
                        ?>
                        <a href="#" class="flex items-start gap-4 p-4 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800 transition-colors">
                            <div class="w-10 h-10 bg-<?php echo $color; ?>/10 text-<?php echo $color; ?> rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined"><?php echo $icon; ?></span>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-center">
                                    <p class="font-bold"><?php echo $m['tipo_movimiento']; ?> - SKU: <?php echo $m['sku']; ?></p>
                                    <p class="text-xs text-neutral-700 dark:text-neutral-300"><?php echo date('H:i A', strtotime($m['fecha_hora'])); ?></p>
                                </div>
                                <p class="text-sm text-neutral-700 dark:text-neutral-300">
                                    <?php if ($m['tipo_movimiento'] === 'Ingreso'): ?>
                                        Ingreso de <?php echo $m['cantidad']; ?> unidades en <?php echo $m['destino']; ?>.
                                    <?php elseif ($m['tipo_movimiento'] === 'Salida'): ?>
                                        Salida de <?php echo $m['cantidad']; ?> unidades desde <?php echo $m['origen']; ?>.
                                    <?php else: ?>
                                        Movimiento de <?php echo $m['origen']; ?> a <?php echo $m['destino']; ?>.
                                    <?php endif; ?>
                                </p>
                                <div class="mt-2 flex items-center gap-4 text-xs">
                                    <span class="px-2 py-1 bg-<?php echo $color; ?>/10 text-<?php echo $color; ?> rounded-full font-semibold uppercase">TIPO: <?php echo $m['tipo_movimiento']; ?></span>
                                    <span class="flex items-center gap-1 text-neutral-700 dark:text-neutral-300"><span class="material-symbols-outlined text-sm">person</span><?php echo $m['usuario']; ?></span>
                                </div>
                            </div>
                            <span class="material-symbols-outlined text-neutral-700 dark:text-neutral-300">chevron_right</span>
                        </a>
                        <?php endforeach;
                        endif; ?>
                    </div>
                    <div class="p-4 border-t border-neutral-200 dark:border-neutral-700 text-center">
                        <button class="text-primary font-semibold text-sm hover:underline">Ver movimientos anteriores</button>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="es" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Sincronización SIIGO - WMS ZOFRATACNA</title>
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
                        "warning": "#ffc107",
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
            <h2 class="text-lg font-bold">Gestión Contable</h2>
            <p class="text-sm text-neutral-700 dark:text-neutral-300">Sincronización SIIGO v1.2.0</p>
        </div>
        <nav class="flex-1 px-2 space-y-1">
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-neutral-700 dark:text-neutral-300 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800">
                <span class="material-symbols-outlined">summarize</span>
                Resumen General
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-primary bg-primary/10 rounded-lg font-semibold">
                <span class="material-symbols-outlined">send</span>
                Reporte de Envíos
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-neutral-700 dark:text-neutral-300 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800">
                <span class="material-symbols-outlined">tune</span>
                Ajustes Contables
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-neutral-700 dark:text-neutral-300 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800">
                <span class="material-symbols-outlined">history</span>
                Logs de Sincronización
            </a>
        </nav>
        <div class="p-4 border-t border-neutral-200 dark:border-neutral-800">
            <div class="flex items-center gap-2 mt-1 text-sm text-success">
                <span class="material-symbols-outlined">check_circle</span>
                API SIIGO: Online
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
                    </div>
                    <div class="flex items-center gap-4">
                        <nav class="hidden md:flex gap-6">
                            <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Dashboard</a>
                            <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Inventario</a>
                            <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Despachos</a>
                            <a href="#" class="text-sm font-bold text-primary border-b-2 border-primary">Contabilidad</a>
                        </nav>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-neutral-700 dark:text-neutral-300">search</span>
                            <input type="text" class="w-64 pl-10 pr-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:ring-primary focus:border-primary" placeholder="Buscar documento...">
                        </div>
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
                <!-- Breadcrumbs & Title -->
                <div class="flex justify-between items-start">
                    <div>
                        <nav class="text-sm font-medium text-neutral-700 dark:text-neutral-300 flex items-center gap-2">
                            <a href="#" class="hover:text-primary">WMS</a>
                            <span>/</span>
                            <a href="#" class="hover:text-primary">Contabilidad</a>
                            <span>/</span>
                            <span class="text-neutral-900 dark:text-white">Reporte de Envíos a SIIGO</span>
                        </nav>
                        <h2 class="text-3xl font-extrabold text-neutral-900 dark:text-white mt-2">Reporte de Sincronización SIIGO</h2>
                        <p class="text-neutral-700 dark:text-neutral-300 mt-1">Trazabilidad exclusiva de registros financieros enviados al sistema contable</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-neutral-700 border border-neutral-300 dark:border-neutral-600 rounded-lg font-semibold text-sm hover:bg-neutral-100 dark:hover:bg-neutral-600 transition-colors">
                            <span class="material-symbols-outlined text-lg">download</span>
                            Exportar Excel
                        </button>
                        <button class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg font-semibold text-sm hover:bg-primary/90 transition-colors shadow-lg shadow-primary/20">
                            <span class="material-symbols-outlined text-lg">sync</span>
                            Sincronizar Pendientes
                        </button>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                        <div class="text-sm font-semibold text-neutral-700 dark:text-neutral-300 uppercase">Enviados con Éxito Hoy</div>
                        <div class="text-4xl font-extrabold mt-2">1,240 <span class="text-base font-semibold text-success">+12%</span></div>
                        <div class="w-full bg-neutral-200 dark:bg-neutral-700 rounded-full h-1.5 mt-2">
                            <div class="bg-success h-1.5 rounded-full" style="width: 88%"></div>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                        <div class="text-sm font-semibold text-neutral-700 dark:text-neutral-300 uppercase">Pendientes por Enviar</div>
                        <div class="text-4xl font-extrabold mt-2">15 <span class="text-base font-semibold text-warning">Atención</span></div>
                        <div class="w-full bg-neutral-200 dark:bg-neutral-700 rounded-full h-1.5 mt-2">
                            <div class="bg-warning h-1.5 rounded-full" style="width: 15%"></div>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                        <div class="text-sm font-semibold text-neutral-700 dark:text-neutral-300 uppercase">Última Sincronización Exitosa</div>
                        <div class="text-4xl font-extrabold mt-2">10:45 AM</div>
                        <div class="text-sm text-neutral-700 dark:text-neutral-300 mt-2">Estado del enlace: Óptimo</div>
                    </div>
                </div>

                <!-- Sync Table -->
                <div class="bg-white dark:bg-neutral-800/50 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                    <div class="p-4 border-b border-neutral-200 dark:border-neutral-700 flex justify-between items-center">
                        <div class="flex gap-4 border-b border-neutral-200 dark:border-neutral-700">
                            <button class="pb-2 border-b-2 border-primary text-primary font-semibold">Pendientes por Enviar (15)</button>
                            <button class="pb-2 border-b-2 border-transparent text-neutral-700 dark:text-neutral-300 hover:text-primary font-semibold">Enviados con Éxito</button>
                            <button class="pb-2 border-b-2 border-transparent text-neutral-700 dark:text-neutral-300 hover:text-primary font-semibold">Todos los Movimientos</button>
                        </div>
                        <div class="flex items-center gap-2">
                            <label for="type-filter" class="text-sm font-medium">Tipo:</label>
                            <select id="type-filter" class="w-40 py-1.5 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:ring-primary focus:border-primary text-sm">
                                <option>Todos</option>
                                <option>Factura</option>
                                <option>Nota Crédito</option>
                            </select>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-neutral-100 dark:bg-neutral-800">
                                <tr class="text-xs font-semibold text-neutral-700 dark:text-neutral-300 uppercase">
                                    <th class="px-6 py-3">Nro. Documento</th>
                                    <th class="px-6 py-3">Fecha Emisión</th>
                                    <th class="px-6 py-3">Tipo</th>
                                    <th class="px-6 py-3">Monto (PEN)</th>
                                    <th class="px-6 py-3">Estado SIIGO</th>
                                    <th class="px-6 py-3 text-right">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                                <!-- Table Row Template -->
                                <tr class="hover:bg-neutral-100/50 dark:hover:bg-neutral-700/30 transition-colors text-sm">
                                    <td class="px-6 py-4 font-semibold">FAC-2023-0891</td>
                                    <td class="px-6 py-4">2023-10-25 09:15</td>
                                    <td class="px-6 py-4"><span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">Factura</span></td>
                                    <td class="px-6 py-4">S/ 4,500.00</td>
                                    <td class="px-6 py-4 text-danger flex items-center gap-2"><span class="material-symbols-outlined">error</span> Error: Timeout API</td>
                                    <td class="px-6 py-4 text-right"><button class="px-4 py-1.5 bg-primary text-white rounded-lg font-semibold text-xs hover:bg-primary/90">Reintentar</button></td>
                                </tr>
                                <tr class="hover:bg-neutral-100/50 dark:hover:bg-neutral-700/30 transition-colors text-sm">
                                    <td class="px-6 py-4 font-semibold">NCR-2023-0102</td>
                                    <td class="px-6 py-4">2023-10-25 10:22</td>
                                    <td class="px-6 py-4"><span class="px-2 py-1 text-xs font-semibold bg-purple-100 text-purple-800 rounded-full">Nota Crédito</span></td>
                                    <td class="px-6 py-4">S/ 1,200.00</td>
                                    <td class="px-6 py-4 text-neutral-700 dark:text-neutral-300 flex items-center gap-2"><span class="material-symbols-outlined">pending</span> Pendiente</td>
                                    <td class="px-6 py-4 text-right"><button class="px-4 py-1.5 bg-primary text-white rounded-lg font-semibold text-xs hover:bg-primary/90">Reintentar</button></td>
                                </tr>
                                <tr class="hover:bg-neutral-100/50 dark:hover:bg-neutral-700/30 transition-colors text-sm">
                                    <td class="px-6 py-4 font-semibold">FAC-2023-0895</td>
                                    <td class="px-6 py-4">2023-10-25 10:40</td>
                                    <td class="px-6 py-4"><span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">Factura</span></td>
                                    <td class="px-6 py-4">S/ 12,850.50</td>
                                    <td class="px-6 py-4 text-warning flex items-center gap-2"><span class="material-symbols-outlined">warning</span> Producto no mapeado</td>
                                    <td class="px-6 py-4 text-right"><button class="px-4 py-1.5 bg-primary text-white rounded-lg font-semibold text-xs hover:bg-primary/90">Reintentar</button></td>
                                </tr>
                                <tr class="hover:bg-neutral-100/50 dark:hover:bg-neutral-700/30 transition-colors text-sm">
                                    <td class="px-6 py-4 font-semibold">FAC-2023-0896</td>
                                    <td class="px-6 py-4">2023-10-25 11:05</td>
                                    <td class="px-6 py-4"><span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">Factura</span></td>
                                    <td class="px-6 py-4">S/ 2,100.00</td>
                                    <td class="px-6 py-4 text-neutral-700 dark:text-neutral-300 flex items-center gap-2"><span class="material-symbols-outlined">pending</span> Pendiente</td>
                                    <td class="px-6 py-4 text-right"><button class="px-4 py-1.5 bg-primary text-white rounded-lg font-semibold text-xs hover:bg-primary/90">Reintentar</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 flex items-center justify-between text-sm">
                        <div>Mostrando 4 de 15 registros pendientes</div>
                        <div class="flex items-center gap-2">
                            <button class="px-3 py-1 rounded-lg border border-neutral-300 dark:border-neutral-600 hover:bg-neutral-100 dark:hover:bg-neutral-700">Anterior</button>
                            <button class="px-3 py-1 rounded-lg border border-neutral-300 dark:border-neutral-600 hover:bg-neutral-100 dark:hover:bg-neutral-700">Siguiente</button>
                        </div>
                    </div>
                </div>

                <!-- Sync Note -->
                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-xl border border-blue-200 dark:border-blue-800 flex items-start gap-4">
                    <span class="material-symbols-outlined text-primary mt-1">info</span>
                    <div>
                        <h4 class="font-bold text-primary">Nota sobre Sincronización</h4>
                        <p class="text-sm text-blue-800 dark:text-blue-200">Los registros se envían automáticamente cada 30 minutos. Utilice el botón "Reintentar" para forzar el envío de registros con errores específicos de conexión o validación de datos.</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>

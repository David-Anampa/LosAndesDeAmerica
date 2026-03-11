<!DOCTYPE html>
<html lang="es" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Inventario Actual - ZOFRATACNA WMS</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#0d6efd", // Blue color from the image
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

    <!-- Header -->
    <header class="bg-white dark:bg-neutral-900/80 backdrop-blur-sm sticky top-0 z-40 border-b border-neutral-200 dark:border-neutral-700/50">
        <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-8">
                    <h1 class="text-lg font-bold text-neutral-900 dark:text-white">ZOFRATACNA WMS</h1>
                    <nav class="hidden md:flex gap-6">
                        <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Dashboard</a>
                        <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Inventario</a>
                        <a href="#" class="text-sm font-bold text-primary border-b-2 border-primary">Reportes</a>
                        <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Configuración</a>
                    </nav>
                </div>
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-cover bg-center" style="background-image: url('https://i.pravatar.cc/150?u=a042581f4e29026704d')"></div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-screen-xl mx-auto p-4 sm:p-6 lg:p-8">
        <div class="space-y-8">
            <!-- Page Header -->
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                <div>
                    <h2 class="text-3xl font-extrabold text-neutral-900 dark:text-white">Reporte de Inventario Actual</h2>
                    <p class="text-neutral-700 dark:text-neutral-300 mt-1">Consulta simplificada de bienes disponibles en almacén al día de hoy.</p>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <button class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-neutral-700 border border-neutral-300 dark:border-neutral-600 rounded-lg font-semibold text-sm hover:bg-neutral-100 dark:hover:bg-neutral-600 transition-colors">
                        <span class="material-symbols-outlined text-lg">print</span>
                        Imprimir
                    </button>
                    <button class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg font-semibold text-sm hover:bg-primary/90 transition-colors shadow-lg shadow-primary/20">
                        <span class="material-symbols-outlined text-lg">download</span>
                        Exportar Reporte
                    </button>
                </div>
            </div>

            <!-- Filters -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-4">
                    <label for="search-client" class="text-sm font-medium text-neutral-700 dark:text-neutral-300">Buscar por Cliente</label>
                    <div class="relative mt-1">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-neutral-700 dark:text-neutral-300">search</span>
                        <input type="text" id="search-client" class="w-full pl-10 pr-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:ring-primary focus:border-primary" placeholder="Ej: TechLogistics S.A.">
                    </div>
                </div>
                <div class="md:col-span-3">
                    <label for="filter-zone" class="text-sm font-medium text-neutral-700 dark:text-neutral-300">Filtrar por Zona</label>
                    <select id="filter-zone" class="w-full mt-1 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:ring-primary focus:border-primary">
                        <option>Todas las Zonas</option>
                        <option>ZONA A-04</option>
                        <option>ZONA C-12</option>
                        <option>ZONA B-01</option>
                        <option>ZONA A-22</option>
                    </select>
                </div>
                <div class="md:col-span-5 flex items-end gap-2">
                     <button class="px-4 py-2 rounded-full font-semibold text-sm bg-primary/10 text-primary border border-primary/20">En Stock</button>
                     <button class="px-4 py-2 rounded-full font-semibold text-sm bg-neutral-200 dark:bg-neutral-700 text-neutral-700 dark:text-neutral-200">Prioritarios</button>
                     <button class="px-4 py-2 rounded-full font-semibold text-sm bg-neutral-200 dark:bg-neutral-700 text-neutral-700 dark:text-neutral-200">Entradas de hoy</button>
                     <button class="px-4 py-2 rounded-lg font-semibold text-sm text-neutral-700 dark:text-neutral-300 hover:bg-neutral-200 dark:hover:bg-neutral-700 ml-auto">Limpiar</button>
                </div>
            </div>

            <!-- Inventory Table -->
            <div class="bg-white dark:bg-neutral-800/50 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-neutral-100 dark:bg-neutral-800">
                            <tr class="text-xs font-semibold text-neutral-700 dark:text-neutral-300 uppercase">
                                <th class="px-6 py-4">Cliente</th>
                                <th class="px-6 py-4">Producto</th>
                                <th class="px-6 py-4">Nro. Manifiesto</th>
                                <th class="px-6 py-4">Ubicación</th>
                                <th class="px-6 py-4 text-right">Cantidad</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                            <?php
                            $inventarioModel = new \App\Model\Inventario();
                            $items = $inventarioModel->getAll();
                            if (empty($items)): ?>
                                <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No hay productos en inventario</td></tr>
                            <?php else:
                                foreach ($items as $item): ?>
                                <tr class="hover:bg-neutral-100/50 dark:hover:bg-neutral-700/30 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-bold text-neutral-900 dark:text-white"><?php echo htmlspecialchars($item['razon_social']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-semibold text-neutral-900 dark:text-white"><?php echo htmlspecialchars($item['producto_nombre']); ?></div>
                                        <div class="text-xs text-neutral-700 dark:text-neutral-300">SKU: <?php echo htmlspecialchars($item['sku']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-mono bg-neutral-200 dark:bg-neutral-700 rounded">MAN-<?php echo $item['manifiesto_id']; ?></span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-primary text-lg">location_on</span>
                                            <div>
                                                <div class="font-semibold text-neutral-900 dark:text-white"><?php echo htmlspecialchars($item['codigo_ubicacion']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="text-lg font-bold text-primary"><?php echo $item['cantidad']; ?> <span class="text-sm">UND</span></div>
                                    </td>
                                </tr>
                                <?php endforeach;
                            endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 flex items-center justify-between text-sm">
                    <div>Mostrando 1 a 10 de 156 productos en inventario</div>
                    <div class="flex items-center gap-1">
                        <button class="p-2 rounded-md hover:bg-neutral-200 dark:hover:bg-neutral-700 disabled:opacity-50" disabled><span class="material-symbols-outlined">chevron_left</span></button>
                        <button class="w-8 h-8 rounded-md bg-primary text-white font-bold">1</button>
                        <button class="w-8 h-8 rounded-md hover:bg-neutral-200 dark:hover:bg-neutral-700 font-bold">2</button>
                        <button class="w-8 h-8 rounded-md hover:bg-neutral-200 dark:hover:bg-neutral-700 font-bold">3</button>
                        <span class="font-bold">...</span>
                        <button class="w-8 h-8 rounded-md hover:bg-neutral-200 dark:hover:bg-neutral-700 font-bold">32</button>
                        <button class="p-2 rounded-md hover:bg-neutral-200 dark:hover:bg-neutral-700"><span class="material-symbols-outlined">chevron_right</span></button>
                    </div>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm flex items-center gap-4">
                    <div class="p-3 bg-primary/10 rounded-lg text-primary">
                        <span class="material-symbols-outlined text-3xl">inventory_2</span>
                    </div>
                    <div>
                        <div class="text-neutral-700 dark:text-neutral-300">Total Items</div>
                        <div class="text-3xl font-extrabold text-neutral-900 dark:text-white">45,821</div>
                    </div>
                </div>
                <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm flex items-center gap-4">
                    <div class="p-3 bg-primary/10 rounded-lg text-primary">
                        <span class="material-symbols-outlined text-3xl">group</span>
                    </div>
                    <div>
                        <div class="text-neutral-700 dark:text-neutral-300">Clientes Activos</div>
                        <div class="text-3xl font-extrabold text-neutral-900 dark:text-white">84</div>
                    </div>
                </div>
                <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm flex items-center gap-4">
                    <div class="p-3 bg-primary/10 rounded-lg text-primary">
                        <span class="material-symbols-outlined text-3xl">warehouse</span>
                    </div>
                    <div>
                        <div class="text-neutral-700 dark:text-neutral-300">Ocupación Almacén</div>
                        <div class="text-3xl font-extrabold text-neutral-900 dark:text-white">72%</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 py-4 border-t border-neutral-200 dark:border-neutral-700/50">
        <p class="text-center text-xs text-neutral-700 dark:text-neutral-300">
            ZOFRATACNA WMS- Sistema de Gestión de Almacén. <br>
            Fecha y Hora de Servidor: 2023-11-20 14:35:02
        </p>
    </footer>

</body>
</html>

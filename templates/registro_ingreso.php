<!DOCTYPE html>
<html lang="es" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Ingreso - WMS ZOFRATACNA</title>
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
                        "background-light": "#f4f7fa",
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
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white">
                        <span class="material-symbols-outlined">warehouse</span>
                    </div>
                    <h1 class="text-lg font-bold text-neutral-900 dark:text-white">WMS ZOFRATACNA</h1>
                </div>
                <nav class="hidden md:flex gap-6">
                    <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-green-500 dark:hover:text-green-400 transition-colors">Dashboard</a>
                    <a href="#" class="text-sm font-bold text-green-500 border-b-2 border-green-500">Ingresos</a>
                    <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-green-500 dark:hover:text-green-400 transition-colors">Salidas</a>
                    <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-green-500 dark:hover:text-green-400 transition-colors">Reportes</a>
                </nav>
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-cover bg-center" style="background-image: url('https://i.pravatar.cc/150?u=a042581f4e29026704d')"></div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-screen-xl mx-auto p-4 sm:p-6 lg:p-8">
        <div class="space-y-8">
            <!-- Progress Bar -->
            <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                <div class="flex justify-between items-center">
                    <p class="font-semibold">Paso 2: Ubicación de Mercadería</p>
                    <span class="px-2 py-1 text-xs font-bold bg-green-100 text-green-700 rounded-full">EN PROGRESO</span>
                </div>
                <div class="flex items-center gap-4 mt-2">
                    <div class="w-full bg-neutral-200 dark:bg-neutral-700 rounded-full h-2.5">
                        <div class="bg-green-500 h-2.5 rounded-full" style="width: 66%"></div>
                    </div>
                    <span class="text-sm font-bold text-green-500">66%</span>
                </div>
                <p class="text-sm text-neutral-700 dark:text-neutral-300 mt-2">Siguiente: Confirmación y Cierre de Registro</p>
            </div>

            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-3xl font-extrabold text-neutral-900 dark:text-white">Registro de Ingreso</h2>
                    <p class="text-neutral-700 dark:text-neutral-300 mt-1">Asignación de espacio físico en el almacén principal.</p>
                </div>
                <button class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-neutral-700 border border-neutral-300 dark:border-neutral-600 rounded-lg font-semibold text-sm hover:bg-neutral-100 dark:hover:bg-neutral-600 transition-colors">
                    <span class="material-symbols-outlined text-lg">arrow_back</span>
                    Regresar
                </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column: Load Details -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                        <h3 class="font-bold mb-4">DETALLES DE LA CARGA</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="text-sm font-semibold">Descripción del Producto</label>
                                <textarea class="w-full mt-1 p-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 h-24" placeholder="Ej. Lote de neumáticos Michelin X-Ice..."></textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-sm font-semibold">Cód. Almacén</label>
                                    <input type="text" value="ALM-TAC-01" class="w-full mt-1 p-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-neutral-100 dark:bg-neutral-700" readonly>
                                </div>
                                <div>
                                    <label class="text-sm font-semibold">Cantidad (Unid)</label>
                                    <input type="number" value="45" class="w-full mt-1 p-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-neutral-100 dark:bg-neutral-700" readonly>
                                </div>
                            </div>
                            <div class="p-3 bg-green-100/50 text-green-700 rounded-lg flex items-center gap-2 text-sm">
                                <span class="material-symbols-outlined">info</span>
                                <p>Por asignar: <strong>12 / 45 unidades</strong>. Seleccione celdas en el mapa.</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                        <h3 class="font-bold mb-4">Referencia del Mapa</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center gap-2"><span class="w-4 h-4 rounded bg-white border border-neutral-300"></span><span>Espacio Disponible</span></div>
                            <div class="flex items-center gap-2"><span class="w-4 h-4 rounded bg-green-500"></span><span>Seleccionado para Ingreso</span></div>
                            <div class="flex items-center gap-2"><span class="w-4 h-4 rounded bg-neutral-800"></span><span>Ocupado</span></div>
                            <div class="flex items-center gap-2"><span class="w-4 h-4 rounded bg-red-200"></span><span>Área Restringida</span></div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Warehouse Grid -->
                <div class="lg:col-span-2 bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold flex items-center gap-2"><span class="material-symbols-outlined">grid_view</span> Cuadrícula Visual de Almacén</h3>
                        <div class="flex items-center gap-2">
                            <button class="p-2 rounded-full hover:bg-neutral-200 dark:hover:bg-neutral-700"><span class="material-symbols-outlined">zoom_in</span></button>
                            <button class="p-2 rounded-full hover:bg-neutral-200 dark:hover:bg-neutral-700"><span class="material-symbols-outlined">zoom_out</span></button>
                            <button class="flex items-center gap-2 px-3 py-1.5 bg-white dark:bg-neutral-700 border border-neutral-300 dark:border-neutral-600 rounded-lg font-semibold text-sm hover:bg-neutral-100 dark:hover:bg-neutral-600">
                                <span class="material-symbols-outlined text-base">delete</span> Limpiar Mapa
                            </button>
                        </div>
                    </div>
                    <div class="grid grid-cols-11 gap-1 text-center text-xs font-mono">
                        <!-- Grid labels -->
                        <div class="col-start-2">01</div><div>02</div><div>03</div><div>04</div><div>05</div><div>06</div><div>07</div><div>08</div><div>09</div><div>10</div><div>11</div>
                        <!-- Grid rows -->
                        <div class="self-center">A</div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-neutral-800"></div>
                        <div class="p-3 rounded bg-neutral-800"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-green-500"></div>
                        <div class="p-3 rounded bg-green-500"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-red-200"></div>
                        <div class="p-3 rounded bg-red-200"></div>
                        <div class="p-3 rounded bg-red-200"></div>
                        
                        <div class="self-center">B</div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-green-500"></div>
                        <div class="p-3 rounded bg-green-500"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-green-500"></div>
                        <div class="p-3 rounded bg-green-500"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>

                        <div class="self-center">C</div>
                        <div class="p-3 rounded bg-neutral-800"></div>
                        <div class="p-3 rounded bg-neutral-800"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-neutral-800"></div>
                        <div class="p-3 rounded bg-neutral-800"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>

                        <div class="self-center">D</div>
                        <div class="p-3 rounded bg-green-500"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-neutral-800"></div>
                        <div class="p-3 rounded bg-neutral-800"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>

                        <div class="self-center">E</div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-green-500"></div>
                        <div class="p-3 rounded bg-green-500"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                        <div class="p-3 rounded bg-white border border-neutral-300"></div>
                    </div>
                    <div class="mt-6 flex justify-between items-end">
                        <div>
                            <p class="text-sm font-semibold">Celdas Seleccionadas: <span class="font-bold text-green-500">12</span></p>
                            <p class="text-xs text-neutral-700 dark:text-neutral-300">Coordenadas: A6, A7, B2, B3, B6, B7, D1, D2, E7, E8...</p>
                            <p class="text-xs text-neutral-700 dark:text-neutral-300">Tip: Mantenga presionado y arrastre para 'pintar' múltiples celdas.</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-neutral-700 dark:text-neutral-300 mb-2">Asegúrese de que el espacio seleccionado coincida con las dimensiones de la carga.</p>
                            <button class="flex items-center gap-2 px-6 py-3 bg-green-500 text-white rounded-lg font-semibold hover:bg-green-600 transition-colors shadow-lg shadow-green-500/20">
                                <span class="material-symbols-outlined">check_circle</span>
                                Finalizar y Guardar Registro
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 py-4 border-t border-neutral-200 dark:border-neutral-800">
        <p class="text-center text-xs text-neutral-700 dark:text-neutral-300">
            © 2024 ZOFRATACNA WMS - Sistema de Gestión de Almacenes. V2.4.0
        </p>
    </footer>

</body>
</html>

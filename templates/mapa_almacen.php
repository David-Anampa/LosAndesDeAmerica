<!DOCTYPE html>
<html lang="es" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa del Almacén - WMS ZOFRATACNA</title>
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

<div class="flex h-screen">
    <!-- Sidebar -->
    <aside class="w-60 bg-white dark:bg-neutral-900 border-r border-neutral-200 dark:border-neutral-800 flex flex-col flex-shrink-0">
        <div class="p-4 flex items-center gap-3">
             <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-white">
                <span class="material-symbols-outlined">warehouse</span>
            </div>
            <div>
                <h1 class="text-base font-bold">ZOFRATACNA WMS</h1>
                <p class="text-xs text-neutral-700 dark:text-neutral-300">GESTIÓN DE ALMACÉN</p>
            </div>
        </div>
        <nav class="flex-1 px-2 py-4 space-y-1">
            <p class="px-4 text-xs font-semibold text-neutral-700 dark:text-neutral-400 uppercase">MENÚ PRINCIPAL</p>
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-neutral-700 dark:text-neutral-300 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800">
                <span class="material-symbols-outlined">home</span>
                Inicio
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-white bg-primary rounded-lg font-semibold shadow-md">
                <span class="material-symbols-outlined">grid_view</span>
                Mapa Cuadrícula
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-neutral-700 dark:text-neutral-300 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800">
                <span class="material-symbols-outlined">inventory_2</span>
                Inventario
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-neutral-700 dark:text-neutral-300 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800">
                <span class="material-symbols-outlined">input</span>
                Ingresos
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-neutral-700 dark:text-neutral-300 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800">
                <span class="material-symbols-outlined">output</span>
                Salidas
            </a>
        </nav>
        <div class="p-4 border-t border-neutral-200 dark:border-neutral-800">
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-danger rounded-lg hover:bg-danger/10">
                <span class="material-symbols-outlined">logout</span>
                Cerrar Sesión
            </a>
        </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Header -->
        <header class="bg-white/80 dark:bg-neutral-900/80 backdrop-blur-sm z-40 border-b border-neutral-200 dark:border-neutral-800">
            <div class="mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center gap-4">
                        <button class="flex items-center gap-2 px-3 py-1.5 bg-primary/10 text-primary rounded-full font-semibold text-sm border border-primary/20">
                            <span class="material-symbols-outlined text-base">visibility</span>
                            Modo Vista
                        </button>
                        <button class="flex items-center gap-2 px-3 py-1.5 bg-transparent text-neutral-700 dark:text-neutral-300 rounded-full font-semibold text-sm hover:bg-neutral-200 dark:hover:bg-neutral-700">
                            <span class="material-symbols-outlined text-base">edit</span>
                            Modo Edición
                        </button>
                    </div>
                    <div class="flex items-center gap-4">
                        <button class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg font-semibold text-sm hover:bg-primary/90 transition-colors shadow-lg shadow-primary/20">
                            <span class="material-symbols-outlined text-lg">save</span>
                            Guardar Distribución
                        </button>
                        <div class="w-10 h-10 rounded-full bg-cover bg-center border-2 border-primary" style="background-image: url('https://i.pravatar.cc/150?u=a042581f4e29026704d')"></div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 flex overflow-hidden">
            <div class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                <div class="max-w-screen-2xl mx-auto space-y-6">
                    <h2 class="text-3xl font-extrabold text-neutral-900 dark:text-white">Mapa del Almacén</h2>
                    <p class="text-neutral-700 dark:text-neutral-300 -mt-4">Seleccione o pinte las celdas para organizar el espacio.</p>

                    <!-- Stats -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <div class="bg-white dark:bg-neutral-800/50 p-4 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm flex items-center gap-4">
                            <div class="p-3 bg-success/10 rounded-lg text-success"><span class="material-symbols-outlined">check_circle</span></div>
                            <div><p class="text-sm text-neutral-700 dark:text-neutral-300">CELDAS VACÍAS</p><p class="text-2xl font-bold">1,420</p></div>
                        </div>
                        <div class="bg-white dark:bg-neutral-800/50 p-4 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm flex items-center gap-4">
                            <div class="p-3 bg-warning/10 rounded-lg text-warning"><span class="material-symbols-outlined">inventory</span></div>
                            <div><p class="text-sm text-neutral-700 dark:text-neutral-300">CELDAS PARCIALES</p><p class="text-2xl font-bold">845</p></div>
                        </div>
                        <div class="bg-white dark:bg-neutral-800/50 p-4 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm flex items-center gap-4">
                            <div class="p-3 bg-danger/10 rounded-lg text-danger"><span class="material-symbols-outlined">cancel</span></div>
                            <div><p class="text-sm text-neutral-700 dark:text-neutral-300">CELDAS LLENAS</p><p class="text-2xl font-bold">3,235</p></div>
                        </div>
                        <div class="bg-white dark:bg-neutral-800/50 p-4 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm flex items-center gap-4">
                            <div class="p-3 bg-primary/10 rounded-lg text-primary"><span class="material-symbols-outlined">local_shipping</span></div>
                            <div><p class="text-sm text-neutral-700 dark:text-neutral-300">ZONA DE INGRESO</p><p class="text-2xl font-bold">12 <span class="text-base">Muelles</span></p></div>
                        </div>
                    </div>

                    <!-- Warehouse Map -->
                    <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                        <div class="flex justify-between items-center mb-4">
                            <div class="flex items-center gap-6">
                                <div class="flex items-center gap-2"><span class="w-4 h-4 rounded-full bg-success"></span><span class="text-sm">Vacío</span></div>
                                <div class="flex items-center gap-2"><span class="w-4 h-4 rounded-full bg-warning"></span><span class="text-sm">Parcial</span></div>
                                <div class="flex items-center gap-2"><span class="w-4 h-4 rounded-full bg-danger"></span><span class="text-sm">Lleno</span></div>
                            </div>
                            <div class="flex items-center gap-2">
                                <button class="p-2 rounded-full hover:bg-neutral-200 dark:hover:bg-neutral-700"><span class="material-symbols-outlined">zoom_in</span></button>
                                <button class="p-2 rounded-full hover:bg-neutral-200 dark:hover:bg-neutral-700"><span class="material-symbols-outlined">zoom_out</span></button>
                            </div>
                        </div>
                        <div class="grid grid-cols-16 gap-1 text-white text-xs font-bold text-center">
                            <div class="p-2 rounded bg-primary border-2 border-blue-300">A1</div>
                            <div class="p-2 rounded bg-danger">A2</div>
                            <div class="p-2 rounded bg-warning">A3</div>
                            <div class="p-2 rounded bg-success">A4</div>
                            <div class="p-2 rounded bg-success">A5</div>
                            <div class="p-2 rounded bg-success">A6</div>
                            <div class="p-2 rounded bg-warning">A7</div>
                            <div class="p-2 rounded bg-danger">A8</div>
                            <div class="p-2 rounded bg-danger">A9</div>
                            <div class="p-2 rounded bg-danger">A10</div>
                            <div class="p-2 rounded bg-warning">A11</div>
                            <div class="p-2 rounded bg-success">A12</div>
                            <div class="p-2 rounded bg-success">A13</div>
                            <div class="p-2 rounded bg-success">A14</div>
                            <div class="p-2 rounded bg-success">A15</div>
                            <div class="p-2 rounded bg-success">A16</div>
                            
                            <div class="p-2 rounded bg-danger">B1</div>
                            <div class="p-2 rounded bg-danger">B2</div>
                            <div class="p-2 rounded bg-warning">B3</div>
                            <div class="p-2 rounded bg-success">B4</div>
                            <div class="p-2 rounded bg-success">B5</div>
                            <div class="p-2 rounded bg-success">B6</div>
                            <div class="p-2 rounded bg-danger">B7</div>
                            <div class="p-2 rounded bg-danger">B8</div>
                            <div class="p-2 rounded bg-danger">B9</div>
                            <div class="p-2 rounded bg-danger">B10</div>
                            <div class="p-2 rounded bg-warning">B11</div>
                            <div class="p-2 rounded bg-success">B12</div>
                            <div class="p-2 rounded bg-success">B13</div>
                            <div class="p-2 rounded bg-success">B14</div>
                            <div class="p-2 rounded bg-success">B15</div>
                            <div class="p-2 rounded bg-success">B16</div>

                            <div class="p-2 rounded bg-neutral-200 dark:bg-neutral-700"></div>
                            <div class="p-2 rounded bg-neutral-200 dark:bg-neutral-700"></div>
                            <div class="p-2 rounded bg-neutral-200 dark:bg-neutral-700"></div>
                            <div class="p-2 rounded bg-neutral-200 dark:bg-neutral-700"></div>
                            <div class="p-2 rounded bg-neutral-200 dark:bg-neutral-700"></div>
                            <div class="p-2 rounded bg-neutral-200 dark:bg-neutral-700"></div>
                            <div class="p-2 rounded bg-neutral-200 dark:bg-neutral-700"></div>
                            <div class="p-2 rounded bg-neutral-200 dark:bg-neutral-700"></div>
                            <div class="p-2 rounded bg-neutral-200 dark:bg-neutral-700"></div>
                            <div class="p-2 rounded bg-neutral-200 dark:bg-neutral-700"></div>
                            <div class="p-2 rounded bg-neutral-200 dark:bg-neutral-700"></div>
                            <div class="p-2 rounded bg-neutral-200 dark:bg-neutral-700"></div>
                            <div class="p-2 rounded bg-neutral-200 dark:bg-neutral-700"></div>
                            <div class="p-2 rounded bg-neutral-200 dark:bg-neutral-700"></div>
                            <div class="p-2 rounded bg-neutral-200 dark:bg-neutral-700"></div>
                            <div class="p-2 rounded bg-neutral-200 dark:bg-neutral-700"></div>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="text-center p-4 text-xs text-neutral-700 dark:text-neutral-300">
                ÚLTIMA ACTUALIZACIÓN: HACE 2 MINUTOS &nbsp;&nbsp; | &nbsp;&nbsp; USUARIO: OPERADOR ALMACÉN A
            </footer>
        </main>

        <!-- Details Sidebar -->
        <aside class="w-96 bg-white dark:bg-neutral-900 border-l border-neutral-200 dark:border-neutral-800 flex-shrink-0 flex flex-col">
            <div class="p-4 border-b border-neutral-200 dark:border-neutral-800 flex justify-between items-center">
                <div>
                    <p class="text-sm font-bold text-primary">SELECCIÓN ACTIVA</p>
                    <h3 class="text-xl font-bold">Ubicación A1</h3>
                    <p class="text-sm text-neutral-700 dark:text-neutral-300">Gestionar contenido de la celda</p>
                </div>
                <button class="p-2 rounded-full hover:bg-neutral-200 dark:hover:bg-neutral-700"><span class="material-symbols-outlined">close</span></button>
            </div>
            <div class="flex-1 p-6 space-y-6 overflow-y-auto">
                <div>
                    <label class="text-sm font-semibold">ESTADO ACTUAL</label>
                    <div class="mt-1 p-3 bg-danger/10 text-danger rounded-lg flex items-center gap-2">
                        <span class="material-symbols-outlined">error</span>
                        <div>
                            <p class="font-bold">Lleno (100%)</p>
                            <p class="text-xs">Capacidad máxima alcanzada.</p>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="text-sm font-semibold">ASIGNAR PRODUCTO</label>
                    <div class="mt-1">
                        <label for="sku" class="text-xs text-neutral-700 dark:text-neutral-300">Nombre o SKU</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-neutral-700 dark:text-neutral-300">search</span>
                            <input type="text" id="sku" class="w-full pl-10 pr-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:ring-primary focus:border-primary" placeholder="Ej: Electrónicos-042">
                        </div>
                    </div>
                     <div class="mt-4">
                        <label for="quantity" class="text-xs text-neutral-700 dark:text-neutral-300">Cantidad</label>
                        <input type="number" id="quantity" value="50" class="w-full py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:ring-primary focus:border-primary">
                    </div>
                    <div class="mt-4">
                        <label for="load-type" class="text-xs text-neutral-700 dark:text-neutral-300">Tipo de Carga</label>
                        <select id="load-type" class="w-full py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:ring-primary focus:border-primary">
                            <option>Pallet Estándar</option>
                            <option>Caja</option>
                            <option>Bulto</option>
                        </select>
                    </div>
                </div>
                <div class="space-y-2">
                    <button class="w-full py-2.5 bg-primary text-white rounded-lg font-semibold text-sm hover:bg-primary/90 shadow-lg shadow-primary/20">Actualizar Ubicación</button>
                    <button class="w-full py-2.5 bg-white dark:bg-neutral-800 border border-neutral-300 dark:border-neutral-600 rounded-lg font-semibold text-sm hover:bg-neutral-100 dark:hover:bg-neutral-700">Ver Historial</button>
                </div>
                 <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-xl border border-blue-200 dark:border-blue-800 flex items-start gap-4">
                    <span class="material-symbols-outlined text-primary mt-1">info</span>
                    <div>
                        <p class="text-sm text-blue-800 dark:text-blue-200">Esta zona está designada para Alta Rotación. Procure no almacenar productos por más de 15 días.</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>

</body>
</html>

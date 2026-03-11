<!DOCTYPE html>
<html lang="es" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estado de Ocupación - WMS ZOFRATACNA</title>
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
        .progress-ring__circle {
            transition: stroke-dashoffset 0.35s;
            transform: rotate(-90deg);
            transform-origin: 50% 50%;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-neutral-900 dark:text-white">

    <!-- Header -->
    <header class="bg-white dark:bg-neutral-900/80 backdrop-blur-sm sticky top-0 z-40 border-b border-neutral-200 dark:border-neutral-700/50">
        <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-8">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white">
                            <span class="material-symbols-outlined">warehouse</span>
                        </div>
                        <h1 class="text-lg font-bold text-neutral-900 dark:text-white">WMS ZOFRATACNA</h1>
                    </div>
                    <nav class="hidden md:flex gap-6">
                        <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Dashboard</a>
                        <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Almacén</a>
                        <a href="#" class="text-sm font-bold text-primary border-b-2 border-primary">Reportes</a>
                        <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Ajustes</a>
                    </nav>
                </div>
                <div class="flex items-center gap-4">
                    <button class="p-2 rounded-full hover:bg-neutral-200 dark:hover:bg-neutral-700">
                        <span class="material-symbols-outlined">notifications</span>
                    </button>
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
                    <h2 class="text-3xl font-extrabold text-neutral-900 dark:text-white">Estado de Ocupación</h2>
                    <p class="text-neutral-700 dark:text-neutral-300 mt-1">Capacidad operativa de ZOFRATACNA en tiempo real.</p>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <button class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-neutral-700 border border-neutral-300 dark:border-neutral-600 rounded-lg font-semibold text-sm hover:bg-neutral-100 dark:hover:bg-neutral-600 transition-colors">
                        <span class="material-symbols-outlined text-lg">download</span>
                        Exportar PDF
                    </button>
                    <button class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg font-semibold text-sm hover:bg-primary/90 transition-colors shadow-lg shadow-primary/20">
                        <span class="material-symbols-outlined text-lg">refresh</span>
                        Actualizar
                    </button>
                </div>
            </div>

            <!-- Dashboard Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Visual Capacity Summary -->
                <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm flex flex-col items-center justify-center">
                    <h3 class="font-bold text-lg mb-4 self-start">Resumen Visual de Capacidad</h3>
                    <div class="relative w-48 h-48">
                        <svg class="w-full h-full" viewBox="0 0 36 36">
                            <path class="text-neutral-200 dark:text-neutral-700" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke-width="3"></path>
                            <path class="text-primary progress-ring__circle" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke-width="3" stroke-dasharray="73, 100" stroke-dashoffset="0"></path>
                        </svg>
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-center">
                            <span class="text-4xl font-extrabold">73%</span>
                            <span class="block text-sm text-neutral-700 dark:text-neutral-300">OCUPADO</span>
                        </div>
                    </div>
                    <div class="flex justify-center gap-8 mt-4 text-sm">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-primary"></span>
                            <span>Ocupado (120)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-neutral-200 dark:bg-neutral-700"></span>
                            <span>Libre (45)</span>
                        </div>
                    </div>
                </div>

                <!-- Storage Trend -->
                <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                    <h3 class="font-bold text-lg mb-2">Tendencia de Almacenamiento</h3>
                    <p class="text-sm text-neutral-700 dark:text-neutral-300 mb-6">Comparativa respecto a la semana pasada</p>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-sm font-semibold mb-1">
                                <span>Ubicaciones Ocupadas</span>
                                <span>73%</span>
                            </div>
                            <div class="w-full bg-neutral-200 dark:bg-neutral-700 rounded-full h-2.5">
                                <div class="bg-primary h-2.5 rounded-full" style="width: 73%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm font-semibold mb-1">
                                <span>Capacidad de Reserva</span>
                                <span>27%</span>
                            </div>
                            <div class="w-full bg-neutral-200 dark:bg-neutral-700 rounded-full h-2.5">
                                <div class="bg-success h-2.5 rounded-full" style="width: 27%"></div>
                            </div>
                        </div>
                    </div>
                    <hr class="my-6 border-neutral-200 dark:border-neutral-700">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-primary/10 rounded-lg text-primary">
                            <span class="material-symbols-outlined">trending_up</span>
                        </div>
                        <div>
                            <div class="font-semibold">Eficiencia de Espacio</div>
                            <div class="text-sm text-neutral-700 dark:text-neutral-300">El uso aumentó un 2% hoy</div>
                        </div>
                    </div>
                </div>

                <!-- KPI Cards -->
                <div class="lg:col-span-3 grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                        <div class="text-sm font-semibold text-neutral-700 dark:text-neutral-300 uppercase flex items-center gap-2"><span class="material-symbols-outlined">storage</span>CAPACIDAD TOTAL</div>
                        <div class="text-5xl font-extrabold mt-2">165</div>
                        <div class="text-sm text-neutral-700 dark:text-neutral-300">Slots configurados</div>
                    </div>
                    <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-primary/50 shadow-sm border-l-4 border-l-primary">
                        <div class="text-sm font-semibold text-neutral-700 dark:text-neutral-300 uppercase flex items-center gap-2"><span class="material-symbols-outlined">grid_view</span>UBICACIONES LLENAS</div>
                        <div class="text-5xl font-extrabold mt-2">120</div>
                        <div class="text-sm text-danger flex items-center gap-1"><span class="material-symbols-outlined text-base">arrow_upward</span>+3 nuevas hoy</div>
                    </div>
                    <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-success/50 shadow-sm border-l-4 border-l-success">
                        <div class="text-sm font-semibold text-neutral-700 dark:text-neutral-300 uppercase flex items-center gap-2"><span class="material-symbols-outlined text-success">check_circle</span>UBICACIONES DISPONIBLES</div>
                        <div class="text-5xl font-extrabold mt-2">45</div>
                        <div class="text-sm text-success flex items-center gap-1"><span class="material-symbols-outlined text-base">info</span>Listo para recepción</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 py-4 border-t border-neutral-200 dark:border-neutral-700/50">
        <p class="text-center text-xs text-neutral-700 dark:text-neutral-300">
            ÚLTIMA SINCRONIZACIÓN: 24 MAY 2024 - 14:22:10 • WMS ZOFRATACNA V2.4
        </p>
    </footer>

</body>
</html>

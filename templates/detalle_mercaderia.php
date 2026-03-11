<!DOCTYPE html>
<html lang="es" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Mercadería - WMS ZOFRATACNA</title>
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
            </div>
        </div>
        <nav class="flex-1 px-2 py-4 space-y-1">
            <p class="px-4 text-xs font-semibold text-neutral-700 dark:text-neutral-400 uppercase">MENÚ PRINCIPAL</p>
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-neutral-700 dark:text-neutral-300 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800">
                <span class="material-symbols-outlined">home</span>
                Vista General
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-neutral-700 dark:text-neutral-300 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800">
                <span class="material-symbols-outlined">map</span>
                Mapa del Almacén
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-white bg-primary rounded-lg font-semibold shadow-md">
                <span class="material-symbols-outlined">inventory_2</span>
                Inventario
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-neutral-700 dark:text-neutral-300 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800">
                <span class="material-symbols-outlined">input</span>
                Ingresos
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-neutral-700 dark:text-neutral-300 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-800">
                <span class="material-symbols-outlined">output</span>
                Despachos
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
                    <nav class="hidden md:flex gap-6">
                        <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Panel Control</a>
                        <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Mapa del Almacén</a>
                        <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Contabilidad</a>
                    </nav>
                    <div class="flex items-center gap-4">
                         <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-neutral-700 dark:text-neutral-300">search</span>
                            <input type="text" class="w-64 pl-10 pr-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:ring-primary focus:border-primary" placeholder="Buscar SKU o Manifiesto...">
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
                            <a href="#" class="hover:text-primary">Inicio</a>
                            <span>/</span>
                            <a href="#" class="hover:text-primary">Inventario</a>
                            <span>/</span>
                            <span class="text-neutral-900 dark:text-white">Detalle de Mercadería</span>
                        </nav>
                        <h2 class="text-3xl font-extrabold text-neutral-900 dark:text-white mt-2">Detalle de Mercadería y Manifiesto</h2>
                        <div class="flex items-center gap-4 mt-2">
                            <span class="px-2 py-1 text-xs font-semibold bg-primary/10 text-primary rounded-full">UBICACIÓN: A-01-05</span>
                            <span class="px-2 py-1 text-xs font-semibold bg-success/10 text-success rounded-full">ESTADO: VERIFICADO</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-neutral-700 border border-neutral-300 dark:border-neutral-600 rounded-lg font-semibold text-sm hover:bg-neutral-100 dark:hover:bg-neutral-600 transition-colors">
                            <span class="material-symbols-outlined text-lg">print</span>
                            Imprimir Etiqueta
                        </button>
                        <button class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg font-semibold text-sm hover:bg-primary/90 transition-colors shadow-lg shadow-primary/20">
                            <span class="material-symbols-outlined text-lg">edit</span>
                            Editar Datos
                        </button>
                    </div>
                </div>

                <!-- Data Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm flex justify-between items-center">
                        <div>
                            <p class="text-sm font-semibold text-neutral-700 dark:text-neutral-300 uppercase">NÚMERO DE INGRESO</p>
                            <p class="text-2xl font-bold font-mono mt-1">ING-2024-08942</p>
                        </div>
                        <span class="material-symbols-outlined text-neutral-400 cursor-help">help</span>
                    </div>
                    <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm flex justify-between items-center">
                        <div>
                            <p class="text-sm font-semibold text-neutral-700 dark:text-neutral-300 uppercase">NÚMERO DE MANIFIESTO</p>
                            <p class="text-2xl font-bold font-mono mt-1">MAN-ZO-4421-B</p>
                        </div>
                        <span class="material-symbols-outlined text-neutral-400 cursor-help">help</span>
                    </div>
                    <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm flex justify-between items-center">
                        <div>
                            <p class="text-sm font-semibold text-neutral-700 dark:text-neutral-300 uppercase">CÓDIGO SKU (BASE DE DATOS)</p>
                            <p class="text-2xl font-bold font-mono mt-1">ELEC-SM-2024-XP4</p>
                        </div>
                        <span class="material-symbols-outlined text-neutral-400 cursor-help">help</span>
                    </div>
                    <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm flex justify-between items-center">
                        <div>
                            <p class="text-sm font-semibold text-neutral-700 dark:text-neutral-300 uppercase">CANTIDAD EN UBICACIÓN</p>
                            <p class="text-2xl font-bold mt-1">150 <span class="text-base font-medium text-neutral-700 dark:text-neutral-300">Unidades</span></p>
                        </div>
                        <span class="material-symbols-outlined text-neutral-400 cursor-help">help</span>
                    </div>
                </div>

                <!-- Product Description -->
                <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                     <div class="flex justify-between items-start">
                        <h3 class="text-sm font-semibold text-neutral-700 dark:text-neutral-300 uppercase">DESCRIPCIÓN DETALLADA DEL PRODUCTO</h3>
                        <span class="material-symbols-outlined text-neutral-400 cursor-help">help</span>
                    </div>
                    <p class="mt-2 text-neutral-700 dark:text-neutral-200 leading-relaxed">
                        Televisores LED de 55 pulgadas - Marca Genérica - Resolución 4K UHD. Embalaje original reforzado. Lote importado vía Puerto de Ilo. Fragilidad: Alta. Requiere manipulación con montacargas de uñas protegidas.
                    </p>
                </div>

                <!-- Security Observation -->
                <div class="bg-warning/10 p-4 rounded-xl border border-warning/20 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-warning">warning</span>
                        <div>
                            <h4 class="font-bold text-warning">Observación de Seguridad</h4>
                            <p class="text-sm text-warning/80">Este producto requiere control de temperatura ambiente (máx 25°C).</p>
                        </div>
                    </div>
                    <a href="#" class="text-sm font-semibold text-warning hover:underline whitespace-nowrap">Ver protocolos de seguridad</a>
                </div>
            </div>
        </main>
        
        <footer class="text-center p-4 text-xs text-neutral-700 dark:text-neutral-300 border-t border-neutral-200 dark:border-neutral-800">
            OPERADOR: JUAN PÉREZ - SEDE TACNA &nbsp;&nbsp; | &nbsp;&nbsp; ÚLTIMA SINCRONIZACIÓN: HOY, 15:10:45 &nbsp;&nbsp; | &nbsp;&nbsp; CONSOLA DE OPERADOR LOGÍSTICO ZOFRATACNA
        </footer>
    </div>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="es" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Registro - WMS ZOFRATACNA</title>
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
                    <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white">
                        <span class="material-symbols-outlined">warehouse</span>
                    </div>
                    <h1 class="text-lg font-bold text-neutral-900 dark:text-white">WMS ZOFRATACNA</h1>
                </div>
                <nav class="hidden md:flex gap-6">
                    <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Dashboard</a>
                    <a href="#" class="text-sm font-bold text-primary border-b-2 border-primary">Ingresos</a>
                    <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Salidas</a>
                    <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Reportes</a>
                </nav>
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-cover bg-center" style="background-image: url('https://i.pravatar.cc/150?u=a042581f4e29026704d')"></div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-screen-lg mx-auto p-4 sm:p-6 lg:p-8">
        <div class="space-y-8">
            <!-- Progress Bar -->
            <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                <div class="flex justify-between items-center">
                    <p class="font-semibold">Paso 3: Confirmación y Cierre de Registro</p>
                    <span class="px-2 py-1 text-xs font-bold bg-success text-white rounded-full">COMPLETADO</span>
                </div>
                <div class="flex items-center gap-4 mt-2">
                    <div class="w-full bg-neutral-200 dark:bg-neutral-700 rounded-full h-2.5">
                        <div class="bg-success h-2.5 rounded-full" style="width: 100%"></div>
                    </div>
                    <span class="text-sm font-bold text-success">100%</span>
                </div>
            </div>

            <div class="text-center">
                <div class="mx-auto w-16 h-16 bg-success/10 text-success rounded-full flex items-center justify-center">
                    <span class="material-symbols-outlined text-4xl">check_circle</span>
                </div>
                <h2 class="text-3xl font-extrabold text-neutral-900 dark:text-white mt-4">Ingreso Registrado con Éxito</h2>
                <p class="text-neutral-700 dark:text-neutral-300 mt-1">El manifiesto y su mercadería han sido registrados y ubicados en el almacén.</p>
            </div>

            <!-- Confirmation Details -->
            <div class="bg-white dark:bg-neutral-800/50 p-8 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                    <div class="space-y-1">
                        <p class="text-neutral-700 dark:text-neutral-400">NÚMERO DE INGRESO</p>
                        <p class="font-semibold text-lg">ING-2024-08942</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-neutral-700 dark:text-neutral-400">NÚMERO DE MANIFIESTO</p>
                        <p class="font-semibold text-lg">MAN-ZO-4421-B</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-neutral-700 dark:text-neutral-400">CLIENTE</p>
                        <p class="font-semibold">Importaciones Globales S.A.C.</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-neutral-700 dark:text-neutral-400">CANTIDAD TOTAL</p>
                        <p class="font-semibold">45 Unidades</p>
                    </div>
                </div>
                <div class="border-t border-neutral-200 dark:border-neutral-700 pt-6">
                    <p class="text-neutral-700 dark:text-neutral-400 text-sm">UBICACIONES ASIGNADAS</p>
                    <div class="mt-2 space-y-2">
                        <div class="flex items-center gap-2 font-mono text-xs">
                            <span class="px-2 py-1 bg-neutral-200 dark:bg-neutral-700 rounded">A6</span>
                            <span class="px-2 py-1 bg-neutral-200 dark:bg-neutral-700 rounded">A7</span>
                            <span class="px-2 py-1 bg-neutral-200 dark:bg-neutral-700 rounded">B2</span>
                            <span class="px-2 py-1 bg-neutral-200 dark:bg-neutral-700 rounded">B3</span>
                            <span class="px-2 py-1 bg-neutral-200 dark:bg-neutral-700 rounded">B6</span>
                            <span class="px-2 py-1 bg-neutral-200 dark:bg-neutral-700 rounded">B7</span>
                            <span class="px-2 py-1 bg-neutral-200 dark:bg-neutral-700 rounded">D1</span>
                            <span class="px-2 py-1 bg-neutral-200 dark:bg-neutral-700 rounded">D2</span>
                            <span class="px-2 py-1 bg-neutral-200 dark:bg-neutral-700 rounded">E7</span>
                            <span class="px-2 py-1 bg-neutral-200 dark:bg-neutral-700 rounded">E8</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="text-center pt-4 space-x-4">
                <button class="px-6 py-3 bg-white dark:bg-neutral-700 border border-neutral-300 dark:border-neutral-600 rounded-lg font-semibold text-sm hover:bg-neutral-100 dark:hover:bg-neutral-600 transition-colors">
                    Ver Detalle del Ingreso
                </button>
                <button class="px-6 py-3 bg-primary text-white rounded-lg font-semibold text-sm hover:bg-primary/90 transition-colors shadow-lg shadow-primary/20 flex items-center justify-center gap-2 mx-auto">
                    <span class="material-symbols-outlined">add</span>
                    Registrar Nuevo Ingreso
                </button>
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

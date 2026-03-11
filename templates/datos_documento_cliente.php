<!DOCTYPE html>
<html lang="es" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos del Documento y Cliente - WMS ZOFRATACNA</title>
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
                <div class="flex items-center gap-8">
                    <h1 class="text-lg font-bold text-neutral-900 dark:text-white">ZOFRATACNA WMS</h1>
                </div>
                <nav class="hidden md:flex gap-6">
                    <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Dashboard</a>
                    <a href="#" class="text-sm font-bold text-primary border-b-2 border-primary">Ingresos</a>
                    <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Salidas</a>
                    <a href="#" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 hover:text-primary dark:hover:text-primary transition-colors">Inventario</a>
                </nav>
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-cover bg-center" style="background-image: url('https://i.pravatar.cc/150?u=a042581f4e29026704d')"></div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-screen-md mx-auto p-4 sm:p-6 lg:p-8">
        <div class="space-y-8">
            <!-- Progress Bar -->
            <div class="bg-white dark:bg-neutral-800/50 p-6 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm">
                <p class="font-semibold">Paso 1 de 3: Aduana</p>
                <div class="flex items-center gap-4 mt-2">
                    <div class="w-full bg-neutral-200 dark:bg-neutral-700 rounded-full h-2.5">
                        <div class="bg-primary h-2.5 rounded-full" style="width: 33%"></div>
                    </div>
                    <span class="text-sm font-bold text-primary">33% completado</span>
                </div>
                <p class="text-sm text-neutral-700 dark:text-neutral-300 mt-2">Siguiente: Selección de Ubicación en Almacén</p>
            </div>

            <!-- Form Section -->
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-neutral-900 dark:text-white">Datos del Documento y Cliente</h2>
                <p class="text-neutral-700 dark:text-neutral-300 mt-1">Complete la información del manifiesto y cliente para iniciar el registro de ingreso.</p>
            </div>

            <div class="bg-white dark:bg-neutral-800/50 p-8 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm space-y-6">
                <div>
                    <label for="client-name" class="text-sm font-semibold">Nombre del Cliente / Empresa</label>
                    <div class="relative mt-1">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-neutral-700 dark:text-neutral-300">search</span>
                        <input type="text" id="client-name" class="w-full pl-10 pr-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:ring-primary focus:border-primary" placeholder="Buscar empresa o cliente por RUC o Razón Social...">
                    </div>
                    <p class="text-xs text-neutral-700 dark:text-neutral-400 mt-1">Tip: Puede buscar por número de RUC para mayor precisión.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="manifest-number" class="text-sm font-semibold">Número de Manifiesto</label>
                        <input type="text" id="manifest-number" class="w-full mt-1 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:ring-primary focus:border-primary" placeholder="EJ: 2023-123-MAN">
                    </div>
                    <div>
                        <label for="entry-number" class="text-sm font-semibold">Número de Ingreso</label>
                        <input type="text" id="entry-number" class="w-full mt-1 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:ring-primary focus:border-primary" placeholder="EJ: ING-00456">
                    </div>
                </div>

                <div>
                    <label for="customs-doc" class="text-sm font-semibold">Documento Aduanero (DAM / DUA)</label>
                    <div class="relative mt-1">
                        <input type="text" id="customs-doc" class="w-full pr-10 pl-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-neutral-800 focus:ring-primary focus:border-primary" placeholder="Ingrese el código del documento aduanero">
                        <button class="absolute right-2 top-1/2 -translate-y-1/2 p-1 rounded-full hover:bg-neutral-200 dark:hover:bg-neutral-700">
                            <span class="material-symbols-outlined">content_paste</span>
                        </button>
                    </div>
                </div>

                <div class="text-center pt-4">
                    <button class="w-full max-w-xs mx-auto py-3 bg-primary text-white rounded-lg font-semibold text-sm hover:bg-primary/90 transition-colors shadow-lg shadow-primary/20 flex items-center justify-center gap-2">
                        Continuar a Selección de Ubicación
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                    <p class="text-xs text-neutral-700 dark:text-neutral-400 mt-2">Al continuar, los datos se guardarán temporalmente como borrador.</p>
                </div>
            </div>

            <!-- Help Section -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                <div class="bg-white dark:bg-neutral-800/50 p-4 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary mt-1">description</span>
                    <div>
                        <h4 class="font-bold">¿QUÉ ES EL MANIFIESTO?</h4>
                        <p class="text-neutral-700 dark:text-neutral-300">Es el documento que ampara el transporte de mercancías ante la aduana.</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-neutral-800/50 p-4 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary mt-1">person_search</span>
                    <div>
                        <h4 class="font-bold">BÚSQUEDA RÁPIDA</h4>
                        <p class="text-neutral-700 dark:text-neutral-300">Puede buscar clientes escribiendo solo los últimos 4 dígitos del RUC.</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-neutral-800/50 p-4 rounded-xl border border-neutral-200 dark:border-neutral-700/50 shadow-sm flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary mt-1">help</span>
                    <div>
                        <h4 class="font-bold">¿NECESITA AYUDA?</h4>
                        <p class="text-neutral-700 dark:text-neutral-300">Contacte al soporte técnico de ZOFRATACNA al anexo 405.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 py-4 border-t border-neutral-200 dark:border-neutral-700/50">
        <p class="text-center text-xs text-neutral-700 dark:text-neutral-300">
            © 2024 ZOFRATACNA. Sistema de Gestión de Almacén (WMS). Todos los derechos reservados.
        </p>
    </footer>

</body>
</html>

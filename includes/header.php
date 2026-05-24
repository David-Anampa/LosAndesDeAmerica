<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../session_check.php';
$current_page = basename($_SERVER['PHP_SELF']);
$is_admin = ($session_rol === 'admin');
?>
<!DOCTYPE html>
<!-- Theme class applied immediately via inline script below to avoid flash of unstyled content -->
<html lang="es" data-theme="light" id="html-root">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : "Control de Almacén | Los Andes de América"; ?></title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#1162d4",
                        "primary-hover": "#0f55b8",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101822",
                    },
                    fontFamily: {
                        "display": ["Public Sans", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <!-- Apply saved theme immediately before render to avoid FOUC -->
    <script>
        (function() {
            var saved = localStorage.getItem('theme');
            var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
</head>
<body class="bg-background-light dark:bg-[#0c121a] text-[#111418] dark:text-white min-h-screen">
<div class="flex flex-col min-h-screen">
<!-- TopNavBar -->
<header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-[#dbe0e6] dark:border-gray-800 bg-white dark:bg-[#101822] px-6 py-3 sticky top-0 z-50">
    <div class="flex items-center gap-8">
        <a href="<?php echo $is_admin ? 'admin_inicio.php' : 'dashboard.php'; ?>" class="flex items-center gap-3 text-primary">
            <div class="h-10 w-24 flex items-center justify-center overflow-hidden">
                <img src="assets/logo.png" alt="Los Andes de América Logo" class="h-full w-full object-contain">
            </div>
            <!-- Title text visible on desktop, hidden on mobile -->
            <h2 class="text-[#111418] dark:text-white text-lg font-extrabold leading-tight tracking-tight hidden sm:block">Los Andes de América E.I.R.L.</h2>
        </a>
    </div>
    
    <div class="flex flex-1 justify-end gap-6 items-center">
        <!-- Theme Toggle Switcher -->
        <div class="theme-toggle-container">
            <div class="theme-switch" id="theme-switch" aria-label="Cambiar tema" role="button" tabindex="0">
                <div class="theme-switch-icons">
                    <span class="material-symbols-outlined light-icon">light_mode</span>
                    <span class="material-symbols-outlined dark-icon">dark_mode</span>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex gap-2 border-l border-[#dbe0e6] dark:border-gray-800 pl-6">
            <button class="flex items-center justify-center rounded-lg h-10 w-10 bg-[#f0f2f4] dark:bg-gray-800 text-[#111418] dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors" aria-label="Notificaciones">
                <span class="material-symbols-outlined">notifications</span>
            </button>
            <button class="flex items-center justify-center rounded-lg h-10 w-10 bg-[#f0f2f4] dark:bg-gray-800 text-[#111418] dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors" aria-label="Configuración">
                <span class="material-symbols-outlined">settings</span>
            </button>
        </div>
        
        <!-- User Profile Avatar -->
        <div class="flex items-center gap-3 border-l border-[#dbe0e6] dark:border-gray-800 pl-6">
            <div class="hidden lg:flex flex-col text-right">
                <span class="text-xs font-bold text-[#111418] dark:text-white"><?php echo htmlspecialchars($session_nombre); ?></span>
                <span class="text-[9px] text-[#617289] font-bold uppercase tracking-wide"><?php echo $is_admin ? 'Administrador' : 'Almacenero'; ?></span>
            </div>
            <!-- Session Avatar -->
            <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10 border-2 border-white dark:border-gray-700 shadow-sm"
                 data-alt="Avatar de <?php echo htmlspecialchars($session_nombre); ?>"
                 style="background-image: url('<?php echo htmlspecialchars($session_avatar ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80'); ?>');"></div>
        </div>
    </div>
</header>
<div class="flex flex-1">

<?php
/**
 * Login Controller - Los Andes de América E.I.R.L.
 * Autenticación real con MySQL/MariaDB via PDO.
 */

if (session_status() === PHP_SESSION_NONE) session_start();

// Si ya tiene sesión activa, redirigir según su rol
if (isset($_SESSION['user'])) {
    $dest = ($_SESSION['user']['rol'] === 'admin') ? 'admin_inicio.php' : 'dashboard.php';
    header("Location: {$dest}");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Los Andes de América</title>
    <meta name="description" content="Portal de inicio de sesión seguro para el sistema de control de almacén de Los Andes de América E.I.R.L. en Zofratacna. Acceso restringido.">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <main class="app-container">
        <!-- Visual Showcase Panel (Desktop Split Screen) -->
        <section class="visual-pane" aria-label="Información de la plataforma">
            <div class="visual-content-top">
                <div class="visual-logo-fallback">
                    <span class="material-symbols-outlined">warehouse</span>
                </div>
                <div class="visual-brand-name">Los Andes de América</div>
            </div>

            <div class="visual-content-middle">
                <h2 class="visual-tagline">Almacenamiento y Depósito de Mercancías</h2>
                <p class="visual-desc">
                    Servicios de almacenamiento general, depósito de carga y control físico de inventarios en la Zona Franca de Tacna (Zofratacna). Custodia segura y confiable de sus productos y mercancías.
                </p>
                <div class="visual-stats">
                    <div class="stat-item">
                        <h4>Depósito</h4>
                        <p>Aduanero Autorizado</p>
                    </div>
                    <div class="stat-item">
                        <h4>Zofratacna</h4>
                        <p>Tacna, Perú</p>
                    </div>
                </div>
            </div>

            <div class="visual-content-bottom">
                <span>LOS ANDES DE AMERICA E.I.R.L.</span>
                <span>CONTROL DE ALMACÉN v2.1.0</span>
            </div>
        </section>

        <!-- Login Form Panel -->
        <section class="form-pane" aria-label="Formulario de Acceso">
            <!-- Theme Switcher (Top Right) -->
            <div class="theme-toggle-container">
                <div class="theme-switch" id="theme-switch" aria-label="Cambiar tema" role="button" tabindex="0">
                    <div class="theme-switch-icons">
                        <span class="material-symbols-outlined light-icon">light_mode</span>
                        <span class="material-symbols-outlined dark-icon">dark_mode</span>
                    </div>
                </div>
            </div>

            <!-- Login Form Canvas -->
            <div class="form-canvas">
                <div class="login-card" id="login-card">
                    
                    <!-- Content & Identity Header -->
                    <div class="card-header">
                        <div class="brand-logo-container">
                            <img alt="Los Andes de America Logo" class="brand-logo-img" src="assets/logo.png" onerror="this.style.display='none'; document.getElementById('logo-text').style.display='block';">
                            <!-- Typography logo fallback if URL is offline -->
                            <div id="logo-text" class="visual-brand-name" style="display:none; color:var(--primary); font-size:1.2rem; text-align:center; line-height:1.2;">
                                LOS ANDES <br><span style="font-weight:400; color:var(--text-primary)">DE AMÉRICA</span>
                            </div>
                        </div>
                        <h1 class="card-title" id="login-heading">CONSOLA DE ALMACÉN</h1>
                        <p class="card-subtitle">Los Andes de América E.I.R.L.</p>
                    </div>

                    <!-- Alerts Container -->
                    <div class="alert-container" id="alert-container">
                        <div class="alert-message error" id="alert-message">
                            <span class="material-symbols-outlined" id="alert-icon">error</span>
                            <span id="alert-text">Credenciales incorrectas. Intente nuevamente.</span>
                        </div>
                    </div>

                    <!-- Form -->
                    <form action="#" id="login-form" method="POST" novalidate>
                        
                        <!-- Username Field -->
                        <div class="form-group">
                            <div class="label-container">
                                <label class="form-label" for="username">Username / Email</label>
                            </div>
                            <div class="input-wrapper">
                                <input class="form-input" id="username" name="username" placeholder="operador@losandes.com" required type="text" autocomplete="username">
                                <span class="material-symbols-outlined input-icon">person</span>
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="form-group">
                            <div class="label-container">
                                <label class="form-label" for="password">Password</label>
                                <a class="forgot-link" href="#" id="forgot-password">¿Olvidó su contraseña?</a>
                            </div>
                            <div class="input-wrapper">
                                <input class="form-input" id="password" name="password" placeholder="••••••••••••" required type="password" autocomplete="current-password">
                                <span class="material-symbols-outlined input-icon">lock</span>
                                <button class="password-toggle" id="password-toggle-btn" type="button" aria-label="Mostrar contraseña">
                                    <span class="material-symbols-outlined" id="password-toggle-icon">visibility</span>
                                </button>
                            </div>
                        </div>

                        <!-- Remember Me Checkbox -->
                        <label class="remember-container" for="remember">
                            <input class="checkbox-native" id="remember" name="remember" type="checkbox">
                            <span class="checkbox-custom"></span>
                            <span class="remember-text">Recordar en esta terminal</span>
                        </label>

                        <!-- Sign In Button -->
                        <button class="submit-btn" id="submit-btn" type="submit">
                            <span class="btn-text">Ingresar</span>
                            <span class="material-symbols-outlined btn-icon">login</span>
                            <span class="spinner" aria-hidden="true"></span>
                        </button>
                    </form>

                    <!-- Security Banner -->
                    <div class="security-notice">
                        <p class="security-text">
                            Acceso restringido a personal autorizado.<br>
                        </p>
                    </div>

                </div>

                <!-- Footer Navigation -->
                <footer class="form-footer">
                    <a class="footer-link" href="#" target="_blank" rel="noopener">Soporte Técnico</a>
                    <a class="footer-link" href="#" target="_blank" rel="noopener">Manual de Usuario</a>
                    <a class="footer-link" href="#" target="_blank" rel="noopener">Políticas de Seguridad</a>
                </footer>

                <div class="console-signature">
                    LOS ANDES DE AMERICA | CONSOLA DE ALMACÉN ZOFRATACNA | ACCESO SEGURO
                </div>
            </div>
            
            <!-- Extra footer padding on mobile -->
            <div style="height: 1rem;"></div>
        </section>
    </main>

    <!-- Decorative Ambient Border Indicator -->
    <div class="ambient-border"></div>

    <script src="app.js"></script>
</body>
</html>

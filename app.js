document.addEventListener('DOMContentLoaded', () => {
    // DOM Elements
    const htmlElement = document.documentElement;
    const themeSwitch = document.getElementById('theme-switch');
    const loginForm = document.getElementById('login-form');
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    const passwordToggleBtn = document.getElementById('password-toggle-btn');
    const passwordToggleIcon = document.getElementById('password-toggle-icon');
    const submitBtn = document.getElementById('submit-btn');
    const loginCard = document.getElementById('login-card');
    const alertContainer = document.getElementById('alert-container');
    const alertText = document.getElementById('alert-text');
    const alertIcon = document.getElementById('alert-icon');
    const forgotPasswordLink = document.getElementById('forgot-password');

    // 1. Theme Management (Light / Dark)
    const initTheme = () => {
        const savedTheme = localStorage.getItem('theme');
        const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        
        if (savedTheme) {
            setTheme(savedTheme);
        } else if (systemPrefersDark) {
            setTheme('dark');
        } else {
            setTheme('light');
        }
    };

    const setTheme = (theme) => {
        // Toggle Tailwind's dark class (required for dark: utility classes)
        if (theme === 'dark') {
            htmlElement.classList.add('dark');
        } else {
            htmlElement.classList.remove('dark');
        }
        // Also update data-theme for our custom CSS variables (login page)
        htmlElement.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
        
        // Accessibility attributes
        if (themeSwitch) {
            themeSwitch.setAttribute('aria-checked', theme === 'dark');
        }
    };

    const toggleTheme = () => {
        const currentTheme = htmlElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        setTheme(newTheme);
    };

    if (themeSwitch) {
        themeSwitch.addEventListener('click', toggleTheme);
        
        // Accessibility: Support keyboard toggling
        themeSwitch.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleTheme();
            }
        });
    }

    initTheme();

    // 2. Password Visibility Toggle
    if (passwordToggleBtn && passwordInput && passwordToggleIcon) {
        passwordToggleBtn.addEventListener('click', () => {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            
            if (isPassword) {
                passwordInput.setAttribute('type', 'text');
                passwordToggleIcon.textContent = 'visibility_off';
                passwordToggleBtn.setAttribute('aria-label', 'Ocultar contraseña');
            } else {
                passwordInput.setAttribute('type', 'password');
                passwordToggleIcon.textContent = 'visibility';
                passwordToggleBtn.setAttribute('aria-label', 'Mostrar contraseña');
            }
        });
    }

    // 3. Parallax 3D Card Hover Effect (Desktop only)
    if (loginCard) {
        const handleCardTilt = (e) => {
            // Disable on mobile/tablet viewports
            if (window.innerWidth <= 868) {
                loginCard.style.transform = 'none';
                return;
            }

            const cardRect = loginCard.getBoundingClientRect();
            const cardWidth = cardRect.width;
            const cardHeight = cardRect.height;
            
            // Mouse coordinate relative to the center of the card
            const mouseX = e.clientX - cardRect.left - cardWidth / 2;
            const mouseY = e.clientY - cardRect.top - cardHeight / 2;
            
            // Degrees of rotation (max 6 degrees for smooth subtle feel)
            const rotateX = -(mouseY / (cardHeight / 2)) * 6;
            const rotateY = (mouseX / (cardWidth / 2)) * 6;
            
            loginCard.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        };

        const resetCardTilt = () => {
            loginCard.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(0)';
        };

        loginCard.addEventListener('mousemove', handleCardTilt);
        loginCard.addEventListener('mouseleave', resetCardTilt);
    }

    // 4. Alert Helper
    const showAlert = (message, type = 'error') => {
        if (!alertText || !alertContainer) return;
        alertText.textContent = message;
        
        const alertMsgEl = alertContainer.querySelector('.alert-message');
        
        if (alertMsgEl) {
            if (type === 'success') {
                alertMsgEl.className = 'alert-message success';
                if (alertIcon) alertIcon.textContent = 'check_circle';
            } else {
                alertMsgEl.className = 'alert-message error';
                if (alertIcon) alertIcon.textContent = 'error';
            }
        }
        
        alertContainer.style.display = 'block';
    };

    const hideAlert = () => {
        if (alertContainer) {
            alertContainer.style.display = 'none';
        }
    };

    // 5. Form Submission → Real Auth via api/auth.php
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAlert();

            const username = usernameInput ? usernameInput.value.trim() : '';
            const password = passwordInput ? passwordInput.value.trim() : '';

            if (!username || !password) {
                showAlert('Por favor, complete todos los campos.');
                triggerShake();
                return;
            }

            // Trigger loading state
            if (submitBtn) submitBtn.classList.add('loading');
            if (usernameInput) usernameInput.disabled = true;
            if (passwordInput) passwordInput.disabled = true;
            if (passwordToggleBtn) passwordToggleBtn.disabled = true;

            try {
                const response = await fetch('api/auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ username, password }),
                });

                const data = await response.json();

                if (data.success) {
                    showAlert(`¡Bienvenido, ${data.nombre}! Redirigiendo...`, 'success');
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 800);
                } else {
                    if (submitBtn) submitBtn.classList.remove('loading');
                    if (usernameInput) usernameInput.disabled = false;
                    if (passwordInput) passwordInput.disabled = false;
                    if (passwordToggleBtn) passwordToggleBtn.disabled = false;
                    showAlert(data.error || 'Credenciales incorrectas.');
                    triggerShake();
                }
            } catch (err) {
                if (submitBtn) submitBtn.classList.remove('loading');
                if (usernameInput) usernameInput.disabled = false;
                if (passwordInput) passwordInput.disabled = false;
                if (passwordToggleBtn) passwordToggleBtn.disabled = false;
                showAlert('Error de conexión con el servidor. Verifique que el servicio PHP esté activo.');
                triggerShake();
            }
        });
    }

    // Shake animation helper
    const triggerShake = () => {
        if (loginCard) {
            loginCard.classList.add('shake');
            // Remove shake class after animation finishes
            setTimeout(() => {
                loginCard.classList.remove('shake');
            }, 400);
        }
    };

    // 6. Forgot password interaction handler
    if (forgotPasswordLink) {
        forgotPasswordLink.addEventListener('click', (e) => {
            e.preventDefault();
            hideAlert();
            
            const username = usernameInput ? usernameInput.value.trim() : '';
            if (!username) {
                showAlert('Por favor, ingrese su nombre de usuario/correo primero para recuperar su contraseña.');
                if (usernameInput) usernameInput.focus();
                triggerShake();
            } else {
                showAlert(`Se ha enviado un enlace de recuperación a: ${username} (Simulado)`, 'success');
            }
        });
    }
});

<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Iniciar Sesión - On LincesConnect">
    <title>Iniciar Sesión - On LincesConnect</title>
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>
    <!-- Header Simple -->
    <header class="main-header">
        <div class="header-content">
            <a href="index.html" class="logo" style="text-decoration: none;">
                <svg class="logo-icon" width="50" height="50" viewBox="0 0 50 50" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M25 5L15 15L10 20L15 25L20 30L15 35L10 30L5 35L10 40L15 45L25 35L35 45L40 40L45 35L40 30L35 35L30 30L35 25L40 20L35 15L25 5Z"
                        fill="#00FF88" />
                    <circle cx="18" cy="20" r="2" fill="#1A1A1A" />
                    <circle cx="32" cy="20" r="2" fill="#1A1A1A" />
                </svg>
                <div class="logo-text">
                    <span class="logo-on">On Linces</span><span class="logo-connect">Connect</span>
                </div>
            </a>

            <nav class="header-nav">
                <a href="registro.html" class="session-button"
                    style="padding: 0.75rem 1.5rem; text-decoration: none; font-size: 0.9rem;">
                    Crear Cuenta
                </a>
            </nav>
        </div>
    </header>

    <!-- Login Form -->
    <div
        style="min-height: calc(100vh - 200px); display: flex; align-items: center; justify-content: center; padding: 2rem;">
        <div style="width: 100%; max-width: 450px;">

            <!-- Card de Login -->
            <div class="session-card" style="padding: 2.5rem;">
                <h1 class="section-title" style="text-align: center; margin-bottom: 0.5rem; font-size: 2rem;">Iniciar
                    Sesión</h1>
                <p style="text-align: center; color: var(--color-text-secondary); margin-bottom: 2rem;">
                    Accede a tu cuenta de On LincesConnect
                </p>

                <!-- Mensajes de error/éxito -->
                <?php if (isset($_GET['error'])): ?>
                    <div style="background-color: #ff4d4f; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center;">
                        <?= htmlspecialchars($_GET['error']) ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($_GET['msg'])): ?>
                    <div style="background-color: #52c41a; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center;">
                        <?= htmlspecialchars($_GET['msg']) ?>
                    </div>
                <?php endif; ?>

                <!-- Formulario -->
                <form id="loginForm" action="controllers/auth.php?accion=login" method="POST">

                    <!-- Email -->
                    <div style="margin-bottom: 1.5rem;">
                        <label
                            style="display: block; color: var(--color-text-primary); font-weight: 600; margin-bottom: 0.5rem;">
                            Correo Electrónico
                        </label>
                        <input type="email" name="email" class="search-input" placeholder="tu@email.com" required
                            style="width: 100%; padding: 0.875rem 1rem;">
                    </div>

                    <!-- Contraseña -->
                    <div style="margin-bottom: 1.5rem;">
                        <label
                            style="display: block; color: var(--color-text-primary); font-weight: 600; margin-bottom: 0.5rem;">
                            Contraseña
                        </label>
                        <input type="password" name="password" class="search-input" placeholder="••••••••" required
                            minlength="8" style="width: 100%; padding: 0.875rem 1rem;">
                    </div>

                    <!-- Recordarme -->
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" name="remember" style="cursor: pointer;">
                            <span style="color: var(--color-text-secondary); font-size: 0.9rem;">Recordarme</span>
                        </label>
                    </div>

                    <!-- Botón de Login -->
                    <button type="submit" class="session-button" style="width: 100%; margin-bottom: 1rem;">
                        <svg width="20" height="20" viewBox="0 0 20 20" style="margin-right: 0.5rem;">
                            <path d="M10 2L12 8L18 8L13 12L15 18L10 14L5 18L7 12L2 8L8 8L10 2Z" fill="#1A1A1A" />
                        </svg>
                        Iniciar Sesión
                    </button>
                </form>

            </div>

        </div>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <p>&copy; 2026 On LincesConnect. Todos los derechos reservados.</p>
    </footer>

</body>

</html>

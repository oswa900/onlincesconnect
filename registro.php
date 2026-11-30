<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Crear Cuenta - On LincesConnect">
    <title>Crear Cuenta - On LincesConnect</title>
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
                <a href="login.php" class="session-button"
                    style="padding: 0.75rem 1.5rem; text-decoration: none; font-size: 0.9rem;">
                    Iniciar Sesión
                </a>
            </nav>
        </div>
    </header>

    <!-- Registro Form -->
    <div
        style="min-height: calc(100vh - 200px); display: flex; align-items: center; justify-content: center; padding: 2rem 1rem;">
        <div style="width: 100%; max-width: 600px;">

            <!-- Card de Registro -->
            <div class="session-card" style="padding: 2.5rem;">
                <h1 class="section-title" style="text-align: center; margin-bottom: 0.5rem; font-size: 2rem;">Crear
                    Cuenta</h1>
                <p style="text-align: center; color: var(--color-text-secondary); margin-bottom: 2rem;">
                    Únete a nuestra comunidad de aprendizaje
                </p>

                <!-- Mensajes de error/éxito -->
                <?php if (isset($_GET['error'])): ?>
                    <div style="background-color: #ff4d4f; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center;">
                        <?= htmlspecialchars($_GET['error']) ?>
                    </div>
                <?php endif; ?>

                <!-- Formulario -->
                <form id="registerForm" action="controllers/registro.php" method="POST">

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">

                        <!-- Nombre Completo -->
                        <div style="grid-column: 1 / -1;">
                            <label
                                style="display: block; color: var(--color-text-primary); font-weight: 600; margin-bottom: 0.5rem;">
                                Nombre Completo *
                            </label>
                            <input type="text" name="full_name" class="search-input" placeholder="Juan Pérez López" required
                                style="width: 100%; padding: 0.875rem 1rem;" value="<?= htmlspecialchars($_GET['name'] ?? '') ?>">
                        </div>

                        <!-- Email -->
                        <div style="grid-column: 1 / -1;">
                            <label
                                style="display: block; color: var(--color-text-primary); font-weight: 600; margin-bottom: 0.5rem;">
                                Correo Electrónico *
                            </label>
                            <input type="email" name="email" class="search-input" placeholder="tu@ejemplo.com" required
                                style="width: 100%; padding: 0.875rem 1rem;" value="<?= htmlspecialchars($_GET['email'] ?? '') ?>">
                        </div>

                        <!-- Contraseña -->
                        <div>
                            <label
                                style="display: block; color: var(--color-text-primary); font-weight: 600; margin-bottom: 0.5rem;">
                                Contraseña *
                            </label>
                            <input type="password" name="password" class="search-input"
                                placeholder="Mínimo 8 caracteres" required minlength="8"
                                style="width: 100%; padding: 0.875rem 1rem;">
                        </div>

                        <!-- Confirmar Contraseña -->
                        <div>
                            <label
                                style="display: block; color: var(--color-text-primary); font-weight: 600; margin-bottom: 0.5rem;">
                                Confirmar Contraseña *
                            </label>
                            <input type="password" name="confirm_password" class="search-input"
                                placeholder="Repite tu contraseña" required minlength="8"
                                style="width: 100%; padding: 0.875rem 1rem;">
                        </div>

                        <!-- Tipo de Usuario -->
                        <div style="grid-column: 1 / -1;">
                            <label
                                style="display: block; color: var(--color-text-primary); font-weight: 600; margin-bottom: 0.5rem;">
                                ¿Cómo te quieres registrar? *
                            </label>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                <!-- Estudiante -->
                                <label class="nav-item"
                                    style="cursor: pointer; display: flex; flex-direction: column; align-items: center; padding: 1.5rem; position: relative;">
                                    <input type="radio" name="user_type" value="alumno" required
                                        style="position: absolute; inset: 0; opacity: 0; cursor: pointer;" checked>
                                    <svg width="40" height="40" viewBox="0 0 40 40" style="margin-bottom: 0.5rem;">
                                        <circle cx="20" cy="20" r="18" fill="none" stroke="#00FF88" stroke-width="2" />
                                        <circle cx="20" cy="15" r="5" fill="#00FF88" />
                                        <path d="M10 30C10 25 14 23 20 23C26 23 30 25 30 30" stroke="#00FF88"
                                            stroke-width="2" />
                                    </svg>
                                    <span class="nav-label">Estudiante</span>
                                    <p
                                        style="color: var(--color-text-muted); font-size: 0.85rem; text-align: center; margin-top: 0.5rem;">
                                        Quiero aprender
                                    </p>
                                </label>

                                <!-- Tutor -->
                                <label class="nav-item"
                                    style="cursor: pointer; display: flex; flex-direction: column; align-items: center; padding: 1.5rem; position: relative;">
                                    <input type="radio" name="user_type" value="tutor" required
                                        style="position: absolute; inset: 0; opacity: 0; cursor: pointer;">
                                    <svg width="40" height="40" viewBox="0 0 40 40" style="margin-bottom: 0.5rem;">
                                        <path d="M20 10L25 20L35 21L26 28L29 38L20 32L11 38L14 28L5 21L15 20L20 10Z"
                                            fill="none" stroke="#00FF88" stroke-width="2" />
                                    </svg>
                                    <span class="nav-label">Tutor</span>
                                    <p
                                        style="color: var(--color-text-muted); font-size: 0.85rem; text-align: center; margin-top: 0.5rem;">
                                        Quiero enseñar
                                    </p>
                                </label>
                            </div>
                        </div>

                        <!-- Términos y Condiciones -->
                        <div style="grid-column: 1 / -1;">
                            <label style="display: flex; align-items: start; gap: 0.75rem; cursor: pointer;">
                                <input type="checkbox" name="accept_terms" required
                                    style="margin-top: 0.25rem; cursor: pointer;">
                                <span style="color: var(--color-text-secondary); font-size: 0.9rem;">
                                    Acepto los <a href="#" style="color: var(--color-primary);">Términos y
                                        Condiciones</a>
                                    y la <a href="#" style="color: var(--color-primary);">Política de Privacidad</a> de
                                    On LincesConnect
                                </span>
                            </label>
                        </div>

                    </div>

                    <!-- Botón de Registro -->
                    <button type="submit" class="session-button"
                        style="width: 100%; margin-top: 1.5rem; margin-bottom: 1rem;">
                        Crear Cuenta
                    </button>
                    
                </form>

                <!-- Link a Login -->
                <p style="text-align: center; margin-top: 1.5rem; color: var(--color-text-secondary);">
                    ¿Ya tienes cuenta?
                    <a href="login.php" style="color: var(--color-primary); font-weight: 600; text-decoration: none;">
                        Inicia Sesión
                    </a>
                </p>
            </div>

        </div>
    </div>

</body>
</html>

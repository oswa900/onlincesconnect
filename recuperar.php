<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Recuperar Contraseña - On LincesConnect">
    <title>Recuperar Contraseña - On LincesConnect</title>
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>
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
                    style="padding: 0.75rem 1.5rem; text-decoration: none; font-size: 0.9rem; background: transparent; border: 2px solid #00FF88; color: #00FF88;">
                    Iniciar Sesión
                </a>
            </nav>
        </div>
    </header>

    <div style="min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 2rem;">
        <div style="width: 100%; max-width: 450px;">

            <div class="session-card">
                <div style="text-align: center; margin-bottom: 2rem;">
                    <h1 style="color: #00FF88; margin-bottom: 0.5rem;">Recuperar Contraseña</h1>
                    <p style="color: var(--color-text-secondary);">Ingresa tu correo institucional para recibir
                        instrucciones.</p>
                </div>
                
                <?php if (isset($_GET['error'])): ?>
                    <div style="background-color: #ff4d4f; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center;">
                        <?= htmlspecialchars($_GET['error']) ?>
                    </div>
                <?php endif; ?>

                <form action="controllers/recuperar.php?accion=solicitar" method="POST">
                    <div style="margin-bottom: 1.5rem;">
                        <label
                            style="display: block; color: var(--color-text-primary); margin-bottom: 0.5rem; font-weight: 600;">Correo
                            Electrónico</label>
                        <div style="position: relative;">
                            <input type="email" name="email" placeholder="tu@ejemplo.com" required
                                style="width: 100%; padding: 0.875rem 1rem 0.875rem 2.5rem; background: var(--color-bg-dark); border: 2px solid var(--color-bg-card); border-radius: 8px; color: var(--color-text-primary); font-size: 1rem;">
                            <svg width="20" height="20" viewBox="0 0 20 20"
                                style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%);">
                                <path
                                    d="M2.5 5.5L10 10.5L17.5 5.5M2.5 5.5V14.5C2.5 15.6046 3.39543 16.5 4.5 16.5H15.5C16.6046 16.5 17.5 15.6046 17.5 14.5V5.5M2.5 5.5C2.5 4.39543 3.39543 3.5 4.5 3.5H15.5C16.6046 3.5 17.5 4.39543 17.5 5.5"
                                    stroke="#808080" stroke-width="1.5" fill="none" />
                            </svg>
                        </div>
                    </div>

                    <button type="submit" class="session-button" style="width: 100%;">
                        Generar Enlace de Recuperación
                    </button>
                </form>

                <div style="text-align: center; margin-top: 1.5rem;">
                    <a href="login.php" style="color: var(--color-primary); text-decoration: none; font-size: 0.9rem;">
                        ← Volver al inicio de sesión
                    </a>
                </div>
            </div>

        </div>
    </div>

</body>
</html>

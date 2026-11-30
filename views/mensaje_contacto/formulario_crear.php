<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Mensaje - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">
<div class="container" style="max-width:580px;">
    <h1 class="mb-4" style="color: #00FF88;">Nuevo Mensaje de Contacto</h1>
    <?php include __DIR__ . '/../_alertas.php'; ?>
    <form action="mensaje_contacto.php?accion=crear" method="POST">
        <div class="mb-3">
            <label for="nombre_completo" class="form-label">Nombre Completo: <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-secondary text-white border-0" id="nombre_completo" name="nombre_completo"
                   required maxlength="200" placeholder="Ej. Juan Pérez López" value="<?= htmlspecialchars($_POST['nombre_completo'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="correo" class="form-label">Correo Electrónico: <span class="text-danger">*</span></label>
            <input type="email" class="form-control bg-secondary text-white border-0" id="correo" name="correo"
                   required maxlength="100" placeholder="ejemplo@correo.com" value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="mensaje" class="form-label">Mensaje: <span class="text-danger">*</span></label>
            <textarea class="form-control bg-secondary text-white border-0" id="mensaje" name="mensaje" rows="4" required
                      placeholder="Escribe tu mensaje aquí..."><?= htmlspecialchars($_POST['mensaje'] ?? '') ?></textarea>
        </div>
        <a href="mensaje_contacto.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>
</body>
</html>

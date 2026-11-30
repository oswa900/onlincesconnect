<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Permiso - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 500px;">
    <h1 class="mb-4" style="color: #00FF88;">Crear Permiso</h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="permiso.php?accion=crear" method="POST">
        <div class="mb-3">
            <label for="nombre_permiso" class="form-label">Nombre del Permiso: <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-secondary text-white border-0" id="nombre_permiso" name="nombre_permiso" required maxlength="50" placeholder="Ej. usuarios_ver" value="<?= htmlspecialchars($_POST['nombre_permiso'] ?? '') ?>">
        </div>
        
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción:</label>
            <textarea class="form-control bg-secondary text-white border-0" id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($_POST['descripcion'] ?? '') ?></textarea>
        </div>

        <a href="permiso.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>

</body>
</html>

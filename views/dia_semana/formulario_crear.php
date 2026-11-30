<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Día - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 500px;">
    <h1 class="mb-4" style="color: #00FF88;">Agregar Día de la Semana</h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="dia_semana.php?accion=crear" method="POST">
        <div class="mb-3">
            <label for="nombre_dia" class="form-label">Nombre del Día: <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-secondary text-white border-0" id="nombre_dia" name="nombre_dia"
                   required maxlength="10" placeholder="Ej. Lunes" value="<?= htmlspecialchars($_POST['nombre_dia'] ?? '') ?>">
            <small class="text-muted">Máximo 10 caracteres</small>
        </div>
        <div class="mb-3">
            <label for="abreviatura" class="form-label">Abreviatura: <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-secondary text-white border-0" id="abreviatura" name="abreviatura"
                   required maxlength="3" placeholder="Ej. Lun" value="<?= htmlspecialchars($_POST['abreviatura'] ?? '') ?>">
            <small class="text-muted">Máximo 3 caracteres</small>
        </div>

        <a href="dia_semana.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>

</body>
</html>

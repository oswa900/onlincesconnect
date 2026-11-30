<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Día - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 500px;">
    <h1 class="mb-4" style="color: #00FF88;">Editar Día de la Semana</h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="dia_semana.php?accion=actualizar&id=<?= htmlspecialchars($registro['id_dia']) ?>" method="POST">
        <input type="hidden" name="id_dia" value="<?= htmlspecialchars($registro['id_dia']) ?>">

        <div class="mb-3">
            <label for="nombre_dia" class="form-label">Nombre del Día: <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-secondary text-white border-0" id="nombre_dia" name="nombre_dia"
                   required maxlength="10" value="<?= htmlspecialchars($_POST['nombre_dia'] ?? $registro['nombre_dia']) ?>">
        </div>
        <div class="mb-3">
            <label for="abreviatura" class="form-label">Abreviatura: <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-secondary text-white border-0" id="abreviatura" name="abreviatura"
                   required maxlength="3" value="<?= htmlspecialchars($_POST['abreviatura'] ?? $registro['abreviatura']) ?>">
        </div>

        <a href="dia_semana.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>

</body>
</html>

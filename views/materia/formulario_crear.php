<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Materia - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 550px;">
    <h1 class="mb-4" style="color: #00FF88;">Crear Materia</h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="materia.php?accion=crear" method="POST">
        <div class="mb-3">
            <label for="nombre_materia" class="form-label">Nombre de la Materia: <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-secondary text-white border-0" id="nombre_materia" name="nombre_materia"
                   required maxlength="100" placeholder="Ej. Programación Web" value="<?= htmlspecialchars($_POST['nombre_materia'] ?? '') ?>">
            <small class="text-muted">Máximo 100 caracteres</small>
        </div>
        <div class="mb-3">
            <label for="semestre" class="form-label">Semestre:</label>
            <input type="number" class="form-control bg-secondary text-white border-0" id="semestre" name="semestre"
                   min="1" max="12" placeholder="1-12" value="<?= htmlspecialchars($_POST['semestre'] ?? '') ?>">
            <small class="text-muted">Opcional. Número entre 1 y 12</small>
        </div>

        <a href="materia.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Categoría - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 500px;">
    <h1 class="mb-4" style="color: #00FF88;">Editar Categoría</h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="categoria.php?accion=actualizar&id=<?= htmlspecialchars($registro['id_categoria']) ?>" method="POST">
        <input type="hidden" name="id_categoria" value="<?= htmlspecialchars($registro['id_categoria']) ?>">

        <div class="mb-3">
            <label for="nombre_categoria" class="form-label">Nombre de la Categoría: <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-secondary text-white border-0" id="nombre_categoria" name="nombre_categoria" required maxlength="50" value="<?= htmlspecialchars($_POST['nombre_categoria'] ?? $registro['nombre_categoria']) ?>">
        </div>

        <a href="categoria.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>

</body>
</html>

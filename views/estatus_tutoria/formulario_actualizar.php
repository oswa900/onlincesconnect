<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Estatus - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 500px;">
    <h1 class="mb-4" style="color: #00FF88;">Editar Estatus de Tutoría</h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="estatus_tutoria.php?accion=actualizar&id=<?= htmlspecialchars($registro['id_estatus']) ?>" method="POST">
        <input type="hidden" name="id_estatus" value="<?= htmlspecialchars($registro['id_estatus']) ?>">

        <div class="mb-3">
            <label for="nombre_estatus" class="form-label">Nombre del Estatus: <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-secondary text-white border-0" id="nombre_estatus" name="nombre_estatus"
                   required maxlength="20" value="<?= htmlspecialchars($_POST['nombre_estatus'] ?? $registro['nombre_estatus']) ?>">
        </div>

        <a href="estatus_tutoria.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>

</body>
</html>

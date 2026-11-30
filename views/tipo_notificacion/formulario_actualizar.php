<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Tipo de Notificación - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 500px;">
    <h1 class="mb-4" style="color: #00FF88;">Editar Tipo de Notificación</h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="tipo_notificacion.php?accion=actualizar&id=<?= htmlspecialchars($registro['id_tipo']) ?>" method="POST">
        <input type="hidden" name="id_tipo" value="<?= htmlspecialchars($registro['id_tipo']) ?>">

        <div class="mb-3">
            <label for="nombre_tipo" class="form-label">Nombre del Tipo: <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-secondary text-white border-0" id="nombre_tipo" name="nombre_tipo"
                   required maxlength="30" value="<?= htmlspecialchars($_POST['nombre_tipo'] ?? $registro['nombre_tipo']) ?>">
        </div>

        <a href="tipo_notificacion.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>

</body>
</html>

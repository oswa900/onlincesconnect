<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Perfil Tutor - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 600px;">
    <h1 class="mb-4" style="color: #00FF88;">Editar Perfil: <?= htmlspecialchars($registro['nombre'] . ' ' . $registro['primer_apellido']) ?></h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="perfil_tutor.php?accion=actualizar&id=<?= htmlspecialchars($registro['id_perfil_tutor']) ?>" method="POST">
        <input type="hidden" name="id_perfil_tutor" value="<?= htmlspecialchars($registro['id_perfil_tutor']) ?>">
        
        <div class="mb-3">
            <label class="form-label">Descripción Detallada</label>
            <textarea class="form-control bg-secondary text-white border-0" name="descripcion_detallada" rows="4"><?= htmlspecialchars(isset($_POST['descripcion_detallada']) ? $_POST['descripcion_detallada'] : $registro['descripcion_detallada']) ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Total de Sesiones</label>
                <input type="number" class="form-control bg-secondary text-white border-0" name="total_sesiones" value="<?= htmlspecialchars($_POST['total_sesiones'] ?? $registro['total_sesiones']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Calificación Promedio (0.00 a 5.00)</label>
                <input type="number" step="0.01" max="5.00" class="form-control bg-secondary text-white border-0" name="calificacion_promedio" value="<?= htmlspecialchars($_POST['calificacion_promedio'] ?? $registro['calificacion_promedio']) ?>">
            </div>
        </div>

        <a href="perfil_tutor.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-warning">Actualizar Perfil</button>
    </form>
</div>

</body>
</html>

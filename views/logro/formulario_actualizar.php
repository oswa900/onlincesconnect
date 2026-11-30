<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Logro - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 550px;">
    <h1 class="mb-4" style="color: #00FF88;">Editar Logro</h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="logro.php?accion=actualizar&id=<?= htmlspecialchars($registro['id_logro']) ?>" method="POST">
        <input type="hidden" name="id_logro" value="<?= htmlspecialchars($registro['id_logro']) ?>">

        <div class="mb-3">
            <label for="nombre_logro" class="form-label">Nombre del Logro: <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-secondary text-white border-0" id="nombre_logro" name="nombre_logro"
                   required maxlength="50" value="<?= htmlspecialchars($_POST['nombre_logro'] ?? $registro['nombre_logro']) ?>">
            <small class="text-muted">Máximo 50 caracteres</small>
        </div>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción:</label>
            <textarea class="form-control bg-secondary text-white border-0" id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($_POST['descripcion'] ?? $registro['descripcion'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
            <label for="xp_recompensa" class="form-label">XP Recompensa:</label>
            <input type="number" class="form-control bg-secondary text-white border-0" id="xp_recompensa" name="xp_recompensa"
                   min="0" value="<?= htmlspecialchars($_POST['xp_recompensa'] ?? $registro['xp_recompensa']) ?>">
        </div>

        <a href="logro.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>

</body>
</html>

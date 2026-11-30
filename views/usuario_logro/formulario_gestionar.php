<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Logros de <?= htmlspecialchars($usuario['nombre']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 800px;">
    <h1 class="mb-4" style="color: #00FF88;">Gestión de Logros: <?= htmlspecialchars($usuario['nombre'] . ' ' . $usuario['primer_apellido']) ?></h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="usuario_logro.php?accion=gestionar&id=<?= $id_u ?>" method="POST">
        
        <div class="card bg-secondary text-white border-0 mb-4">
            <div class="card-body">
                <p>Selecciona los logros desbloqueados por este usuario (XP se recalculará automáticamente):</p>
                <div class="row">
                    <?php foreach ($logros_usuario as $l): ?>
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card bg-dark border-0 h-100">
                                <div class="card-body text-center">
                                    <h5 style="font-size: 2rem; margin-bottom: 0;">🏆</h5>
                                    <h6><?= htmlspecialchars($l['nombre_logro']) ?></h6>
                                    <small class="text-info"><?= htmlspecialchars($l['xp_requerida']) ?> XP</small>
                                    <hr class="border-secondary">
                                    <div class="form-check form-switch d-flex justify-content-center">
                                        <input class="form-check-input" type="checkbox" role="switch" name="logros[]" value="<?= $l['id_logro'] ?>" id="log_<?= $l['id_logro'] ?>" <?= $l['asignado'] ? 'checked' : '' ?>>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <a href="usuario_logro.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar Cambios</button>
    </form>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Permisos - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 600px;">
    <h1 class="mb-4" style="color: #00FF88;">Permisos del Rol: <span class="text-white"><?= htmlspecialchars($rol['nombre_rol']) ?></span></h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="rol_permiso.php?accion=gestionar&id=<?= htmlspecialchars($rol['id_rol']) ?>" method="POST">
        
        <div class="row g-3 mb-4">
            <?php foreach ($permisos_rol as $p): ?>
            <div class="col-md-6">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="permiso_<?= $p['id_permiso'] ?>" name="permisos[]" value="<?= $p['id_permiso'] ?>" <?= $p['asignado'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="permiso_<?= $p['id_permiso'] ?>">
                        <strong><?= htmlspecialchars($p['nombre_permiso']) ?></strong><br>
                        <small class="text-muted"><?= htmlspecialchars($p['descripcion'] ?? '') ?></small>
                    </label>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($permisos_rol)): ?>
                <div class="col-12"><p class="text-warning">No hay permisos registrados en el sistema.</p></div>
            <?php endif; ?>
        </div>

        <a href="rol_permiso.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar Cambios</button>
    </form>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignación de Permisos - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container">
    <h1 class="mb-4" style="color: #00FF88;">Asignación de Permisos por Rol</h1>

    <a href="../admin/index.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Panel principal</a>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <?php if (empty($registros)): ?>
        <p>No hay roles registrados.</p>
    <?php else: ?>
        <table class="table table-dark table-striped table-hover">
            <thead>
                <tr>
                    <th>ID Rol</th>
                    <th>Nombre del Rol</th>
                    <th>Permisos Asignados</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id_rol']) ?></td>
                    <td><?= htmlspecialchars($row['nombre_rol']) ?></td>
                    <td><span class="badge bg-success"><?= htmlspecialchars($row['total_permisos']) ?></span></td>
                    <td>
                        <a href="rol_permiso.php?accion=gestionar&id=<?= $row['id_rol'] ?>" class="btn btn-primary btn-sm">Gestionar Permisos</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Logros - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container">
    <h1 class="mb-4" style="color: #00FF88;">Gestión de Logros</h1>
    <a href="../admin/index.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Panel principal</a>
    <a href="logro.php?accion=crear" class="btn btn-success mb-3 ms-2">+ Nuevo Logro</a>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <?php if (empty($registros)): ?>
        <p>No hay logros registrados.</p>
    <?php else: ?>
        <table class="table table-dark table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>XP Recompensa</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id_logro']) ?></td>
                    <td><?= htmlspecialchars($row['nombre_logro']) ?></td>
                    <td><?= htmlspecialchars($row['descripcion'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['xp_recompensa']) ?></td>
                    <td>
                        <a href="logro.php?accion=actualizar&id=<?= $row['id_logro'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="logro.php?accion=borrar&id=<?= $row['id_logro'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este logro?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>

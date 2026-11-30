<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recursos Educativos - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">
<div class="container">
    <h1 class="mb-4" style="color: #00FF88;">Gestión de Recursos Educativos</h1>
    <a href="../admin/index.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Panel principal</a>
    <a href="recurso_educativo.php?accion=crear" class="btn btn-success mb-3 ms-2">+ Nuevo Recurso</a>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <?php if (empty($registros)): ?>
        <p>No hay recursos registrados.</p>
    <?php else: ?>
        <table class="table table-dark table-striped table-hover">
            <thead><tr><th>ID</th><th>Título</th><th>URL</th><th>Fecha</th><th>Acciones</th></tr></thead>
            <tbody>
                <?php foreach ($registros as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id_recurso']) ?></td>
                    <td><?= htmlspecialchars($row['titulo']) ?></td>
                    <td>
                        <?php if (!empty($row['url_recurso'])): ?>
                            <a href="<?= htmlspecialchars($row['url_recurso']) ?>" target="_blank" class="text-info">Ver recurso</a>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['fecha_subida'] ?? '-') ?></td>
                    <td>
                        <a href="recurso_educativo.php?accion=actualizar&id=<?= $row['id_recurso'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="recurso_educativo.php?accion=borrar&id=<?= $row['id_recurso'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este recurso?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>

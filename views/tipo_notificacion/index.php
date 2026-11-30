<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tipos de Notificación - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container">
    <h1 class="mb-4" style="color: #00FF88;">Gestión de Tipos de Notificación</h1>
    <a href="../admin/index.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Panel principal</a>
    <a href="tipo_notificacion.php?accion=crear" class="btn btn-success mb-3 ms-2">+ Nuevo Tipo</a>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <?php if (empty($registros)): ?>
        <p>No hay tipos de notificación registrados.</p>
    <?php else: ?>
        <table class="table table-dark table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id_tipo']) ?></td>
                    <td><?= htmlspecialchars($row['nombre_tipo']) ?></td>
                    <td>
                        <a href="tipo_notificacion.php?accion=actualizar&id=<?= $row['id_tipo'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="tipo_notificacion.php?accion=borrar&id=<?= $row['id_tipo'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este tipo?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>

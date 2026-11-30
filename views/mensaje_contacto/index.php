<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mensajes de Contacto - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">
<div class="container">
    <h1 class="mb-4" style="color: #00FF88;">Gestión de Mensajes de Contacto</h1>
    <a href="../admin/index.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Panel principal</a>
    <a href="mensaje_contacto.php?accion=crear" class="btn btn-success mb-3 ms-2">+ Nuevo Mensaje</a>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <?php if (empty($registros)): ?>
        <p>No hay mensajes registrados.</p>
    <?php else: ?>
        <table class="table table-dark table-striped table-hover">
            <thead><tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Mensaje</th><th>Fecha</th><th>Acciones</th></tr></thead>
            <tbody>
                <?php foreach ($registros as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id_mensaje']) ?></td>
                    <td><?= htmlspecialchars($row['nombre_completo']) ?></td>
                    <td><?= htmlspecialchars($row['correo']) ?></td>
                    <td><?= htmlspecialchars(mb_strimwidth($row['mensaje'], 0, 50, '...')) ?></td>
                    <td><?= htmlspecialchars($row['fecha_envio'] ?? '-') ?></td>
                    <td>
                        <a href="mensaje_contacto.php?accion=actualizar&id=<?= $row['id_mensaje'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="mensaje_contacto.php?accion=borrar&id=<?= $row['id_mensaje'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este mensaje?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>

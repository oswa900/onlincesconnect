<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Logros de Usuarios - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 900px;">
    <h1 class="mb-4" style="color: #00FF88;">Insignias y Logros por Usuario</h1>

    <a href="../admin/index.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Panel principal</a>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <table class="table table-dark table-striped table-hover align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Correo Institucional</th>
                <th>Logros Obtenidos</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($registros as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id_usuario']) ?></td>
                <td><?= htmlspecialchars($row['nombre'] . ' ' . $row['primer_apellido']) ?></td>
                <td><small class="text-muted"><?= htmlspecialchars($row['correo_institucional']) ?></small></td>
                <td>
                    <?php if ($row['total_logros'] > 0): ?>
                        <span class="badge bg-warning text-dark">🏆 <?= htmlspecialchars($row['total_logros']) ?></span>
                    <?php else: ?>
                        <span class="badge bg-secondary">0</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="usuario_logro.php?accion=gestionar&id=<?= $row['id_usuario'] ?>" class="btn btn-success btn-sm">Asignar Logros</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>

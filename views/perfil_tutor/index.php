<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfiles de Tutor - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container">
    <h1 class="mb-4" style="color: #00FF88;">Gestión de Perfiles de Tutor</h1>

    <a href="../admin/index.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Panel principal</a>
    <a href="perfil_tutor.php?accion=crear" class="btn btn-success mb-3 ms-2">+ Nuevo Perfil</a>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <?php if (empty($registros)): ?>
        <p>No hay perfiles registrados.</p>
    <?php else: ?>
        <table class="table table-dark table-striped table-hover">
            <thead>
                <tr>
                    <th>ID Perfil</th>
                    <th>Tutor (Usuario)</th>
                    <th>Sesiones Dadas</th>
                    <th>Calificación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id_perfil_tutor']) ?></td>
                    <td><?= htmlspecialchars($row['nombre'] . ' ' . $row['primer_apellido']) ?> <br><small class="text-muted"><?= htmlspecialchars($row['correo_institucional']) ?></small></td>
                    <td><?= htmlspecialchars($row['total_sesiones']) ?></td>
                    <td>⭐ <?= htmlspecialchars($row['calificacion_promedio']) ?></td>
                    <td>
                        <a href="perfil_tutor.php?accion=actualizar&id=<?= $row['id_perfil_tutor'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="perfil_tutor.php?accion=borrar&id=<?= $row['id_perfil_tutor'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este perfil?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>

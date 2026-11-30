<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Disponibilidad - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container">
    <h1 class="mb-4" style="color: #00FF88;">Horarios de Disponibilidad (Tutores)</h1>

    <a href="../admin/index.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Panel principal</a>
    <a href="disponibilidad.php?accion=crear" class="btn btn-success mb-3 ms-2">+ Nuevo Horario</a>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <?php if (empty($registros)): ?>
        <p>No hay horarios registrados.</p>
    <?php else: ?>
        <table class="table table-dark table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>Tutor</th>
                    <th>Día</th>
                    <th>Hora Inicio</th>
                    <th>Hora Fin</th>
                    <th>Capacidad</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nombre'] . ' ' . $row['primer_apellido']) ?></td>
                    <td><?= htmlspecialchars($row['nombre_dia']) ?></td>
                    <td><?= htmlspecialchars($row['hora_inicio']) ?></td>
                    <td><?= htmlspecialchars($row['hora_fin']) ?></td>
                    <td><?= htmlspecialchars($row['capacidad']) ?> pax</td>
                    <td>
                        <a href="disponibilidad.php?accion=actualizar&id=<?= $row['id_disponibilidad'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="disponibilidad.php?accion=borrar&id=<?= $row['id_disponibilidad'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar bloque?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>

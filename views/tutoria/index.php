<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tutorías Programadas - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container-fluid">
    <h1 class="mb-4" style="color: #00FF88;">Registro Transaccional de Tutorías</h1>

    <a href="../admin/index.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Panel principal</a>
    <a href="tutoria.php?accion=crear" class="btn btn-success mb-3 ms-2">+ Agendar Tutoría Manual</a>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <?php if (empty($registros)): ?>
        <p>No hay tutorías programadas en el sistema.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-dark table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha / Hora</th>
                        <th>Materia</th>
                        <th>Alumno</th>
                        <th>Tutor Asignado</th>
                        <th>Estatus</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registros as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id_tutoria']) ?></td>
                        <td>
                            <?= htmlspecialchars($row['fecha_programada']) ?><br>
                            <small class="text-info"><?= htmlspecialchars(substr($row['hora_inicio'],0,5)) ?> a <?= htmlspecialchars(substr($row['hora_fin'],0,5)) ?></small>
                        </td>
                        <td><?= htmlspecialchars($row['nombre_materia']) ?></td>
                        <td><?= htmlspecialchars($row['alumno_nombre'] . ' ' . $row['alumno_apellido']) ?></td>
                        <td><?= htmlspecialchars($row['tutor_nombre'] . ' ' . $row['tutor_apellido']) ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($row['nombre_estatus']) ?></span></td>
                        <td>
                            <a href="tutoria.php?accion=actualizar&id=<?= $row['id_tutoria'] ?>" class="btn btn-warning btn-sm">Editar</a>
                            <a href="tutoria.php?accion=borrar&id=<?= $row['id_tutoria'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Forzar eliminación de la sesión?')">Eliminar</a>
                            <?php if ($row['enlace_reunion']): ?>
                                <a href="<?= htmlspecialchars($row['enlace_reunion']) ?>" target="_blank" class="btn btn-info btn-sm">Ver Reunión</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

</body>
</html>

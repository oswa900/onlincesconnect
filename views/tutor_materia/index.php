<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Materias de Tutores - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 900px;">
    <h1 class="mb-4" style="color: #00FF88;">Asignación de Materias por Tutor</h1>

    <a href="../admin/index.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Panel principal</a>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <?php if (empty($registros)): ?>
        <p>No hay perfiles de tutor registrados. <a href="perfil_tutor.php?accion=crear" class="text-success">Crea uno primero</a>.</p>
    <?php else: ?>
        <table class="table table-dark table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>ID Perfil</th>
                    <th>Tutor</th>
                    <th>Materias Asignadas</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id_perfil_tutor']) ?></td>
                    <td><?= htmlspecialchars($row['nombre'] . ' ' . $row['primer_apellido']) ?></td>
                    <td><span class="badge bg-primary"><?= htmlspecialchars($row['total_materias']) ?></span></td>
                    <td>
                        <a href="tutor_materia.php?accion=gestionar&id=<?= $row['id_perfil_tutor'] ?>" class="btn btn-success btn-sm">Gestionar Materias</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>

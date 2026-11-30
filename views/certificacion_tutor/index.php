<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Certificaciones - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container">
    <h1 class="mb-4" style="color: #00FF88;">Certificaciones de Tutores</h1>

    <a href="../admin/index.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Panel principal</a>
    <a href="certificacion_tutor.php?accion=crear" class="btn btn-success mb-3 ms-2">+ Nueva Certificación</a>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <?php if (empty($registros)): ?>
        <p>No hay certificaciones registradas.</p>
    <?php else: ?>
        <table class="table table-dark table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>Tutor</th>
                    <th>Certificación</th>
                    <th>Emisor</th>
                    <th>Fecha Emisión</th>
                    <th>Documento</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nombre'] . ' ' . $row['primer_apellido']) ?></td>
                    <td><?= htmlspecialchars($row['nombre_certificacion']) ?></td>
                    <td><?= htmlspecialchars($row['institucion_emisora']) ?></td>
                    <td><?= htmlspecialchars($row['fecha_emision'] ?? 'N/A') ?></td>
                    <td>
                        <?php if ($row['url_documento']): ?>
                            <a href="..<?= htmlspecialchars($row['url_documento']) ?>" target="_blank" class="btn btn-info btn-sm">Ver Doc</a>
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="certificacion_tutor.php?accion=actualizar&id=<?= $row['id_certificacion'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="certificacion_tutor.php?accion=borrar&id=<?= $row['id_certificacion'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar certificación?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>

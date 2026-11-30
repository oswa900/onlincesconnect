<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container-fluid">
    <h1 class="mb-4" style="color: #00FF88;">Gestión de Usuarios</h1>

    <a href="../admin/index.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Panel principal</a>
    <a href="usuario.php?accion=crear" class="btn btn-success mb-3 ms-2">+ Nuevo Usuario</a>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <?php if (empty($registros)): ?>
        <p>No hay usuarios registrados.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-dark table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>ID</th>
                        <th>Nombre Completo</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Nivel / XP</th>
                        <th>Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registros as $row): ?>
                    <tr>
                        <td>
                            <?php if (!empty($row['foto_url'])): ?>
                                <img src="..<?= htmlspecialchars($row['foto_url']) ?>" 
                                     style="width:40px;height:40px;object-fit:cover;border-radius:50%;border:2px solid #00FF88;">
                            <?php else: ?>
                                <span style="font-size:1.5rem;">👤</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['id_usuario']) ?></td>
                        <td><?= htmlspecialchars($row['nombre'] . ' ' . $row['primer_apellido'] . ' ' . ($row['segundo_apellido'] ?? '')) ?></td>
                        <td><?= htmlspecialchars($row['correo_institucional']) ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($row['nombre_rol']) ?></span></td>
                        <td>Lvl <?= htmlspecialchars($row['nivel']) ?> (<?= htmlspecialchars($row['xp_total']) ?> XP)</td>
                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($row['fecha_registro']))) ?></td>
                        <td>
                            <a href="usuario.php?accion=actualizar&id=<?= $row['id_usuario'] ?>" class="btn btn-warning btn-sm">Editar</a>
                            <a href="usuario.php?accion=borrar&id=<?= $row['id_usuario'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar usuario?')">Eliminar</a>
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

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reseñas - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .stars { color: #f1c40f; font-size: 1.2rem; }
    </style>
</head>
<body class="bg-dark text-white p-4">

<div class="container-fluid">
    <h1 class="mb-4" style="color: #00FF88;">Retroalimentación y Reseñas</h1>

    <a href="../admin/index.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Panel principal</a>
    <a href="resena.php?accion=crear" class="btn btn-success mb-3 ms-2">+ Redactar Reseña Manualmente</a>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <?php if (empty($registros)): ?>
        <p>No hay reseñas en el sistema.</p>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($registros as $row): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card bg-secondary text-white border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="stars"><?= str_repeat('★', $row['calificacion']) ?><?= str_repeat('☆', 5 - $row['calificacion']) ?></span>
                            <small class="text-muted"><?= htmlspecialchars(substr($row['fecha_resena'],0,10)) ?></small>
                        </div>
                        <h6 class="card-subtitle mb-2 text-info">Tutor: <?= htmlspecialchars($row['tutor_nombre'] . ' ' . $row['tutor_apellido']) ?></h6>
                        <h6 class="card-subtitle mb-3 text-white-50">Por: <?= htmlspecialchars($row['alumno_nombre'] . ' ' . $row['alumno_apellido']) ?></h6>
                        
                        <p class="card-text fst-italic">"<?= nl2br(htmlspecialchars($row['comentario'] ?? 'Sin comentario')) ?>"</p>
                    </div>
                    <div class="card-footer bg-transparent border-top border-dark d-flex justify-content-end gap-2">
                        <a href="resena.php?accion=actualizar&id=<?= $row['id_resena'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="resena.php?accion=borrar&id=<?= $row['id_resena'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Borrar reseña?')">Eliminar</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>

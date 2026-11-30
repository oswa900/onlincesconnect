<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= isset($registro) ? 'Editar' : 'Nueva' ?> Reseña - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 600px;">
    <h1 class="mb-4" style="color: #00FF88;">
        <?= isset($registro) ? 'Editar Reseña #' . $registro['id_resena'] : 'Escribir Reseña' ?>
    </h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="resena.php?accion=<?= isset($registro) ? 'actualizar&id='.$registro['id_resena'] : 'crear' ?>" method="POST">
        <?php if (isset($registro)): ?>
            <input type="hidden" name="id_resena" value="<?= htmlspecialchars($registro['id_resena']) ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Sesión de Tutoría Asociada <span class="text-danger">*</span></label>
            <select name="id_tutoria" class="form-select bg-secondary text-white border-0" required>
                <option value="">-- Selecciona --</option>
                <?php foreach($tutorias as $t): ?>
                    <option value="<?= $t['id_tutoria'] ?>" <?= (isset($registro) && $registro['id_tutoria'] == $t['id_tutoria']) ? 'selected' : '' ?>>
                        Sesión #<?= $t['id_tutoria'] ?> (<?= htmlspecialchars($t['fecha_programada']) ?>) - <?= htmlspecialchars($t['alumno_n'] . ' ➔ ' . $t['tutor_n']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Calificación de Estrellas (1 - 5) <span class="text-danger">*</span></label>
            <input type="number" name="calificacion" min="1" max="5" class="form-control bg-secondary text-white border-0" required value="<?= htmlspecialchars($_POST['calificacion'] ?? ($registro['calificacion'] ?? '5')) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Comentarios / Opinión</label>
            <textarea name="comentario" class="form-control bg-secondary text-white border-0" rows="4"><?= htmlspecialchars($_POST['comentario'] ?? ($registro['comentario'] ?? '')) ?></textarea>
        </div>

        <a href="resena.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar Reseña</button>
    </form>
</div>

</body>
</html>

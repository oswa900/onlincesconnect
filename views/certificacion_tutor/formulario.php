<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= isset($registro) ? 'Editar' : 'Nueva' ?> Certificación - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 600px;">
    <h1 class="mb-4" style="color: #00FF88;">
        <?= isset($registro) ? 'Editar Certificación' : 'Añadir Certificación a Tutor' ?>
    </h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="certificacion_tutor.php?accion=<?= isset($registro) ? 'actualizar&id='.$registro['id_certificacion'] : 'crear' ?>" method="POST" enctype="multipart/form-data">
        <?php if (isset($registro)): ?>
            <input type="hidden" name="id_certificacion" value="<?= htmlspecialchars($registro['id_certificacion']) ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Tutor Asignado <span class="text-danger">*</span></label>
            <select name="id_perfil_tutor" class="form-select bg-secondary text-white border-0" required>
                <option value="">-- Selecciona --</option>
                <?php foreach($perfiles as $p): ?>
                    <option value="<?= $p['id_perfil_tutor'] ?>" <?= (isset($registro) && $registro['id_perfil_tutor'] == $p['id_perfil_tutor']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nombre'] . ' ' . $p['primer_apellido'] . ' (' . $p['correo_institucional'] . ')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nombre de Certificación <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-secondary text-white border-0" name="nombre_certificacion" value="<?= htmlspecialchars($_POST['nombre_certificacion'] ?? ($registro['nombre_certificacion'] ?? '')) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Institución Emisora</label>
            <input type="text" class="form-control bg-secondary text-white border-0" name="institucion_emisora" value="<?= htmlspecialchars($_POST['institucion_emisora'] ?? ($registro['institucion_emisora'] ?? '')) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha de Emisión</label>
            <input type="date" class="form-control bg-secondary text-white border-0" name="fecha_emision" value="<?= htmlspecialchars($_POST['fecha_emision'] ?? ($registro['fecha_emision'] ?? '')) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Documento Comprobatorio (PDF, JPG, PNG)</label>
            <?php if (isset($registro) && $registro['url_documento']): ?>
                <div class="mb-2">Documento actual: <a href="..<?= htmlspecialchars($registro['url_documento']) ?>" target="_blank" class="text-info">Ver Documento</a></div>
            <?php endif; ?>
            <input type="file" class="form-control bg-secondary text-white border-0" name="url_documento" accept=".pdf, .jpg, .jpeg, .png">
            <small class="text-muted">Dejar vacío si no se desea actualizar el actual.</small>
        </div>

        <a href="certificacion_tutor.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar Certificación</button>
    </form>
</div>

</body>
</html>

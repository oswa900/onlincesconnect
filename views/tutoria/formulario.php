<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= isset($registro) ? 'Editar' : 'Nueva' ?> Tutoría - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 800px;">
    <h1 class="mb-4" style="color: #00FF88;">
        <?= isset($registro) ? 'Modificar Sesión de Tutoría #' . $registro['id_tutoria'] : 'Agendar Tutoría de Emergencia' ?>
    </h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="tutoria.php?accion=<?= isset($registro) ? 'actualizar&id='.$registro['id_tutoria'] : 'crear' ?>" method="POST">
        <?php if (isset($registro)): ?>
            <input type="hidden" name="id_tutoria" value="<?= htmlspecialchars($registro['id_tutoria']) ?>">
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Estudiante <span class="text-danger">*</span></label>
                <select name="id_usuario_alumno" class="form-select bg-secondary text-white border-0" required>
                    <option value="">-- Selecciona --</option>
                    <?php foreach($combos['alumnos'] as $u): ?>
                        <option value="<?= $u['id_usuario'] ?>" <?= (isset($registro) && $registro['id_usuario_alumno'] == $u['id_usuario']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($u['nombre'] . ' ' . $u['primer_apellido']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Tutor Asignado <span class="text-danger">*</span></label>
                <select name="id_perfil_tutor" class="form-select bg-secondary text-white border-0" required>
                    <option value="">-- Selecciona --</option>
                    <?php foreach($combos['tutores'] as $pt): ?>
                        <option value="<?= $pt['id_perfil_tutor'] ?>" <?= (isset($registro) && $registro['id_perfil_tutor'] == $pt['id_perfil_tutor']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($pt['nombre'] . ' ' . $pt['primer_apellido']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Materia <span class="text-danger">*</span></label>
                <select name="id_materia" class="form-select bg-secondary text-white border-0" required>
                    <option value="">-- Selecciona --</option>
                    <?php foreach($combos['materias'] as $m): ?>
                        <option value="<?= $m['id_materia'] ?>" <?= (isset($registro) && $registro['id_materia'] == $m['id_materia']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['nombre_materia']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Estatus de Sesión <span class="text-danger">*</span></label>
                <select name="id_estatus" class="form-select bg-secondary text-white border-0" required>
                    <?php foreach($combos['estatus'] as $e): ?>
                        <option value="<?= $e['id_estatus'] ?>" <?= (isset($registro) && $registro['id_estatus'] == $e['id_estatus']) ? 'selected' : (!isset($registro) && $e['id_estatus'] == 1 ? 'selected' : '') ?>>
                            <?= htmlspecialchars($e['nombre_estatus']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Fecha Programada <span class="text-danger">*</span></label>
                <input type="date" name="fecha_programada" class="form-control bg-secondary text-white border-0" required value="<?= htmlspecialchars($_POST['fecha_programada'] ?? ($registro['fecha_programada'] ?? date('Y-m-d'))) ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Hora Inicio <span class="text-danger">*</span></label>
                <input type="time" name="hora_inicio" class="form-control bg-secondary text-white border-0" required value="<?= htmlspecialchars($_POST['hora_inicio'] ?? ($registro['hora_inicio'] ?? '10:00')) ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Hora Fin <span class="text-danger">*</span></label>
                <input type="time" name="hora_fin" class="form-control bg-secondary text-white border-0" required value="<?= htmlspecialchars($_POST['hora_fin'] ?? ($registro['hora_fin'] ?? '11:00')) ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Enlace de la Reunión (Zoom / Teams)</label>
            <input type="url" name="enlace_reunion" class="form-control bg-secondary text-white border-0" placeholder="https://" value="<?= htmlspecialchars($_POST['enlace_reunion'] ?? ($registro['enlace_reunion'] ?? '')) ?>">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Notas Previas (Estudiante)</label>
                <textarea name="notas_estudiante" class="form-control bg-secondary text-white border-0" rows="3"><?= htmlspecialchars($_POST['notas_estudiante'] ?? ($registro['notas_estudiante'] ?? '')) ?></textarea>
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Notas Cierre (Tutor)</label>
                <textarea name="notas_tutor" class="form-control bg-secondary text-white border-0" rows="3"><?= htmlspecialchars($_POST['notas_tutor'] ?? ($registro['notas_tutor'] ?? '')) ?></textarea>
            </div>
        </div>

        <a href="tutoria.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar Sesión</button>
    </form>
</div>

</body>
</html>

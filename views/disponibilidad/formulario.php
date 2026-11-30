<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= isset($registro) ? 'Editar' : 'Nuevo' ?> Horario - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 600px;">
    <h1 class="mb-4" style="color: #00FF88;">
        <?= isset($registro) ? 'Editar Horario' : 'Registrar Disponibilidad' ?>
    </h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="disponibilidad.php?accion=<?= isset($registro) ? 'actualizar&id='.$registro['id_disponibilidad'] : 'crear' ?>" method="POST">
        <?php if (isset($registro)): ?>
            <input type="hidden" name="id_disponibilidad" value="<?= htmlspecialchars($registro['id_disponibilidad']) ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Tutor Asignado <span class="text-danger">*</span></label>
            <?php if (isset($registro)): ?>
                <!-- En edicion mostramos tutor disable o como input oculto si no se debe cambiar -->
                <input type="text" class="form-control bg-secondary text-white border-0" disabled value="Seleccionado previamente (ID Perfil: <?= htmlspecialchars($registro['id_perfil_tutor']) ?>)">
                <input type="hidden" name="id_perfil_tutor" value="<?= htmlspecialchars($registro['id_perfil_tutor']) ?>">
            <?php else: ?>
                <select name="id_perfil_tutor" class="form-select bg-secondary text-white border-0" required>
                    <option value="">-- Selecciona --</option>
                    <?php foreach($perfiles as $p): ?>
                        <option value="<?= $p['id_perfil_tutor'] ?>"><?= htmlspecialchars($p['nombre'] . ' ' . $p['primer_apellido']) ?></option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Día de la Semana <span class="text-danger">*</span></label>
            <select name="id_dia" class="form-select bg-secondary text-white border-0" required>
                <?php foreach($dias as $d): ?>
                    <option value="<?= $d['id_dia'] ?>" <?= (isset($registro) && $registro['id_dia'] == $d['id_dia']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['nombre_dia']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Hora de Inicio <span class="text-danger">*</span></label>
                <input type="time" class="form-control bg-secondary text-white border-0" name="hora_inicio" required value="<?= htmlspecialchars($_POST['hora_inicio'] ?? ($registro['hora_inicio'] ?? '08:00')) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Hora de Fin <span class="text-danger">*</span></label>
                <input type="time" class="form-control bg-secondary text-white border-0" name="hora_fin" required value="<?= htmlspecialchars($_POST['hora_fin'] ?? ($registro['hora_fin'] ?? '09:00')) ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Capacidad de Grupo (Si es 1, es individual) <span class="text-danger">*</span></label>
            <input type="number" min="1" max="50" class="form-control bg-secondary text-white border-0" name="capacidad" required value="<?= htmlspecialchars($_POST['capacidad'] ?? ($registro['capacidad'] ?? '1')) ?>">
        </div>

        <a href="disponibilidad.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar Horario</button>
    </form>
</div>

</body>
</html>

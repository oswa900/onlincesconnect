<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Perfil Tutor - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 600px;">
    <h1 class="mb-4" style="color: #00FF88;">Habilitar Perfil de Tutor</h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="perfil_tutor.php?accion=crear" method="POST">
        <div class="mb-3">
            <label class="form-label">Seleccionar Usuario (Rol Tutor) <span class="text-danger">*</span></label>
            <select name="id_usuario" class="form-select bg-secondary text-white border-0" required>
                <option value="">-- Seleccionar --</option>
                <?php foreach($usuarios as $u): ?>
                    <option value="<?= $u['id_usuario'] ?>"><?= htmlspecialchars($u['nombre'] . ' ' . $u['primer_apellido'] . ' (' . $u['correo_institucional'] . ')') ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción Detallada (Especialidades, Metodología)</label>
            <textarea class="form-control bg-secondary text-white border-0" name="descripcion_detallada" rows="4"><?= htmlspecialchars($_POST['descripcion_detallada'] ?? '') ?></textarea>
        </div>

        <a href="perfil_tutor.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Crear Perfil</button>
    </form>
</div>

</body>
</html>

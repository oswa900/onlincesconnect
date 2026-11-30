<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 800px;">
    <h1 class="mb-4" style="color: #00FF88;">Editar Usuario: <?= htmlspecialchars($registro['nombre']) ?></h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="usuario.php?accion=actualizar&id=<?= htmlspecialchars($registro['id_usuario']) ?>" method="POST" enctype="multipart/form-data" class="row border border-secondary p-4 rounded bg-secondary bg-opacity-10">
        <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($registro['id_usuario']) ?>">

        <div class="col-md-4 mb-3">
            <label class="form-label">Nombre(s) <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-dark text-white border-secondary" name="nombre" required value="<?= htmlspecialchars($_POST['nombre'] ?? $registro['nombre']) ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Primer Apellido <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-dark text-white border-secondary" name="primer_apellido" required value="<?= htmlspecialchars($_POST['primer_apellido'] ?? $registro['primer_apellido']) ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Segundo Apellido</label>
            <input type="text" class="form-control bg-dark text-white border-secondary" name="segundo_apellido" value="<?= htmlspecialchars($_POST['segundo_apellido'] ?? $registro['segundo_apellido']) ?>">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Correo Electrónico <span class="text-danger">*</span></label>
            <input type="email" class="form-control bg-dark text-white border-secondary" name="correo_institucional" required value="<?= htmlspecialchars($_POST['correo_institucional'] ?? $registro['correo_institucional']) ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Contraseña <small class="text-muted">(dejar en blanco para mantener actual)</small></label>
            <input type="password" class="form-control bg-dark text-white border-secondary" name="password">
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Rol <span class="text-danger">*</span></label>
            <select name="id_rol" class="form-select bg-dark text-white border-secondary" required>
                <option value="">-- Seleccionar --</option>
                <?php 
                $selectedRolId = $_POST['id_rol'] ?? $registro['id_rol'];
                foreach($roles as $r): ?>
                    <option value="<?= $r['id_rol'] ?>" <?= ($selectedRolId == $r['id_rol']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['nombre_rol']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Nivel</label>
            <input type="number" class="form-control bg-dark text-white border-secondary" name="nivel" value="<?= htmlspecialchars($_POST['nivel'] ?? $registro['nivel']) ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">XP Total</label>
            <input type="number" class="form-control bg-dark text-white border-secondary" name="xp_total" value="<?= htmlspecialchars($_POST['xp_total'] ?? $registro['xp_total']) ?>">
        </div>

        <div class="col-12 mb-4">
            <label class="form-label">Pequeña biografía</label>
            <textarea name="biografia_corta" class="form-control bg-dark text-white border-secondary" rows="2"><?= htmlspecialchars(($_POST['biografia_corta'] ?? $registro['biografia_corta']) ?? '') ?></textarea>
        </div>

        <!-- FOTO DE PERFIL -->
        <div class="col-12 mb-4">
            <label class="form-label">Foto de Perfil</label>
            <div class="d-flex align-items-center gap-3 mb-2">
                <?php if (!empty($registro['foto_url'])): ?>
                    <img src="..<?= htmlspecialchars($registro['foto_url']) ?>" alt="Foto actual" 
                         style="width:80px;height:80px;object-fit:cover;border-radius:50%;border:2px solid #00FF88;">
                    <small class="text-muted">Foto actual</small>
                <?php else: ?>
                    <div style="width:80px;height:80px;border-radius:50%;background:#2a2a2a;display:flex;align-items:center;justify-content:center;font-size:2rem;">👤</div>
                    <small class="text-muted">Sin foto</small>
                <?php endif; ?>
            </div>
            <input type="file" class="form-control bg-dark text-white border-secondary" name="foto_url" 
                   accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" id="fotoInput">
            <small class="text-white-50">Solo imágenes (JPG, PNG, GIF, WEBP). Máximo: <strong>10 MB</strong>. Dejar vacío para conservar la actual.</small>
            <div id="fotoPreview" class="mt-2" style="display:none;">
                <img id="previewImg" src="" style="width:80px;height:80px;object-fit:cover;border-radius:50%;border:2px solid #00FF88;">
                <small class="d-block text-success mt-1">Vista previa</small>
            </div>
        </div>

        <div class="col-12">
            <a href="usuario.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
            <button type="submit" class="btn btn-warning">Actualizar Usuario</button>
        </div>
    </form>
</div>

<script>
document.getElementById('fotoInput')?.addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    if (file.size > 10 * 1024 * 1024) {
        alert('El archivo supera 10 MB. Elige una imagen más pequeña.');
        this.value = '';
        return;
    }
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('previewImg').src = e.target.result;
        document.getElementById('fotoPreview').style.display = 'block';
    };
    reader.readAsDataURL(file);
});
</script>

</body>
</html>

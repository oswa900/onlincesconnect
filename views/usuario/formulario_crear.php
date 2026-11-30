<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Usuario - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 800px;">
    <h1 class="mb-4" style="color: #00FF88;">Crear Nuevo Usuario</h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="usuario.php?accion=crear" method="POST" enctype="multipart/form-data" class="row border border-secondary p-4 rounded bg-secondary bg-opacity-10">
        
        <div class="col-md-4 mb-3">
            <label class="form-label">Nombre(s) <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-dark text-white border-secondary" name="nombre" required value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Primer Apellido <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-dark text-white border-secondary" name="primer_apellido" required value="<?= htmlspecialchars($_POST['primer_apellido'] ?? '') ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Segundo Apellido</label>
            <input type="text" class="form-control bg-dark text-white border-secondary" name="segundo_apellido" value="<?= htmlspecialchars($_POST['segundo_apellido'] ?? '') ?>">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Correo Electrónico <span class="text-danger">*</span></label>
            <input type="email" class="form-control bg-dark text-white border-secondary" name="correo_institucional" required placeholder="tu@ejemplo.com" value="<?= htmlspecialchars($_POST['correo_institucional'] ?? '') ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Contraseña <span class="text-danger">*</span></label>
            <input type="password" class="form-control bg-dark text-white border-secondary" name="password" required>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Rol <span class="text-danger">*</span></label>
            <select name="id_rol" class="form-select bg-dark text-white border-secondary" required>
                <option value="">-- Seleccionar --</option>
                <?php foreach($roles as $r): ?>
                    <option value="<?= $r['id_rol'] ?>" <?= (isset($_POST['id_rol']) && $_POST['id_rol'] == $r['id_rol']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['nombre_rol']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Nivel</label>
            <input type="number" class="form-control bg-dark text-white border-secondary" name="nivel" value="<?= htmlspecialchars($_POST['nivel'] ?? '1') ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">XP Total</label>
            <input type="number" class="form-control bg-dark text-white border-secondary" name="xp_total" value="<?= htmlspecialchars($_POST['xp_total'] ?? '0') ?>">
        </div>

        <div class="col-12 mb-4">
            <label class="form-label">Pequeña biografía</label>
            <textarea name="biografia_corta" class="form-control bg-dark text-white border-secondary" rows="2"><?= htmlspecialchars(($_POST['biografia_corta'] ?? '') ?? '') ?></textarea>
        </div>

        <!-- FOTO DE PERFIL -->
        <div class="col-12 mb-4">
            <label class="form-label">Foto de Perfil <small class="text-white-50">(opcional)</small></label>
            <input type="file" class="form-control bg-dark text-white border-secondary" name="foto_url" 
                   accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" id="fotoInput">
            <small class="text-white-50">Solo imágenes (JPG, PNG, GIF, WEBP). Máximo: <strong>10 MB</strong>.</small>
            <div id="fotoPreview" class="mt-2" style="display:none;">
                <img id="previewImg" src="" style="width:80px;height:80px;object-fit:cover;border-radius:50%;border:2px solid #00FF88;">
                <small class="d-block text-success mt-1">Vista previa</small>
            </div>
        </div>

        <div class="col-12">
            <a href="usuario.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
            <button type="submit" class="btn btn-success">Guardar Usuario</button>
        </div>
    </form>
</div>

<script>
// Preview de foto antes de subir
document.getElementById('fotoInput')?.addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    // Validación en cliente (la real la hace el server)
    if (file.size > 10 * 1024 * 1024) {
        alert('El archivo supera 10 MB. Elige otro más pequeño.');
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

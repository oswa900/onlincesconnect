<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Recurso - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">
<div class="container" style="max-width:560px;">
    <h1 class="mb-4" style="color: #00FF88;">Agregar Recurso Educativo</h1>
    <?php include __DIR__ . '/../_alertas.php'; ?>
    <form action="recurso_educativo.php?accion=crear" method="POST">
        <div class="mb-3">
            <label for="titulo" class="form-label">Título: <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-secondary text-white border-0" id="titulo" name="titulo"
                   required maxlength="100" placeholder="Ej. Guía de SQL Avanzado" value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>">
            <small class="text-muted">Máximo 100 caracteres</small>
        </div>
        <div class="mb-3">
            <label for="url_recurso" class="form-label">URL del Recurso:</label>
            <input type="url" class="form-control bg-secondary text-white border-0" id="url_recurso" name="url_recurso"
                   placeholder="https://drive.google.com/..." value="<?= htmlspecialchars($_POST['url_recurso'] ?? '') ?>">
            <small class="text-muted">Opcional. Debe iniciar con https://</small>
        </div>
        <a href="recurso_educativo.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>
</body>
</html>

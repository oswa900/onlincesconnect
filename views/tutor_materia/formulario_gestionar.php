<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Materias de <?= htmlspecialchars($perfil['nombre'] . ' ' . $perfil['primer_apellido']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white p-4">

<div class="container" style="max-width: 800px;">
    <h1 class="mb-4" style="color: #00FF88;">Materias impartidas por: <?= htmlspecialchars($perfil['nombre']) ?></h1>

    <?php include __DIR__ . '/../_alertas.php'; ?>

    <form action="tutor_materia.php?accion=gestionar&id=<?= $id_pt ?>" method="POST">
        
        <div class="card bg-secondary text-white border-0 mb-4">
            <div class="card-body">
                <p>Selecciona las materias que este tutor está capacitado para impartir:</p>
                <div class="row">
                    <?php 
                    $current_cat = '';
                    foreach ($materias_tutor as $m): 
                        if ($current_cat !== $m['nombre_categoria']) {
                            if ($current_cat !== '') echo '</div></div>'; // Cierra categoría previa
                            $current_cat = $m['nombre_categoria'];
                            echo '<div class="col-12 mt-3"><h5 style="color: #00FF88; border-bottom: 1px solid #1e1e1e; padding-bottom:0.5rem;">' . htmlspecialchars($current_cat) . '</h5><div class="row">';
                        }
                    ?>
                        <div class="col-md-6 mb-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" name="materias[]" value="<?= $m['id_materia'] ?>" id="mat_<?= $m['id_materia'] ?>" <?= $m['asignado'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="mat_<?= $m['id_materia'] ?>">
                                    <?= htmlspecialchars($m['nombre_materia']) ?>
                                </label>
                            </div>
                        </div>
                    <?php endforeach; 
                    if ($current_cat !== '') echo '</div></div>'; // Cierra la última categoría
                    ?>
                </div>
            </div>
        </div>

        <a href="tutor_materia.php?accion=leer" class="btn btn-secondary me-2">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar Cambios</button>
    </form>
</div>

</body>
</html>

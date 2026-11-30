<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('catalogos_gestionar');

require_once __DIR__ . '/../models/materia.php';

$model = new Materia();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

switch ($accion) {

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre_materia'] ?? '');
            $semestre = $_POST['semestre'] ?? '';

            if (empty($nombre)) {
                $errores[] = "El nombre de la materia es obligatorio.";
            } elseif (strlen($nombre) > 100) {
                $errores[] = "El nombre no puede superar 100 caracteres.";
            }
            if ($semestre !== '' && (!is_numeric($semestre) || (int)$semestre < 1 || (int)$semestre > 12)) {
                $errores[] = "El semestre debe ser un número entre 1 y 12.";
            }

            if (empty($errores)) {
                $model->crear($_POST);
                header("Location: materia.php?accion=leer&msg=creado");
                exit;
            }
        }
        include __DIR__ . '/../views/materia/formulario_crear.php';
        break;

    case 'actualizar':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: materia.php?accion=leer");
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre_materia'] ?? '');
            $semestre = $_POST['semestre'] ?? '';

            if (empty($nombre)) {
                $errores[] = "El nombre de la materia es obligatorio.";
            } elseif (strlen($nombre) > 100) {
                $errores[] = "El nombre no puede superar 100 caracteres.";
            }
            if ($semestre !== '' && (!is_numeric($semestre) || (int)$semestre < 1 || (int)$semestre > 12)) {
                $errores[] = "El semestre debe ser un número entre 1 y 12.";
            }

            if (empty($errores)) {
                $model->actualizar($_POST);
                header("Location: materia.php?accion=leer&msg=actualizado");
                exit;
            }
        }
        $registro = $model->leerUno($id);
        include __DIR__ . '/../views/materia/formulario_actualizar.php';
        break;

    case 'borrar':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $model->borrar($id);
        }
        header("Location: materia.php?accion=leer&msg=borrado");
        exit;

    case 'leer':
    default:
        $registros = $model->leer();
        include __DIR__ . '/../views/materia/index.php';
        break;
}

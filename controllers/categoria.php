<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('catalogos_gestionar');

require_once __DIR__ . '/../models/categoria.php';

$model = new Categoria();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

switch ($accion) {

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre_categoria'] ?? '');

            if (empty($nombre)) {
                $errores[] = "El nombre de la categoría es obligatorio.";
            } elseif (strlen($nombre) > 50) {
                $errores[] = "El nombre no puede superar 50 caracteres.";
            }

            if (empty($errores)) {
                $model->crear($_POST);
                header("Location: categoria.php?accion=leer&msg=creado");
                exit;
            }
        }
        include __DIR__ . '/../views/categoria/formulario_crear.php';
        break;

    case 'actualizar':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: categoria.php?accion=leer");
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre_categoria'] ?? '');

            if (empty($nombre)) {
                $errores[] = "El nombre de la categoría es obligatorio.";
            } elseif (strlen($nombre) > 50) {
                $errores[] = "El nombre no puede superar 50 caracteres.";
            }

            if (empty($errores)) {
                $model->actualizar($_POST);
                header("Location: categoria.php?accion=leer&msg=actualizado");
                exit;
            }
        }
        $registro = $model->leerUno($id);
        include __DIR__ . '/../views/categoria/formulario_actualizar.php';
        break;

    case 'borrar':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $model->borrar($id);
        }
        header("Location: categoria.php?accion=leer&msg=borrado");
        exit;

    case 'leer':
    default:
        $registros = $model->leer();
        include __DIR__ . '/../views/categoria/index.php';
        break;
}

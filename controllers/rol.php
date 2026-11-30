<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('usuarios_gestionar');
require_once __DIR__ . '/../models/rol.php';

$model = new Rol();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

switch ($accion) {

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre_rol'] ?? '');

            if (empty($nombre)) {
                $errores[] = "El nombre del rol es obligatorio.";
            } elseif (strlen($nombre) > 20) {
                $errores[] = "El nombre no puede superar 20 caracteres.";
            }

            if (empty($errores)) {
                $model->crear($_POST);
                header("Location: rol.php?accion=leer&msg=creado");
                exit;
            }
        }
        include __DIR__ . '/../views/rol/formulario_crear.php';
        break;

    case 'actualizar':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: rol.php?accion=leer");
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre_rol'] ?? '');

            if (empty($nombre)) {
                $errores[] = "El nombre del rol es obligatorio.";
            } elseif (strlen($nombre) > 20) {
                $errores[] = "El nombre no puede superar 20 caracteres.";
            }

            if (empty($errores)) {
                $model->actualizar($_POST);
                header("Location: rol.php?accion=leer&msg=actualizado");
                exit;
            }
        }
        $registro = $model->leerUno($id);
        include __DIR__ . '/../views/rol/formulario_actualizar.php';
        break;

    case 'borrar':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $model->borrar($id);
        }
        header("Location: rol.php?accion=leer&msg=borrado");
        exit;

    case 'leer':
    default:
        $registros = $model->leer();
        include __DIR__ . '/../views/rol/index.php';
        break;
}

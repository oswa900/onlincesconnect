<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('catalogos_gestionar');

require_once __DIR__ . '/../models/tipo_notificacion.php';

$model = new TipoNotificacion();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

switch ($accion) {

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre_tipo'] ?? '');

            if (empty($nombre)) {
                $errores[] = "El nombre del tipo es obligatorio.";
            } elseif (strlen($nombre) > 30) {
                $errores[] = "El nombre no puede superar 30 caracteres.";
            }

            if (empty($errores)) {
                $model->crear($_POST);
                header("Location: tipo_notificacion.php?accion=leer&msg=creado");
                exit;
            }
        }
        include __DIR__ . '/../views/tipo_notificacion/formulario_crear.php';
        break;

    case 'actualizar':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: tipo_notificacion.php?accion=leer");
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre_tipo'] ?? '');

            if (empty($nombre)) {
                $errores[] = "El nombre del tipo es obligatorio.";
            } elseif (strlen($nombre) > 30) {
                $errores[] = "El nombre no puede superar 30 caracteres.";
            }

            if (empty($errores)) {
                $model->actualizar($_POST);
                header("Location: tipo_notificacion.php?accion=leer&msg=actualizado");
                exit;
            }
        }
        $registro = $model->leerUno($id);
        include __DIR__ . '/../views/tipo_notificacion/formulario_actualizar.php';
        break;

    case 'borrar':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $model->borrar($id);
        }
        header("Location: tipo_notificacion.php?accion=leer&msg=borrado");
        exit;

    case 'leer':
    default:
        $registros = $model->leer();
        include __DIR__ . '/../views/tipo_notificacion/index.php';
        break;
}

<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('catalogos_gestionar');

require_once __DIR__ . '/../models/logro.php';

$model = new Logro();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

switch ($accion) {

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre_logro'] ?? '');
            $xp = $_POST['xp_recompensa'] ?? 0;

            if (empty($nombre)) {
                $errores[] = "El nombre del logro es obligatorio.";
            } elseif (strlen($nombre) > 50) {
                $errores[] = "El nombre no puede superar 50 caracteres.";
            }
            if (!is_numeric($xp) || (int)$xp < 0) {
                $errores[] = "El XP debe ser un número mayor o igual a 0.";
            }

            if (empty($errores)) {
                $model->crear($_POST);
                header("Location: logro.php?accion=leer&msg=creado");
                exit;
            }
        }
        include __DIR__ . '/../views/logro/formulario_crear.php';
        break;

    case 'actualizar':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: logro.php?accion=leer");
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre_logro'] ?? '');
            $xp = $_POST['xp_recompensa'] ?? 0;

            if (empty($nombre)) {
                $errores[] = "El nombre del logro es obligatorio.";
            } elseif (strlen($nombre) > 50) {
                $errores[] = "El nombre no puede superar 50 caracteres.";
            }
            if (!is_numeric($xp) || (int)$xp < 0) {
                $errores[] = "El XP debe ser un número mayor o igual a 0.";
            }

            if (empty($errores)) {
                $model->actualizar($_POST);
                header("Location: logro.php?accion=leer&msg=actualizado");
                exit;
            }
        }
        $registro = $model->leerUno($id);
        include __DIR__ . '/../views/logro/formulario_actualizar.php';
        break;

    case 'borrar':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $model->borrar($id);
        }
        header("Location: logro.php?accion=leer&msg=borrado");
        exit;

    case 'leer':
    default:
        $registros = $model->leer();
        include __DIR__ . '/../views/logro/index.php';
        break;
}

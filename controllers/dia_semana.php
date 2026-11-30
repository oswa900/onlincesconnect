<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('catalogos_gestionar');

require_once __DIR__ . '/../models/dia_semana.php';

$model = new DiaSemana();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

switch ($accion) {

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre_dia'] ?? '');
            $abrev  = trim($_POST['abreviatura'] ?? '');

            if (empty($nombre)) {
                $errores[] = "El nombre del día es obligatorio.";
            } elseif (strlen($nombre) > 10) {
                $errores[] = "El nombre no puede superar 10 caracteres.";
            }
            if (empty($abrev)) {
                $errores[] = "La abreviatura es obligatoria.";
            } elseif (strlen($abrev) > 3) {
                $errores[] = "La abreviatura no puede superar 3 caracteres.";
            }

            if (empty($errores)) {
                $model->crear($_POST);
                header("Location: dia_semana.php?accion=leer&msg=creado");
                exit;
            }
        }
        include __DIR__ . '/../views/dia_semana/formulario_crear.php';
        break;

    case 'actualizar':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: dia_semana.php?accion=leer");
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre_dia'] ?? '');
            $abrev  = trim($_POST['abreviatura'] ?? '');

            if (empty($nombre)) {
                $errores[] = "El nombre del día es obligatorio.";
            } elseif (strlen($nombre) > 10) {
                $errores[] = "El nombre no puede superar 10 caracteres.";
            }
            if (empty($abrev)) {
                $errores[] = "La abreviatura es obligatoria.";
            } elseif (strlen($abrev) > 3) {
                $errores[] = "La abreviatura no puede superar 3 caracteres.";
            }

            if (empty($errores)) {
                $model->actualizar($_POST);
                header("Location: dia_semana.php?accion=leer&msg=actualizado");
                exit;
            }
        }
        $registro = $model->leerUno($id);
        include __DIR__ . '/../views/dia_semana/formulario_actualizar.php';
        break;

    case 'borrar':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $model->borrar($id);
        }
        header("Location: dia_semana.php?accion=leer&msg=borrado");
        exit;

    case 'leer':
    default:
        $registros = $model->leer();
        include __DIR__ . '/../views/dia_semana/index.php';
        break;
}

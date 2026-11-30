<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('catalogos_gestionar');
require_once __DIR__ . '/../models/disponibilidad.php';

$model = new Disponibilidad();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

switch ($accion) {
    case 'crear':
        $perfiles = $model->leerPerfilesList();
        $dias = $model->leerDiasList();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $model->crear($_POST);
                header("Location: disponibilidad.php?accion=leer&msg=creado");
                exit;
            } catch(Exception $e) {
                $errores[] = $e->getMessage();
            }
        }
        include __DIR__ . '/../views/disponibilidad/formulario.php';
        break;

    case 'actualizar':
        $perfiles = $model->leerPerfilesList();
        $dias = $model->leerDiasList();
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: disponibilidad.php?accion=leer");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $model->actualizar($_POST);
                header("Location: disponibilidad.php?accion=leer&msg=actualizado");
                exit;
            } catch(Exception $e) {
                $errores[] = $e->getMessage();
            }
        }
        $registro = $model->leerUno($id);
        include __DIR__ . '/../views/disponibilidad/formulario.php';
        break;

    case 'borrar':
        $id = $_GET['id'] ?? null;
        if ($id) {
            try { $model->borrar($id); } catch(PDOException $e) {}
        }
        header("Location: disponibilidad.php?accion=leer&msg=borrado");
        exit;

    case 'leer':
    default:
        $registros = $model->leer();
        include __DIR__ . '/../views/disponibilidad/index.php';
        break;
}

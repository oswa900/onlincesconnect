<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('catalogos_gestionar');
require_once __DIR__ . '/../models/resena.php';

$model = new Resena();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

switch ($accion) {
    case 'crear':
        $tutorias = $model->leerTutorias();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $model->crear($_POST);
                header("Location: resena.php?accion=leer&msg=creado");
                exit;
            } catch(PDOException $e) {
                $errores[] = "Error BD: " . $e->getMessage();
            }
        }
        include __DIR__ . '/../views/resena/formulario.php';
        break;

    case 'actualizar':
        $tutorias = $model->leerTutorias();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: resena.php?accion=leer");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $model->actualizar($_POST);
                header("Location: resena.php?accion=leer&msg=actualizado");
                exit;
            } catch(PDOException $e) {
                $errores[] = "Error BD: " . $e->getMessage();
            }
        }
        $registro = $model->leerUno($id);
        include __DIR__ . '/../views/resena/formulario.php';
        break;

    case 'borrar':
        $id = $_GET['id'] ?? null;
        if ($id) {
            try { $model->borrar($id); } catch(PDOException $e) {}
        }
        header("Location: resena.php?accion=leer&msg=borrado");
        exit;

    case 'leer':
    default:
        $registros = $model->leer();
        include __DIR__ . '/../views/resena/index.php';
        break;
}

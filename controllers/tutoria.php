<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('catalogos_gestionar');
require_once __DIR__ . '/../models/tutoria.php';

$model = new Tutoria();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

// Helper para cargar combos
function cargarCombos($model) {
    return [
        'alumnos' => $model->leerAlumnos(),
        'tutores' => $model->leerTutores(),
        'materias' => $model->leerMaterias(),
        'estatus' => $model->leerEstatus()
    ];
}

switch ($accion) {
    case 'crear':
        $combos = cargarCombos($model);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                if ($_POST['hora_inicio'] >= $_POST['hora_fin']) {
                    throw new Exception("Hora de inicio mayor o igual a hora de fin.");
                }
                $model->crear($_POST);
                header("Location: tutoria.php?accion=leer&msg=creado");
                exit;
            } catch(Exception $e) {
                $errores[] = "Error BD: " . $e->getMessage();
            }
        }
        include __DIR__ . '/../views/tutoria/formulario.php';
        break;

    case 'actualizar':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: tutoria.php?accion=leer");
            exit;
        }

        $combos = cargarCombos($model);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                if ($_POST['hora_inicio'] >= $_POST['hora_fin']) {
                    throw new Exception("Hora de inicio mayor o igual a hora de fin.");
                }
                $model->actualizar($_POST);
                header("Location: tutoria.php?accion=leer&msg=actualizado");
                exit;
            } catch(Exception $e) {
                $errores[] = "Error BD: " . $e->getMessage();
            }
        }
        $registro = $model->leerUno($id);
        include __DIR__ . '/../views/tutoria/formulario.php';
        break;

    case 'borrar':
        $id = $_GET['id'] ?? null;
        if ($id) {
            try { $model->borrar($id); } catch(PDOException $e) {}
        }
        header("Location: tutoria.php?accion=leer&msg=borrado");
        exit;

    case 'leer':
    default:
        $registros = $model->leer();
        include __DIR__ . '/../views/tutoria/index.php';
        break;
}

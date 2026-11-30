<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('catalogos_gestionar');

require_once __DIR__ . '/../models/tutor_materia.php';
require_once __DIR__ . '/../models/perfil_tutor.php'; // Para obtener datos del tutor a mostrar en la vista

$model = new TutorMateria();
$modelPT = new PerfilTutor();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

switch ($accion) {
    case 'gestionar':
        $id_pt = $_GET['id'] ?? null;
        if (!$id_pt) {
            header("Location: tutor_materia.php?accion=leer");
            exit;
        }
        
        $perfil = $modelPT->leerUno($id_pt);
        if (!$perfil) {
            header("Location: tutor_materia.php?accion=leer");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $materias = $_POST['materias'] ?? [];
            if ($model->asignarMaterias($id_pt, $materias)) {
                header("Location: tutor_materia.php?accion=leer&msg=actualizado");
                exit;
            } else {
                $errores[] = "Error al actualizar las asignaturas.";
            }
        }
        
        $materias_tutor = $model->leerMateriasPorTutor($id_pt);
        include __DIR__ . '/../views/tutor_materia/formulario_gestionar.php';
        break;

    case 'leer':
    default:
        $registros = $model->leerPerfiles();
        include __DIR__ . '/../views/tutor_materia/index.php';
        break;
}

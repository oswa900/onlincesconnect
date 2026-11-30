<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('catalogos_gestionar');
require_once __DIR__ . '/../models/perfil_tutor.php';

$model = new PerfilTutor();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

switch ($accion) {

    case 'crear':
        $usuarios = $model->leerUsuariosTutores();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_usuario = $_POST['id_usuario'] ?? '';
            if (empty($id_usuario)) {
                $errores[] = "Debes seleccionar un usuario.";
            }

            if (empty($errores)) {
                try {
                    $model->crear($_POST);
                    header("Location: perfil_tutor.php?accion=leer&msg=creado");
                    exit;
                } catch(PDOException $e) {
                    $errores[] = "Error BD: " . $e->getMessage();
                }
            }
        }
        include __DIR__ . '/../views/perfil_tutor/formulario_crear.php';
        break;

    case 'actualizar':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: perfil_tutor.php?accion=leer");
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $model->actualizar($_POST);
                header("Location: perfil_tutor.php?accion=leer&msg=actualizado");
                exit;
            } catch(PDOException $e) {
                $errores[] = "Error BD: " . $e->getMessage();
            }
        }
        $registro = $model->leerUno($id);
        include __DIR__ . '/../views/perfil_tutor/formulario_actualizar.php';
        break;

    case 'borrar':
        $id = $_GET['id'] ?? null;
        if ($id) {
            try {
                $model->borrar($id);
            } catch(PDOException $e) {
                // error fk
            }
        }
        header("Location: perfil_tutor.php?accion=leer&msg=borrado");
        exit;

    case 'leer':
    default:
        $registros = $model->leer();
        include __DIR__ . '/../views/perfil_tutor/index.php';
        break;
}

<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('catalogos_gestionar');

require_once __DIR__ . '/../models/recurso_educativo.php';

$model = new RecursoEducativo();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

switch ($accion) {

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = trim($_POST['titulo'] ?? '');
            $url    = trim($_POST['url_recurso'] ?? '');

            if (empty($titulo)) $errores[] = "El título es obligatorio.";
            elseif (strlen($titulo) > 100) $errores[] = "El título no puede superar 100 caracteres.";

            if (!empty($url) && !filter_var($url, FILTER_VALIDATE_URL)) {
                $errores[] = "La URL del recurso no tiene un formato válido (debe iniciar con http:// o https://).";
            }

            if (empty($errores)) {
                $model->crear($_POST);
                header("Location: recurso_educativo.php?accion=leer&msg=creado"); exit;
            }
        }
        include __DIR__ . '/../views/recurso_educativo/formulario_crear.php';
        break;

    case 'actualizar':
        $id = $_GET['id'] ?? null;
        if (!$id) { header("Location: recurso_educativo.php?accion=leer"); exit; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = trim($_POST['titulo'] ?? '');
            $url    = trim($_POST['url_recurso'] ?? '');

            if (empty($titulo)) $errores[] = "El título es obligatorio.";
            elseif (strlen($titulo) > 100) $errores[] = "El título no puede superar 100 caracteres.";

            if (!empty($url) && !filter_var($url, FILTER_VALIDATE_URL)) {
                $errores[] = "La URL del recurso no tiene un formato válido.";
            }

            if (empty($errores)) {
                $model->actualizar($_POST);
                header("Location: recurso_educativo.php?accion=leer&msg=actualizado"); exit;
            }
        }
        $registro = $model->leerUno($id);
        include __DIR__ . '/../views/recurso_educativo/formulario_actualizar.php';
        break;

    case 'borrar':
        $id = $_GET['id'] ?? null;
        if ($id) $model->borrar($id);
        header("Location: recurso_educativo.php?accion=leer&msg=borrado"); exit;

    default:
        $registros = $model->leer();
        include __DIR__ . '/../views/recurso_educativo/index.php';
        break;
}

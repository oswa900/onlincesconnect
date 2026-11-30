<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('catalogos_gestionar');

require_once __DIR__ . '/../models/mensaje_contacto.php';

$model = new MensajeContacto();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

switch ($accion) {

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre  = trim($_POST['nombre_completo'] ?? '');
            $correo  = trim($_POST['correo'] ?? '');
            $mensaje = trim($_POST['mensaje'] ?? '');

            if (empty($nombre))   $errores[] = "El nombre completo es obligatorio.";
            elseif (strlen($nombre) > 200) $errores[] = "El nombre no puede superar 200 caracteres.";

            if (empty($correo))   $errores[] = "El correo es obligatorio.";
            elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errores[] = "El correo no tiene un formato válido.";
            elseif (strlen($correo) > 100) $errores[] = "El correo no puede superar 100 caracteres.";

            if (empty($mensaje))  $errores[] = "El mensaje es obligatorio.";

            if (empty($errores)) {
                $model->crear($_POST);
                header("Location: mensaje_contacto.php?accion=leer&msg=creado"); exit;
            }
        }
        include __DIR__ . '/../views/mensaje_contacto/formulario_crear.php';
        break;

    case 'actualizar':
        $id = $_GET['id'] ?? null;
        if (!$id) { header("Location: mensaje_contacto.php?accion=leer"); exit; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre  = trim($_POST['nombre_completo'] ?? '');
            $correo  = trim($_POST['correo'] ?? '');
            $mensaje = trim($_POST['mensaje'] ?? '');

            if (empty($nombre))  $errores[] = "El nombre completo es obligatorio.";
            elseif (strlen($nombre) > 200) $errores[] = "El nombre no puede superar 200 caracteres.";

            if (empty($correo))  $errores[] = "El correo es obligatorio.";
            elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errores[] = "El correo no tiene un formato válido.";

            if (empty($mensaje)) $errores[] = "El mensaje es obligatorio.";

            if (empty($errores)) {
                $model->actualizar($_POST);
                header("Location: mensaje_contacto.php?accion=leer&msg=actualizado"); exit;
            }
        }
        $registro = $model->leerUno($id);
        include __DIR__ . '/../views/mensaje_contacto/formulario_actualizar.php';
        break;

    case 'borrar':
        $id = $_GET['id'] ?? null;
        if ($id) $model->borrar($id);
        header("Location: mensaje_contacto.php?accion=leer&msg=borrado"); exit;

    default:
        $registros = $model->leer();
        include __DIR__ . '/../views/mensaje_contacto/index.php';
        break;
}

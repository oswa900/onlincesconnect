<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('usuarios_gestionar');
require_once __DIR__ . '/../models/rol_permiso.php';
require_once __DIR__ . '/../models/rol.php';

$model = new RolPermiso();
$modelRol = new Rol();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

switch ($accion) {
    case 'gestionar':
        $id_rol = $_GET['id'] ?? null;
        if (!$id_rol) {
            header("Location: rol_permiso.php?accion=leer");
            exit;
        }
        
        $rol = $modelRol->leerUno($id_rol);
        if (!$rol) {
            header("Location: rol_permiso.php?accion=leer");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $permisos = $_POST['permisos'] ?? [];
            if ($model->asignarPermisos($id_rol, $permisos)) {
                header("Location: rol_permiso.php?accion=leer&msg=actualizado");
                exit;
            } else {
                $errores[] = "Error al actualizar los permisos.";
            }
        }
        
        $permisos_rol = $model->leerPermisosPorRol($id_rol);
        include __DIR__ . '/../views/rol_permiso/formulario_gestionar.php';
        break;

    case 'leer':
    default:
        $registros = $model->leerRoles();
        include __DIR__ . '/../views/rol_permiso/index.php';
        break;
}

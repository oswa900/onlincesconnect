<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('catalogos_gestionar');

require_once __DIR__ . '/../models/usuario_logro.php';
require_once __DIR__ . '/../models/usuario.php'; 

$model = new UsuarioLogro();
$modelU = new Usuario();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

switch ($accion) {
    case 'gestionar':
        $id_u = $_GET['id'] ?? null;
        if (!$id_u) {
            header("Location: usuario_logro.php?accion=leer");
            exit;
        }
        
        $usuario = $modelU->leerUno($id_u);
        if (!$usuario) {
            header("Location: usuario_logro.php?accion=leer");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $logros = $_POST['logros'] ?? [];
            if ($model->asignarLogros($id_u, $logros)) {
                header("Location: usuario_logro.php?accion=leer&msg=actualizado");
                exit;
            } else {
                $errores[] = "Error al actualizar los logros.";
            }
        }
        
        $logros_usuario = $model->leerLogrosPorUsuario($id_u);
        include __DIR__ . '/../views/usuario_logro/formulario_gestionar.php';
        break;

    case 'leer':
    default:
        $registros = $model->leerUsuariosConTotal();
        include __DIR__ . '/../views/usuario_logro/index.php';
        break;
}

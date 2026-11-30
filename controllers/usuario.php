<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('usuarios_gestionar');
require_once __DIR__ . '/../models/usuario.php';
require_once __DIR__ . '/../classes/fileupload.class.php';

$model = new Usuario();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

switch ($accion) {
    case 'crear':
        $roles = $model->leerRoles();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre          = trim($_POST['nombre'] ?? '');
            $primer_apellido = trim($_POST['primer_apellido'] ?? '');
            $correo          = trim($_POST['correo_institucional'] ?? '');
            $password        = $_POST['password'] ?? '';
            $id_rol          = $_POST['id_rol'] ?? '';

            if (empty($nombre) || empty($primer_apellido) || empty($correo) || empty($password) || empty($id_rol)) {
                $errores[] = "Nombre, Primer Apellido, Correo, Contraseña y Rol son obligatorios.";
            }

            // Subida de foto si viene
            $foto_url = null;
            if (!empty($_FILES['foto_url']['name'])) {
                $upload = FileUpload::subirImagen($_FILES['foto_url'], 'fotos');
                if (!$upload['ok']) {
                    $errores[] = "Foto: " . $upload['error'];
                } else {
                    $foto_url = $upload['ruta'];
                }
            }

            if (empty($errores)) {
                try {
                    $data = $_POST;
                    $data['foto_url'] = $foto_url;
                    $model->crear($data);

                    // Enviar correo de bienvenida real
                    require_once __DIR__ . '/../classes/mailer.class.php';
                    Mailer::enviarBienvenida($correo, $nombre . ' ' . $primer_apellido, $correo, $password);

                    header("Location: usuario.php?accion=leer&msg=creado");
                    exit;
                } catch(PDOException $e) {
                    $errores[] = "Error al crear: " . $e->getMessage();
                }
            }
        }
        include __DIR__ . '/../views/usuario/formulario_crear.php';
        break;

    case 'actualizar':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: usuario.php?accion=leer");
            exit;
        }
        $roles   = $model->leerRoles();
        $registro = $model->leerUno($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre          = trim($_POST['nombre'] ?? '');
            $primer_apellido = trim($_POST['primer_apellido'] ?? '');
            $correo          = trim($_POST['correo_institucional'] ?? '');
            $id_rol          = $_POST['id_rol'] ?? '';

            if (empty($nombre) || empty($primer_apellido) || empty($correo) || empty($id_rol)) {
                $errores[] = "Nombre, Primer Apellido, Correo y Rol son obligatorios.";
            }

            // Subida de foto si viene
            $foto_url = $registro['foto_url']; // mantener la anterior por defecto
            if (!empty($_FILES['foto_url']['name'])) {
                $upload = FileUpload::subirImagen($_FILES['foto_url'], 'fotos', $registro['foto_url']);
                if (!$upload['ok']) {
                    $errores[] = "Foto: " . $upload['error'];
                } else {
                    $foto_url = $upload['ruta'];
                }
            }

            if (empty($errores)) {
                try {
                    $data = $_POST;
                    $data['foto_url'] = $foto_url;
                    $model->actualizar($data);
                    header("Location: usuario.php?accion=leer&msg=actualizado");
                    exit;
                } catch(PDOException $e) {
                    $errores[] = "Error al actualizar: " . $e->getMessage();
                }
            }
        }
        include __DIR__ . '/../views/usuario/formulario_actualizar.php';
        break;

    case 'borrar':
        $id = $_GET['id'] ?? null;
        if ($id) {
            try {
                // Borrar foto física si existe
                $reg = $model->leerUno($id);
                if ($reg && $reg['foto_url']) {
                    $ruta = __DIR__ . '/../' . ltrim($reg['foto_url'], '/');
                    if (file_exists($ruta)) unlink($ruta);
                }
                $model->borrar($id);
                header("Location: usuario.php?accion=leer&msg=borrado");
            } catch(PDOException $e) {
                header("Location: usuario.php?accion=leer&error=Dependencias existentes, no se puede eliminar.");
            }
            exit;
        }
        header("Location: usuario.php?accion=leer");
        exit;

    case 'leer':
    default:
        $registros = $model->leer();
        include __DIR__ . '/../views/usuario/index.php';
        break;
}

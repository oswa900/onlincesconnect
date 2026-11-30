<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('catalogos_gestionar');
require_once __DIR__ . '/../models/certificacion_tutor.php';
require_once __DIR__ . '/../classes/fileupload.class.php';

$model  = new CertificacionTutor();
$accion = $_GET['accion'] ?? 'leer';
$errores = [];

switch ($accion) {
    case 'crear':
        $perfiles = $model->leerPerfilesList();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Subir documento con validación de seguridad
                $url_doc = null;
                if (!empty($_FILES['url_documento']['name'])) {
                    $upload = FileUpload::subirDocumento($_FILES['url_documento'], 'certificaciones');
                    if (!$upload['ok']) {
                        $errores[] = "Documento: " . $upload['error'];
                    } else {
                        $url_doc = $upload['ruta'];
                    }
                }

                if (empty($errores)) {
                    $model->crear($_POST, $url_doc);
                    header("Location: certificacion_tutor.php?accion=leer&msg=creado");
                    exit;
                }
            } catch(PDOException $e) {
                $errores[] = "Error BD: " . $e->getMessage();
            }
        }
        include __DIR__ . '/../views/certificacion_tutor/formulario.php';
        break;

    case 'actualizar':
        $perfiles = $model->leerPerfilesList();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: certificacion_tutor.php?accion=leer");
            exit;
        }
        $registro = $model->leerUno($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $url_doc = null; // null = no actualizar
                if (!empty($_FILES['url_documento']['name'])) {
                    $upload = FileUpload::subirDocumento(
                        $_FILES['url_documento'],
                        'certificaciones',
                        $registro['url_documento'] // Borra el anterior si existe
                    );
                    if (!$upload['ok']) {
                        $errores[] = "Documento: " . $upload['error'];
                    } else {
                        $url_doc = $upload['ruta'];
                    }
                }

                if (empty($errores)) {
                    $model->actualizar($_POST, $url_doc);
                    header("Location: certificacion_tutor.php?accion=leer&msg=actualizado");
                    exit;
                }
            } catch(PDOException $e) {
                $errores[] = "Error BD: " . $e->getMessage();
            }
        }
        include __DIR__ . '/../views/certificacion_tutor/formulario.php';
        break;

    case 'borrar':
        $id = $_GET['id'] ?? null;
        if ($id) {
            try { $model->borrar($id); } catch(PDOException $e) {}
        }
        header("Location: certificacion_tutor.php?accion=leer&msg=borrado");
        exit;

    case 'leer':
    default:
        $registros = $model->leer();
        include __DIR__ . '/../views/certificacion_tutor/index.php';
        break;
}

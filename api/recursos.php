<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../models/recurso_educativo.php';

$model = new RecursoEducativo();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'] ?? ($_GET['id'] ?? null);
        if ($id && $model->borrar($id)) {
            echo json_encode(['status' => 'success', 'message' => 'Eliminado exitosamente']);
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'No se pudo eliminar o falta el ID']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Método no permitido. Esta API solo soporta DELETE.']);
        break;
}

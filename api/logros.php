<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../models/logro.php';

$model = new Logro();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if ($data && $model->crear($data)) {
            http_response_code(201);
            echo json_encode(['status' => 'success', 'message' => 'Creado exitosamente']);
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'No se pudo crear o faltan datos']);
        }
        break;
        
    case 'GET':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $data = $model->leerUno($id);
            if ($data) {
                echo json_encode(['status' => 'success', 'data' => $data]);
            } else {
                http_response_code(404);
                echo json_encode(['status' => 'error', 'message' => 'No encontrado']);
            }
        } else {
            $data = $model->leer();
            echo json_encode(['status' => 'success', 'data' => $data]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Método no permitido. Esta API solo soporta GET y POST.']);
        break;
}

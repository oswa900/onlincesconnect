<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../models/materia.php';

$model = new Materia();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $data = $model->leerUno($id);
            if ($data) {
                echo json_encode(['status' => 'success', 'data' => $data]);
            } else {
                http_response_code(404);
                echo json_encode(['status' => 'error', 'message' => 'Materia no encontrada']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Se requiere proporcionar un ID (GETOne)']);
        }
        break;
        
    case 'POST':
        // Leer el JSON del cuerpo de la petición
        $input = json_decode(file_get_contents("php://input"), true);
        
        if (!empty($input['nombre_materia'])) {
            try {
                $model->crear($input);
                http_response_code(201); // Creado
                echo json_encode(['status' => 'success', 'message' => 'Materia creada exitosamente vía API']);
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(['status' => 'error', 'message' => 'Error al crear la materia: ' . $e->getMessage()]);
            }
        } else {
            http_response_code(400); // Bad Request
            echo json_encode(['status' => 'error', 'message' => 'El campo nombre_materia es obligatorio']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Método no permitido. Esta API solo soporta GET y POST.']);
        break;
}

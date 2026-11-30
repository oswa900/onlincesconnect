<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../models/tutoria.php';

$model = new Tutoria();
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
                echo json_encode(['status' => 'error', 'message' => 'No encontrado']);
            }
        } else {
            $data = $model->leer();
            echo json_encode(['status' => 'success', 'data' => $data]);
        }
        break;
        
    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);
        if (!empty($input['id_usuario_alumno']) && !empty($input['id_perfil_tutor']) && !empty($input['id_materia'])) {
            try {
                $model->crear($input);
                http_response_code(201);
                echo json_encode(['status' => 'success', 'message' => 'Tutoría creada exitosamente vía API']);
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(['status' => 'error', 'message' => 'Error al crear la tutoría: ' . $e->getMessage()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Faltan campos obligatorios (id_usuario_alumno, id_perfil_tutor, id_materia)']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Método no permitido. Esta API solo soporta GET y POST.']);
        break;
}

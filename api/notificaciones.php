<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../models/notificacion.php';

$model = new Notificacion();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        
        // Validación de llaves foráneas requeridas
        if (isset($data['id_usuario']) && isset($data['id_tipo']) && isset($data['mensaje'])) {
            try {
                if ($model->crear($data)) {
                    http_response_code(201);
                    echo json_encode(['status' => 'success', 'message' => 'Notificación creada exitosamente']);
                } else {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'No se pudo crear la notificación']);
                }
            } catch (PDOException $e) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Error de Base de Datos: ' . $e->getMessage()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Faltan datos requeridos (id_usuario, id_tipo, mensaje)']);
        }
        break;
        
    case 'GET':
        $data = $model->leer();
        echo json_encode(['status' => 'success', 'data' => $data]);
        break;

    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Método no permitido. Esta API soporta POST y GET.']);
        break;
}

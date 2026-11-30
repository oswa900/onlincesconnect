<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

require_once __DIR__ . '/../../models/tutor_materia.php';

try {
    $model = new TutorMateria();
    $perfiles = $model->leerPerfiles();
    
    $asesores = [];
    foreach ($perfiles as $p) {
        $materias_raw = $model->leerMateriasPorTutor($p['id_perfil_tutor']);
        $materias = [];
        foreach ($materias_raw as $m) {
            if ($m['asignado'] == 1) {
                $materias[] = $m['nombre_materia'];
            }
        }
        
        $asesores[] = [
            'id' => $p['id_perfil_tutor'],
            'nombre' => $p['nombre'] . ' ' . $p['primer_apellido'],
            'carrera' => 'Ingeniería en Sistemas',
            'foto' => null, 
            'materias' => $materias
        ];
    }
    
    echo json_encode(['status' => 'success', 'data' => $asesores]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

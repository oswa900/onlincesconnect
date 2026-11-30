<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

require_once __DIR__ . '/../../classes/sistema.class.php';

class Stats extends Sistema {
    public function getStats() {
        $db = $this->getDb();
        
        // Tutorías por Categoría (Usaremos esto como "Carrera")
        $sqlCategorias = "SELECT c.nombre_categoria as label, COUNT(t.id_tutoria) as total 
                          FROM tutoria t 
                          JOIN materia m ON t.id_materia = m.id_materia 
                          JOIN categoria c ON m.id_categoria = c.id_categoria 
                          GROUP BY c.id_categoria";
        $stmtCat = $db->query($sqlCategorias);
        $categorias = $stmtCat->fetchAll(PDO::FETCH_ASSOC);
        
        // Materias más solicitadas
        $sqlMaterias = "SELECT m.nombre_materia as label, COUNT(t.id_tutoria) as total 
                        FROM tutoria t 
                        JOIN materia m ON t.id_materia = m.id_materia 
                        GROUP BY m.id_materia 
                        ORDER BY total DESC LIMIT 5";
        $stmtMat = $db->query($sqlMaterias);
        $materias = $stmtMat->fetchAll(PDO::FETCH_ASSOC);
        
        // Fallback de datos simulados si la BD está vacía (para que las gráficas se vean bien en la demo)
        if (empty($categorias)) {
            $categorias = [
                ['label' => 'Sistemas Computacionales', 'total' => 45], 
                ['label' => 'Ingeniería Industrial', 'total' => 30], 
                ['label' => 'Mecatrónica', 'total' => 15],
                ['label' => 'Gestión Empresarial', 'total' => 20]
            ];
        }

        if (empty($materias)) {
            $materias = [
                ['label' => 'Cálculo Diferencial', 'total' => 25], 
                ['label' => 'Física Clásica', 'total' => 18], 
                ['label' => 'Programación Orientada a Objetos', 'total' => 35],
                ['label' => 'Química', 'total' => 12],
                ['label' => 'Ecuaciones Diferenciales', 'total' => 22]
            ];
        }

        return [
            'tutorias_por_carrera' => $categorias,
            'materias_top' => $materias
        ];
    }
}

try {
    $stats = new Stats();
    echo json_encode(['status' => 'success', 'data' => $stats->getStats()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

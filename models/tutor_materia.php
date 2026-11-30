<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class TutorMateria extends Sistema {

    function leerPerfiles() {
        $sql = "SELECT pt.id_perfil_tutor, u.nombre, u.primer_apellido, COUNT(tm.id_materia) as total_materias 
                FROM perfil_tutor pt 
                JOIN usuario u ON pt.id_usuario = u.id_usuario 
                LEFT JOIN tutor_materia tm ON pt.id_perfil_tutor = tm.id_perfil_tutor 
                GROUP BY pt.id_perfil_tutor, u.nombre, u.primer_apellido 
                ORDER BY u.nombre ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerMateriasPorTutor($id_perfil_tutor) {
        $sql = "SELECT m.*, c.nombre_categoria,
                CASE WHEN tm.id_materia IS NOT NULL THEN 1 ELSE 0 END as asignado 
                FROM materia m 
                LEFT JOIN categoria c ON m.id_categoria = c.id_categoria 
                LEFT JOIN tutor_materia tm ON m.id_materia = tm.id_materia AND tm.id_perfil_tutor = :id 
                ORDER BY c.nombre_categoria ASC, m.nombre_materia ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id_perfil_tutor, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function asignarMaterias($id_perfil_tutor, $materias_ids) {
        try {
            $this->getDb()->beginTransaction();

            // Eliminar previos
            $sqlD = "DELETE FROM tutor_materia WHERE id_perfil_tutor = :id";
            $stmtD = $this->getDb()->prepare($sqlD);
            $stmtD->bindValue(':id', $id_perfil_tutor, PDO::PARAM_INT);
            $stmtD->execute();

            // Insertar nuevos
            if (!empty($materias_ids) && is_array($materias_ids)) {
                $sqlI = "INSERT INTO tutor_materia (id_perfil_tutor, id_materia) VALUES (:id_pt, :id_m)";
                $stmtI = $this->getDb()->prepare($sqlI);
                
                foreach ($materias_ids as $id_mat) {
                    $stmtI->bindValue(':id_pt', $id_perfil_tutor, PDO::PARAM_INT);
                    $stmtI->bindValue(':id_m', $id_mat, PDO::PARAM_INT);
                    $stmtI->execute();
                }
            }

            $this->getDb()->commit();
            return true;
        } catch (Exception $e) {
            $this->getDb()->rollBack();
            return false;
        }
    }
}

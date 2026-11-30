<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class Materia extends Sistema {

    function leer() {
        $sql = "SELECT m.*, c.nombre_categoria 
                FROM materia m 
                LEFT JOIN categoria c ON m.id_categoria = c.id_categoria 
                ORDER BY m.id_materia ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT m.*, c.nombre_categoria 
                FROM materia m 
                LEFT JOIN categoria c ON m.id_categoria = c.id_categoria 
                WHERE m.id_materia = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    function crear($data) {
        $sql = "INSERT INTO materia (nombre_materia, semestre) VALUES (:nombre_materia, :semestre)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_materia', $data['nombre_materia']);
        $stmt->bindValue(':semestre', isset($data['semestre']) && $data['semestre'] !== '' ? (int)$data['semestre'] : null, PDO::PARAM_INT);
        return $stmt->execute();
    }

    function actualizar($data) {
        $sql = "UPDATE materia SET nombre_materia = :nombre_materia, semestre = :semestre WHERE id_materia = :id_materia";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_materia', $data['nombre_materia']);
        $stmt->bindValue(':semestre', isset($data['semestre']) && $data['semestre'] !== '' ? (int)$data['semestre'] : null, PDO::PARAM_INT);
        $stmt->bindValue(':id_materia', $data['id_materia'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    function borrar($id) {
        $sql = "DELETE FROM materia WHERE id_materia = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

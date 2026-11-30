<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class DiaSemana extends Sistema {

    function leer() {
        $sql = "SELECT * FROM dia_semana ORDER BY id_dia ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT * FROM dia_semana WHERE id_dia = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    function crear($data) {
        $sql = "INSERT INTO dia_semana (nombre_dia, abreviatura) VALUES (:nombre_dia, :abreviatura)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_dia', $data['nombre_dia']);
        $stmt->bindValue(':abreviatura', $data['abreviatura']);
        return $stmt->execute();
    }

    function actualizar($data) {
        $sql = "UPDATE dia_semana SET nombre_dia = :nombre_dia, abreviatura = :abreviatura WHERE id_dia = :id_dia";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_dia', $data['nombre_dia']);
        $stmt->bindValue(':abreviatura', $data['abreviatura']);
        $stmt->bindValue(':id_dia', $data['id_dia'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    function borrar($id) {
        $sql = "DELETE FROM dia_semana WHERE id_dia = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

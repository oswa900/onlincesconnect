<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class EstadoValidacion extends Sistema {

    function leer() {
        $sql = "SELECT * FROM estado_validacion ORDER BY id_estado ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT * FROM estado_validacion WHERE id_estado = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    function crear($data) {
        $sql = "INSERT INTO estado_validacion (nombre_estado) VALUES (:nombre_estado)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_estado', $data['nombre_estado']);
        return $stmt->execute();
    }

    function actualizar($data) {
        $sql = "UPDATE estado_validacion SET nombre_estado = :nombre_estado WHERE id_estado = :id_estado";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_estado', $data['nombre_estado']);
        $stmt->bindValue(':id_estado', $data['id_estado'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    function borrar($id) {
        $sql = "DELETE FROM estado_validacion WHERE id_estado = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

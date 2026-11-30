<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class Rol extends Sistema {

    function leer() {
        $sql = "SELECT * FROM rol ORDER BY id_rol ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT * FROM rol WHERE id_rol = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    function crear($data) {
        $sql = "INSERT INTO rol (nombre_rol) VALUES (:nombre_rol)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_rol', $data['nombre_rol']);
        return $stmt->execute();
    }

    function actualizar($data) {
        $sql = "UPDATE rol SET nombre_rol = :nombre_rol WHERE id_rol = :id_rol";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_rol', $data['nombre_rol']);
        $stmt->bindValue(':id_rol', $data['id_rol'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    function borrar($id) {
        $sql = "DELETE FROM rol WHERE id_rol = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

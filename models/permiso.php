<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class Permiso extends Sistema {

    function leer() {
        $sql = "SELECT * FROM permiso ORDER BY id_permiso ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT * FROM permiso WHERE id_permiso = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    function crear($data) {
        $sql = "INSERT INTO permiso (nombre_permiso, descripcion) VALUES (:nombre_permiso, :descripcion)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_permiso', $data['nombre_permiso']);
        $stmt->bindValue(':descripcion', $data['descripcion']);
        return $stmt->execute();
    }

    function actualizar($data) {
        $sql = "UPDATE permiso SET nombre_permiso = :nombre_permiso, descripcion = :descripcion WHERE id_permiso = :id_permiso";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_permiso', $data['nombre_permiso']);
        $stmt->bindValue(':descripcion', $data['descripcion']);
        $stmt->bindValue(':id_permiso', $data['id_permiso'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    function borrar($id) {
        $sql = "DELETE FROM permiso WHERE id_permiso = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class Categoria extends Sistema {

    function leer() {
        $sql = "SELECT * FROM categoria ORDER BY id_categoria ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT * FROM categoria WHERE id_categoria = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    function crear($data) {
        $sql = "INSERT INTO categoria (nombre_categoria) VALUES (:nombre_categoria)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_categoria', $data['nombre_categoria']);
        return $stmt->execute();
    }

    function actualizar($data) {
        $sql = "UPDATE categoria SET nombre_categoria = :nombre_categoria WHERE id_categoria = :id_categoria";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_categoria', $data['nombre_categoria']);
        $stmt->bindValue(':id_categoria', $data['id_categoria'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    function borrar($id) {
        $sql = "DELETE FROM categoria WHERE id_categoria = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

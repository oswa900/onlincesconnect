<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class EstatusTutoria extends Sistema {

    function leer() {
        $sql = "SELECT * FROM estatus_tutoria ORDER BY id_estatus ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT * FROM estatus_tutoria WHERE id_estatus = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    function crear($data) {
        $sql = "INSERT INTO estatus_tutoria (nombre_estatus) VALUES (:nombre_estatus)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_estatus', $data['nombre_estatus']);
        return $stmt->execute();
    }

    function actualizar($data) {
        $sql = "UPDATE estatus_tutoria SET nombre_estatus = :nombre_estatus WHERE id_estatus = :id_estatus";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_estatus', $data['nombre_estatus']);
        $stmt->bindValue(':id_estatus', $data['id_estatus'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    function borrar($id) {
        $sql = "DELETE FROM estatus_tutoria WHERE id_estatus = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

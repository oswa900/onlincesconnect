<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class TipoNotificacion extends Sistema {

    function leer() {
        $sql = "SELECT * FROM tipo_notificacion ORDER BY id_tipo ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT * FROM tipo_notificacion WHERE id_tipo = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    function crear($data) {
        $sql = "INSERT INTO tipo_notificacion (nombre_tipo) VALUES (:nombre_tipo)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_tipo', $data['nombre_tipo']);
        return $stmt->execute();
    }

    function actualizar($data) {
        $sql = "UPDATE tipo_notificacion SET nombre_tipo = :nombre_tipo WHERE id_tipo = :id_tipo";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_tipo', $data['nombre_tipo']);
        $stmt->bindValue(':id_tipo', $data['id_tipo'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    function borrar($id) {
        $sql = "DELETE FROM tipo_notificacion WHERE id_tipo = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

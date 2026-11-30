<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class MensajeContacto extends Sistema {

    function leer() {
        $sql = "SELECT * FROM mensaje_contacto ORDER BY id_mensaje DESC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT * FROM mensaje_contacto WHERE id_mensaje = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    function crear($data) {
        $sql = "INSERT INTO mensaje_contacto (nombre_completo, correo, mensaje) VALUES (:nombre_completo, :correo, :mensaje)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_completo', $data['nombre_completo']);
        $stmt->bindValue(':correo', $data['correo']);
        $stmt->bindValue(':mensaje', $data['mensaje']);
        return $stmt->execute();
    }

    function actualizar($data) {
        $sql = "UPDATE mensaje_contacto SET nombre_completo = :nombre_completo, correo = :correo, mensaje = :mensaje WHERE id_mensaje = :id_mensaje";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_completo', $data['nombre_completo']);
        $stmt->bindValue(':correo', $data['correo']);
        $stmt->bindValue(':mensaje', $data['mensaje']);
        $stmt->bindValue(':id_mensaje', $data['id_mensaje'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    function borrar($id) {
        $sql = "DELETE FROM mensaje_contacto WHERE id_mensaje = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

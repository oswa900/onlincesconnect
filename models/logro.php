<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class Logro extends Sistema {

    function leer() {
        $sql = "SELECT * FROM logro ORDER BY id_logro ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT * FROM logro WHERE id_logro = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    function crear($data) {
        $sql = "INSERT INTO logro (nombre_logro, descripcion, xp_requerida) VALUES (:nombre_logro, :descripcion, :xp_requerida)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_logro', $data['nombre_logro']);
        $stmt->bindValue(':descripcion', $data['descripcion'] ?? null);
        $stmt->bindValue(':xp_requerida', (int)($data['xp_requerida'] ?? 0), PDO::PARAM_INT);
        return $stmt->execute();
    }

    function actualizar($data) {
        $sql = "UPDATE logro SET nombre_logro = :nombre_logro, descripcion = :descripcion, xp_requerida = :xp_requerida WHERE id_logro = :id_logro";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre_logro', $data['nombre_logro']);
        $stmt->bindValue(':descripcion', $data['descripcion'] ?? null);
        $stmt->bindValue(':xp_requerida', (int)($data['xp_requerida'] ?? 0), PDO::PARAM_INT);
        $stmt->bindValue(':id_logro', $data['id_logro'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    function borrar($id) {
        $sql = "DELETE FROM logro WHERE id_logro = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class RecursoEducativo extends Sistema {

    function leer() {
        $sql = "SELECT * FROM recurso_educativo ORDER BY id_recurso DESC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT * FROM recurso_educativo WHERE id_recurso = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    function crear($data) {
        $sql = "INSERT INTO recurso_educativo (titulo, url_recurso) VALUES (:titulo, :url_recurso)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':titulo', $data['titulo']);
        $stmt->bindValue(':url_recurso', $data['url_recurso'] ?? null);
        return $stmt->execute();
    }

    function actualizar($data) {
        $sql = "UPDATE recurso_educativo SET titulo = :titulo, url_recurso = :url_recurso WHERE id_recurso = :id_recurso";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':titulo', $data['titulo']);
        $stmt->bindValue(':url_recurso', $data['url_recurso'] ?? null);
        $stmt->bindValue(':id_recurso', $data['id_recurso'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    function borrar($id) {
        $sql = "DELETE FROM recurso_educativo WHERE id_recurso = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

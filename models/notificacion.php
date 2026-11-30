<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class Notificacion extends Sistema {

    function leer() {
        $sql = "SELECT n.*, u.nombre, u.primer_apellido, tn.nombre_tipo 
                FROM notificacion n 
                JOIN usuario u ON n.id_usuario = u.id_usuario 
                JOIN tipo_notificacion tn ON n.id_tipo = tn.id_tipo 
                ORDER BY n.fecha_envio DESC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function crear($data) {
        $sql = "INSERT INTO notificacion (id_usuario, id_tipo, titulo, mensaje) 
                VALUES (:id_usuario, :id_tipo, :titulo, :mensaje)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id_usuario', $data['id_usuario'], PDO::PARAM_INT);
        $stmt->bindValue(':id_tipo', $data['id_tipo'], PDO::PARAM_INT);
        $stmt->bindValue(':titulo', $data['titulo'] ?? 'Sin título');
        $stmt->bindValue(':mensaje', $data['mensaje']);
        return $stmt->execute();
    }
}

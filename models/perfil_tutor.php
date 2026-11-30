<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class PerfilTutor extends Sistema {

    function leer() {
        $sql = "SELECT pt.*, u.nombre, u.primer_apellido, u.correo_institucional 
                FROM perfil_tutor pt 
                JOIN usuario u ON pt.id_usuario = u.id_usuario 
                ORDER BY pt.id_perfil_tutor DESC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT pt.*, u.nombre, u.primer_apellido 
                FROM perfil_tutor pt 
                JOIN usuario u ON pt.id_usuario = u.id_usuario 
                WHERE pt.id_perfil_tutor = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    function leerUsuariosTutores() {
        // Obtenemos a los usuarios que tengan el rol tutor (suponiendo que su id_rol no siempre se sabe, buscamos por nombre 'tutor')
        // O simplemente traemos a todos los usuarios que no tengan perfil aún
        $sql = "SELECT u.id_usuario, u.nombre, u.primer_apellido, u.correo_institucional 
                FROM usuario u 
                LEFT JOIN perfil_tutor pt ON u.id_usuario = pt.id_usuario 
                JOIN rol r ON u.id_rol = r.id_rol 
                WHERE r.nombre_rol = 'tutor' AND pt.id_usuario IS NULL 
                ORDER BY u.nombre ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function crear($data) {
        $sql = "INSERT INTO perfil_tutor (id_usuario, descripcion_detallada, total_sesiones, calificacion_promedio) 
                VALUES (:id_user, :desc, :sesiones, :calif)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id_user', $data['id_usuario'], PDO::PARAM_INT);
        $stmt->bindValue(':desc', $data['descripcion_detallada'] ?? null);
        $stmt->bindValue(':sesiones', $data['total_sesiones'] ?? 0, PDO::PARAM_INT);
        $stmt->bindValue(':calif', $data['calificacion_promedio'] ?? 0, PDO::PARAM_STR);
        return $stmt->execute();
    }

    function actualizar($data) {
        $sql = "UPDATE perfil_tutor SET descripcion_detallada = :desc, total_sesiones = :sesiones, calificacion_promedio = :calif WHERE id_perfil_tutor = :id_perfil_tutor";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':desc', $data['descripcion_detallada'] ?? null);
        $stmt->bindValue(':sesiones', $data['total_sesiones'] ?? 0, PDO::PARAM_INT);
        $stmt->bindValue(':calif', $data['calificacion_promedio'] ?? 0, PDO::PARAM_STR);
        $stmt->bindValue(':id_perfil_tutor', $data['id_perfil_tutor'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    function borrar($id) {
        $sql = "DELETE FROM perfil_tutor WHERE id_perfil_tutor = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

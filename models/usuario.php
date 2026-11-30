<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class Usuario extends Sistema {

    function leer() {
        $sql = "SELECT u.*, r.nombre_rol 
                FROM usuario u 
                LEFT JOIN rol r ON u.id_rol = r.id_rol 
                ORDER BY u.id_usuario DESC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT * FROM usuario WHERE id_usuario = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    function leerRoles() {
        $sql = "SELECT * FROM rol ORDER BY nombre_rol ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function crear($data) {
        $sql = "INSERT INTO usuario (nombre, primer_apellido, segundo_apellido, correo_institucional, password_hash, id_rol, xp_total, nivel, biografia_corta, foto_url) 
                VALUES (:nombre, :primer_apellido, :segundo_apellido, :correo, :pwd, :id_rol, :xp, :nivel, :bio, :foto)";
        
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre', $data['nombre']);
        $stmt->bindValue(':primer_apellido', $data['primer_apellido']);
        $stmt->bindValue(':segundo_apellido', $data['segundo_apellido'] ?? null);
        $stmt->bindValue(':correo', $data['correo_institucional']);
        $stmt->bindValue(':pwd', password_hash($data['password'], PASSWORD_DEFAULT));
        $stmt->bindValue(':id_rol', $data['id_rol'], PDO::PARAM_INT);
        $stmt->bindValue(':xp', $data['xp_total'] ?? 0, PDO::PARAM_INT);
        $stmt->bindValue(':nivel', $data['nivel'] ?? 1, PDO::PARAM_INT);
        $stmt->bindValue(':bio', $data['biografia_corta'] ?? null);
        $stmt->bindValue(':foto', $data['foto_url'] ?? null);
        
        return $stmt->execute();
    }

    function actualizar($data) {
        $sql = "UPDATE usuario SET 
                    nombre = :nombre, 
                    primer_apellido = :primer_apellido, 
                    segundo_apellido = :segundo_apellido, 
                    correo_institucional = :correo, 
                    id_rol = :id_rol, 
                    xp_total = :xp, 
                    nivel = :nivel, 
                    biografia_corta = :bio, 
                    foto_url = :foto ";
        
        if (!empty($data['password'])) {
            $sql .= ", password_hash = :pwd ";
        }
        $sql .= " WHERE id_usuario = :id_usuario";

        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nombre', $data['nombre']);
        $stmt->bindValue(':primer_apellido', $data['primer_apellido']);
        $stmt->bindValue(':segundo_apellido', $data['segundo_apellido'] ?? null);
        $stmt->bindValue(':correo', $data['correo_institucional']);
        $stmt->bindValue(':id_rol', $data['id_rol'], PDO::PARAM_INT);
        $stmt->bindValue(':xp', $data['xp_total'] ?? 0, PDO::PARAM_INT);
        $stmt->bindValue(':nivel', $data['nivel'] ?? 1, PDO::PARAM_INT);
        $stmt->bindValue(':bio', $data['biografia_corta'] ?? null);
        $stmt->bindValue(':foto', $data['foto_url'] ?? null);
        $stmt->bindValue(':id_usuario', $data['id_usuario'], PDO::PARAM_INT);
        
        if (!empty($data['password'])) {
            $stmt->bindValue(':pwd', password_hash($data['password'], PASSWORD_DEFAULT));
        }

        return $stmt->execute();
    }

    function borrar($id) {
        $sql = "DELETE FROM usuario WHERE id_usuario = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

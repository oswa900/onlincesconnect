<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class CertificacionTutor extends Sistema {

    function leer() {
        $sql = "SELECT c.*, u.nombre, u.primer_apellido 
                FROM certificacion_tutor c 
                JOIN perfil_tutor pt ON c.id_perfil_tutor = pt.id_perfil_tutor 
                JOIN usuario u ON pt.id_usuario = u.id_usuario 
                ORDER BY c.id_certificacion DESC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT * FROM certificacion_tutor WHERE id_certificacion = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    function leerPerfilesList() {
        $sql = "SELECT pt.id_perfil_tutor, u.nombre, u.primer_apellido, u.correo_institucional 
                FROM perfil_tutor pt 
                JOIN usuario u ON pt.id_usuario = u.id_usuario 
                ORDER BY u.nombre ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function crear($data, $url_documento = null) {
        $sql = "INSERT INTO certificacion_tutor (id_perfil_tutor, nombre_certificacion, institucion_emisora, fecha_emision, url_documento) 
                VALUES (:id_pt, :nom, :inst, :fecha, :url_doc)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id_pt', $data['id_perfil_tutor'], PDO::PARAM_INT);
        $stmt->bindValue(':nom', $data['nombre_certificacion']);
        $stmt->bindValue(':inst', $data['institucion_emisora']);
        $stmt->bindValue(':fecha', empty($data['fecha_emision']) ? null : $data['fecha_emision']);
        $stmt->bindValue(':url_doc', $url_documento);
        return $stmt->execute();
    }

    function actualizar($data, $url_documento = null) {
        if ($url_documento) {
            $sql = "UPDATE certificacion_tutor SET nombre_certificacion = :nom, institucion_emisora = :inst, fecha_emision = :fecha, url_documento = :url_doc 
                    WHERE id_certificacion = :id_cert";
        } else {
            $sql = "UPDATE certificacion_tutor SET nombre_certificacion = :nom, institucion_emisora = :inst, fecha_emision = :fecha 
                    WHERE id_certificacion = :id_cert";
        }
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':nom', $data['nombre_certificacion']);
        $stmt->bindValue(':inst', $data['institucion_emisora']);
        $stmt->bindValue(':fecha', empty($data['fecha_emision']) ? null : $data['fecha_emision']);
        $stmt->bindValue(':id_cert', $data['id_certificacion'], PDO::PARAM_INT);
        if ($url_documento) {
            $stmt->bindValue(':url_doc', $url_documento);
        }
        return $stmt->execute();
    }

    function borrar($id) {
        // Obtenemos url_documento para borrarlo fisicamente
        $registro = $this->leerUno($id);
        if ($registro && $registro['url_documento']) {
            $filepath = __DIR__ . '/../' . ltrim($registro['url_documento'], '/');
            if (file_exists($filepath)) {
                unlink($filepath);
            }
        }
        
        $sql = "DELETE FROM certificacion_tutor WHERE id_certificacion = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class Disponibilidad extends Sistema {

    function leer() {
        $sql = "SELECT d.*, pt.id_perfil_tutor, u.nombre, u.primer_apellido, ds.nombre_dia 
                FROM disponibilidad d 
                JOIN perfil_tutor pt ON d.id_perfil_tutor = pt.id_perfil_tutor 
                JOIN usuario u ON pt.id_usuario = u.id_usuario 
                JOIN dia_semana ds ON d.id_dia = ds.id_dia
                ORDER BY u.nombre ASC, d.id_dia ASC, d.hora_inicio ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT * FROM disponibilidad WHERE id_disponibilidad = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    function leerPerfilesList() {
        $sql = "SELECT pt.id_perfil_tutor, u.nombre, u.primer_apellido 
                FROM perfil_tutor pt 
                JOIN usuario u ON pt.id_usuario = u.id_usuario 
                ORDER BY u.nombre ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerDiasList() {
        $sql = "SELECT * FROM dia_semana ORDER BY id_dia ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function crear($data) {
        // Validación hora
        if ($data['hora_inicio'] >= $data['hora_fin']) {
            throw new Exception("La hora de inicio debe ser menor a la hora de fin.");
        }

        $sql = "INSERT INTO disponibilidad (id_perfil_tutor, id_dia, hora_inicio, hora_fin, capacidad) 
                VALUES (:id_pt, :dia, :ini, :fin, :cap)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id_pt', $data['id_perfil_tutor'], PDO::PARAM_INT);
        $stmt->bindValue(':dia', $data['id_dia'], PDO::PARAM_INT);
        $stmt->bindValue(':ini', $data['hora_inicio']);
        $stmt->bindValue(':fin', $data['hora_fin']);
        $stmt->bindValue(':cap', $data['capacidad'] ?: 1, PDO::PARAM_INT);
        return $stmt->execute();
    }

    function actualizar($data) {
        if ($data['hora_inicio'] >= $data['hora_fin']) {
            throw new Exception("La hora de inicio debe ser menor a la hora de fin.");
        }

        $sql = "UPDATE disponibilidad SET id_dia = :dia, hora_inicio = :ini, hora_fin = :fin, capacidad = :cap 
                WHERE id_disponibilidad = :id_disp";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':dia', $data['id_dia'], PDO::PARAM_INT);
        $stmt->bindValue(':ini', $data['hora_inicio']);
        $stmt->bindValue(':fin', $data['hora_fin']);
        $stmt->bindValue(':cap', $data['capacidad'] ?: 1, PDO::PARAM_INT);
        $stmt->bindValue(':id_disp', $data['id_disponibilidad'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    function borrar($id) {
        $sql = "DELETE FROM disponibilidad WHERE id_disponibilidad = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

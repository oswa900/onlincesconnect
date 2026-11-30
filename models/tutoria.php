<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class Tutoria extends Sistema {

    function leer() {
        $sql = "SELECT t.*, 
                       ua.nombre as alumno_nombre, ua.primer_apellido as alumno_apellido,
                       ut.nombre as tutor_nombre, ut.primer_apellido as tutor_apellido,
                       m.nombre_materia,
                       e.nombre_estatus
                FROM tutoria t
                JOIN usuario ua ON t.id_usuario_alumno = ua.id_usuario
                JOIN perfil_tutor pt ON t.id_perfil_tutor = pt.id_perfil_tutor
                JOIN usuario ut ON pt.id_usuario = ut.id_usuario
                JOIN materia m ON t.id_materia = m.id_materia
                JOIN estatus_tutoria e ON t.id_estatus = e.id_estatus
                ORDER BY t.fecha_programada DESC, t.hora_inicio DESC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT * FROM tutoria WHERE id_tutoria = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Listas para combos desplegables
    function leerAlumnos() {
        // Asumiendo que alumnos son todos los usuarios excepto admins. (O buscar por rol = alumno)
        $sql = "SELECT u.id_usuario, u.nombre, u.primer_apellido 
                FROM usuario u 
                JOIN rol r ON u.id_rol = r.id_rol 
                WHERE r.nombre_rol = 'alumno' OR r.nombre_rol = 'estudiante' 
                ORDER BY u.nombre ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        $alumnos = $stmt->fetchAll();
        if (empty($alumnos)) {
            // Fallback si no hay rol explicito alumno
            $sql = "SELECT id_usuario, nombre, primer_apellido FROM usuario ORDER BY nombre ASC";
            $stmt = $this->getDb()->prepare($sql);
            $stmt->execute();
            $alumnos = $stmt->fetchAll();
        }
        return $alumnos;
    }

    function leerTutores() {
        $sql = "SELECT pt.id_perfil_tutor, u.nombre, u.primer_apellido 
                FROM perfil_tutor pt 
                JOIN usuario u ON pt.id_usuario = u.id_usuario 
                ORDER BY u.nombre ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerMaterias() {
        $sql = "SELECT id_materia, nombre_materia FROM materia ORDER BY nombre_materia ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerEstatus() {
        $sql = "SELECT id_estatus, nombre_estatus FROM estatus_tutoria ORDER BY id_estatus ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function crear($data) {
        $sql = "INSERT INTO tutoria (id_usuario_alumno, id_perfil_tutor, id_materia, id_estatus, fecha_programada, hora_inicio, hora_fin, enlace_reunion, notas_estudiante, notas_tutor) 
                VALUES (:alumno, :tutor, :materia, :estatus, :fecha, :ini, :fin, :enlace, :notas_e, :notas_t)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':alumno', $data['id_usuario_alumno'], PDO::PARAM_INT);
        $stmt->bindValue(':tutor', $data['id_perfil_tutor'], PDO::PARAM_INT);
        $stmt->bindValue(':materia', $data['id_materia'], PDO::PARAM_INT);
        $stmt->bindValue(':estatus', $data['id_estatus'], PDO::PARAM_INT);
        $stmt->bindValue(':fecha', $data['fecha_programada']);
        $stmt->bindValue(':ini', $data['hora_inicio']);
        $stmt->bindValue(':fin', $data['hora_fin']);
        $stmt->bindValue(':enlace', $data['enlace_reunion'] ?? null);
        $stmt->bindValue(':notas_e', $data['notas_estudiante'] ?? null);
        $stmt->bindValue(':notas_t', $data['notas_tutor'] ?? null);
        return $stmt->execute();
    }

    function actualizar($data) {
        $sql = "UPDATE tutoria SET id_usuario_alumno = :alumno, id_perfil_tutor = :tutor, id_materia = :materia, id_estatus = :estatus, 
                       fecha_programada = :fecha, hora_inicio = :ini, hora_fin = :fin, enlace_reunion = :enlace, notas_estudiante = :notas_e, notas_tutor = :notas_t 
                WHERE id_tutoria = :id_tutoria";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':alumno', $data['id_usuario_alumno'], PDO::PARAM_INT);
        $stmt->bindValue(':tutor', $data['id_perfil_tutor'], PDO::PARAM_INT);
        $stmt->bindValue(':materia', $data['id_materia'], PDO::PARAM_INT);
        $stmt->bindValue(':estatus', $data['id_estatus'], PDO::PARAM_INT);
        $stmt->bindValue(':fecha', $data['fecha_programada']);
        $stmt->bindValue(':ini', $data['hora_inicio']);
        $stmt->bindValue(':fin', $data['hora_fin']);
        $stmt->bindValue(':enlace', $data['enlace_reunion'] ?? null);
        $stmt->bindValue(':notas_e', $data['notas_estudiante'] ?? null);
        $stmt->bindValue(':notas_t', $data['notas_tutor'] ?? null);
        $stmt->bindValue(':id_tutoria', $data['id_tutoria'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    function borrar($id) {
        $sql = "DELETE FROM tutoria WHERE id_tutoria = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class Resena extends Sistema {

    function leer() {
        $sql = "SELECT r.*, t.fecha_programada, 
                       ua.nombre as alumno_nombre, ua.primer_apellido as alumno_apellido,
                       ut.nombre as tutor_nombre, ut.primer_apellido as tutor_apellido
                FROM resena r
                JOIN tutoria t ON r.id_tutoria = t.id_tutoria
                JOIN usuario ua ON t.id_usuario_alumno = ua.id_usuario
                JOIN perfil_tutor pt ON t.id_perfil_tutor = pt.id_perfil_tutor
                JOIN usuario ut ON pt.id_usuario = ut.id_usuario
                ORDER BY r.fecha_resena DESC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerUno($id) {
        $sql = "SELECT * FROM resena WHERE id_resena = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    function leerTutorias() {
        // En listado de combos para Reseñas solo traemos las que ya ocurrieron o se completaron (id_estatus = finalizado/3... etc)
        // Por simplicidad traemos todas. Opcionalmente se puede filtrar.
        $sql = "SELECT t.id_tutoria, t.fecha_programada, 
                       ua.nombre as alumno_n, ut.nombre as tutor_n 
                FROM tutoria t
                JOIN usuario ua ON t.id_usuario_alumno = ua.id_usuario
                JOIN perfil_tutor pt ON t.id_perfil_tutor = pt.id_perfil_tutor
                JOIN usuario ut ON pt.id_usuario = ut.id_usuario
                ORDER BY t.fecha_programada DESC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function crear($data) {
        $sql = "INSERT INTO resena (id_tutoria, calificacion, comentario) 
                VALUES (:tutoria, :calif, :coment)";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':tutoria', $data['id_tutoria'], PDO::PARAM_INT);
        $stmt->bindValue(':calif', $data['calificacion'], PDO::PARAM_INT);
        $stmt->bindValue(':coment', $data['comentario'] ?? null);
        $res = $stmt->execute();

        $this->actualizarPromedioTutor($data['id_tutoria']);
        return $res;
    }

    function actualizar($data) {
        $sql = "UPDATE resena SET id_tutoria = :tutoria, calificacion = :calif, comentario = :coment 
                WHERE id_resena = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':tutoria', $data['id_tutoria'], PDO::PARAM_INT);
        $stmt->bindValue(':calif', $data['calificacion'], PDO::PARAM_INT);
        $stmt->bindValue(':coment', $data['comentario'] ?? null);
        $stmt->bindValue(':id', $data['id_resena'], PDO::PARAM_INT);
        $res = $stmt->execute();
        
        $this->actualizarPromedioTutor($data['id_tutoria']);
        return $res;
    }

    function borrar($id) {
        // Recorremos la id_tutoria antes de borrar para saber a quien recalcularle el promedio
        $registro = $this->leerUno($id);
        
        $sql = "DELETE FROM resena WHERE id_resena = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $res = $stmt->execute();

        if ($registro && $res) {
            $this->actualizarPromedioTutor($registro['id_tutoria']);
        }
        return $res;
    }

    private function actualizarPromedioTutor($id_tutoria) {
        // Recalcular promedio de calificacion_promedio en perfil_tutor
        $sql = "SELECT id_perfil_tutor FROM tutoria WHERE id_tutoria = :id";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id_tutoria, PDO::PARAM_INT);
        $stmt->execute();
        $tut = $stmt->fetch();

        if ($tut) {
            $id_pt = $tut['id_perfil_tutor'];
            $sqlAvg = "UPDATE perfil_tutor 
                       SET calificacion_promedio = COALESCE( (SELECT AVG(calificacion) FROM resena r JOIN tutoria t ON r.id_tutoria=t.id_tutoria WHERE t.id_perfil_tutor = :pt1), 0)
                       WHERE id_perfil_tutor = :pt2";
            $stmtA = $this->getDb()->prepare($sqlAvg);
            $stmtA->bindValue(':pt1', $id_pt, PDO::PARAM_INT);
            $stmtA->bindValue(':pt2', $id_pt, PDO::PARAM_INT);
            $stmtA->execute();
        }
    }
}

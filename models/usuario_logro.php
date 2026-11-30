<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class UsuarioLogro extends Sistema {

    function leerUsuariosConTotal() {
        $sql = "SELECT u.id_usuario, u.nombre, u.primer_apellido, u.correo_institucional, 
                       COUNT(ul.id_logro) as total_logros 
                FROM usuario u 
                LEFT JOIN usuario_logro ul ON u.id_usuario = ul.id_usuario 
                GROUP BY u.id_usuario, u.nombre, u.primer_apellido, u.correo_institucional 
                ORDER BY u.nombre ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerLogrosPorUsuario($id_usuario) {
        $sql = "SELECT l.*, 
                CASE WHEN ul.id_logro IS NOT NULL THEN 1 ELSE 0 END as asignado 
                FROM logro l 
                LEFT JOIN usuario_logro ul ON l.id_logro = ul.id_logro AND ul.id_usuario = :id 
                ORDER BY l.xp_requerida ASC, l.nombre_logro ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function asignarLogros($id_usuario, $logros_ids) {
        try {
            $this->getDb()->beginTransaction();

            $sqlD = "DELETE FROM usuario_logro WHERE id_usuario = :id";
            $stmtD = $this->getDb()->prepare($sqlD);
            $stmtD->bindValue(':id', $id_usuario, PDO::PARAM_INT);
            $stmtD->execute();

            if (!empty($logros_ids) && is_array($logros_ids)) {
                $sqlI = "INSERT INTO usuario_logro (id_usuario, id_logro) VALUES (:id_u, :id_l)";
                $stmtI = $this->getDb()->prepare($sqlI);
                
                foreach ($logros_ids as $id_l) {
                    $stmtI->bindValue(':id_u', $id_usuario, PDO::PARAM_INT);
                    $stmtI->bindValue(':id_l', $id_l, PDO::PARAM_INT);
                    $stmtI->execute();
                }
            }

            // Opcional: Recalcular la sumatoria de xp_total en tabla usuario sumando el xp_requerida de los logros
            $sqlXp = "UPDATE usuario 
                      SET xp_total = COALESCE( (SELECT SUM(l.xp_requerida) FROM usuario_logro ul JOIN logro l ON ul.id_logro=l.id_logro WHERE ul.id_usuario = :u1), 0)
                      WHERE id_usuario = :u2";
            $stmtXp = $this->getDb()->prepare($sqlXp);
            $stmtXp->bindValue(':u1', $id_usuario, PDO::PARAM_INT);
            $stmtXp->bindValue(':u2', $id_usuario, PDO::PARAM_INT);
            $stmtXp->execute();

            $this->getDb()->commit();
            return true;
        } catch (Exception $e) {
            $this->getDb()->rollBack();
            return false;
        }
    }
}

<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class RolPermiso extends Sistema {

    function leerRoles() {
        $sql = "SELECT r.*, COUNT(rp.id_permiso) as total_permisos 
                FROM rol r 
                LEFT JOIN rol_permiso rp ON r.id_rol = rp.id_rol 
                GROUP BY r.id_rol 
                ORDER BY r.id_rol ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function leerPermisosPorRol($id_rol) {
        $sql = "SELECT p.*, 
                CASE WHEN rp.id_permiso IS NOT NULL THEN 1 ELSE 0 END as asignado 
                FROM permiso p 
                LEFT JOIN rol_permiso rp ON p.id_permiso = rp.id_permiso AND rp.id_rol = :id_rol 
                ORDER BY p.nombre_permiso ASC";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':id_rol', $id_rol, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    function asignarPermisos($id_rol, $permisos_ids) {
        try {
            $this->getDb()->beginTransaction();

            // Eliminar previos
            $sqlDelete = "DELETE FROM rol_permiso WHERE id_rol = :id_rol";
            $stmtDel = $this->getDb()->prepare($sqlDelete);
            $stmtDel->bindValue(':id_rol', $id_rol, PDO::PARAM_INT);
            $stmtDel->execute();

            // Insertar nuevos
            if (!empty($permisos_ids) && is_array($permisos_ids)) {
                $sqlInsert = "INSERT INTO rol_permiso (id_rol, id_permiso) VALUES (:id_rol, :id_permiso)";
                $stmtIns = $this->getDb()->prepare($sqlInsert);
                
                foreach ($permisos_ids as $id_permiso) {
                    $stmtIns->bindValue(':id_rol', $id_rol, PDO::PARAM_INT);
                    $stmtIns->bindValue(':id_permiso', $id_permiso, PDO::PARAM_INT);
                    $stmtIns->execute();
                }
            }

            $this->getDb()->commit();
            return true;
        } catch (Exception $e) {
            $this->getDb()->rollBack();
            return false;
        }
    }
}

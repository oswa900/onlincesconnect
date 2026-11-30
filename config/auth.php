<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Auth {
    
    public static function estaLogueado() {
        return isset($_SESSION['usuario_id']);
    }

    public static function tienePermiso($permiso_requerido) {
        if (!self::estaLogueado()) return false;
        
        // Si el usuario es superadmin (ej. id_rol = 3 que definimos para admin), puede todo
        if (isset($_SESSION['rol_nombre']) && strtolower($_SESSION['rol_nombre']) === 'admin') {
            return true;
        }

        $permisos_usuario = $_SESSION['permisos'] ?? [];
        return in_array($permiso_requerido, $permisos_usuario);
    }

    public static function requerirLogin() {
        if (!self::estaLogueado()) {
            header("Location: ../login.php?error=Debes iniciar sesión");
            exit;
        }
    }

    public static function requerirPermiso($permiso_requerido) {
        self::requerirLogin();

        if (!self::tienePermiso($permiso_requerido)) {
            http_response_code(403);
            $isApi = strpos($_SERVER['REQUEST_URI'] ?? '', '/api/') !== false
                || strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false;
            if ($isApi) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['error' => 'Acceso denegado', 'permiso_requerido' => $permiso_requerido]);
                exit;
            }
            die("<h2>403 - Acceso Denegado</h2><p>No tienes permiso para acceder a esta área. (Se requiere: " . htmlspecialchars($permiso_requerido) . ")</p><a href='../admin/index.php'>Volver</a>");
        }
    }
}

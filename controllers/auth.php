<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../classes/sistema.class.php';

class AuthController extends Sistema {
    
    public function procesarLogin() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ../login.php");
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            header("Location: ../login.php?error=" . urlencode("Rellena ambos campos"));
            exit;
        }

        // Buscar usuario
        $sql = "SELECT u.*, r.nombre_rol 
                FROM usuario u 
                LEFT JOIN rol r ON u.id_rol = r.id_rol 
                WHERE u.correo_institucional = :email LIMIT 1";
        $stmt = $this->getDb()->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // Login correcto
            $_SESSION['usuario_id'] = $user['id_usuario'];
            $_SESSION['usuario_nombre'] = $user['nombre'];
            $_SESSION['rol_id'] = $user['id_rol'];
            $_SESSION['rol_nombre'] = $user['nombre_rol'];

            // Cargar permisos en sesión
            $sqlPermisos = "SELECT p.nombre_permiso 
                            FROM rol_permiso rp 
                            JOIN permiso p ON rp.id_permiso = p.id_permiso 
                            WHERE rp.id_rol = :id_rol";
            $stmtP = $this->getDb()->prepare($sqlPermisos);
            $stmtP->bindValue(':id_rol', $user['id_rol']);
            $stmtP->execute();
            $permisos = $stmtP->fetchAll(PDO::FETCH_COLUMN);
            
            $_SESSION['permisos'] = $permisos;

            if (strtolower($user['nombre_rol']) === 'admin' || strtolower($user['nombre_rol']) === 'administrador') {
                header("Location: ../admin/index.php");
            } else {
                header("Location: ../index.html");
            }
            exit;
        } else {
            // Credenciales inválidas
            header("Location: ../login.php?error=" . urlencode("Credenciales incorrectas"));
            exit;
        }
    }

    public function procesarLogout() {
        session_unset();
        session_destroy();
        header("Location: ../login.php?msg=" . urlencode("Sesión cerrada exitosamente"));
        exit;
    }
}

$controller = new AuthController();
$accion = $_GET['accion'] ?? '';

if ($accion === 'login') {
    $controller->procesarLogin();
} elseif ($accion === 'logout') {
    $controller->procesarLogout();
} else {
    header("Location: ../login.php");
    exit;
}

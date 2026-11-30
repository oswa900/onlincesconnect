<?php
require_once __DIR__ . '/../classes/sistema.class.php';
require_once __DIR__ . '/../classes/mailer.class.php';

class RecuperarController extends Sistema {

    public function solicitar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ../recuperar.php");
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        if (empty($email)) {
            header("Location: ../recuperar.php?error=Ingresa un correo");
            exit;
        }

        try {
            // Find user
            $sql = "SELECT id_usuario, nombre FROM usuario WHERE correo_institucional = :correo";
            $stmt = $this->getDb()->prepare($sql);
            $stmt->bindValue(':correo', $email);
            $stmt->execute();
            $user = $stmt->fetch();

            if ($user) {
                // Generate token
                $token = bin2hex(random_bytes(32));
                $fechaExp = date('Y-m-d H:i:s', strtotime('+1 hour'));

                $sqlInsert = "INSERT INTO token_recuperacion (id_usuario, token, fecha_expiracion) 
                              VALUES (:id_usuario, :token, :exp)";
                $stmtIns = $this->getDb()->prepare($sqlInsert);
                $stmtIns->bindValue(':id_usuario', $user['id_usuario'], PDO::PARAM_INT);
                $stmtIns->bindValue(':token', $token);
                $stmtIns->bindValue(':exp', $fechaExp);
                $stmtIns->execute();

                // Enviar correo real con PHPMailer
                $enviado = Mailer::enviarRecuperacion($email, $user['nombre'], $token);

                if ($enviado) {
                    header("Location: ../login.php?msg=" . urlencode("Se ha enviado un enlace de recuperación a tu correo institucional."));
                } else {
                    // Fallback: mostrar el link si el SMTP no está configurado
                    $link = "http://" . $_SERVER['HTTP_HOST'] . "/reset.php?token=" . $token;
                    header("Location: ../login.php?msg=" . urlencode("Enlace de recuperación (desarrollo): $link"));
                }
                exit;
            } else {
                // Mensaje genérico para no revelar si el correo existe
                header("Location: ../login.php?msg=" . urlencode("Si el correo existe, se le ha enviado un link de recuperación."));
                exit;
            }

        } catch (PDOException $e) {
            header("Location: ../recuperar.php?error=Error de base de datos");
            exit;
        }
    }

    public function resetear() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ../login.php");
            exit;
        }

        $token = $_POST['token'] ?? '';
        $pwd = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (empty($token) || empty($pwd)) {
            header("Location: ../reset.php?token=$token&error=Completa todos los campos");
            exit;
        }

        if ($pwd !== $confirm) {
            header("Location: ../reset.php?token=$token&error=Las contraseñas no coinciden");
            exit;
        }

        try {
            // Validate token
            $sql = "SELECT id_usuario FROM token_recuperacion 
                    WHERE token = :token AND usado = FALSE AND fecha_expiracion > CURRENT_TIMESTAMP LIMIT 1";
            $stmt = $this->getDb()->prepare($sql);
            $stmt->bindValue(':token', $token);
            $stmt->execute();
            $registroToken = $stmt->fetch();

            if (!$registroToken) {
                header("Location: ../login.php?error=El enlace es inválido o ha expirado.");
                exit;
            }

            // Update user password
            $this->getDb()->beginTransaction();

            $sqlUpd = "UPDATE usuario SET password_hash = :pwd WHERE id_usuario = :id_usuario";
            $stmtUpd = $this->getDb()->prepare($sqlUpd);
            $stmtUpd->bindValue(':pwd', password_hash($pwd, PASSWORD_DEFAULT));
            $stmtUpd->bindValue(':id_usuario', $registroToken['id_usuario'], PDO::PARAM_INT);
            $stmtUpd->execute();

            // Mark token as used
            $sqlT = "UPDATE token_recuperacion SET usado = TRUE WHERE token = :token";
            $stmtT = $this->getDb()->prepare($sqlT);
            $stmtT->bindValue(':token', $token);
            $stmtT->execute();

            $this->getDb()->commit();

            header("Location: ../login.php?msg=" . urlencode("Tu contraseña ha sido restablecida exitosamente."));
            exit;

        } catch (PDOException $e) {
            $this->getDb()->rollBack();
            header("Location: ../reset.php?token=$token&error=Error interno");
            exit;
        }
    }
}

$controller = new RecuperarController();
$accion = $_GET['accion'] ?? '';

if ($accion === 'solicitar') {
    $controller->solicitar();
} elseif ($accion === 'resetear') {
    $controller->resetear();
} else {
    header("Location: ../login.php");
}

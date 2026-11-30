<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

class Mailer {
    
    private static function instancia(): PHPMailer {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->SMTPDebug  = 0;
        $mail->Host       = getenv('SMTP_HOST') ?: 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = getenv('SMTP_USER') ?: 'tu_correo@ejemplo.com';
        $mail->Password   = getenv('SMTP_PASS') ?: '';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = (int)(getenv('SMTP_PORT') ?: 587);
        $mail->CharSet    = 'UTF-8';

        // Remitente
        $fromEmail = getenv('SMTP_FROM_EMAIL') ?: $mail->Username;
        $fromName  = getenv('SMTP_FROM_NAME') ?: 'OnLincesConnect';
        $mail->setFrom($fromEmail, $fromName);
        $mail->isHTML(true);

        return $mail;
    }

    /**
     * Enviar correo de recuperación de contraseña
     */
    public static function enviarRecuperacion(string $destinatario, string $nombreUsuario, string $token): bool {
        try {
            $mail = self::instancia();
            $mail->addAddress($destinatario, $nombreUsuario);
            $mail->Subject = 'Recuperación de contraseña - OnLincesConnect';

            $enlace = "http://localhost:8080/reset.php?token=" . urlencode($token);
            $mail->Body = "
                <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;'>
                    <div style='background:#0d0d0d;padding:30px;text-align:center;'>
                        <h1 style='color:#00FF88;margin:0;'>OnLincesConnect</h1>
                    </div>
                    <div style='padding:30px;background:#f9f9f9;'>
                        <h2>Hola, {$nombreUsuario}</h2>
                        <p>Recibimos una solicitud para restablecer tu contraseña. Haz clic en el siguiente botón:</p>
                        <div style='text-align:center;margin:30px 0;'>
                            <a href='{$enlace}' 
                               style='background:#00FF88;color:#0d0d0d;padding:14px 28px;text-decoration:none;border-radius:8px;font-weight:bold;font-size:16px;'>
                                Restablecer Contraseña
                            </a>
                        </div>
                        <p style='color:#888;font-size:13px;'>Este enlace expira en <strong>1 hora</strong>. Si no solicitaste este cambio, ignora este correo.</p>
                        <hr style='border:none;border-top:1px solid #ddd;'>
                        <p style='color:#aaa;font-size:12px;'>TecNM Celaya · OnLincesConnect</p>
                    </div>
                </div>
            ";
            $mail->AltBody = "Restablecer contraseña: {$enlace}";
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("PHPMailer error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Enviar correo de bienvenida al crear usuario desde admin
     */
    public static function enviarBienvenida(string $destinatario, string $nombre, string $correo, string $passwordTemporal): bool {
        try {
            $mail = self::instancia();
            $mail->addAddress($destinatario, $nombre);
            $mail->Subject = '¡Bienvenido a OnLincesConnect! - Tus credenciales';

            $mail->Body = "
                <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;'>
                    <div style='background:#0d0d0d;padding:30px;text-align:center;'>
                        <h1 style='color:#00FF88;margin:0;'>OnLincesConnect</h1>
                        <p style='color:#888;margin-top:8px;'>TecNM Celaya</p>
                    </div>
                    <div style='padding:30px;background:#f9f9f9;'>
                        <h2>¡Hola, {$nombre}! 🎉</h2>
                        <p>Tu cuenta ha sido creada exitosamente en <strong>OnLincesConnect</strong>. Aquí están tus credenciales de acceso:</p>
                        <div style='background:#e8f5e9;border-left:4px solid #00FF88;padding:15px;border-radius:4px;margin:20px 0;'>
                            <p style='margin:5px 0;'><strong>Correo:</strong> {$correo}</p>
                            <p style='margin:5px 0;'><strong>Contraseña:</strong> <code style='background:#ddd;padding:2px 6px;border-radius:3px;'>{$passwordTemporal}</code></p>
                        </div>
                        <p style='color:#666;'>Si tú mismo realizaste el registro, utiliza la contraseña que elegiste. Si un administrador creó tu cuenta, usa la contraseña de arriba y cámbiala pronto.</p>
                        <div style='text-align:center;margin:25px 0;'>
                            <a href='http://localhost:8080/login.php' 
                               style='background:#00FF88;color:#0d0d0d;padding:12px 24px;text-decoration:none;border-radius:8px;font-weight:bold;'>
                                Ir a la plataforma
                            </a>
                        </div>
                    </div>
                </div>
            ";
            $mail->AltBody = "Correo: {$correo} | Contraseña: {$passwordTemporal}";
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("PHPMailer error: " . $e->getMessage());
            return false;
        }
    }
}

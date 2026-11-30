<?php
require_once __DIR__ . '/../classes/sistema.class.php';

class RegistroController extends Sistema {

    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ../registro.php");
            exit;
        }

        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $userType = $_POST['user_type'] ?? 'alumno'; // 'alumno' o 'tutor'

        // Basic validations
        if (empty($fullName) || empty($email) || empty($password)) {
            $this->redirectError("Todos los campos marcados con * son obligatorios.", $fullName, $email);
        }

        if ($password !== $confirmPassword) {
            $this->redirectError("Las contraseñas no coinciden.", $fullName, $email);
        }

        // Domain validation (Deshabilitado temporalmente para pruebas)
        /*
        if (!str_ends_with($email, '@itcelaya.edu.mx') && !str_ends_with($email, '@celaya.tecnm.mx')) {
            $this->redirectError("Debes usar un correo institucional válido.", $fullName, $email);
        }
        */

        // Split name (nombre, primer_apellido, segundo_apellido)
        $parts = explode(' ', $fullName);
        $nombre = $parts[0];
        $primerApellido = $parts[1] ?? '';
        $segundoApellido = '';
        if (count($parts) > 2) {
            $segundoApellido = implode(' ', array_slice($parts, 2));
        }
        if (empty($primerApellido)) {
            $primerApellido = $nombre; // fallback if user only typed 1 word
        }

        try {
            // Find role ID for the chosen type
            $sqlRol = "SELECT id_rol FROM rol WHERE nombre_rol = :nombre LIMIT 1";
            $stmtR = $this->getDb()->prepare($sqlRol);
            $stmtR->bindValue(':nombre', $userType);
            $stmtR->execute();
            $rol = $stmtR->fetch();

            if (!$rol) {
                $this->redirectError("Error interno: Rol no encontrado en sistema.", $fullName, $email);
            }

            // Check if email already exists
            $sqlCheck = "SELECT id_usuario FROM usuario WHERE correo_institucional = :correo";
            $stmtC = $this->getDb()->prepare($sqlCheck);
            $stmtC->bindValue(':correo', $email);
            $stmtC->execute();
            if ($stmtC->fetch()) {
                $this->redirectError("Ese correo ya está registrado.", $fullName, $email);
            }

            // Insert User
            $sqlInsert = "INSERT INTO usuario (nombre, primer_apellido, segundo_apellido, correo_institucional, password_hash, id_rol) 
                          VALUES (:nom, :ape1, :ape2, :email, :pwd, :rol)";
            $stmtI = $this->getDb()->prepare($sqlInsert);
            $stmtI->bindValue(':nom', $nombre);
            $stmtI->bindValue(':ape1', $primerApellido);
            $stmtI->bindValue(':ape2', $segundoApellido);
            $stmtI->bindValue(':email', $email);
            $stmtI->bindValue(':pwd', password_hash($password, PASSWORD_DEFAULT));
            $stmtI->bindValue(':rol', $rol['id_rol']);
            $stmtI->execute();

            header("Location: ../login.php?msg=" . urlencode("Cuenta creada exitosamente. ¡Bienvenido a On LincesConnect!"));
            exit;

        } catch (PDOException $e) {
            $this->redirectError("Error de base de datos: " . $e->getMessage(), $fullName, $email);
        }
    }

    private function redirectError($msg, $name, $email) {
        $url = "../registro.php?error=" . urlencode($msg) . "&name=" . urlencode($name) . "&email=" . urlencode($email);
        header("Location: $url");
        exit;
    }
}

$controller = new RegistroController();
$controller->registrar();

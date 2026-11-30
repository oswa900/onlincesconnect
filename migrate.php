<?php
// MIGRACIÓN DE ESQUEMA - Solo CLI o administrador autenticado
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/config/auth.php';
    Auth::requerirPermiso('admin');
}

$host     = getenv('DBHOST') ?: 'localhost';
$dbname   = getenv('DBNAME') ?: 'connect';
$user     = getenv('DBUSER') ?: 'connect';
$password = getenv('DBPASSWORD') ?: '';

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (Exception $e) {
    die("<pre>❌ No se pudo conectar: " . $e->getMessage() . "</pre>");
}

echo "<pre style='font-family:monospace;font-size:13px;background:#111;color:#0f0;padding:20px;'>";
echo "=== MIGRACIÓN DE ESQUEMA BD → ALINEACIÓN CON PHP ===\n\n";

// Función helper para ejecutar SQL ignorando errores de "ya existe / ya fue renombrado"
function ejecutar($pdo, $sql, $descripcion) {
    try {
        $pdo->exec($sql);
        echo "✅ $descripcion\n";
    } catch (PDOException $e) {
        $msg = $e->getMessage();
        // Si el error es que la columna ya no existe o ya tiene el nombre nuevo, avisar pero continuar
        echo "⚠️  $descripcion → " . trim($msg) . "\n";
    }
}

// ============================
// TABLA: usuario (Actualización de restricciones)
// ============================
echo "\n--- TABLA: usuario ---\n";
ejecutar($pdo, "ALTER TABLE usuario DROP CONSTRAINT IF EXISTS usuario_correo_institucional_check", "Eliminar restricción de correo institucional (@itcelaya.edu.mx)");

// ============================
// TABLA: tutoria
// ============================
echo "\n--- TABLA: tutoria ---\n";
ejecutar($pdo, "ALTER TABLE tutoria RENAME COLUMN id_alumno TO id_usuario_alumno",   "Renombrar id_alumno → id_usuario_alumno");
ejecutar($pdo, "ALTER TABLE tutoria RENAME COLUMN fecha_tutoria TO fecha_programada", "Renombrar fecha_tutoria → fecha_programada");
ejecutar($pdo, "ALTER TABLE tutoria RENAME COLUMN link_sala TO enlace_reunion",       "Renombrar link_sala → enlace_reunion");
ejecutar($pdo, "ALTER TABLE tutoria DROP COLUMN IF EXISTS duracion_minutos",           "Eliminar duracion_minutos");
ejecutar($pdo, "ALTER TABLE tutoria DROP COLUMN IF EXISTS google_event_id",            "Eliminar google_event_id");
ejecutar($pdo, "ALTER TABLE tutoria ADD COLUMN IF NOT EXISTS hora_fin TIME",           "Agregar hora_fin");
ejecutar($pdo, "ALTER TABLE tutoria ADD COLUMN IF NOT EXISTS notas_estudiante TEXT",   "Agregar notas_estudiante");
ejecutar($pdo, "ALTER TABLE tutoria ADD COLUMN IF NOT EXISTS notas_tutor TEXT",        "Agregar notas_tutor");

// ============================
// TABLA: certificacion_tutor
// ============================
echo "\n--- TABLA: certificacion_tutor ---\n";
ejecutar($pdo, "ALTER TABLE certificacion_tutor RENAME COLUMN url_comprobante TO url_documento",    "Renombrar url_comprobante → url_documento");
ejecutar($pdo, "ALTER TABLE certificacion_tutor DROP COLUMN IF EXISTS id_estado",                   "Eliminar id_estado");
ejecutar($pdo, "ALTER TABLE certificacion_tutor ADD COLUMN IF NOT EXISTS fecha_emision DATE",        "Agregar fecha_emision");
ejecutar($pdo, "ALTER TABLE certificacion_tutor ADD COLUMN IF NOT EXISTS institucion_emisora VARCHAR(150)", "Agregar institucion_emisora");

// ============================
// TABLA: disponibilidad
// ============================
echo "\n--- TABLA: disponibilidad ---\n";
ejecutar($pdo, "ALTER TABLE disponibilidad ADD COLUMN IF NOT EXISTS capacidad INT DEFAULT 1", "Agregar capacidad");

// ============================
// TABLA: logro
// ============================
echo "\n--- TABLA: logro ---\n";
ejecutar($pdo, "ALTER TABLE logro RENAME COLUMN xp_recompensa TO xp_requerida", "Renombrar xp_recompensa → xp_requerida");

// ============================
// TABLA: permiso (crear si no existe)
// ============================
echo "\n--- TABLA: permiso ---\n";
ejecutar($pdo, "CREATE TABLE IF NOT EXISTS permiso (
    id_permiso SERIAL PRIMARY KEY,
    nombre_permiso VARCHAR(50) NOT NULL UNIQUE,
    descripcion TEXT
)", "Crear tabla permiso (si no existe)");

// ============================
// TABLA: rol_permiso
// ============================
echo "\n--- TABLA: rol_permiso ---\n";
ejecutar($pdo, "CREATE TABLE IF NOT EXISTS rol_permiso (
    id_rol     INT REFERENCES rol(id_rol) ON DELETE CASCADE,
    id_permiso INT REFERENCES permiso(id_permiso) ON DELETE CASCADE,
    PRIMARY KEY (id_rol, id_permiso)
)", "Crear tabla rol_permiso (si no existe)");

// ============================
// TABLA: token_recuperacion
// ============================
echo "\n--- TABLA: token_recuperacion ---\n";
ejecutar($pdo, "CREATE TABLE IF NOT EXISTS token_recuperacion (
    id_token         SERIAL PRIMARY KEY,
    id_usuario       INT REFERENCES usuario(id_usuario) ON DELETE CASCADE,
    token            VARCHAR(255) UNIQUE NOT NULL,
    usado            BOOLEAN DEFAULT FALSE,
    fecha_creacion   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_expiracion TIMESTAMP NOT NULL
)", "Crear tabla token_recuperacion (si no existe)");

// ============================
// Verificación final
// ============================
echo "\n\n=== VERIFICACIÓN COLUMNAS DE tutoria ===\n";
$cols = $pdo->query("SELECT column_name, data_type FROM information_schema.columns WHERE table_name='tutoria' ORDER BY ordinal_position")->fetchAll(PDO::FETCH_ASSOC);
foreach ($cols as $c) {
    echo "  · {$c['column_name']} ({$c['data_type']})\n";
}

echo "\n✅ MIGRACIÓN COMPLETADA. Borra este archivo: /src/migrate.php\n";
echo "</pre>";

<?php
/**
 * FileUpload — Clase de seguridad para manejo de archivos
 * Centraliza la validación y subida de imágenes y documentos
 */
class FileUpload {

    // Tipos MIME permitidos para IMÁGENES DE PERFIL/TUTOR
    const TIPOS_IMAGEN = [
        'image/jpeg' => 'jpg',
        'image/jpg'  => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];

    // Tipos MIME permitidos para DOCUMENTOS DE CERTIFICACIÓN
    const TIPOS_DOCUMENTO = [
        'image/jpeg'       => 'jpg',
        'image/jpg'        => 'jpg',
        'image/png'        => 'png',
        'application/pdf'  => 'pdf',
    ];

    // Tamaño máximo: 10 MB en bytes
    const MAX_SIZE_BYTES = 10 * 1024 * 1024;

    /**
     * Sube un archivo de imagen (foto de perfil, etc.)
     * @param array  $file      Elemento de $_FILES
     * @param string $subdir    Subdirectorio dentro de /uploads/ (ej: 'fotos')
     * @param string|null $anterior  Ruta del archivo anterior para borrar
     * @return array ['ok' => bool, 'ruta' => string|null, 'error' => string|null]
     */
    public static function subirImagen(array $file, string $subdir, ?string $anterior = null): array {
        return self::subir($file, $subdir, self::TIPOS_IMAGEN, $anterior);
    }

    /**
     * Sube un documento (PDF, imagen) para certificaciones
     */
    public static function subirDocumento(array $file, string $subdir, ?string $anterior = null): array {
        return self::subir($file, $subdir, self::TIPOS_DOCUMENTO, $anterior);
    }

    /**
     * Lógica central de subida y validación
     */
    private static function subir(array $file, string $subdir, array $tiposPermitidos, ?string $anterior): array {
        // Si no vino archivo (campo vacío), no hay error: simplemente no se actualiza
        if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return ['ok' => true, 'ruta' => null, 'error' => null];
        }

        // Error de subida de PHP
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errores = [
                UPLOAD_ERR_INI_SIZE   => 'El archivo excede el límite del servidor.',
                UPLOAD_ERR_FORM_SIZE  => 'El archivo excede el límite del formulario.',
                UPLOAD_ERR_PARTIAL    => 'El archivo se subió parcialmente.',
                UPLOAD_ERR_NO_TMP_DIR => 'No hay carpeta temporal disponible.',
                UPLOAD_ERR_CANT_WRITE => 'Error al escribir el archivo en disco.',
            ];
            return ['ok' => false, 'ruta' => null, 'error' => $errores[$file['error']] ?? 'Error desconocido al subir.'];
        }

        // ── VALIDACIÓN 1: Tamaño máximo (10 MB)
        if ($file['size'] > self::MAX_SIZE_BYTES) {
            $mb = round($file['size'] / 1024 / 1024, 2);
            return ['ok' => false, 'ruta' => null, 'error' => "El archivo pesa {$mb} MB. El máximo permitido es 10 MB."];
        }

        // ── VALIDACIÓN 2: Tipo MIME real (no solo la extensión del nombre)
        $finfo    = new finfo(FILEINFO_MIME_TYPE);
        $mimeReal = $finfo->file($file['tmp_name']);

        if (!array_key_exists($mimeReal, $tiposPermitidos)) {
            $permitidos = implode(', ', array_keys($tiposPermitidos));
            return ['ok' => false, 'ruta' => null, 'error' => "Tipo de archivo no permitido ({$mimeReal}). Formatos válidos: {$permitidos}"];
        }

        // ── VALIDACIÓN 3: Para imágenes, verificar que el binario sea realmente una imagen
        if (in_array($mimeReal, ['image/jpeg','image/jpg','image/png','image/gif','image/webp'])) {
            if (@getimagesize($file['tmp_name']) === false) {
                return ['ok' => false, 'ruta' => null, 'error' => 'El archivo no es una imagen válida.'];
            }
        }

        // ── VALIDACIÓN 4: Extensión del nombre original coincide con MIME
        $extPermitida = $tiposPermitidos[$mimeReal];
        $extOriginal  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $extensionesEquivalentes = ['jpg' => ['jpg', 'jpeg'], 'jpeg' => ['jpg', 'jpeg']];
        $extNorm = $extensionesEquivalentes[$extOriginal] ?? [$extOriginal];
        if (!in_array($extPermitida, $extNorm) && $extOriginal !== $extPermitida) {
            return ['ok' => false, 'ruta' => null, 'error' => "La extensión del archivo (.{$extOriginal}) no coincide con su contenido real."];
        }

        // ── GUARDAR ARCHIVO
        $uploadDir = __DIR__ . '/../uploads/' . $subdir . '/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $nombreFinal = uniqid('', true) . '_' . time() . '.' . $extPermitida;
        $rutaFinal   = $uploadDir . $nombreFinal;

        if (!move_uploaded_file($file['tmp_name'], $rutaFinal)) {
            return ['ok' => false, 'ruta' => null, 'error' => 'No se pudo guardar el archivo en el servidor.'];
        }

        // ── BORRAR ARCHIVO ANTERIOR si se reemplazó
        if ($anterior) {
            $rutaAnterior = __DIR__ . '/../' . ltrim($anterior, '/');
            if (file_exists($rutaAnterior)) {
                unlink($rutaAnterior);
            }
        }

        return ['ok' => true, 'ruta' => '/uploads/' . $subdir . '/' . $nombreFinal, 'error' => null];
    }
}

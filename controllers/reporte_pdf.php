<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('catalogos_gestionar');

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../classes/sistema.class.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$db = (new Sistema())->getDbPublic();

// ── Consultar datos para el reporte
$tutoriasSQL = "SELECT t.id_tutoria, t.fecha_programada, t.hora_inicio, t.hora_fin, t.enlace_reunion,
                       ua.nombre as alumno_nombre, ua.primer_apellido as alumno_apellido,
                       ut.nombre as tutor_nombre, ut.primer_apellido as tutor_apellido,
                       m.nombre_materia, e.nombre_estatus
                FROM tutoria t
                JOIN usuario ua ON t.id_usuario_alumno = ua.id_usuario
                JOIN perfil_tutor pt ON t.id_perfil_tutor = pt.id_perfil_tutor
                JOIN usuario ut ON pt.id_usuario = ut.id_usuario
                JOIN materia m ON t.id_materia = m.id_materia
                JOIN estatus_tutoria e ON t.id_estatus = e.id_estatus
                ORDER BY t.fecha_programada DESC, t.hora_inicio DESC";

$stmt = $db->prepare($tutoriasSQL);
$stmt->execute();
$tutorias = $stmt->fetchAll();

$total = count($tutorias);
$ahora = date('d/m/Y H:i');

// ── Construir HTML del reporte
$html = "
<!DOCTYPE html>
<html lang='es'>
<head>
<meta charset='UTF-8'>
<style>
  body { font-family: Arial, sans-serif; font-size: 11px; color: #222; }
  h1   { color: #00804D; font-size: 20px; margin-bottom: 4px; }
  p.sub { color: #555; margin: 0 0 16px; font-size: 10px; }
  table { width: 100%; border-collapse: collapse; margin-top: 10px; }
  thead tr { background: #00804D; color: white; }
  th, td { border: 1px solid #ccc; padding: 5px 8px; text-align: left; }
  tbody tr:nth-child(even) { background: #f4f4f4; }
  .badge { padding: 2px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; }
  .pendiente   { background: #fff3cd; color: #856404; }
  .confirmada  { background: #d1e7dd; color: #0f5132; }
  .cancelada   { background: #f8d7da; color: #842029; }
  .finalizada  { background: #cff4fc; color: #055160; }
  .footer { margin-top: 20px; font-size: 10px; color: #888; border-top: 1px solid #ddd; padding-top: 8px; }
  .resumen { background: #e8f5e9; border-left: 4px solid #00804D; padding: 10px; margin-bottom: 16px; }
</style>
</head>
<body>
  <h1>📋 Reporte de Tutorías — OnLincesConnect</h1>
  <p class='sub'>TecNM Campus Celaya · Generado el {$ahora}</p>

  <div class='resumen'>
    <strong>Total de sesiones registradas:</strong> {$total}
  </div>
  
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Fecha</th>
        <th>Horario</th>
        <th>Materia</th>
        <th>Alumno</th>
        <th>Tutor</th>
        <th>Estatus</th>
      </tr>
    </thead>
    <tbody>
";

foreach ($tutorias as $i => $t) {
    $estatus    = htmlspecialchars($t['nombre_estatus']);
    $clase      = strtolower($estatus);
    $alumno     = htmlspecialchars($t['alumno_nombre'] . ' ' . $t['alumno_apellido']);
    $tutor      = htmlspecialchars($t['tutor_nombre'] . ' ' . $t['tutor_apellido']);
    $materia    = htmlspecialchars($t['nombre_materia']);
    $fecha      = htmlspecialchars($t['fecha_programada']);
    $horario    = htmlspecialchars(substr($t['hora_inicio'],0,5) . ' - ' . substr($t['hora_fin'],0,5));

    $html .= "
      <tr>
        <td>" . ($i + 1) . "</td>
        <td>{$fecha}</td>
        <td>{$horario}</td>
        <td>{$materia}</td>
        <td>{$alumno}</td>
        <td>{$tutor}</td>
        <td><span class='badge {$clase}'>{$estatus}</span></td>
      </tr>
    ";
}

$html .= "
    </tbody>
  </table>
  <div class='footer'>
    OnLincesConnect &copy; " . date('Y') . " · TecNM Celaya · Reporte generado automáticamente con Dompdf
  </div>
</body>
</html>
";

// ── Generar PDF con Dompdf
$options = new Options();
$options->set('defaultFont', 'Arial');
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', false);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

// ── Enviar al navegador como descarga
$dompdf->stream('reporte_tutorias_' . date('Ymd_His') . '.pdf', ['Attachment' => true]);

<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('catalogos_gestionar');

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../classes/sistema.class.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

$db = (new Sistema())->getDbPublic();

$wb = new Spreadsheet();


// HOJA 1: Tutorías por Tutor
$sh1 = $wb->getActiveSheet()->setTitle('Tutorías por Tutor');
$sh1 = $wb->getActiveSheet();

$sh1->setCellValue('A1', 'OnLincesConnect — KPIs del Sistema');
$sh1->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('00804D');
$sh1->getStyle('A1')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('FFFFFF');
$sh1->mergeCells('A1:D1');
$sh1->getRowDimension(1)->setRowHeight(28);
$sh1->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

$sh1->setCellValue('A2', 'Generado: ' . date('d/m/Y H:i'));
$sh1->getStyle('A2')->getFont()->setItalic(true)->setSize(9);
$sh1->mergeCells('A2:D2');

$headers = ['Tutor', 'Total Sesiones', 'Calificación Promedio', 'Sesiones Finalizadas'];
$col = 'A';
foreach ($headers as $h) {
    $sh1->setCellValue($col . '4', $h);
    $sh1->getStyle($col . '4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1B5E20');
    $sh1->getStyle($col . '4')->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
    $sh1->getStyle($col . '4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $col++;
}

$kpi1SQL = "SELECT ut.nombre || ' ' || ut.primer_apellido as tutor,
                   COUNT(t.id_tutoria) as total,
                   COALESCE(AVG(r.calificacion), 0) as promedio,
                   SUM(CASE WHEN e.nombre_estatus = 'finalizada' THEN 1 ELSE 0 END) as finalizadas
            FROM perfil_tutor pt
            JOIN usuario ut ON pt.id_usuario = ut.id_usuario
            LEFT JOIN tutoria t ON t.id_perfil_tutor = pt.id_perfil_tutor
            LEFT JOIN resena r ON r.id_tutoria = t.id_tutoria
            LEFT JOIN estatus_tutoria e ON t.id_estatus = e.id_estatus
            GROUP BY ut.nombre, ut.primer_apellido
            ORDER BY total DESC";

$stmt = $db->query($kpi1SQL);
$kpi1 = $stmt->fetchAll();
$row = 5;
foreach ($kpi1 as $i => $k) {
    $bg = ($i % 2 == 0) ? 'F1F8E9' : 'FFFFFF';
    $sh1->setCellValue('A' . $row, $k['tutor']);
    $sh1->setCellValue('B' . $row, $k['total']);
    $sh1->setCellValue('C' . $row, number_format($k['promedio'], 2));
    $sh1->setCellValue('D' . $row, $k['finalizadas']);
    foreach (['A','B','C','D'] as $c) {
        $sh1->getStyle($c . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($bg);
        $sh1->getStyle($c . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    }
    $sh1->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
    $row++;
}

foreach (['A' => 30, 'B' => 18, 'C' => 22, 'D' => 24] as $c => $w) {
    $sh1->getColumnDimension($c)->setWidth($w);
}

// ════════════════════════════════════════
// HOJA 2: Top Alumnos por XP
// ════════════════════════════════════════
$sh2 = $wb->createSheet()->setTitle('Top Alumnos (XP)');
$sh2 = $wb->getSheet(1);

$sh2->setCellValue('A1', 'Top Alumnos por Puntos de Experiencia (XP)');
$sh2->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1565C0');
$sh2->getStyle('A1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('FFFFFF');
$sh2->mergeCells('A1:D1');
$sh2->getRowDimension(1)->setRowHeight(25);
$sh2->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$h2 = ['#', 'Alumno', 'Nivel', 'XP Total'];
$c = 'A';
foreach ($h2 as $h) {
    $sh2->setCellValue($c.'3', $h);
    $sh2->getStyle($c.'3')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1565C0');
    $sh2->getStyle($c.'3')->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
    $sh2->getStyle($c.'3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $c++;
}

$top10SQL = "SELECT u.nombre || ' ' || u.primer_apellido as nombre, u.nivel, u.xp_total
             FROM usuario u JOIN rol r ON u.id_rol = r.id_rol
             ORDER BY u.xp_total DESC LIMIT 10";
$kpi2 = $db->query($top10SQL)->fetchAll();
$row = 4;
foreach ($kpi2 as $i => $a) {
    $bg = ($i % 2 == 0) ? 'E3F2FD' : 'FFFFFF';
    $medal = $i === 0 ? '🥇' : ($i === 1 ? '🥈' : ($i === 2 ? '🥉' : ($i + 1)));
    $sh2->setCellValue('A'.$row, $medal);
    $sh2->setCellValue('B'.$row, $a['nombre']);
    $sh2->setCellValue('C'.$row, $a['nivel']);
    $sh2->setCellValue('D'.$row, $a['xp_total']);
    foreach (['A','B','C','D'] as $col) {
        $sh2->getStyle($col.$row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($bg);
        $sh2->getStyle($col.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    }
    $sh2->getStyle('B'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
    $row++;
}
foreach (['A'=>8,'B'=>32,'C'=>10,'D'=>14] as $c=>$w) $sh2->getColumnDimension($c)->setWidth($w);

// ════════════════════════════════════════
// HOJA 3: Materias más Solicitadas
// ════════════════════════════════════════
$sh3 = $wb->createSheet()->setTitle('Materias más Solicitadas');
$sh3 = $wb->getSheet(2);

$sh3->setCellValue('A1', 'Materias más Solicitadas en Tutorías');
$sh3->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('6A1B9A');
$sh3->getStyle('A1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('FFFFFF');
$sh3->mergeCells('A1:C1');
$sh3->getRowDimension(1)->setRowHeight(25);
$sh3->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

foreach (['A3'=>'Materia','B3'=>'Categoría','C3'=>'Total Sesiones'] as $cell => $val) {
    $sh3->setCellValue($cell, $val);
    $sh3->getStyle($cell)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('6A1B9A');
    $sh3->getStyle($cell)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
    $sh3->getStyle($cell)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
}

$mat_sql = "SELECT m.nombre_materia, c.nombre_categoria, COUNT(t.id_tutoria) as total
            FROM materia m
            LEFT JOIN categoria c ON m.id_categoria = c.id_categoria
            LEFT JOIN tutoria t ON t.id_materia = m.id_materia
            GROUP BY m.nombre_materia, c.nombre_categoria
            ORDER BY total DESC";
$kpi3 = $db->query($mat_sql)->fetchAll();
$row = 4;
foreach ($kpi3 as $i => $m) {
    $bg = ($i % 2 == 0) ? 'F3E5F5' : 'FFFFFF';
    $sh3->setCellValue('A'.$row, $m['nombre_materia']);
    $sh3->setCellValue('B'.$row, $m['nombre_categoria'] ?? 'N/A');
    $sh3->setCellValue('C'.$row, $m['total']);
    foreach (['A','B','C'] as $c) {
        $sh3->getStyle($c.$row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($bg);
        $sh3->getStyle($c.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    }
    $sh3->getStyle('A'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
    $row++;
}
foreach (['A'=>30,'B'=>22,'C'=>18] as $c=>$w) $sh3->getColumnDimension($c)->setWidth($w);

// Activar hoja 1
$wb->setActiveSheetIndex(0);

// ─── Enviar como descarga
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="kpis_onlincesconnect_' . date('Ymd_His') . '.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($wb);
$writer->save('php://output');
exit;

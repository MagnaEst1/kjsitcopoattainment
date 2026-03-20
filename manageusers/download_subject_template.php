<?php
session_start();

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || $_SESSION['user_role'] !== 'admin') {
    header('Location: adminlogin.html');
    exit;
}

require_once '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Subjects Template');

$sheet->setCellValue('A1', 'subject_name');
$sheet->setCellValue('B1', 'department_id');
$sheet->setCellValue('C1', 'semester_id');
$sheet->setCellValue('D1', 'year');
$sheet->setCellValue('E1', 'type');

$sheet->setCellValue('A2', 'Data Structures');
$sheet->setCellValue('B2', '1');
$sheet->setCellValue('C2', '3');
$sheet->setCellValue('D2', '2024');
$sheet->setCellValue('E2', '');

$sheet->setCellValue('A3', 'Microprocessors Lab');
$sheet->setCellValue('B3', '1');
$sheet->setCellValue('C3', '3');
$sheet->setCellValue('D3', '2024');
$sheet->setCellValue('E3', 'P');

$sheet->setCellValue('A4', 'Professional Ethics SAT');
$sheet->setCellValue('B4', '1');
$sheet->setCellValue('C4', '3');
$sheet->setCellValue('D4', '2024');
$sheet->setCellValue('E4', 'S');

foreach (range('A', 'E') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="subject_import_template.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
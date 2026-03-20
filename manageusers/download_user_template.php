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
$sheet->setTitle('Users Template');

$sheet->setCellValue('A1', 'username');
$sheet->setCellValue('B1', 'name');
$sheet->setCellValue('C1', 'department_id');
$sheet->setCellValue('D1', 'role');
$sheet->setCellValue('E1', 'password');

$sheet->setCellValue('A2', 'faculty@somaiya.edu');
$sheet->setCellValue('B2', 'Faculty Name');
$sheet->setCellValue('C2', '1');
$sheet->setCellValue('D2', 'user');
$sheet->setCellValue('E2', 'Pass@123');

$sheet->setCellValue('A3', 'admin@somaiya.edu');
$sheet->setCellValue('B3', 'Admin Name');
$sheet->setCellValue('C3', '1');
$sheet->setCellValue('D3', 'admin');
$sheet->setCellValue('E3', 'Pass@123');

foreach (range('A', 'E') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="user_import_template.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
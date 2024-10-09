<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Create a new Spreadsheet object
$spreadsheet = new Spreadsheet();

// Set the active sheet
$sheet = $spreadsheet->getActiveSheet();

// Set the header row
$sheet->setCellValue('A1', 'CO');
$sheet->setCellValue('B1', 'TT1_Level');
$sheet->setCellValue('C1', 'TT2_Level');
$sheet->setCellValue('D1', 'IA');
$sheet->setCellValue('E1', 'Average TTIA');
$sheet->setCellValue('F1', 'Assignment');
$sheet->setCellValue('G1', 'Course Exit');
$sheet->setCellValue('H1', 'Average AssgnCE');
$sheet->setCellValue('I1', 'Direct Attainment');
$sheet->setCellValue('J1', 'ESE');
$sheet->setCellValue('K1', 'CO Attainment');
// Get the data from the database
$conn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coposave_data");
$common_id = $_GET['common_id'];



if (isset($common_id)) {
$sql = "SELECT * FROM co_levels WHERE Common_ID = '$common_id'";
$result = mysqli_query($conn, $sql);

$sql_ese = "SELECT * FROM co_levelsese WHERE Common_ID = '$common_id'";
$result_ese = mysqli_query($conn, $sql_ese);

// Set the data
$row = 2;
while ($row_data = mysqli_fetch_assoc($result)) {
    
    $row_ese = mysqli_fetch_assoc($result_ese);
    $sheet->setCellValue('A' . $row, $row_data['CO']);
    $sheet->setCellValue('B' . $row, $row_data['TT1_Level']);
    $sheet->setCellValue('C' . $row, $row_data['TT2_Level']);
    $sheet->setCellValue('D' . $row, $row_data['IA']);
    $sheet->setCellValue('E' . $row, $row_data['avg_row']);
    $sheet->setCellValue('F' . $row, $row_data['Assignment']);
    $sheet->setCellValue('G' . $row, $row_data['CE']);
    if ($row_data['Assignment'] == '') {
        $avg_assgnce=(0.2 * $row_data['CE']);
    }
    else{
      $avg_assgnce=((0.1 * $row_data['CE'])+(0.1 * $row_data['Assignment']));
    }
    $sheet->setCellValue('H' . $row, $avg_assgnce);
    
    $avg_ttassgn=((0.8*$row_data['avg_row'])+$avg_assgnce);
    $sheet->setCellValue('I' . $row, $avg_ttassgn);
    $sheet->setCellValue('J' . $row, $row_ese['avg_row']);
      $weighted_average = (0.4 * $avg_ttassgn + 0.6 * $row_ese['avg_row']);
    $sheet->setCellValue('K' . $row, number_format($weighted_average,2));
    $row++;
}

// Set the file name and path
$filename = 'Attainment_Table_' . $common_id . '.xlsx';

// Create a new Xlsx writer
$writer = new Xlsx($spreadsheet);

// Save the file
$writer->save('theorysavedata/'.$filename);

header('Content-type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-disposition: attachment; filename='.$filename);

ob_end_clean();

$writer->save('php://output');
























}
//exit;
?>
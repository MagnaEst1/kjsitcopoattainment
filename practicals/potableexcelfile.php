<?php
require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Create Spreadsheet
$spreadsheet = new Spreadsheet();
$worksheet = $spreadsheet->getActiveSheet();

// Database config
$db_host = 'localhost';
$db_username = 'coporoot';
$db_password = 'ouT5sHs4UbBAKG6';
$db_name = 'coposave_data';

// Connection
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function determineLevel($percentage, $upperRange, $lowerRange) {
    if ($percentage >= $upperRange) return 3;
    elseif ($lowerRange <= $percentage && $percentage < $upperRange) return 2;
    else return 1;
}

$common_ids = explode(',', $_GET['common_id']);
$currentRow = 1;
$averageRowIndexes = [];

foreach ($common_ids as $common_id) {
    $common_id = trim($common_id);

    // Fetch CurrentYr attainment
    $sql = "SELECT CO, attainment AS CurrentYr FROM coattainment WHERE commonid = '$common_id' AND CO IN ('CO1', 'CO2', 'CO3', 'CO4', 'CO5', 'CO6')";
    $result = $conn->query($sql);
    $currentYrAttainment = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $currentYrAttainment[$row["CO"]] = $row["CurrentYr"];
        }
    } else {
        for ($i = 1; $i <= 6; $i++) {
            $currentYrAttainment["CO$i"] = 0;
        }
    }

    // Fetch PO/PSO Data
    $query = "SELECT * FROM co_pso_data WHERE commonid = '$common_id'";
    $result = $conn->query($query);

    // Header
    $worksheet->setCellValue('A' . $currentRow, 'CO');
$worksheet->setCellValue('B' . $currentRow, 'Attainment');

for ($i = 1; $i <= 12; $i++) {
    $worksheet->setCellValue(chr(66 + $i) . $currentRow, 'PO' . $i); // C onwards
}
for ($i = 1; $i <= 3; $i++) {
    $worksheet->setCellValue(chr(78 + $i) . $currentRow, 'PSO' . $i); // O, P, Q
}


    $currentRow++;

    // Data rows
    $j = 1;
    while ($j <= 6 && $row = $result->fetch_assoc()) {
        $worksheet->setCellValue('A' . $currentRow, $row["co"]);
$worksheet->setCellValue('B' . $currentRow, number_format($currentYrAttainment["CO$j"], 2));

        
        // PO1 to PO12 start from column C (index 2)
for ($i = 1; $i <= 12; $i++) {
    $value = 0;
    if ($row["sum"] != 0 && $row["po$i"] != 0) {
        $level = determineLevel(($row["po$i"] * 100 / $row["sum"]), 40, 25);
        $value = isset($_GET['att']) ? $level : number_format(($currentYrAttainment["CO$j"] * $level) / 3, 2);
    }
    $worksheet->setCellValue(chr(66 + $i) . $currentRow, $value);
}

// PSO1 to PSO3 start from column O (index 14)
for ($i = 1; $i <= 3; $i++) {
    $value = 0;
    if ($row["sum"] != 0 && $row["pso$i"] != 0) {
        $level = determineLevel(($row["pso$i"] * 100 / $row["sum"]), 40, 25);
        $value = isset($_GET['att']) ? $level : number_format(($currentYrAttainment["CO$j"] * $level) / 3, 2);
    }
    $worksheet->setCellValue(chr(78 + $i) . $currentRow, $value);
}


        $j++;
        $currentRow++;
    }

   // Insert Average Row with SUM / COUNTIF > 0
$worksheet->setCellValue('A' . $currentRow, 'Average');
$averageRowIndexes[] = $currentRow;

for ($col = 2; $col <= 17; $col++) { // Columns B to Q
    $colLetter = chr(64 + $col);
    $startRow = $currentRow - 6; // assuming 6 CO rows
    $endRow = $currentRow - 1;

    $sumRange = $colLetter . $startRow . ':' . $colLetter . $endRow;
    $countIfRange = $sumRange;

    $formula = "=IF(COUNTIF($countIfRange,\">0\")=0,0,SUM($sumRange)/COUNTIF($countIfRange,\">0\"))";
    $worksheet->setCellValue($colLetter . $currentRow, $formula);
}

$currentRow += 2; // Leave a blank row before the next table

}
// Add Total Average row
$worksheet->setCellValue('A' . $currentRow, 'Total Average');

for ($col = 2; $col <= 17; $col++) { // Columns B to Q
    $colLetter = chr(64 + $col);

    $sumParts = [];
    foreach ($averageRowIndexes as $avgRow) {
        $sumParts[] = $colLetter . $avgRow;
    }

    $sumFormula = implode('+', $sumParts);
    $count = count($averageRowIndexes);

    $formula = "=IF($count=0,0,($sumFormula)/$count)";
    $worksheet->setCellValue($colLetter . $currentRow, $formula);
}

$filename = 'PO_Attainment_Multi.xlsx';
$writer = new Xlsx($spreadsheet);
$writer->save('theorysavedata/' . $filename);

// Output
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');
ob_end_clean();
$writer->save('php://output');
exit;

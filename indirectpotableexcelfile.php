<?php
require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Create Spreadsheet
$spreadsheet = new Spreadsheet();
$worksheet = $spreadsheet->getActiveSheet();
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

// Database config
$db_host = 'localhost';
$db_username = 'coporoot';
$db_password = 'ouT5sHs4UbBAKG6';
$db_name = 'coposave_data';
$db = 'coponew';
// Connection
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$connsubj = new mysqli($db_host, $db_username, $db_password, $db);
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
// Header
$worksheet->setCellValue('A' . $currentRow, 'Semester');
$worksheet->setCellValue('B' . $currentRow, 'Subject');
$worksheet->setCellValue('C' . $currentRow, 'CO');
$worksheet->setCellValue('D' . $currentRow, 'Attainment');

// PO1 to PO12 start at column E (index 5)
for ($i = 1; $i <= 12; $i++) {
    $colLetter = Coordinate::stringFromColumnIndex(4 + $i); // 5 to 16
    $worksheet->setCellValue($colLetter . $currentRow, 'PO' . $i);
}

// PSO1 to PSO3 start at column Q (17), R (18), S (19)
for ($i = 1; $i <= 3; $i++) {
    $colLetter = Coordinate::stringFromColumnIndex(16 + $i); // 17 to 19
    $worksheet->setCellValue($colLetter . $currentRow, 'PSO' . $i);
}   
foreach ($common_ids as $common_id) {
    $common_id = trim($common_id);

    // Fetch CurrentYr attainment
    $sql = "SELECT CO, levels AS CurrentYr FROM indirect WHERE common_id = '$common_id' AND CO IN ('CO1', 'CO2', 'CO3', 'CO4', 'CO5', 'CO6')";
    $result = $conn->query($sql);
    $sql = "SELECT DISTINCT subject_id FROM indirect WHERE common_id = '$common_id' AND CO IN ('CO1', 'CO2', 'CO3', 'CO4', 'CO5', 'CO6')";
    $subject_id = $conn->query($sql);
    if ($subject_id->num_rows > 0) {
        $row = $subject_id->fetch_assoc();
        $subject_id = $row["subject_id"];
        
    }
    $sql = "SELECT subjects.subject_name AS subject_name, semesters.semester_name AS semester_name FROM subjects JOIN semesters ON  subjects.semester_id = semesters.semester_id WHERE subject_id = '$subject_id'";
    $subject = $connsubj->query($sql);
    if ($subject->num_rows > 0) {
        while($row = $subject->fetch_assoc()) {
            $subjectname = $row["subject_name"];
            $semester = $row["semester_name"];
        }
    }
    

    
    $currentYrAttainment = array(
        "CO1" => 0,
        "CO2" => 0,
        "CO3" => 0,
        "CO4" => 0,
        "CO5" => 0,
        "CO6" => 0
    );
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

    



    $currentRow++;

    // Data rows
    $j = 1;
    $tableStartRow = $currentRow;
$tableEndRow = $tableStartRow + 5; // 6 COs

// Merge semester column
$worksheet->mergeCells("A{$tableStartRow}:A{$tableEndRow}");
$worksheet->setCellValue("A{$tableStartRow}", $semester);

// Merge subject column
$worksheet->mergeCells("B{$tableStartRow}:B{$tableEndRow}");
$worksheet->setCellValue("B{$tableStartRow}", $subjectname);

    while ($j <= 6 && $row = $result->fetch_assoc()) {
$worksheet->setCellValue('C' . $currentRow, $row["co"]);
$worksheet->setCellValue('D' . $currentRow, number_format($currentYrAttainment["CO$j"], 2));


        
        // PO1 to PO12 start from column C (index 2)
for ($i = 1; $i <= 12; $i++) {
    $value = 0;
    if ($row["sum"] != 0 && $row["po$i"] != 0) {
        $level = determineLevel(($row["po$i"] * 100 / $row["sum"]), 40, 25);
        $value = isset($_GET['att']) ? $level : number_format(($currentYrAttainment["CO$j"] * $level) / 3, 2);
    }
    $worksheet->setCellValue(chr(68 + $i) . $currentRow, $value);
}

// PSO1 to PSO3 start from column O (index 14)
for ($i = 1; $i <= 3; $i++) {
    $value = 0;
    if ($row["sum"] != 0 && $row["pso$i"] != 0) {
        $level = determineLevel(($row["pso$i"] * 100 / $row["sum"]), 40, 25);
        $value = isset($_GET['att']) ? $level : number_format(($currentYrAttainment["CO$j"] * $level) / 3, 2);
    }
    $worksheet->setCellValue(chr(80 + $i) . $currentRow, $value);
}


        $j++;
        $currentRow++;
    }

   /* // Insert Average Row with SUM / COUNTIF > 0
$worksheet->setCellValue('A' . $currentRow, 'Average');
$averageRowIndexes[] = $currentRow;

for ($col = 4; $col <= 19; $col++) { // Columns B to Q
    $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);

    $startRow = $currentRow - 6; // assuming 6 CO rows
    $endRow = $currentRow - 1;

    $sumRange = $colLetter . $startRow . ':' . $colLetter . $endRow;
    $countIfRange = $sumRange;

    $formula = "=IF(COUNTIF($countIfRange,\">0\")=0,0,SUM($sumRange)/COUNTIF($countIfRange,\">0\"))";
    $worksheet->setCellValue($colLetter . $currentRow, $formula);
}

$currentRow += 2; // Leave a blank row before the next table */

}

// Add Total Average row
$worksheet->setCellValue('A' . $currentRow, 'Total Average');

for ($col = 4; $col <= 19; $col++) { // Columns B to Q
    $colLetter = chr(64 + $col);

    // Formula to calculate the sum of the entire column
    $sumFormula = "SUM($colLetter" . "1:$colLetter" . ($currentRow - 1) . ")";
    
    // Formula to count cells greater than 0 in the column
    $countFormula = "COUNTIF($colLetter" . "1:$colLetter" . ($currentRow - 1) . ", \">0\")";

    // Formula to check if count > 0, then divide sum by count, else return 0
    $formula = "=IF($countFormula>0, $sumFormula/$countFormula, 0)";
    
    $worksheet->setCellValue($colLetter . $currentRow, $formula);
}

$filename = 'PO_Attainment_Indirect.xlsx';
$writer = new Xlsx($spreadsheet);
$writer->save('theorysavedata/' . $filename);

// Output
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');
ob_end_clean();
$writer->save('php://output');
exit;

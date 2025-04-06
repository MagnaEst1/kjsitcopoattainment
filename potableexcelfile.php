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
if (isset($_GET['common_id'])) {
   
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
    $sql = "SELECT CO, attainment AS CurrentYr FROM coattainment WHERE commonid = '$common_id' AND CO IN ('CO1', 'CO2', 'CO3', 'CO4', 'CO5', 'CO6')";
    $result = $conn->query($sql);
    $sql = "SELECT subjects.subject_name AS subject_name, semesters.semester_name AS semester_name FROM subjects JOIN semesters ON  subjects.semester_id = semesters.semester_id WHERE subject_id IN (SELECT subject_id FROM user_data WHERE common_id = '$common_id')";
    $subject = $connsubj->query($sql);
    if ($subject->num_rows > 0) {
        while($row = $subject->fetch_assoc()) {
            $subjectname = $row["subject_name"];
            $semester = $row["semester_name"];
        }
    }
    

    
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
}
if (isset($_GET['practicalscommon_id'])) {
    $common_ids = explode(',', $_GET['practicalscommon_id']);



foreach ($common_ids as $common_id) {
    $common_id = trim($common_id);

    // Fetch CurrentYr attainment
    $sql = "SELECT 
            
            CASE 
                WHEN O_LO IS NOT NULL THEN (Avg_LO1 * 0.4 + O_LO * 0.6) 
                ELSE Avg_LO1 
            END AS Calculated_LO1,
            CASE 
                WHEN O_LO IS NOT NULL THEN (Avg_LO2 * 0.4 + O_LO * 0.6) 
                ELSE Avg_LO2 
            END AS Calculated_LO2,
            CASE 
                WHEN O_LO IS NOT NULL THEN (Avg_LO3 * 0.4 + O_LO * 0.6) 
                ELSE Avg_LO3 
            END AS Calculated_LO3,
            CASE 
                WHEN O_LO IS NOT NULL THEN (Avg_LO4 * 0.4 + O_LO * 0.6) 
                ELSE Avg_LO4 
            END AS Calculated_LO4,
            CASE 
                WHEN O_LO IS NOT NULL THEN (Avg_LO5 * 0.4 + O_LO * 0.6) 
                ELSE Avg_LO5 
            END AS Calculated_LO5,
            CASE 
                WHEN O_LO IS NOT NULL THEN (Avg_LO6 * 0.4 + O_LO * 0.6) 
                ELSE Avg_LO6 
            END AS Calculated_LO6
        FROM practicals 
        WHERE common_id='" . $common_id . "'";
    $result = $conn->query($sql);
    $subject_id_sq="SELECT subject_id FROM practicals WHERE common_id = '$common_id'";
    $subject_id=$conn->query($subject_id_sq);
    $subject_id = $subject_id->fetch_assoc();
    $subject_id = $subject_id['subject_id'];
    $sql = "SELECT subjectspracticals.subject_name AS subject_name, semesters.semester_name AS semester_name FROM subjectspracticals JOIN semesters ON  subjectspracticals.semester_id = semesters.semester_id WHERE subject_id = '$subject_id'";
    $subject = $connsubj->query($sql);
    if ($subject->num_rows > 0) {
        while($row = $subject->fetch_assoc()) {
            $subjectname = $row["subject_name"];
            $semester = $row["semester_name"];
        }
    }
    

    
    $currentYrAttainment = array();
    if ($result->num_rows > 0) {
        // Fetch the first row from the result set
        $row = $result->fetch_assoc(); // Fetch the row here
    
        for ($i = 1; $i <= 6; $i++) {
            // Construct the key for the learning outcome
            $loKey = "LO" . $i; // This will be "LO1", "LO2", ..., "LO6"
            $calculatedKey = "Calculated_LO" . $i; // This will be "Calculated_LO1", "Calculated_LO2", ..., "Calculated_LO6"
            
            // Assign the calculated value to the currentYrAttainment array
            $currentYrAttainment[$loKey] = $row[$calculatedKey];
        }
        
    } else {
        for ($i = 1; $i <= 6; $i++) {
            $currentYrAttainment["LO$i"] = 0;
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
$worksheet->setCellValue('D' . $currentRow, number_format($currentYrAttainment["LO$j"], 2));


        
        // PO1 to PO12 start from column C (index 2)
for ($i = 1; $i <= 12; $i++) {
    $value = 0;
    if ($row["sum"] != 0 && $row["po$i"] != 0) {
        $level = determineLevel(($row["po$i"] * 100 / $row["sum"]), 40, 25);
        $value = isset($_GET['att']) ? $level : number_format(($currentYrAttainment["LO$j"] * $level) / 3, 2);
    }
    $worksheet->setCellValue(chr(68 + $i) . $currentRow, $value);
}

// PSO1 to PSO3 start from column O (index 14)
for ($i = 1; $i <= 3; $i++) {
    $value = 0;
    if ($row["sum"] != 0 && $row["pso$i"] != 0) {
        $level = determineLevel(($row["pso$i"] * 100 / $row["sum"]), 40, 25);
        $value = isset($_GET['att']) ? $level : number_format(($currentYrAttainment["LO$j"] * $level) / 3, 2);
    }
    $worksheet->setCellValue(chr(80 + $i) . $currentRow, $value);
}


        $j++;
        $currentRow++;
    }

  /*  // Insert Average Row with SUM / COUNTIF > 0
$worksheet->setCellValue('A' . $currentRow, 'Average');
$averageRowIndexes[] = $currentRow;

for ($col = 4; $col <= 19; $col++) { // Columns B to Q
    $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);

    $startRow = $currentRow - 6; // assuming 6 LO rows
    $endRow = $currentRow - 1;

    $sumRange = $colLetter . $startRow . ':' . $colLetter . $endRow;
    $countIfRange = $sumRange;

    $formula = "=IF(COUNTIF($countIfRange,\">0\")=0,0,SUM($sumRange)/COUNTIF($countIfRange,\">0\"))";
    $worksheet->setCellValue($colLetter . $currentRow, $formula);
}
 */
$currentRow += 1; // Leave a blank row before the next table

}


}

if (isset($_GET['satcommon_id'])) {
    $common_ids = explode(',', $_GET['satcommon_id']);


foreach ($common_ids as $common_id) {
    $common_id = trim($common_id);

    // Fetch CurrentYr attainment
    $sql = "SELECT 
            lo1,lo2,lo3,lo4,lo5,lo6
        FROM sat 
        WHERE common_id='" . $common_id . "'";
    $result = $conn->query($sql);
    $subject_id_sq="SELECT subject_id FROM sat WHERE common_id = '$common_id'";
    $subject_id=$conn->query($subject_id_sq);
    $subject_id = $subject_id->fetch_assoc();
    $subject_id = $subject_id['subject_id'];
    $sql = "SELECT subjectssat.subject_name AS subject_name, semesters.semester_name AS semester_name FROM subjectssat JOIN semesters ON  subjectssat.semester_id = semesters.semester_id WHERE subject_id = '$subject_id'";
    $subject = $connsubj->query($sql);
    if ($subject->num_rows > 0) {
        while($row = $subject->fetch_assoc()) {
            $subjectname = $row["subject_name"];
            $semester = $row["semester_name"];
        }
    }
    

    
    $currentYrAttainment = array();
    if ($result->num_rows > 0) {
        // Fetch the first row from the result set
        $row = $result->fetch_assoc(); // Fetch the row here
    
        for ($i = 1; $i <= 6; $i++) {
             // Construct the key for the learning outcome
        $loKey = "lo" . $i;
        $soKey = "SO" . $i; // This will be "LO1", "LO2", ..., "LO6"
        // Assign the calculated value to the currentYrAttainment array
        $currentYrAttainment[$soKey] = $row[$loKey];
        }
        
    } else {
        for ($i = 1; $i <= 6; $i++) {
            $currentYrAttainment["SO$i"] = 0;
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
$worksheet->setCellValue('D' . $currentRow, number_format($currentYrAttainment["SO$j"], 2));


        
        // PO1 to PO12 start from column C (index 2)
for ($i = 1; $i <= 12; $i++) {
    $value = 0;
    if ($row["sum"] != 0 && $row["po$i"] != 0) {
        $level = determineLevel(($row["po$i"] * 100 / $row["sum"]), 40, 25);
        $value = isset($_GET['att']) ? $level : number_format(($currentYrAttainment["SO$j"] * $level) / 3, 2);
    }
    $worksheet->setCellValue(chr(68 + $i) . $currentRow, $value);
}

// PSO1 to PSO3 start from column O (index 14)
for ($i = 1; $i <= 3; $i++) {
    $value = 0;
    if ($row["sum"] != 0 && $row["pso$i"] != 0) {
        $level = determineLevel(($row["pso$i"] * 100 / $row["sum"]), 40, 25);
        $value = isset($_GET['att']) ? $level : number_format(($currentYrAttainment["SO$j"] * $level) / 3, 2);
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

    $startRow = $currentRow - 6; // assuming 6 LO rows
    $endRow = $currentRow - 1;

    $sumRange = $colLetter . $startRow . ':' . $colLetter . $endRow;
    $countIfRange = $sumRange;

    $formula = "=IF(COUNTIF($countIfRange,\">0\")=0,0,SUM($sumRange)/COUNTIF($countIfRange,\">0\"))";
    $worksheet->setCellValue($colLetter . $currentRow, $formula);
} */

$currentRow += 1; // Leave a blank row before the next table

}
/* // Add Total Average row
$worksheet->setCellValue('A' . $currentRow, 'Total Average');

for ($col = 4; $col <= 19; $col++) { // Columns B to Q
    $colLetter = chr(64 + $col);

    $sumParts = [];
    foreach ($averageRowIndexes as $avgRow) {
        $sumParts[] = $colLetter . $avgRow;
    }

    $sumFormula = implode('+', $sumParts);
    $count = count($averageRowIndexes);

    $formula = "=IF($count=0,0,($sumFormula)/$count)";
    $worksheet->setCellValue($colLetter . $currentRow, $formula);
} */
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

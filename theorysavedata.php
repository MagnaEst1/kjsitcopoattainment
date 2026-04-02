<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

// Database config
$db_host = 'localhost';
$db_username = 'coporoot';
$db_password = 'ouT5sHs4UbBAKG6';
$db_name = 'coposave_data';
$db_coponew = 'coponew';

// Get common_id from GET
$common_id = $_GET['common_id'] ?? '';

// Fetch year, department, name, and email from database
$year = 'Unknown';
$department = 'Unknown';
$reportName = 'Unknown';
$reportEmail = 'Unknown';

if (!empty($common_id)) {
    $conn_coponew = new mysqli($db_host, $db_username, $db_password, $db_coponew);
    if (!$conn_coponew->connect_error) {
        $sql = "SELECT s.year, d.department_name FROM user_data u 
                JOIN subjects s ON u.subject_id = s.subject_id 
                LEFT JOIN departments d ON s.department_id = d.id 
                WHERE u.common_id = '$common_id' LIMIT 1";
        $result = $conn_coponew->query($sql);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $year = $row['year'] ?? 'Unknown';
            $department = $row['department_name'] ?? 'Unknown';
        }
        
        // Fetch name and email from users table using cookie
        if (isset($_COOKIE['username'])) {
            $username = $_COOKIE['username'];
            $sql = "SELECT name, username FROM users WHERE username = ?";
            $stmt = $conn_coponew->prepare($sql);
            if ($stmt) {
                $stmt->bind_param('s', $username);
                $stmt->execute();
                $userResult = $stmt->get_result();
                if ($userResult && $userResult->num_rows > 0) {
                    $userRow = $userResult->fetch_assoc();
                    $reportName = $userRow['name'] ?? $username;
                    $reportEmail = $userRow['username'] ?? $username;
                }
                $stmt->close();
            }
        }
        
        $conn_coponew->close();
    }
}

function applySheetBranding($worksheet, $sheetTitle, $themeColor, $logoPath, $lastColumn) {
    $worksheet->mergeCells("A1:{$lastColumn}1");
    $worksheet->mergeCells("A2:{$lastColumn}2");
    $worksheet->mergeCells("A3:{$lastColumn}3");
    
    // Get year and department from global scope
    global $year, $department;
    
    $titleRow1 = 'Attainment - ' . $year . ' - ' . $department;
    
    $worksheet->setCellValue('A1', $titleRow1);
    $worksheet->setCellValue('A2', $sheetTitle);
    $worksheet->setCellValue('A3', '');

    $worksheet->getStyle("A1:{$lastColumn}3")->applyFromArray(array(
        'font' => array(
            'bold' => true,
            'size' => 16,
            'color' => array('rgb' => '000000')
        ),
        'alignment' => array(
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER
        ),
        'fill' => array(
            'fillType' => Fill::FILL_SOLID,
            'startColor' => array('rgb' => $themeColor)
        )
    ));

    $worksheet->getRowDimension(1)->setRowHeight(30);
    $worksheet->getRowDimension(2)->setRowHeight(22);
    $worksheet->getRowDimension(3)->setRowHeight(1);

    if ($logoPath && file_exists($logoPath)) {
        $drawing = new Drawing();
        $drawing->setPath($logoPath);
        $drawing->setHeight(52);
        $drawing->setCoordinates('A1');
        $drawing->setOffsetX(6);
        $drawing->setOffsetY(4);
        $drawing->setWorksheet($worksheet);
    }
}

// Create a new Spreadsheet object
$spreadsheet = new Spreadsheet();

// Add the first worksheet
$worksheet1 = $spreadsheet->getActiveSheet();
$worksheet1->setTitle('Attainment Table');

// Apply branding to worksheet1
$logoPath = __DIR__ . DIRECTORY_SEPARATOR . 'kjsieit-logo.png';
applySheetBranding($worksheet1, 'Attainment Table', 'F8D7C1', $logoPath, 'K');

// Set the header row (row 4 instead of row 1)
$worksheet1->setCellValue('A4', 'CO');
$worksheet1->setCellValue('B4', 'TT1_Level');
$worksheet1->setCellValue('C4', 'TT2_Level');
$worksheet1->setCellValue('D4', 'IA');
$worksheet1->setCellValue('E4', 'Average TTIA');
$worksheet1->setCellValue('F4', 'Assignment');
$worksheet1->setCellValue('G4', 'Course Exit');
$worksheet1->setCellValue('H4', 'Average AssgnCE');
$worksheet1->setCellValue('I4', 'Direct Attainment');
$worksheet1->setCellValue('J4', 'ESE');
$worksheet1->setCellValue('K4', 'CO Attainment');
// Get the data from the database
$conn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coposave_data");
$common_id = $_GET['common_id'];

if (isset($common_id)) {
    $sql = "SELECT * FROM co_levels WHERE Common_ID = '$common_id'";
    $result = mysqli_query($conn, $sql);

    // Set the data starting from row 5 instead of row 2
    $row = 5;
    while ($row_data = mysqli_fetch_assoc($result)) {

        $worksheet1->setCellValue('A' . $row, $row_data['CO']);
        $worksheet1->setCellValue('B' . $row, $row_data['TT1_Level']);
        $worksheet1->setCellValue('C' . $row, $row_data['TT2_Level']);
        $worksheet1->setCellValue('D' . $row, $row_data['IA']);
        $worksheet1->setCellValue('E' . $row, $row_data['avg_row']);
        $worksheet1->setCellValue('F' . $row, $row_data['Assignment']);
        $worksheet1->setCellValue('G' . $row, $row_data['CE']);
        if ($row_data['Assignment'] == '') {
            $avg_assgnce=(0.2 * $row_data['CE']);
        }
        else{
          $avg_assgnce=((0.1 * $row_data['CE'])+(0.1 * $row_data['Assignment']));
        }
        $worksheet1->setCellValue('H' . $row, $avg_assgnce);
        
        $avg_ttassgn=((0.8*$row_data['avg_row'])+$avg_assgnce);
        $worksheet1->setCellValue('I' . $row, $avg_ttassgn);
        $worksheet1->setCellValue('J' . $row, $row_data['ESE']);
          $weighted_average = (0.4 * $avg_ttassgn + 0.6 * $row_data['ESE']);
        $worksheet1->setCellValue('K' . $row, number_format($weighted_average,2));
        $row++;
    }
    
    // Add name and email at the bottom
    $nameEmailRow = $row + 2;
    $worksheet1->setCellValue("K{$nameEmailRow}", 'Name: ' . $reportName);
    $worksheet1->setCellValue("K" . ($nameEmailRow + 1), 'Email: ' . $reportEmail);
    $worksheet1->getStyle("K{$nameEmailRow}:K" . ($nameEmailRow + 1))->applyFromArray(array(
        'font' => array(
            'bold' => true,
            'color' => array('rgb' => '000000')
        )
    ));
}

// Add the second worksheet
$worksheet2 = $spreadsheet->createSheet();
$worksheet2->setTitle('Theory Closure Table');

// Apply branding to worksheet2 (use column Q for wider header)
applySheetBranding($worksheet2, 'Theory Closure Table', 'F8D7C1', $logoPath, 'Q');

// Retrieve data from database and set it to the worksheet
// ... (same code as before to retrieve the data)
$commonid = $_GET['common_id'];

 // Connect to the database
 $servername = "localhost";
 $username = "coporoot";
 $password = "ouT5sHs4UbBAKG6";
 $dbname = "coposave_data";

 // Create connection
 $conn = new mysqli($servername, $username, $password, $dbname);

 // Check connection
 if ($conn->connect_error) {
     die("Connection failed: " . $conn->connect_error);
 }

 // Query to get the attainment data
 $sql = "SELECT co, prevyr_attainment, current_attainment, reason FROM attainment_data WHERE commonid = '$commonid'";

 // Execute the query
 $result = $conn->query($sql);

 // Check if there are any results
 if ($result->num_rows > 0) {
     // Initialize an empty array to store the attainment data
     $attainmentData = array();

     // Loop through the results and store the attainment data in the array
     while($row = $result->fetch_assoc()) {
         $attainmentData[$row["co"]] = array(
             "PrevYrAttainment" => $row["prevyr_attainment"],
             "CurrentAttainment" => $row["current_attainment"],
             "Reason" => $row["reason"]
         );
     }

     // Close the connection
     $conn->close();

     // Set the table data to the spreadsheet (row 4 for headers)
     $worksheet2->setCellValue('A4', 'CO');
     $worksheet2->setCellValue('B4', 'Prev Yr Attainment');
     $worksheet2->setCellValue('C4', 'Current Attainment');
     $worksheet2->setCellValue('D4', 'Reason');

     $row = 5;
     $dataEndRow = $row;
     foreach ($attainmentData as $co => $data) {
         $worksheet2->setCellValue("A{$row}", $co);
         $worksheet2->setCellValue("B{$row}", $data['PrevYrAttainment']);
         $worksheet2->setCellValue("C{$row}", $data['CurrentAttainment']);
         $worksheet2->setCellValue("D{$row}", $data['Reason']);
         $row++;
         $dataEndRow = $row;
     }
     
     // Add name and email at the bottom
     $nameEmailRow = $dataEndRow + 2;
     $worksheet2->setCellValue("F{$nameEmailRow}", 'Name: ' . $reportName);
     $worksheet2->setCellValue("F" . ($nameEmailRow + 1), 'Email: ' . $reportEmail);
     $worksheet2->getStyle("F{$nameEmailRow}:F" . ($nameEmailRow + 1))->applyFromArray(array(
         'font' => array(
             'bold' => true,
             'color' => array('rgb' => '000000')
         )
     ));
}

// Define helper function
function determineLevel($percentage, $upperRange, $lowerRange) {
    if ($percentage >= $upperRange) {
        return 3;
    } elseif ($lowerRange <= $percentage && $percentage < $upperRange) {
        return 2;
    } else {
        return 1;
    }
}

// Add the third worksheet
$worksheet3 = $spreadsheet->createSheet();
$worksheet3->setTitle('PO Attainment');

// Apply branding to worksheet3
applySheetBranding($worksheet3, 'PO Attainment', 'F8D7C1', $logoPath, 'S');

// Connect to the database
$servername = "localhost";
$username = "coporoot";
$password = "ouT5sHs4UbBAKG6";
$dbname = "coposave_data";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to get the CurrentYr attainment
$sql = "SELECT CO, attainment AS CurrentYr FROM coattainment WHERE commonid = '$commonid' AND CO IN ('CO1', 'CO2', 'CO3', 'CO4', 'CO5', 'CO6')";

// Execute the query
$result = $conn->query($sql);

// Check if there are any results
if ($result->num_rows > 0) {
    // Initialize an empty array to store the CurrentYr attainment
    $currentYrAttainment = array();

    // Loop through the results and store the CurrentYr attainment in the array
    while($row = $result->fetch_assoc()) {
        $currentYrAttainment[$row["CO"]] = $row["CurrentYr"];
    }
} else {
    echo "No results found";
    $currentYrAttainment = array();
    for ($i = 1; $i <= 6; $i++) {
        $currentYrAttainment["CO$i"] = 0;
    }
}

// Retrieve data from database
$query = "SELECT * FROM co_pso_data WHERE commonid = '$commonid'";
$result = $conn->query($query);

// Set the header row at row 4
$worksheet3->setCellValue('A4', 'CO');
$worksheet3->setCellValue('B4', 'Attainment');
for ($i = 1; $i <= 12; $i++) {
    $worksheet3->setCellValue(chr(66 + $i) . '4', 'PO' . $i);
}
for ($i = 1; $i <= 3; $i++) {
    $worksheet3->setCellValue(chr(66 + $i + 12) . '4', 'PSO' . $i);
}

// Set the data rows starting from row 5
$j = 5;
while ($row = $result->fetch_assoc()) {
    $worksheet3->setCellValue('A' . $j, $row["co"]);
    $worksheet3->setCellValue('B' . $j, number_format($currentYrAttainment["CO".($j-5)], 2));
    for ($i = 1; $i <= 12; $i++) {
        if ($row["sum"] == 0 || $row["po$i"] == 0) {
            $worksheet3->setCellValue(chr(66 + $i) . $j, 0);
        } else {
            if (isset($_GET['att'])) {
                $worksheet3->setCellValue(chr(66 + $i) . $j, determineLevel(($row["po$i"] * 100 / $row["sum"]), 40, 25));
            } else {
                $worksheet3->setCellValue(chr(66 + $i) . $j, number_format(($currentYrAttainment["CO".($j-5)] * determineLevel(($row["po$i"] * 100 / $row["sum"]), 40, 25)) / 3, 2));
            }
        }
    }
    for ($i = 1; $i <= 3; $i++) {
        if ($row["sum"] == 0 || $row["pso$i"] == 0) {
            $worksheet3->setCellValue(chr(66 + $i + 12) . $j, 0);
        } else {
            if (isset($_GET['att'])) {
                $worksheet3->setCellValue(chr(66 + $i + 12) . $j, determineLevel(($row["pso$i"] * 100 / $row["sum"]), 40, 25));
            } else {
                $worksheet3->setCellValue(chr(66 + $i + 12) . $j, number_format(($currentYrAttainment["CO".($j-5)] * determineLevel(($row["pso$i"] * 100 / $row["sum"]), 40, 25)) / 3, 2));
            }
        }
    }
    $j++;
}

// Add name and email at the bottom of worksheet3
$nameEmailRow = $j + 2;
$worksheet3->setCellValue("S{$nameEmailRow}", 'Name: ' . $reportName);
$worksheet3->setCellValue("S" . ($nameEmailRow + 1), 'Email: ' . $reportEmail);
$worksheet3->getStyle("S{$nameEmailRow}:S" . ($nameEmailRow + 1))->applyFromArray(array(
    'font' => array(
        'bold' => true,
        'color' => array('rgb' => '000000')
    )
));

// Set the file name and path
$filename = 'Theory_Attainment_' . $common_id . '.xlsx';

// Create a new Xlsx writer
$writer = new Xlsx($spreadsheet);

// Save the file
//$writer->save('theorysavedata/' . $filename);

// Output the file as a download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');
ob_end_clean();
$writer->save('php://output');

exit;
?>

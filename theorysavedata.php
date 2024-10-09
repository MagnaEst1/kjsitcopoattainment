<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Create a new Spreadsheet object
$spreadsheet = new Spreadsheet();

// Add the first worksheet
$worksheet1 = $spreadsheet->getActiveSheet();
$worksheet1->setTitle('Attainment Table');

// Retrieve data from database and set it to the worksheet
// ... (same code as before to retrieve the data)
$common_id = $_GET['common_id'];


// Set the header row
$worksheet1->setCellValue('A1', 'CO');
$worksheet1->setCellValue('B1', 'TT1_Level');
$worksheet1->setCellValue('C1', 'TT2_Level');
$worksheet1->setCellValue('D1', 'IA');
$worksheet1->setCellValue('E1', 'Average TTIA');
$worksheet1->setCellValue('F1', 'Assignment');
$worksheet1->setCellValue('G1', 'Course Exit');
$worksheet1->setCellValue('H1', 'Average AssgnCE');
$worksheet1->setCellValue('I1', 'Direct Attainment');
$worksheet1->setCellValue('J1', 'ESE');
$worksheet1->setCellValue('K1', 'CO Attainment');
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
    $worksheet1->setCellValue('J' . $row, $row_ese['avg_row']);
      $weighted_average = (0.4 * $avg_ttassgn + 0.6 * $row_ese['avg_row']);
    $worksheet1->setCellValue('K' . $row, number_format($weighted_average,2));
    $row++;
}


// Add the second worksheet
$worksheet2 = $spreadsheet->createSheet();
$worksheet2->setTitle('Theory Closure Table');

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

     // Set the table data to the spreadsheet
     $worksheet2->setCellValue('A1', 'CO');
     $worksheet2->setCellValue('B1', 'Prev Yr Attainment');
     $worksheet2->setCellValue('C1', 'Current Attainment');
     $worksheet2->setCellValue('D1', 'Reason');

     $row = 2;
     foreach ($attainmentData as $co => $data) {
         $worksheet2->setCellValue("A{$row}", $co);
         $worksheet2->setCellValue("B{$row}", $data['PrevYrAttainment']);
         $worksheet2->setCellValue("C{$row}", $data['CurrentAttainment']);
         $worksheet2->setCellValue("D{$row}", $data['Reason']);
         $row++;
     }}

// Add the third worksheet
$worksheet3 = $spreadsheet->createSheet();
$worksheet3->setTitle('PO Attainment');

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

    // Close the connection
    
} else {
    echo "No results found";
    $currentYrAttainment = array();
    for ($i = 1; $i <= 6; $i++) {
        $currentYrAttainment["CO$i"] = 0;
    }}

// Configuration
$db_host = 'localhost';
$db_username = 'coporoot';
$db_password = 'ouT5sHs4UbBAKG6';
$db_name = 'coposave_data';

function determineLevel($percentage, $upperRange, $lowerRange) {
    if ($percentage >= $upperRange) {
        return 3;
    } elseif ($lowerRange <= $percentage && $percentage < $upperRange) {
        return 2;
    } else {
        return 1;
    }
}
// Create connection
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$common_id=$_GET['common_id'];
// Retrieve data from database
$query = "SELECT * FROM co_pso_data WHERE commonid = '$common_id'";
$result = $conn->query($query);
// Create a new worksheet3
// Set the header row
$worksheet3->setCellValue('A1', 'CO');
$worksheet3->setCellValue('B1', 'Attainment');
for ($i = 1; $i <= 12; $i++) {
    $worksheet3->setCellValue(chr(66 + $i) . '1', 'PO' . $i);
}
for ($i = 1; $i <= 3; $i++) {
    $worksheet3->setCellValue(chr(66 + $i + 12) . '1', 'PSO' . $i);
}

// Set the data rows
$j = 2;
while ($row = $result->fetch_assoc()) {
    $worksheet3->setCellValue('A' . $j, $row["co"]);
    $worksheet3->setCellValue('B' . $j, number_format($currentYrAttainment["CO".$j-1], 2));
    for ($i = 1; $i <= 12; $i++) {
        if ($row["sum"] == 0 || $row["po$i"] == 0) {
            $worksheet3->setCellValue(chr(66 + $i) . $j, 0);
        } else {
            if (isset($_GET['att'])) {
                $worksheet3->setCellValue(chr(66 + $i) . $j, determineLevel(($row["po$i"] * 100 / $row["sum"]), 40, 25));
            } else {
                $worksheet3->setCellValue(chr(66 + $i) . $j, number_format(($currentYrAttainment["CO".$j-1] * determineLevel(($row["po$i"] * 100 / $row["sum"]), 40, 25)) / 3, 2));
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
                $worksheet3->setCellValue(chr(66 + $i + 12) . $j, number_format(($currentYrAttainment["CO".$j-1] * determineLevel(($row["pso$i"] * 100 / $row["sum"]), 40, 25)) / 3, 2));
            }
        }
    }
    $j++;

}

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

exit;}

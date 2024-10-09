<?php
require_once 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Create a new Spreadsheet object
$spreadsheet = new Spreadsheet();

// Get the table data from the database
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
// Create a new worksheet
$worksheet = $spreadsheet->getActiveSheet();

// Set the header row
$worksheet->setCellValue('A1', 'CO');
$worksheet->setCellValue('B1', 'Attainment');
for ($i = 1; $i <= 12; $i++) {
    $worksheet->setCellValue(chr(65 + $i) . '1', 'PO' . $i);
}
for ($i = 1; $i <= 3; $i++) {
    $worksheet->setCellValue(chr(65 + $i + 12) . '1', 'PSO' . $i);
}

// Set the data rows
$j=2;
    while ($j<=7 && $row = $result->fetch_assoc()) {
        
        $worksheet->setCellValue('A' . $j, $row["co"]);
        $worksheet->setCellValue('Q' . $j, number_format($currentYrAttainment["CO".$j-1], 2));
        for ($i = 1; $i <= 12; $i++) {
            if ($row["sum"] == 0 || $row["po$i"] == 0) {
                $worksheet->setCellValue(chr(65 + $i) . $j, 0);
            } else {
                if (isset($_GET['att'])) {
                    $worksheet->setCellValue(chr(65 + $i) . $j, determineLevel(($row["po$i"] * 100 / $row["sum"]), 40, 25));
                } else {
                    $worksheet->setCellValue(chr(65 + $i) . $j, number_format(($currentYrAttainment["CO".$j-1] * determineLevel(($row["po$i"] * 100 / $row["sum"]), 40, 25)) / 3, 2));
                }
            }
        }
        for ($i = 1; $i <= 3; $i++) {
            if ($row["sum"] == 0 || $row["pso$i"] == 0) {
                $worksheet->setCellValue(chr(65 + $i + 12) . $j, 0);
            } else {
                if (isset($_GET['att'])) {
                    $worksheet->setCellValue(chr(65 + $i + 12) . $j, determineLevel(($row["pso$i"] * 100 / $row["sum"]), 40, 25));
                } else {
                    $worksheet->setCellValue(chr(65 + $i + 12) . $j, number_format(($currentYrAttainment["CO".$j-1] * determineLevel(($row["pso$i"] * 100 / $row["sum"]), 40, 25)) / 3, 2));
                }
            }
        }
        $j++;
    
    }

// Set the file name and path
$filename = 'PO_Attainment_' . $common_id . '.xlsx';

// Create a new Xlsx writer
$writer = new Xlsx($spreadsheet);

// Save the file
$writer->save('theorysavedata/' . $filename);

exit;

// Output the file as a download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');
ob_end_clean();
$writer->save('php://output');
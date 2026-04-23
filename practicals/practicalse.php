<?php

require_once '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
$db_host = 'localhost';
$db_username = 'coporoot';
$db_password = 'ouT5sHs4UbBAKG6';
$db_name = 'coposave_data';

// Create a connection to the database
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Step 1: Read the Excel data into a PHPSpreadsheet object
//$reader = new Xlsx();
//$spreadsheet = $reader->load('copod1.xlsx'); // Update the path to your file
//$worksheet = $spreadsheet->getActiveSheet();

if (isset($_FILES['excel_file'])) {
    $file_tmp = $_FILES['excel_file']['tmp_name'];
    $file_name = $_FILES['excel_file']['name'];
    $file_type = $_FILES['excel_file']['type'];
    $file_size = $_FILES['excel_file']['size'];

    if ($file_type == 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
        $reader = new Xlsx();
        $spreadsheet = $reader->load($file_tmp);
        $worksheet = $spreadsheet->getActiveSheet();
    } else {
        echo "Invalid file type. Please upload an Excel file (.xlsx).";
        exit;
    }
} else {
    echo "No file uploaded.";
    exit;
}

// Step 3: Calculate the number of students meeting or exceeding target for each question


$marksQ1 = $worksheet->rangeToArray('C2:C'. $worksheet->getHighestRow()); 
$marksQ2 = $worksheet->rangeToArray('D2:D'. $worksheet->getHighestRow()); 
$marksQ3 = $worksheet->rangeToArray('E2:E'. $worksheet->getHighestRow()); 
$marksQ4 = $worksheet->rangeToArray('F2:F'. $worksheet->getHighestRow()); 
$marksQ5 = $worksheet->rangeToArray('G2:G'. $worksheet->getHighestRow()); 
$marksQ6 = $worksheet->rangeToArray('H2:H'. $worksheet->getHighestRow()); 

// Step 4: Calculate the percentage of students meeting or exceeding target for each question
$numStudents = $worksheet->getHighestRow()-1;
// ... (rest of your code)

// Calculate the average for each question
// Calculate the average for each question
$averages = array();

$count = 0;
$sum = 0;
foreach ($marksQ1 as $cell) {
    if (isset($cell[0]) ) {
        $count++;
        $sum = $cell[0] + $sum;
    }
}
$averages['LO1'] = $count > 0 ? ($sum / $count) : 0;

$count = 0;
$sum = 0;
foreach ($marksQ2 as $cell) {
    if (isset($cell[0]) ) {
        $count++;
        $sum = $cell[0] + $sum;
    }
}
$averages['LO2'] = $count > 0 ? ($sum / $count) : 0;

$count = 0;
$sum = 0;
foreach ($marksQ3 as $cell) {
    if (isset($cell[0]) ) {
        $count++;
        $sum = $cell[0] + $sum;
    }
}
$averages['LO3'] = $count > 0 ? ($sum / $count) : 0;

$count = 0;
$sum = 0;
foreach ($marksQ4 as $cell) {
    if (isset($cell[0]) ) {
        $count++;
        $sum = $cell[0] + $sum;
    }
}
$averages['LO4'] = $count > 0 ? ($sum / $count) : 0;

$count = 0;
$sum = 0;
foreach ($marksQ5 as $cell) {
    if (isset($cell[0]) ) {
        $count++;
        $sum = $cell[0] + $sum;
    }
}
$averages['LO5'] = $count > 0 ? ($sum / $count) : 0;

$count = 0;
$sum = 0;
foreach ($marksQ6 as $cell) {
    if (isset($cell[0]) ) {
        $count++;
        $sum = $cell[0] + $sum;
    }
}
$averages['LO6'] = $count > 0 ? ($sum / $count) : 0;
echo "<h2>LO Levels:</h2>";

foreach ($averages as $co => $average) {
    echo "$co: $average<br>";
}



$common_id = $_COOKIE['common_id'];


// Update the CE column in the database
$conn = new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coposave_data');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

foreach ($averages as $co => $average) {
    $column_name = 'E_'.$co; // Create column name by prefixing 'E_' to LO number
    $sql = "UPDATE practicals SET $column_name = '$average' WHERE common_id = '$common_id'";
    if ($conn->query($sql) === TRUE) {
        //echo "Record updated successfully for $co";
    } else {
        echo "Error updating record for $co: " . $conn->error;
    }
}
$conn->close();
// output the result




// output the result in the container

echo "<br><br>";
if (isset($_GET['withorals']) && isset($_GET['withassgn'])) {
    ?>
    <button id="butt" onclick="location.href='practicalswmain.php?withassgn=true'">Continue</button>
    <?php
}
if (isset($_GET['withoutorals']) && isset($_GET['withassgn'])) {
    ?>
    <button id="butt" onclick="location.href='practicalsassgn.php'">Continue</button>
    <?php
}
if (isset($_GET['withorals']) && isset($_GET['withoutassgn'])) { 
    ?> 
<button id="butt" onclick="location.href='practicalswmain.php'">Continue</button> 
<?php 
}
if (isset($_GET['withoutorals']) && isset($_GET['withoutassgn'])) {
    echo "<button id=\"butt\" onclick=\"location.href='potable.php?commonid=$common_id'\">Continue</button>";

    ?>
    <?php
}
echo " ";
// echo "<button onclick=\"history.go(-1)\" id=\"butt\">Back</button></body>";

exit
?>

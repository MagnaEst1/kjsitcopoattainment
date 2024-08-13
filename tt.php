<?php
require_once 'vendor/autoload.php';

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

function determineLevel($percentage, $upperRange, $lowerRange) {
    if ($percentage >= $upperRange) {
        return 3;
    } elseif ($lowerRange <= $percentage && $percentage < $upperRange) {
        return 2;
    } else {
        return 1;
    }
}

// Form data
$targetValueQ1 = (float) $_POST['targetValueQ1'];
$targetValueQ2 = (float) $_POST['targetValueQ2'];
$targetValueQ3 = (float) $_POST['targetValueQ3'];

$upperRangeQ1 = (float) $_POST['upperRangeQ1'];
$lowerRangeQ1 = (float) $_POST['lowerRangeQ1'];
$upperRangeQ2 = (float) $_POST['upperRangeQ2'];
$lowerRangeQ2 = (float) $_POST['lowerRangeQ2'];
$upperRangeQ3 = (float) $_POST['upperRangeQ3'];
$lowerRangeQ3 = (float) $_POST['lowerRangeQ3'];

$pattern = $_POST['pattern']; // Get the selected pattern from the form

// Step 1: Read the Excel data into a PHPSpreadsheet object
$reader = new Xlsx();
$spreadsheet = $reader->load('copod.xlsx'); // Update the path to your file
$worksheet = $spreadsheet->getActiveSheet();

// Step 2: Define the target scores based on percentage criteria
if ($pattern == 'Pattern 1') {
    $targetScoreQ1 = ($targetValueQ1 / 100) * 10;
    $targetScoreQ2 = ($targetValueQ2 / 100) * 10;
    $targetScoreQ3 = ($targetValueQ3 / 100) * 10;
} elseif ($pattern == 'Pattern 2') {
    $targetScoreQ1 = ($targetValueQ1 / 100) * 8;
    $targetScoreQ2 = ($targetValueQ2 / 100) * 8;
    $targetScoreQ3 = ($targetValueQ3 / 100) * 4;
}

// Step 3: Calculate the number of students meeting or exceeding target for each question


$marksQ1 = $worksheet->rangeToArray('E:E'); 
$marksQ2 = $worksheet->rangeToArray('F:F'); 
$marksQ3 = $worksheet->rangeToArray('G:G'); 

$q1AboveTarget = 0;
$q2AboveTarget = 0;
$q3AboveTarget = 0;
foreach ($marksQ1 as $cell) {
    if (isset($cell[0]) && $cell[0] >= $targetScoreQ1) {
        $q1AboveTarget++;
    }
}
foreach ($marksQ2 as $cell) {
    if (isset($cell[0]) && $cell[0] >= $targetScoreQ2) {
        $q2AboveTarget++;
    }
}
foreach ($marksQ3 as $cell) {
    if (isset($cell[0]) && $cell[0] >= $targetScoreQ3) {
        $q3AboveTarget++;
    }
}


// Step 4: Calculate the percentage of students meeting or exceeding target for each question
$numStudents = $worksheet->getHighestRow();
$percentageQ1 = ($q1AboveTarget / $numStudents) * 100;
$percentageQ2 = ($q2AboveTarget / $numStudents) * 100;
$percentageQ3 = ($q3AboveTarget / $numStudents) * 100;

$levelQ1 = determineLevel($percentageQ1, $upperRangeQ1, $lowerRangeQ1);
$levelQ2 = determineLevel($percentageQ2, $upperRangeQ2, $lowerRangeQ2);
$levelQ3 = determineLevel($percentageQ3, $upperRangeQ3, $lowerRangeQ3);

// output the result
$result = "Percentages of students meeting/exceeding target:<br>";
$result .= "Question 1: " . number_format($percentageQ1, 0) . "%<br>";
$result .= "Question 2: " . number_format($percentageQ2, 0) . "%<br>";
$result .= "Question 3: " . number_format($percentageQ3, 0) . "%<br><br>";
$result .= "Level for Question 1: $levelQ1<br>";
$result .= "Level for Question 2: $levelQ2<br>";
$result .= "Level for Question 3: $levelQ3<br>";

// output the result in the container
echo "<script>document.getElementById('result').innerHTML = '$result';</script>";
echo $result;
// Insert data into MySQL database
$sql = "INSERT INTO tt1 (percentageQ1, percentageQ2, percentageQ3, levelQ1, levelQ2, levelQ3) 
        VALUES ('$percentageQ1', '$percentageQ2', '$percentageQ3', '$levelQ1', '$levelQ2', '$levelQ3')";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}// Store the pattern in the database
$pattern_sql = "INSERT INTO inputstt1 (pattern, target_value_q1, target_value_q2, target_value_q3, upper_range_q1, lower_range_q1, upper_range_q2, lower_range_q2, upper_range_q3, lower_range_q3) 
VALUES ('$pattern', '$targetValueQ1', '$targetValueQ2', '$targetValueQ3', '$upperRangeQ1', '$lowerRangeQ1', '$upperRangeQ2', '$lowerRangeQ2', '$upperRangeQ3', '$lowerRangeQ3')";
if ($conn->query($pattern_sql) === TRUE) {
echo "New pattern created successfully";
} else {
echo "Error: " . $pattern_sql . "<br>" . $conn->error;
}
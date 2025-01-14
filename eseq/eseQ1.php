<?php
ini_set('memory_limit', '256M'); // Increase memory limit to 256MB
require_once './../vendor/autoload.php';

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
$targetValueQ2 = $targetValueQ1;
$targetValueQ3 = $targetValueQ1;
$targetValueQ4 = $targetValueQ1;
$targetValueQ5 = $targetValueQ1;
$targetValueQ6 = (float) $_POST['targetValueQ1'];
$targetValueQ7 = (float) $_POST['targetValueQ1'];
$targetValueQ8 = (float) $_POST['targetValueQ1'];

$upperRangeQ1 = (float) $_POST['upperRangeQ1'];
$lowerRangeQ1 = (float) $_POST['lowerRangeQ1'];
$upperRangeQ2 = (float) $_POST['upperRangeQ1'];
$lowerRangeQ2 = (float) $_POST['lowerRangeQ1'];
$upperRangeQ3 = (float) $_POST['upperRangeQ1'];
$lowerRangeQ3 = (float) $_POST['lowerRangeQ1'];
$upperRangeQ4 = (float) $_POST['upperRangeQ1'];
$lowerRangeQ4 = (float) $_POST['lowerRangeQ1'];
$upperRangeQ5 = (float) $_POST['upperRangeQ1'];
$lowerRangeQ5 = (float) $_POST['lowerRangeQ1'];
$upperRangeQ6 = (float) $_POST['upperRangeQ1'];
$lowerRangeQ6 = (float) $_POST['lowerRangeQ1'];
$upperRangeQ7 = (float) $_POST['upperRangeQ1'];
$lowerRangeQ7 = (float) $_POST['lowerRangeQ1'];
$upperRangeQ8 = (float) $_POST['upperRangeQ1'];
$lowerRangeQ8 = (float) $_POST['lowerRangeQ1'];

//$pattern = $_POST['pattern']; // Get the selected pattern from the form

if (isset($_FILES['excel_file'])) {
    $file_tmp = $_FILES['excel_file']['tmp_name'];
    $file_name = $_FILES['excel_file']['name'];
    $file_type = $_FILES['excel_file']['type'];
    $file_size = $_FILES['excel_file']['size'];

    if ($file_type == 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
        // Store the uploaded file in a temporary location
        $upload_dir = 'uploads/';
        $upload_file = $upload_dir . basename($file_name);
        move_uploaded_file($file_tmp, $upload_file);
        // Use the uploaded file for both scripts
        $reader = new Xlsx();
        $spreadsheet = $reader->load($upload_file);
        $worksheet = $spreadsheet->getActiveSheet();
    } else {
        echo "Invalid file type. Please upload an Excel file (.xlsx).";
        exit;
    }
} else {
    echo "No file uploaded.";
    exit;
}
// Step 2: Define the target scores based on percentage criteria
    
    $targetScoreQ1 = ($targetValueQ1 / 100) * 2;
    $targetScoreQ2 = ($targetValueQ2 / 100) * 2;
    $targetScoreQ3 = ($targetValueQ3 / 100) * 2;
    $targetScoreQ4 = ($targetValueQ4 / 100) * 2;
    $targetScoreQ5 = ($targetValueQ5 / 100) * 2;
    $targetScoreQ6 = ($targetValueQ6 / 100) * 2;
    $targetScoreQ7 = ($targetValueQ7 / 100) * 2;
    $targetScoreQ8 = ($targetValueQ8 / 100) * 2;
    
// Step 3: Calculate the number of students meeting or exceeding target for each question


$marksQ1 = $worksheet->rangeToArray('B2:B' . $worksheet->getHighestRow()); 
$marksQ2 = $worksheet->rangeToArray('C2:C' . $worksheet->getHighestRow()); 
$marksQ3 = $worksheet->rangeToArray('D2:D' . $worksheet->getHighestRow()); 
$marksQ4 = $worksheet->rangeToArray('E2:E' . $worksheet->getHighestRow()); 
$marksQ5 = $worksheet->rangeToArray('F2:F' . $worksheet->getHighestRow()); 
$marksQ6 = $worksheet->rangeToArray('G2:G' . $worksheet->getHighestRow());
$marksQ7 = $worksheet->rangeToArray('H2:H' . $worksheet->getHighestRow());
$marksQ8 = $worksheet->rangeToArray('I2:I' . $worksheet->getHighestRow());

$q1AboveTarget = 0;
$q2AboveTarget = 0;
$q3AboveTarget = 0;
$q4AboveTarget = 0;
$q5AboveTarget = 0;
$q6AboveTarget = 0;
$q7AboveTarget = 0;
$q8AboveTarget = 0;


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
foreach ($marksQ4 as $cell) {
    if (isset($cell[0]) && $cell[0] >= $targetScoreQ4) {
        $q4AboveTarget++;
    }
}
foreach ($marksQ5 as $cell) {
    if (isset($cell[0]) && $cell[0] >= $targetScoreQ5) {
        $q5AboveTarget++;
    }
}

foreach ($marksQ6 as $cell) {
    if (isset($cell[0]) && $cell[0] >= $targetScoreQ6) {
        $q6AboveTarget++;
    }
}
foreach ($marksQ7 as $cell) {
    if (isset($cell[0]) && $cell[0] >= $targetScoreQ7) {
        $q7AboveTarget++;
    }
}
foreach ($marksQ8 as $cell) {
    if (isset($cell[0]) && $cell[0] >= $targetScoreQ8) {
        $q8AboveTarget++;
    }
}


// Step 4: Calculate the percentage of students meeting or exceeding target for each question
$numStudents = $worksheet->getHighestRow() - 1;
$percentageQ1 = ($q1AboveTarget / $numStudents) * 100;
$percentageQ2 = ($q2AboveTarget / $numStudents) * 100;
$percentageQ3 = ($q3AboveTarget / $numStudents) * 100;
$percentageQ4 = ($q4AboveTarget / $numStudents) * 100;
$percentageQ5 = ($q5AboveTarget / $numStudents) * 100;
$percentageQ6 = ($q6AboveTarget / $numStudents) * 100;
$percentageQ7 = ($q7AboveTarget / $numStudents) * 100;
$percentageQ8 = ($q8AboveTarget / $numStudents) * 100;



$levelQ1 = determineLevel($percentageQ1, $upperRangeQ1, $lowerRangeQ1);
$levelQ2 = determineLevel($percentageQ2, $upperRangeQ2, $lowerRangeQ2);
$levelQ3 = determineLevel($percentageQ3, $upperRangeQ3, $lowerRangeQ3);
$levelQ4 = determineLevel($percentageQ4, $upperRangeQ4, $lowerRangeQ4);
$levelQ5 = determineLevel($percentageQ5, $upperRangeQ5, $lowerRangeQ5);
$levelQ6 = determineLevel($percentageQ6, $upperRangeQ6, $lowerRangeQ6);
$levelQ7 = determineLevel($percentageQ7, $upperRangeQ7, $lowerRangeQ7);
$levelQ8 = determineLevel($percentageQ8, $upperRangeQ8, $lowerRangeQ8);


for ($i = 1; $i < 5; $i++) {
    for($j=$i+1;$j<4;$j++){
    if ($_POST['coQ'.$i]== $_POST['coQ'.$j]) {
        
    }}}
// output the result
$coPercentages = array();
$percentageValues = array('percentageQ1', 'percentageQ2', 'percentageQ3', 'percentageQ4', 'percentageQ5', 'percentageQ6', 'percentageQ7', 'percentageQ8');

foreach ($percentageValues as $percentageKey) {
    $coKey = 'co' . substr($percentageKey, 10);
    $coValue = $_POST[$coKey];
    $percentageValue = ${$percentageKey};

    if (!isset($coPercentages[$coValue])) {
        $coPercentages[$coValue] = array('sum' => 0, 'count' => 0);
    }
    $coPercentages[$coValue]['sum'] += $percentageValue;
    $coPercentages[$coValue]['count']++;
}

echo "<head>";
echo "    <link rel='stylesheet' type='text/css' href='ese.css'>";
echo "</head>";
echo "<div class=\"colevelstt\">";
$result = '';
foreach ($coPercentages as $co => $data) {
    $averagePercentage = $data['sum'] / $data['count'];
    $result .= "Average percentage for $co: " . number_format($averagePercentage, 2) . "%<br>";
}

echo $result;

$coLevels = array();
$levelValues = array('levelQ1', 'levelQ2', 'levelQ3', 'levelQ4', 'levelQ5','levelQ6','levelQ7','levelQ8');

foreach ($levelValues as $levelKey) {
    $coKey = 'coQ' . substr($levelKey, 6);
    $coValue = $_POST[$coKey];
    $levelValue = ${$levelKey};

    if (!isset($coLevels[$coValue])) {
        $coLevels[$coValue] = array('sum' => 0, 'count' => 0, 'levels' => array());
    }
    $coLevels[$coValue]['sum'] += $levelValue;
    $coLevels[$coValue]['count']++;
    $coLevels[$coValue]['levels'][] = $levelValue;
}
$result = '';
foreach ($coLevels as $co => $data) {
    $averageLevel = $data['sum'] / $data['count'];
    $result .= "Level for $co: $averageLevel (average of " . implode(', ', $data['levels']) . ")<br>";
}





// output the result in the container
echo "<script>document.getElementById('result').innerHTML = '$result';</script>";
echo $result;
echo "<br><br>";
echo "<button id=\"butt\" onclick=\"history.go(-1)\">Back</button>";
echo "</div>";
$common_id =$_COOKIE['common_id'];

foreach ($coLevels as $co => $data) {
    $averageLevel = $data['sum'] / $data['count'];
    $sql = "SELECT * FROM co_levelsese WHERE Common_ID='$common_id' AND CO='$co'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $sql = "UPDATE co_levelsese SET ESEQ1='$averageLevel' WHERE Common_ID='$common_id' AND CO='$co'";
    } else {
        $sql = "INSERT INTO co_levelsese (Common_ID, CO, ESEQ1) VALUES ('$common_id', '$co', '$averageLevel')";
    }
    mysqli_query($conn, $sql);
}

mysqli_close($conn);

//header('Location: at1mainnew.php');
exit
?>

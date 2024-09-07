<meta http-equiv="refresh" content="0; url=atmainnew.php">
<?php
/*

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
$targetValueQ4 = isset($_POST['targetValueQ4']) ? (float) $_POST['targetValueQ4'] : null;
$targetValueQ5 = isset($_POST['targetValueQ5']) ? (float) $_POST['targetValueQ5'] : null;

$targetValueQ6 = (float) $_POST['targetValueQ6'];
$targetValueQ7 = (float) $_POST['targetValueQ7'];
$targetValueQ8 = (float) $_POST['targetValueQ8'];

$upperRangeQ1 = (float) $_POST['upperRangeQ1'];
$lowerRangeQ1 = (float) $_POST['lowerRangeQ1'];
$upperRangeQ2 = (float) $_POST['upperRangeQ2'];
$lowerRangeQ2 = (float) $_POST['lowerRangeQ2'];
$upperRangeQ3 = (float) $_POST['upperRangeQ3'];
$lowerRangeQ3 = (float) $_POST['lowerRangeQ3'];
$upperRangeQ4 = isset($_POST['upperRangeQ4']) ? (float) $_POST['upperRangeQ4'] : null;
$lowerRangeQ4 = isset($_POST['lowerRangeQ4']) ? (float) $_POST['lowerRangeQ4'] : null;
$upperRangeQ5 = isset($_POST['upperRangeQ5']) ? (float) $_POST['upperRangeQ5'] : null;
$lowerRangeQ5 = isset($_POST['lowerRangeQ5']) ? (float) $_POST['lowerRangeQ5'] : null;

$upperRangeQ6 = (float) $_POST['upperRangeQ6'];
$lowerRangeQ6 = (float) $_POST['lowerRangeQ6'];
$upperRangeQ7 = (float) $_POST['upperRangeQ7'];
$lowerRangeQ7 = (float) $_POST['lowerRangeQ7'];
$upperRangeQ8 = (float) $_POST['upperRangeQ8'];
$lowerRangeQ8 = (float) $_POST['lowerRangeQ8'];

$pattern = $_POST['pattern']; // Get the selected pattern from the form
setcookie('pattern', $pattern, time() + 3600);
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
        
        // Store the file contents in a session variable
        $_SESSION['file_contents'] = file_get_contents($file_tmp);
        
        $reader = new Xlsx();
        $spreadsheet = $reader->load($file_tmp);
        $worksheet = $spreadsheet->getActiveSheet();
    } else {
        echo "Invalid file type. Please upload an Excel file (.xlsx).";
        exit;
    }
} elseif (isset($_SESSION['file_contents'])) {
    // Load the file contents from the session variable
    $file_contents = $_SESSION['file_contents'];

    // Create a temporary file to store the file contents
    $tmp_file = tmpfile();
    fwrite($tmp_file, $file_contents);
    fseek($tmp_file, 0);

    // Load the file using Xlsx
    $reader = new Xlsx();
    $spreadsheet = $reader->load($tmp_file);
    $worksheet = $spreadsheet->getActiveSheet();}
else {
    echo "No file uploaded.";
    exit;
}
// Step 2: Define the target scores based on percentage criteria
if ($pattern == 'Pattern 1') {
    $targetScoreQ5=0;
    $targetScoreQ6=0;
    $targetScoreQ1 = ($targetValueQ1 / 100) * 5;
    $targetScoreQ2 = ($targetValueQ2 / 100) * 5;
    $targetScoreQ3 = ($targetValueQ3 / 100) * 10;
    $targetScoreQ4 = ($targetValueQ4 / 100) * 10;
} elseif ($pattern == 'Pattern 2') {
    $targetScoreQ1 = ($targetValueQ1 / 100) * 4;
    $targetScoreQ2 = ($targetValueQ2 / 100) * 4;
    $targetScoreQ3 = ($targetValueQ3 / 100) * 4;
    $targetScoreQ4 = ($targetValueQ4 / 100) * 4;
    $targetScoreQ5 = ($targetValueQ5 / 100) * 4;
    $targetScoreQ6=0;
} elseif ($pattern == 'Pattern 3') {
    $targetScoreQ1 = ($targetValueQ1 / 100) * 3;
    $targetScoreQ2 = ($targetValueQ2 / 100) * 3;
    $targetScoreQ3 = ($targetValueQ3 / 100) * 3;
    $targetScoreQ4 = ($targetValueQ4 / 100) * 3;
    $targetScoreQ5 = ($targetValueQ5 / 100) * 3;
    $targetScoreQ6 = ($targetValueQ6 / 100) * 3;
    $targetScoreQ7 = ($targetValueQ7 / 100) * 3;
    $targetScoreQ8 = ($targetValueQ8 / 100) * 3;
}


// Step 3: Calculate the number of students meeting or exceeding target for each question


$marksQ1 = $worksheet->rangeToArray('C2:C'. $worksheet->getHighestRow()); 
$marksQ2 = $worksheet->rangeToArray('D2:D'. $worksheet->getHighestRow()); 
$marksQ3 = $worksheet->rangeToArray('E2:E'. $worksheet->getHighestRow()); 
$marksQ4 = $worksheet->rangeToArray('F2:F'. $worksheet->getHighestRow()); 
$marksQ5 = $worksheet->rangeToArray('G2:G'. $worksheet->getHighestRow()); 

$marksQ6 = $worksheet->rangeToArray('H2:H'. $worksheet->getHighestRow()); 

$marksQ7 = $worksheet->rangeToArray('I2:I'. $worksheet->getHighestRow()); 
$marksQ8 = $worksheet->rangeToArray('J2:J'. $worksheet->getHighestRow()); 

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
}foreach ($marksQ8 as $cell) {
    if (isset($cell[0]) && $cell[0] >= $targetScoreQ8) {
        $q8AboveTarget++;
    }
}


// Step 4: Calculate the percentage of students meeting or exceeding target for each question
$numStudents = $worksheet->getHighestRow()-1;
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

for ($i = 1; $i < 8; $i++) {
    for($j=$i+1;$j<7;$j++){
    if ($_POST['coQ'.$i]== $_POST['coQ'.$j]) {
        
    }}}
// output the result

if ($pattern == 'Pattern 1') {
    $result = "Percentages of students meeting/exceeding target:<br>";
$result .= "Question 1a: " . number_format($percentageQ1, 0) . "%<br>";
$result .= "Question 1b: " . number_format($percentageQ2, 0) . "%<br>";
$result .= "Question 2: " . number_format($percentageQ3, 0) . "%<br>";
$result .= "Question 3: " . number_format($percentageQ4, 0) . "%<br>";

$coLevels = array();
$levelValues = array('levelQ1', 'levelQ2', 'levelQ3', 'levelQ4');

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
}
elseif ($pattern == 'Pattern 2'||$pattern == 'Pattern 3') {
    $result = "Percentages of students meeting/exceeding target:<br>";
$result .= "Question 1a: " . number_format($percentageQ1, 0) . "%<br>";
$result .= "Question 1b: " . number_format($percentageQ2, 0) . "%<br>";
$result .= "Question 1c: " . number_format($percentageQ3, 0) . "%<br>";
$result .= "Question 2a: " . number_format($percentageQ4, 0) . "%<br>";
$result .= "Question 2b: " . number_format($percentageQ5, 0) . "%<br><br>";
$result .= "Question 2c: " . number_format($percentageQ6, 0) . "%<br><br>";
$result .= "Question 3a: " . number_format($percentageQ7, 0) . "%<br><br>";
$result .= "Question 3b: " . number_format($percentageQ8, 0) . "%<br><br>";

$coLevels = array();
foreach ($_POST as $key => $value) {
    if (strpos($key, 'coQ') === 0) {
        $coNumber = str_replace('coQ', '', $key);
        $levelKey = 'levelQ' . $coNumber;
        if (!isset($coLevels[$value])) {
            $coLevels[$value] = array('sum' => 0, 'count' => 0, 'levels' => array());
        }
        $coLevels[$value]['sum'] += ${$levelKey};
        $coLevels[$value]['count']++;
        $coLevels[$value]['levels'][] = ${$levelKey};
    }
}

$result = '';
foreach ($coLevels as $co => $data) {
    $averageLevel = $data['sum'] / $data['count'];
    $result .= "Level for $co: $averageLevel (average of " . implode(', ', $data['levels']) . ")<br>";
}
}



// output the result in the container
//echo "<script>document.getElementById('result').innerHTML = '$result';</script>";
echo $result;
echo "<br><br>";
echo "<button onclick=\"location.href='at1.html'\" id=\"butt\">Continue</button>";
echo " ";
echo "<button onclick=\"location.href='atmain.php'\" id=\"butt\">Back</button>";

/*if ($pattern == 'Pattern 1') {
    // Insert data into MySQL database
$sql = "INSERT INTO tt1 (percentageQ1, percentageQ2, percentageQ3, percentageQ4,  levelQ1, levelQ2, levelQ3, levelQ4) 
VALUES ('$percentageQ1', '$percentageQ2', '$percentageQ3', '$percentageQ4', '$levelQ1', '$levelQ2', '$levelQ3', '$levelQ4')";

if ($conn->query($sql) === TRUE) {
echo "New record created successfully";
} else {
echo "Error: " . $sql . "<br>" . $conn->error;
}// Store the pattern in the database
$pattern_sql = "INSERT INTO inputstt1 (pattern, target_value_q1, target_value_q2, target_value_q3, target_value_q4, upper_range_q1, lower_range_q1, upper_range_q2, lower_range_q2, upper_range_q3, lower_range_q3, upper_range_q4, lower_range_q4) 
VALUES ('$pattern', '$targetValueQ1', '$targetValueQ2', '$targetValueQ3', '$targetValueQ4', '$upperRangeQ1', '$lowerRangeQ1', '$upperRangeQ2', '$lowerRangeQ2', '$upperRangeQ3', '$lowerRangeQ3', '$upperRangeQ4', '$lowerRangeQ4' )";
if ($conn->query($pattern_sql) === TRUE) {
echo "New pattern created successfully";
} else {
echo "Error: " . $pattern_sql . "<br>" . $conn->error;
}
}
elseif ($pattern == 'Pattern 2') {
// Insert data into MySQL database
$sql = "INSERT INTO tt1 (percentageQ1, percentageQ2, percentageQ3, percentageQ4, percentageQ5, levelQ1, levelQ2, levelQ3, levelQ4, levelQ5) 
        VALUES ('$percentageQ1', '$percentageQ2', '$percentageQ3', '$percentageQ4', '$percentageQ5', '$levelQ1', '$levelQ2', '$levelQ3', '$levelQ4', '$levelQ5')";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}// Store the pattern in the database
$pattern_sql = "INSERT INTO inputstt1 (pattern, target_value_q1, target_value_q2, target_value_q3, target_value_q4, target_value_q5, upper_range_q1, lower_range_q1, upper_range_q2, lower_range_q2, upper_range_q3, lower_range_q3, upper_range_q4, lower_range_q4, upper_range_q5, lower_range_q5) 
VALUES ('$pattern', '$targetValueQ1', '$targetValueQ2', '$targetValueQ3', '$targetValueQ4', '$targetValueQ5', '$upperRangeQ1', '$lowerRangeQ1', '$upperRangeQ2', '$lowerRangeQ2', '$upperRangeQ3', '$lowerRangeQ3', '$upperRangeQ4', '$lowerRangeQ4', '$upperRangeQ5', '$lowerRangeQ5')";
if ($conn->query($pattern_sql) === TRUE) {
echo "New pattern created successfully";
} else {
echo "Error: " . $pattern_sql . "<br>" . $conn->error;
}
}

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
*/
/*$common_id =  mt_rand(1, 1000000); // Generate a unique Common_ID
setcookie('common_id', $common_id, time() + 18000);
foreach ($coLevels as $co => $data) {
    $averageLevel = $data['sum'] / $data['count'];
    $sql = "INSERT INTO co_levels (Common_ID, CO, TT1_Level) VALUES ('$common_id', '$co', '$averageLevel')";
    mysqli_query($conn, $sql);
}*/
/*
$common_id =$_COOKIE['common_id'];
//$common_id =  mt_rand(1, 1000000); // Generate a unique Common_ID
//setcookie('common_id', $common_id, time() + 18000);
foreach ($coLevels as $co => $data) {
    $averageLevel = $data['sum'] / $data['count'];
    //$sql = "UPDATE co_levels SET TT1_Level='$averageLevel' where Common_ID='$common_id' AND CO='$co'";
    //$sql = "INSERT INTO co_levels (Common_ID, CO, TT1_Level) VALUES ('$common_id', '$co', '$averageLevel')";
    $sql = "SELECT * FROM co_levels WHERE Common_ID='$common_id' AND CO='$co'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $sql = "UPDATE co_levels SET TT1_Level='$averageLevel' WHERE Common_ID='$common_id' AND CO='$co'";
    } else {
        $sql = "INSERT INTO co_levels (Common_ID, CO, TT1_Level) VALUES ('$common_id', '$co', '$averageLevel')";
    }
    mysqli_query($conn, $sql);
}

mysqli_close($conn);

//header('Location: at1.html');
exit
*/
?>

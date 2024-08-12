<?php

require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

function determineLevel($percentage, $upperRange, $lowerRange) {
    if ($percentage >= $upperRange) {
        return 3;
    } elseif ($lowerRange <= $percentage && $percentage < $upperRange) {
        return 2;
    } else {
        return 1;
    }
}

$common_id = $_COOKIE['common_id'];
$subject_name = $_COOKIE['subject_name'];
$department_id = $_COOKIE['department_id'];
// Database connection settings
$servername = "localhost";
$username = "coporoot";
$password = "ouT5sHs4UbBAKG6";
$dbname = "coposave_data";

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Load the Excel file
$marksFile = $_FILES['marks_file']['tmp_name'];
$mappingFile = 'satmapping.xlsx';

$reader = new Xlsx();
$spreadsheet = $reader->load($marksFile);
$sheet = $spreadsheet->getActiveSheet();


// Get the number of sat (horizontally filled)
$highestColumn = $sheet->getHighestColumn();
$numExperiments = ord($highestColumn) - 65; // subtract 65 to skip the first column

// Get the number of students (vertically filled)
$numStudents = $sheet->getHighestRow() - 1; // subtract 1 to skip the first row

// Calculate the percentage of students above 50% of 20 marks in each experiment
$marks = $_POST['marks'];
$targetPercentage = $_POST['targetPercentage'];
$lowerRange = $_POST['lowerRange'];
$upperRange = $_POST['upperRange'];
//$marks=20;
//$targetPercentage=50;
//$lowerRange=50;
//$upperRange=60;
for ($i = 1; $i <= $numExperiments; $i++) {
    $passingStudents = 0;
    for ($j = 2; $j <= $numStudents + 1; $j++) { // add 1 to include the last row
        $cell = $sheet->getCell(chr(65 + $i) . $j);
        $score = $cell->getValue();
        if ($score >= ($targetPercentage/100 * $marks)) { // 50% of 20 marks
            $passingStudents++;
        }
    }
    $percentage = ($passingStudents / $numStudents) * 100;
    $level = determineLevel($percentage, $upperRange, $lowerRange);
    //echo "Experiment $i: $percentage% (Level $level) <br><br>";
}
// Load the Excel file for mappings

$mappingSpreadsheet = $reader->load($mappingFile);
$mappingSheet = $mappingSpreadsheet->getActiveSheet();

// Get the number of sat (vertically filled)
$highestRow = $mappingSheet->getHighestRow();
$numExperiments = $highestRow - 1; // subtract 1 to skip the header row
// Get the number of LOs (horizontally filled)
$numLos = 0;
for ($j = 2; ; $j++) {
    $cellValue = $mappingSheet->getCell(chr(64 + $j) . 1)->getValue();
    if ($cellValue === null || $cellValue === '') {
        break;
    }
    $numLos++;
    $loNames[] = $cellValue;
}
// Initialize an array to store the LOs for each experiment
$experimentLos = [];

// Get the header row values (LO names)
$loNames = [];
for ($j = 2; $j <= $numLos + 1; $j++) {
    $loNames[] = $mappingSheet->getCell(chr(64 + $j) . 1)->getValue();
}

// Map the LOs to the sat
for ($i = 2; $i <= $numExperiments + 1; $i++) {
    $experimentLos[$i - 1] = [];
    for ($j = 2; $j <= $numLos + 1; $j++) {
        $cell = $mappingSheet->getCell(chr(64 + $j) . $i);
        if ($cell->getValue() != '') {
            $experimentLos[$i - 1][] = $loNames[$j - 2];
        }
    }
}
// Initialize an array to store the LOs for each experiment
$experimentLos = array_fill(0, $numExperiments, []);

// Map the LOs to the sat
for ($i = 2; $i <= $numExperiments + 1; $i++) {
    for ($j = 2; $j <= $numLos + 1; $j++) {
        $cell = $mappingSheet->getCell(chr(64 + $j) . $i);
        if ($cell->getValue() != '') {
            $experimentLos[$i - 1][] = $loNames[$j - 2];
        }
    }
}
$username = $_COOKIE['username'];
// Display the results in a table
$output = "<table id=\"tab\" border='1'>";
//$output .= "<tr><th>Experiment</th>";
$output .= "<tr>";
foreach ($loNames as $lo) {
    $output .= "<th>$lo</th>";
}
$output .= "</tr>";
for ($i = 1; $i <= $numExperiments; $i++) {
    //$output .= "<tr><th>Experiment $i</th>";
    foreach ($loNames as $lo) {
        if (in_array($lo, $experimentLos[$i])) { // Use $i instead of $i - 1
            $passingStudents = 0;
            for ($j = 2; $j <= $numStudents + 1; $j++) { 
                $cell = $sheet->getCell(chr(65 + $i) . $j); // Use $i instead of $i + 1
                $score = $cell->getValue();
                if ($score >= ($targetPercentage/100 * $marks)) { 
                    $passingStudents++;
                }
            }
            if ($passingStudents == 0) {
                
            $percentage = ($passingStudents / $numStudents) * 100;
            $level = determineLevel($percentage, $upperRange, $lowerRange);
                $output .= "<td>No students passed</td>";
                $ze=0;
                // Insert or update data into database
                $sql = "SELECT * FROM sat WHERE common_id = '$common_id' AND experiment_id = '$i'";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    $sql = "UPDATE sat SET `$lo` = '$ze' WHERE common_id = '$common_id' AND experiment_id = '$i'";
                    if ($conn->query($sql) === TRUE) {
                        //echo "Record updated successfully";
                    } else {
                        echo "Error: ". $sql. "<br>". $conn->error;
                    }
                } else {
                    $sql = "INSERT INTO sat (common_id, username, experiment_id, subject_name, department_id, `$lo`) VALUES ('$common_id', '$username', '$i', '$subject_name', '$department_id', '$ze')";
                    if ($conn->query($sql) === TRUE) {
                       // echo "Record inserted successfully";
                    } else {
                        echo "Error: ". $sql. "<br>". $conn->error;
                    }
                }
            }else{
            $percentage = ($passingStudents / $numStudents) * 100;
            $level = determineLevel($percentage, $upperRange, $lowerRange);
            $output .= "<td>$level</td>";
                    // Insert or update data into database
                    $sql = "SELECT * FROM sat WHERE common_id = '$common_id' AND experiment_id = '$i'";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        $sql = "UPDATE sat SET `$lo` = '$level' WHERE common_id = '$common_id' AND experiment_id = '$i'";
                        if ($conn->query($sql) === TRUE) {
                            //echo "Record updated successfully";
                        } else {
                            echo "Error: ". $sql. "<br>". $conn->error;
                        }
                    } else {
                        $sql = "INSERT INTO sat (common_id, username, experiment_id, subject_name, department_id, `$lo`) VALUES ('$common_id', '$username', '$i','$subject_name', '$department_id',  '$level')";
                        if ($conn->query($sql) === TRUE) {
                           // echo "Record inserted successfully";
                        } else {
                            echo "Error: ". $sql. "<br>". $conn->error;
                        }
                    }
                }
        } else {
            $output .= "<td></td>";
        }
    }
    
    $output .= "</tr>";
}
// Add a row to calculate the average of each column
/*$output .= "<tr><th>Average</th>";
foreach ($loNames as $loIndex => $lo) {
    $sum = 0;
    $count = 0;
    for ($i = 1; $i <= $numExperiments; $i++) {
        if (in_array($lo, $experimentLos[$i])) {
            $passingStudents = 0;
            for ($j = 2; $j <= $numStudents + 1; $j++) { 
                $cell = $sheet->getCell(chr(65 + $i) . $j);
                $score = $cell->getValue();
                if ($score >= ($targetPercentage/100 * $marks)) { 
                    $passingStudents++;
                }
            }
            $percentage = ($passingStudents / $numStudents) * 100;
            $level = determineLevel($percentage, $upperRange, $lowerRange);
            if ($level != 0) {
                $sum += $level;
                $count++;
            }
        }
    }
    if ($count == 0) {
        $output .= "<td></td>";
    } else {
        $average = number_format($sum / $count, 2);
        $output .= "<td>$average</td>";
        // Insert or update data into database
    $sql = "INSERT INTO practicals (common_id, username, subject_name, department_id, lo" . ($loIndex + 1) . ") VALUES ('$common_id', '$username', '$subject_name', '$department_id', '$average') ON DUPLICATE KEY UPDATE lo" . ($loIndex + 1) . " = '$average'";
    if ($conn->query($sql) === TRUE) {
      //echo "Record updated or created successfully";
    } else {
      echo "Error: " . $sql . "<br>" . $conn->error;
    }
  
    }
}
// Add a new row to calculate 0.8 times the value of each LO
$output .= "<tr><th>0.8 * LO</th>";
foreach ($loNames as $loIndex => $lo) {
    $sum = 0;
    $count = 0;
    for ($i = 1; $i <= $numExperiments; $i++) {
        if (in_array($lo, $experimentLos[$i])) {
            $passingStudents = 0;
            for ($j = 2; $j <= $numStudents + 1; $j++) { 
                $cell = $sheet->getCell(chr(65 + $i) . $j);
                $score = $cell->getValue();
                if ($score >= ($targetPercentage/100 * $marks)) { 
                    $passingStudents++;
                }
            }
            $percentage = ($passingStudents / $numStudents) * 100;
            $level = determineLevel($percentage, $upperRange, $lowerRange);
            if ($level != 0) {
                $sum += $level;
                $count++;
            }
        }
    }
    if ($count == 0) {
        $output .= "<td></td>";
    } else {
        $average = number_format($sum / $count, 2);
        $output .= "<td>" . number_format($average * 0.8, 2) . "</td>";
    }
}
$output .= "</tr>"; */
$output .= "</table>";

echo $output;
?>
<button id="butt" onclick="location.href='../user_dashboard.php'">Continue</button> </body>
<?php
echo " ";

exit
?>
?>
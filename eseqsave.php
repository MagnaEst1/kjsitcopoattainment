<?php 
//var_dump($_POST);
require './vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
// Form data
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
$num_questions=$_POST['num_questions'];

for ($i=1; $i <= $num_questions; $i++) { 
    $num_qsub="num_qsub".$i;
    $subq[$i]=$_POST[$num_qsub];
}

for ($i = 1; $i <= $num_questions; $i++) {
    $targetValues[$i] = (float) $_POST["targetValueQ$i"];
    $upperRanges[$i] = (float) $_POST["upperRangeQ$i"];
    $lowerRanges[$i] = (float) $_POST["lowerRangeQ$i"];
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


// Handle file upload
if (isset($_FILES['excel_file'])) {
    $file_tmp = $_FILES['excel_file']['tmp_name'];
    $file_name = $_FILES['excel_file']['name'];
    $file_type = $_FILES['excel_file']['type'];

    if ($file_type == 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
        $upload_dir = 'eseq/uploads/';
        $upload_file = $upload_dir . basename($file_name);
        move_uploaded_file($file_tmp, $upload_file);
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

/* for ($i=1; $i <= $num_questions; $i++) { 
   for ($j=1; $j <= $subq[$i]; $j++) { 
    $index=$i."_".$j;
    $postindex="max_marks_".$index;
    $max_marks[$index]=$_POST[$postindex];
   }
} */


// Step 2: Define the target scores based on percentage criteria
for ($i = 1; $i <= $num_questions; $i++) {
        $postindex="max_marks_".$i;
        $max_marks[$i]=$_POST[$postindex];
        $targetScores[$i] = ($targetValues[$i] / 100) * $max_marks[$i]; // Calculate the score
}
/* echo '<br>Max Marks';
var_dump($max_marks);
echo '<br>Target Scores';
var_dump($targetScores); */
/* for ($i = 1; $i <= $num_questions; $i++) {
    for ($j=1; $j <= $subq[$i]; $j++) { 
        $index=$i."_".$j;
        $postindex="max_marks_".$index;
        $max_marks[$index]=$_POST[$postindex];
        $targetScores[$i] = ($targetValues[$i] / 100) * $max_marks[$index]; // Calculate the score
}
} */
// Step 3: Calculate the number of students meeting or exceeding target for each question
$k=1;
for ($i = 1; $i <= $num_questions; $i++) {
    for ($j=1; $j <= $subq[$i]; $j++) { 
        $index = $i."_".$j;
        $marks[$index] = $worksheet->rangeToArray(chr(65 + $k) . '2:' . chr(65 + $k) . $worksheet->getHighestRow());
        $aboveTargetCounts[$index] = 0;

        foreach ($marks[$index] as $cell) {
            if (isset($cell[0]) && $cell[0] >= $targetScores[$i]) {
                $aboveTargetCounts[$index]++;
            }
        }
        $k++;
    }
}

// Step 4: Calculate the percentage of students meeting or exceeding target for each question
$numStudents = $worksheet->getHighestRow() - 1;

for ($i=1; $i <= $num_questions; $i++) { 
    for ($j=1; $j <= $subq[$i]; $j++) { 
        $index = $i."_".$j;
        $percentages[$index] = ($aboveTargetCounts[$index] / $numStudents) * 100;
        $postindex = 'coQ' . $index;
        $CO[$i][$index] = $_POST[$postindex]; 
    }
}

for ($i = 1; $i <= $num_questions; $i++) { 
    $coCount[$i] = []; // Initialize the count array for question i
    for ($j = 1; $j <= $subq[$i]; $j++) { 
        $index = $i . "_" . $j;
        $currentCO = $CO[$i][$index]; // Get the current CO for question i
        
        // Count occurrences for this question
        if (!isset($coCount[$i][$currentCO])) {
            $coCount[$i][$currentCO] = 0; // Initialize count for this CO
        }
        $coCount[$i][$currentCO]++; // Increment the count
    }
}


$result="<br> The CO levels are ";
// Initialize arrays to store total percentages, total levels, and counts for each CO per question
$coTotals = [];
$coLevels = [];
$coCounts = [];

for ($i = 1; $i <= $num_questions; $i++) { 
    for ($j = 1; $j <= $subq[$i]; $j++) { 
        $index = $i . "_" . $j;
        $result .= "<br>Selected CO for ";
        $postindex = 'coQ' . $index;
        $CO = $_POST[$postindex];
        $result .= $index . " is " . $CO . " and percentage is " . number_format($percentages[$index], 2) . " the level is ";
        
        // Determine the level based on the percentage
        $levels[$index] = determineLevel($percentages[$index], $upperRanges[$i], $lowerRanges[$i]);
        $result .= $levels[$index];

        // Initialize totals and counts for this CO if not already done
        if (!isset($coTotals[$i][$CO])) {
            $coTotals[$i][$CO] = 0; // Initialize total for this CO
            $coLevels[$i][$CO] = 0; // Initialize total level for this CO
            $coCounts[$i][$CO] = 0; // Initialize count for this CO
        }

        // Accumulate totals and counts
        $coTotals[$i][$CO] += $percentages[$index]; // Sum the percentages
        $coLevels[$i][$CO] += $levels[$index]; // Sum the levels
        $coCounts[$i][$CO]++; // Increment the count
    }
}
$result="";
/* // Now calculate the average for each CO and determine levels
foreach ($coTotals as $question => $coData) {
    $result .= "Question " . $question . "<br>"; // Display the question number
    foreach ($coData as $co => $total) {
        $averagePercentage = $total / $coCounts[$question][$co]; // Calculate average percentage
        $averageLevel = $coLevels[$question][$co] / $coCounts[$question][$co]; // Calculate average level
        
        // Output the results
        $result .= $co . 
                   " Average percentage is " . number_format($averagePercentage, 2) . 
                   " Average level is " . number_format($averageLevel, 2) . "<br>"; 
    }
} */
// Initialize arrays to store average percentages and levels for each CO
$averagePercentages = [];
$averageLevels = [];
$coQuestionCounts = []; // To keep track of how many questions each CO appears in
$questionCount = 0; // To keep track of the total number of questions

// Now calculate the average for each CO and determine levels
foreach ($coTotals as $question => $coData) {
    $result .= "Question " . $question . "<br>"; // Display the question number
    $questionCount++; // Increment the total question count

    foreach ($coData as $co => $total) {
        // Calculate average percentage and average level
        $averagePercentage = $total / $coCounts[$question][$co]; // Calculate average percentage
        $averageLevel = $coLevels[$question][$co] / $coCounts[$question][$co]; // Calculate average level
        
        // Store the averages in the arrays
        if (!isset($averagePercentages[$co])) {
            $averagePercentages[$co] = 0;
            $averageLevels[$co] = 0;
            $coQuestionCounts[$co] = 0; // Initialize question count for this CO
        }

        // Accumulate average percentages and levels
        $averagePercentages[$co] += $averagePercentage; // Accumulate average percentages
        $averageLevels[$co] += $averageLevel; // Accumulate average levels
        $coQuestionCounts[$co]++; // Increment the question count for this CO

        // Output the results
        $result .= $co . 
                   " Average percentage is " . number_format($averagePercentage, 2) . 
                   " Average level is " . number_format($averageLevel, 2) . "<br>"; 
    }
}

// Now calculate the total average for each CO
$result .= "<br><strong>Total Averages:</strong><br>";
foreach ($averagePercentages as $co => $totalPercentage) {
    // Calculate total average percentage and level only if the CO was present in questions
    if ($coQuestionCounts[$co] > 0) {
        $totalAveragePercentage = $totalPercentage / $coQuestionCounts[$co]; // Calculate total average percentage
        $totalAverageLevel = $averageLevels[$co] / $coQuestionCounts[$co]; // Calculate total average level
    } else {
        $totalAveragePercentage = 0; // or handle as needed
        $totalAverageLevel = 0; // or handle as needed
    }

    // Output the total averages " IS " . number_format($totalAveragePercentage, 2) . 
    $result .=  $co .
               " Average level is " . number_format($totalAverageLevel, 2) . "<br>"; 

    // Prepare to check if the record exists
    $commonId = $_COOKIE['common_id']; // Get the common_id from the cookie
    $checkSql = "SELECT COUNT(*) FROM co_levels WHERE common_id='$commonId' AND CO='$co'";
    $resultCheck = $conn->query($checkSql);
    $exists = $resultCheck->fetch_row()[0] > 0; // Check if any record exists

    if ($exists) {
        // If the record exists, perform an UPDATE
        $updateSql = "UPDATE co_levels SET ESE=$totalAverageLevel WHERE common_id='$commonId' AND CO='$co'";
        if ($conn->query($updateSql) === TRUE) {
            //$result .= "Record updated successfully for CO: $co<br>";
        } else {
            $result .= "Error updating record: " . $conn->error . "<br>";
        }
    } else {
        // If the record does not exist, perform an INSERT
        $insertSql = "INSERT INTO co_levels (CO, ESE, common_id) VALUES ('$co', $totalAverageLevel, '$commonId')";
        if ($conn->query($insertSql) === TRUE) {
            //$result .= "New record created successfully for CO: $co<br>";
        } else {
            $result .= "Error inserting record: " . $conn->error . "<br>";
        }
    }
}

// Close the database connection if needed
$conn->close();



echo "<head>";
echo "    <link rel='stylesheet' type='text/css' href='at.css'>";
echo "</head>";
echo "<div class=\"result\">";

// Output the result in the container
//echo "<script>document.getElementById('result').innerHTML = '$result';</script>";
echo $result;
echo "<br><br>";
/* echo '<button id="butt" onclick="history.go(-1)">Back</button>'; */
echo '<button id="butt" onclick="location.href=\'./coursemain.php\'">Continue</button>';
echo "</div>";


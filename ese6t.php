<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

// Function to determine the level based on percentage and given ranges
function determineLevel($percentage, $upperRange, $lowerRange)
{
    if ($percentage >= $upperRange) {
        return 3;
    } elseif ($lowerRange <= $percentage && $percentage < $upperRange) {
        return 2;
    } else {
        return 1;
    }
}

// Step 1: Read the Excel data into a PHP array
$file_path = 'ESE_Q2.xlsx'; // Update the path to your file
$reader = new Xlsx();
$spreadsheet = $reader->load($file_path);
$sheetData = $spreadsheet->getActiveSheet()->toArray();

// Define the target score based on percentage criteria
$targetPercentage = (int) readline("Enter the target percentage: ");
$maxMarks = (int) readline("Enter the maximum marks: ");
$targetValue = ($targetPercentage / 100) * $maxMarks;
echo "Target Value: $targetValue\n";

// Step 2: Calculate the number of students meeting or exceeding target for each question
$questions = ['Q1', 'Q2', 'Q3', 'Q4', 'Q5', 'Q6'];
$coMapping = [];
foreach ($questions as $question) {
    $coMapping[$question] = readline("Enter the CO for $question: ");
}
echo "CO Mapping: ";
print_r($coMapping);
echo "\n";

// Calculate boolean columns for each question meeting/exceeding target
$questionData = [];
foreach ($sheetData as $row) {
    $rowData = [];
    foreach ($questions as $question) {
        $index = array_search($question, $sheetData[0]);
        $rowData[$question] = $row[$index] >= $targetValue;
    }
    $questionData[] = $rowData;
}

// Step 3: Calculate percentages of students meeting/exceeding target for each CO
$coPercentages = [];
foreach (array_unique($coMapping) as $co) {
    $coQuestions = array_keys($coMapping, $co);
    $coAboveTargetColumns = [];
    foreach ($coQuestions as $question) {
        $coAboveTargetColumns[] = array_column($questionData, $question);
    }
    $flatCoAboveTargetColumns = array_merge(...$coAboveTargetColumns);
    $coAboveTarget = array_filter($flatCoAboveTargetColumns, function($score) use ($targetValue) {
        return $score >= $targetValue;
    });
    $coPercentage = (count($coAboveTarget) / count($flatCoAboveTargetColumns)) * 100;
    $coPercentages[$co] = round($coPercentage, 2);
}

// Define the order of COs based on your requirements
$coOrder = ['CO1', 'CO2', 'CO3', 'CO4', 'CO5', 'CO6']; // Adjust as per your actual CO identifiers

// Print percentages for each CO in the defined order
echo "\nPercentages of students meeting/exceeding target for each CO:\n";
foreach ($coOrder as $co) {
    if (isset($coPercentages[$co])) {
        $percentage = $coPercentages[$co];
        echo "$co: " . number_format($percentage, 2) . "%\n";
    } else {
        echo "$co: No data available\n"; // Handle cases where there is no data for a particular CO
    }
}

// Example ranges for determining levels
$upperRange = 75;
$lowerRange = 50;

// Determine levels for each CO based on the percentage
$coLevels = [];
foreach ($coPercentages as $co => $percentage) {
    $coLevels[$co] = determineLevel($percentage, $upperRange, $lowerRange);
}

// Print levels for each CO
echo "\nLevels for each CO based on the percentage:\n";
ksort($coLevels); // Sort by CO identifier
foreach ($coLevels as $co => $level) {
    echo "$co: Level $level\n";

    $coPercentages = array();
foreach ($coMapping as $question => $co) {
    $coScores = array_column($studentData, $question);
    $coAboveTarget = array_filter($coScores, function($score) use ($targetValue) {
        return $score >= $targetValue;
    });
    $coPercentage = (count($coAboveTarget) / count($coScores)) * 100;
    $coPercentages[$co] = round($coPercentage, 2);
}

// Calculate levels based on percentages
$levels = array();
foreach ($coPercentages as $co => $percentage) {
    if ($percentage >= 50) {
        $levels[$co] = 'Level 2';
    } else {
        $levels[$co] = 'Level 1';
    }
}

// Output the results
echo "\n";
echo "Percentages of students meeting/exceeding target for each CO:\n";
foreach ($coPercentages as $co => $percentage) {
    echo "$co: $percentage%\n";
}

echo "\nLevels for each CO based on the percentage:\n";
foreach ($levels as $co => $level) {
    echo "$co: $level\n";
}
}
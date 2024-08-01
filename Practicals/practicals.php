<?php
require_once '../vendor/autoload.php';


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES["lomappings"]) && isset($_FILES["marks"])) {
        $lomappings_file = $_FILES["lomappings"];
        $marks_file = $_FILES["marks"];

        if ($lomappings_file["error"] == 0 && $marks_file["error"] == 0) {
            $lomappings_tmp_name = $lomappings_file["tmp_name"];
            $marks_tmp_name = $marks_file["tmp_name"];

            $reader = new Xlsx();
            $lomappings_spreadsheet = $reader->load($lomappings_tmp_name);
            $marks_spreadsheet = $reader->load($marks_tmp_name);

            $lomappings_sheet = $lomappings_spreadsheet->getActiveSheet();
            $marks_sheet = $marks_spreadsheet->getActiveSheet();

            // Now you can read the data from the spreadsheets
            $lomappings_data = $lomappings_sheet->toArray();
            $marks_data = $marks_sheet->toArray();

            // Process the data
$experiment_lo_map = array();
foreach ($lomappings_data as $row) {
    if (isset($row[0])) {
        
        $experiment = $row[0];
        for ($j = 1; $j < count($row); $j++) {
            if (isset($row[$j]) && $row[$j] != '') {
                $lo = 'LO' . $j;
                if (!isset($experiment_lo_map[$experiment])) {
                    $experiment_lo_map[$experiment] = array();
                }
                array_push($experiment_lo_map[$experiment], $lo);
            }
        }
    }
}

$student_marks = array();
$expcount=0;
foreach ($marks_data as $row) {
    if (isset($row[0])) {
        $expcount++;
        $student = $row[0];
        for ($j = 1; $j < count($row); $j++) {
            if (isset($row[$j])) {
                $experiment = 'Exp' . $j;
                $mark = $row[$j];
                if (!isset($student_marks[$student])) {
                    $student_marks[$student] = array();
                }
                $student_marks[$student][$experiment] = $mark;
            }
        }
    }
}

// Calculate the LO marks
$lo_marks = array();
foreach ($student_marks as $student => $experiments) {
    foreach ($experiments as $experiment => $mark) {
        if (isset($experiment_lo_map[$experiment])) {
            foreach ($experiment_lo_map[$experiment] as $lo) {
                if (!isset($lo_marks[$student])) {
                    $lo_marks[$student] = array();
                }
                if (!isset($lo_marks[$student][$lo])) {
                    $lo_marks[$student][$lo] = 0;
                }
                $lo_marks[$student][$lo] += (int) $mark;
            }
        }
    }
}

            // Output the LO marks
          // Set the minimum mark
// Set the minimum mark
$min_mark = 10;

// Initialize an array to store the students above the minimum mark for each experiment
$students_above_min_mark = array();

// Loop through the student marks
foreach ($student_marks as $student => $experiments) {
    foreach ($experiments as $experiment => $mark) {
        
        if ($mark >= $min_mark) {
            if (!isset($students_above_min_mark[$experiment])) {
                $students_above_min_mark[$experiment] = array();
                
            }
            $students_above_min_mark[$experiment][] = array('Student' => $student, 'Mark' => $mark, 'LO' => $experiment_lo_map[$experiment]);
                        
        }
        
    }
}
$student_count = array();
uksort($students_above_min_mark, function($a, $b) {
    return strnatcmp($a, $b);
}); 
foreach ($students_above_min_mark as $experiment => $students) {
    $student_count[$experiment] = count($students);
    $percentage = ($student_count[$experiment] / $expcount) * 100;
    echo "$experiment: $percentage% ";
}

// Display the result
echo "<ul>";
foreach ($students_above_min_mark as $experiment => $students) {
    echo "<li>Experiment $experiment:</li>";
    echo "<ul>";
    foreach ($students as $student) {
        echo "<li>Student ". $student['Student']. " - Marks: ". $student['Mark']. " - LO: ". implode(', ', $student['LO']). "</li>";
    }
    echo "</ul>";
}
echo "</ul>";}}}

?>

<!-- HTML form to upload the files -->
<form method="post" enctype="multipart/form-data">
    LO Mappings file: <input type="file" name="lomappings"><br>
    Marks file: <input type="file" name="marks"><br>
    <input type="submit" value="Upload">
</form>
<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

// Function to determine the level based on percentage and given ranges
function determine_level($percentage, $upper_range, $lower_range) {
    if ($percentage >= $upper_range) {
        return 3;
    } elseif ($lower_range <= $percentage && $percentage < $upper_range) {
        return 2;
    } else {
        return 1;
    }
}

if (isset($_POST['submit'])) {
    
    $file = $_FILES['file'];
    $file_name = $file['name'];
    $file_tmp_name = $file['tmp_name'];
    // Update the path to your file
    $reader = new Xlsx();
    $spreadsheet = $reader->load($file_tmp_name);
    $sheet = $spreadsheet->getActiveSheet();
    $data = $sheet->toArray();

    $target_percentage = (int) $_POST['target_percentage'];
    $max_marks = (int) $_POST['max_marks'];
    $target_value = ($target_percentage / 100) * $max_marks;

    $questions = ['Q1', 'Q2', 'Q3', 'Q4', 'Q5', 'Q6'];
    $co_mapping = [];
    foreach ($questions as $question) {
        $co_mapping[$question] = "CO" . $_POST[$question];
    }

    // Calculate boolean columns for each question meeting/exceeding target
    foreach ($data as $key => $row) {
        foreach ($questions as $question) {
            if (isset($row[array_search($question, $data[0])]) && $row[array_search($question, $data[0])] >= $target_value) {
                $data[$key][$question . '_above_target'] = true;
            } else {
                $data[$key][$question . '_above_target'] = false;
            }
        }
    }

    // Step 3: Calculate percentages of students meeting/exceeding target for each CO
    $co_percentages = [];
    $co_questions = [];
    foreach (array_unique($co_mapping) as $co) {
        $co_questions[$co] = array_keys($co_mapping, $co);
        $count = 0;
        $total = 0;
        foreach ($data as $row) {
            $all_above_target = true;
            foreach ($co_questions[$co] as $question) {
                if (!isset($row[$question . '_above_target']) || !$row[$question . '_above_target']) {
                    $all_above_target = false;
                    break;
                }
            }
            if ($all_above_target) {
                $count++;
            }
            $total++;
        }
        $co_percentages[$co] = ($count / $total) * 100;
    }

    // Define the order of COs based on your requirements
    $co_order = ['CO1', 'CO2', 'CO3', 'CO4', 'CO5', 'CO6'];  // Adjust as per your actual CO identifiers

    // Print percentages for each CO in the defined order
    $percentages_output = "";
    foreach ($co_order as $co) {
        if (isset($co_percentages[$co])) {
            $percentage = $co_percentages[$co];
            $percentages_output .= "$co: $percentage%\n";
        } else {
            $percentages_output .= "$co: No data available\n";  // Handle cases where there is no data for a particular CO
        }
    }

    // Ask for lower and upper ranges
    $lower_range = (int) $_POST['lower_range'];
    $upper_range = (int) $_POST['upper_range'];

    // Determine levels for each CO based on the percentage
    $co_levels = [];
    foreach ($co_percentages as $co => $percentage) {
        $co_levels[$co] = determine_level($percentage, $upper_range, $lower_range);
    }

    // Print levels for each CO
    $levels_output = "";
    ksort($co_levels);
    foreach ($co_levels as $co => $level) {
        $levels_output .= "$co: Level $level\n";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CO Attainment Calculator</title>
</head>
<body>
    <h1>CO Attainment Calculator</h1>
    <form action="" method="post" enctype="multipart/form-data">
    <label for="target_percentage">Enter the target percentage:</label>
    <input type="number" id="target_percentage" name="target_percentage" required><br><br>
    <label for="max_marks">Enter the maximum marks:</label>
    <input type="number" id="max_marks" name="max_marks" required><br><br>
    <label for="lower_range">Enter the lower range (default: 50):</label>
    <input type="number" id="lower_range" name="lower_range" value="50"><br><br>
    <label for="upper_range">Enter the upper range (default: 75):</label>
    <input type="number" id="upper_range" name="upper_range" value="75"><br><br>

    <label for="file">Select a file:</label>
    <input type="file" id="file" name="file" required><br><br>

    <h2>CO Mapping</h2>
    <?php foreach (['Q1', 'Q2', 'Q3', 'Q4', 'Q5', 'Q6'] as $question) { ?>
        <label for="<?php echo $question; ?>">Select CO for <?php echo $question; ?>:</label>
        <select id="<?php echo $question; ?>" name="<?php echo $question; ?>">
            <?php for ($i = 1; $i <= 6; $i++) { ?>
                <option value="<?php echo $i; ?>">CO<?php echo $i; ?></option>
            <?php } ?>
        </select><br><br>
    <?php } ?>
    <input type="submit" name="submit" value="Submit">
</form>

    <?php if (isset($_POST['submit'])) {
     ?>
        <h2>Results</h2>
        <h3>Target Value: <?php echo $target_value; ?></h3>
        <h3>CO Mapping:</h3>
        <pre><?php print_r($co_mapping); ?></pre>
        <h3>Percentages of students meeting/exceeding target for each CO:</h3>
        <pre><?php echo $percentages_output; ?></pre>
        <h3>Levels for each CO based on the percentage:</h3>
        <pre><?php echo $levels_output; ?></pre>
    <?php } ?>
</body>
</html>

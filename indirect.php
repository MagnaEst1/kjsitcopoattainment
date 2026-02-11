
<script> if (window.history.replaceState) {
    window.history.replaceState(null, '', window.location.href);
}
</script><?php
$dashboard = 'Indirect';
require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
session_start();

$servername = "localhost";
$username = "coporoot";
$password = "ouT5sHs4UbBAKG6";
$dbname = "coposave_data";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.html');
    exit;
} else {
    if (!isset($_GET['ajax']) || $_GET['ajax'] !== '1') {
        include 'eseheader.php';
    }

    function determine_level($percentage, $upper_range, $lower_range) {
        if ($percentage >= $upper_range) {
            return 3;
        } elseif ($lower_range <= $percentage && $percentage < $upper_range) {
            return 2;
        } else {
            return 1;
        }
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $file_path = $_FILES['excel_file']['tmp_name'];
        $reader = new Xlsx();
        $spreadsheet = $reader->load($file_path);
        $sheet = $spreadsheet->getActiveSheet();
        $data = array_slice($sheet->toArray(), 1);

        $target_value = $_POST['target_value'];
        $totalmarks = $_POST['totalmarks'];
        $target_score = ($target_value / 100) * $totalmarks;

        $above_target = array_map(function($row) use ($target_score) {
            return $row[1] >= $target_score ? 1 : 0;
        }, $data);

        $num_students = count($data);
        $percentage = array_sum($above_target) / $num_students * 100;

        $upper_range = $_POST['upper_range'];
        $lower_range = $_POST['lower_range'];
        $level = determine_level($percentage, $upper_range, $lower_range);

        $selected_co = $_POST['co'];

        echo "<h2>Results</h2> ";
        echo "<table class='tab' border='1' style='margin: 0 auto;'>
                <tr>
                    <th>CO</th>
                    <th>Attainment</th>
                </tr>";

        foreach ($selected_co as $co) {
            echo "<tr>
                    <td>$co</td>
                    <td>$level</td>
                  </tr>";

            // Insert or update data into the 'indirect' table
            $common_id = $_COOKIE['common_id']; // Set appropriate value for common_id
            $sql = "
                INSERT INTO indirect (common_id, CO, levels, subject_id) 
                VALUES (?, ?, ?, ?) 
                ON DUPLICATE KEY UPDATE levels = VALUES(levels);
            ";

            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("isis", $common_id, $co, $level, $_COOKIE['subject_id']);
                if ($stmt->execute()) {
                    // Data inserted or updated successfully
                } else {
                    echo "<p>Error inserting/updating data for $co: " . $stmt->error . "</p>";
                }
                $stmt->close();
            } else {
                echo "<p>Error preparing SQL statement: " . $conn->error . "</p>";
            }
        }
        echo "</table>";
        echo "<br><button id=\"butt\" onclick=\"location.href='potableindirect.php?commonid=$common_id'\">Continue</button>";
    } else {
        ?>
        <head>
            <meta name="viewport" content="width=device-width, initial-scale=1" />
            <link rel="stylesheet" type="text/css" href="assgn.css">
        </head>
        
        <body>
        <div class="op">
            <form method="post" enctype="multipart/form-data" id="myForm">
                <input type="file" name="excel_file" accept=".xlsx" class="inputfile" required>
                <a class="format-btn" href="./copoformats/Theory/Assgn.xlsx">Format</a>
                <label for="totalmarks">Enter Marks:</label>
                <input type="number" id="totalmarks" name="totalmarks" value="20" required onchange="storeInputValue('totalmarks')">
                <label for="co">Select CO:</label>
                <input type="checkbox" id="co1" name="co[]" value="CO1" checked> CO1
                <input type="checkbox" id="co2" name="co[]" value="CO2" checked> CO2
                <input type="checkbox" id="co3" name="co[]" value="CO3" checked> CO3
                <input type="checkbox" id="co4" name="co[]" value="CO4"> CO4
                <input type="checkbox" id="co5" name="co[]" value="CO5"> CO5
                <input type="checkbox" id="co6" name="co[]" value="CO6"> CO6<br><br>
                
                <label for="target_value">Enter target value:</label>
                <select name="target_value" id="target_value" required onchange="storeInputValue('target_value')">
                    <?php for ($i = 50; $i <= 100; $i += 10) { ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php } ?>
                </select><br>
                <label for="upper_range">Enter upper range:</label>
                <select name="upper_range" id="upper_range" required onchange="storeInputValue('upper_range'); updateLowerRangeOptions(this.value, 'lower_range')">
                    <?php for ($i = 60; $i <= 100; $i += 10) { ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php } ?>
                </select><br>
                <label for="lower_range">Enter lower range:</label>
                <select name="lower_range" id="lower_range" required onchange="storeInputValue('lower_range')">
                <?php for ($i = 60; $i <= 100; $i += 10) { ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php } ?>
                </select><br><br>
                
                <input type="submit" value="Submit" id="butt" onclick="updateTT1()">
            </form>
            <button id="butt" onclick='window.history.go(-1)'>Back</button><br>
            <div id="result" style="display:block; ; margin-left:0%;"></div>
        </div>
        <script>
            function updateLowerRangeOptions(upperRangeValue, lowerRangeId) {
                const lowerRangeSelect = document.getElementById(lowerRangeId);
                lowerRangeSelect.innerHTML = ''; 
                for (let j = 50; j < upperRangeValue; j += 10) {
                    const option = document.createElement('option');
                    option.value = j;
                    option.text = j;
                    lowerRangeSelect.appendChild(option);
                }
            }
            document.getElementById('butt').addEventListener('click', function(event) {
                event.preventDefault();
                var formData = new FormData(document.getElementById('myForm'));
                var xhr = new XMLHttpRequest();
                xhr.open('POST', './indirect.php?ajax=1', true);
                xhr.onload = function() {
                    if (xhr.status === 200) {
                        document.getElementById('result').innerHTML = xhr.responseText;
                    }
                };
                xhr.send(formData);
            });
            function storeInputValue(id) {
                var value = document.getElementById(id).value;
                sessionStorage.setItem(id, value);
            }
            document.addEventListener('DOMContentLoaded', function() {
                var selectFields = document.querySelectorAll('select');
                selectFields.forEach(function(field) {
                    var id = field.id;
                    var storedValue = sessionStorage.getItem(id);
                    if (storedValue) {
                        field.value = storedValue;
                    }
                });
            });
        </script>
        </body>
        <?php
    }
}

$conn->close();
?>
















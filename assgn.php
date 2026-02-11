<?php

require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
session_start();// Check if the user is logged in

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    // Redirect to login page if not logged in
    header('Location: login.html');
    exit;
}
else{
  if (!isset($_GET['ajax']) || $_GET['ajax'] !== '1') {
    include 'eseheader.php';
}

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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Step 1: Read the Excel data into an array
  //$file_path = 'Assgn.xlsx'; // Update the path to your file
  $file_path = $_FILES['excel_file']['tmp_name'];
  $reader = new Xlsx();
  $spreadsheet = $reader->load($file_path);
  $sheet = $spreadsheet->getActiveSheet();
  $data = array_slice($sheet->toArray(), 1);
  // Step 2: Define the target scores based on percentage criteria
  $target_value = $_POST['target_value'];
  $totalmarks = $_POST['totalmarks'];
  $target_score = ($target_value / 100) * $totalmarks;

  // Step 3: Calculate the number of students meeting or exceeding target for each question
  $above_target = array_map(function($row) use ($target_score) {
    return $row[1] >= $target_score? 1 : 0;
  }, $data);

  // Step 4: Calculate the percentage of students meeting or exceeding target for each question
  $num_students = count($data);
  $percentage = array_sum($above_target) / $num_students * 100;

  // Step 5: Determine levels based on the percentages
  $upper_range = $_POST['upper_range'];
  $lower_range = $_POST['lower_range'];
  $level = determine_level($percentage, $upper_range, $lower_range);


  $selected_co = $_POST['co']; // Store the selected CO values in an array
  // Step 6: Print or use the levels as needed
  

  echo "Percentage of students meeting/exceeding target: ". number_format($percentage, 2). "%<br>";
  echo "Level for Question: $level";
  echo "<br><br>";

echo "<button id=\"butt\" onclick=\"location.href='assgn1.php'\">Continue</button>";
echo " ";
  $conn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coposave_data");

if (!$conn) {
    die("Connection failed: ". mysqli_connect_error());
}
$common_id =$_COOKIE['common_id'];

//$common_id =  mt_rand(1, 1000000); 
  foreach ($selected_co as $co) {
    $sql = "UPDATE co_levels SET Assignment='$level' where Common_ID='$common_id' AND CO='$co'";
    //$sql = "INSERT INTO co_levels (Common_ID, CO, Assignment) VALUES ('$common_id', '$co', '$level')";
    mysqli_query($conn, $sql);
  }
} else {
  // Display the form if it hasn't been submitted
  ?>
  <head>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" type="text/css" href="assgn.css">
</head>
  <h1>Assignment 1</h1>
  <body>
  <div class="op">
  <form method="post"  enctype="multipart/form-data" id="myForm">
  <input type="file" name="excel_file" accept=".xlsx" class="inputfile" required>
  
  <a class="format-btn" href="./copoformats/Theory/Assgn.xlsx">Format</a>
  <label for="totalmarks">Enter Marks:</label>
  <input type="number" id="totalmarks" name="totalmarks" value="20" required onchange="storeInputValue('totalmarks')">
  <label for="co">Select CO:</label>  
    <input type="checkbox" id="co1" name="co[]" value="CO1" checked> CO1
    <input type="checkbox" id="co2" name="co[]" value="CO2" checked> CO2
    <input type="checkbox" id="co3" name="co[]" value="CO3" checked> CO3
    <input type="checkbox" id="co4" name="co[]" value="CO4" > CO4
    <input type="checkbox" id="co5" name="co[]" value="CO5"> CO5
    <input type="checkbox" id="co6" name="co[]" value="CO6"> CO6<br><br>
    
    <label for="target_value">Enter target value:</label>
    <select name="target_value" id="target_value" required onchange="storeInputValue('target_value')">
    <?php for ($i = 50; $i <= 100; $i+=10) { ?>
      <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
    <?php } ?></select><br>
    <label for="upper_range">Enter upper range:</label>
    <select name="upper_range" id="upper_range" required onchange="storeInputValue('upper_range'); updateLowerRangeOptions(this.value, 'lower_range')">
    <?php for ($i = 60; $i <= 100; $i += 10) { ?>
    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
  <?php } ?>
</select><br><label for="lower_range">Enter lower range:</label>
    <select name="lower_range" id="lower_range" required onchange="storeInputValue('lower_range')">
 <!--- <?php //for ($i = 50; $i <= 100; $i += 10) { ?>
    <option value="<?php //echo $i; ?>"><?php //echo $i; ?></option>
  <?php //} ?>--->
</select><br><br>
    
    <input type="submit" value="Submit" id="butt" onclick="updateTT1()">
    <button type="button" class="skip-btn" onclick="location.href='assgn1.php'">Skip</button>
    
  </form>
  <div id="result"></div>
</div>
  <script>
     function updateLowerRangeOptions(upperRangeValue, lowerRangeId) {
    const lowerRangeSelect = document.getElementById(lowerRangeId);
    lowerRangeSelect.innerHTML = ''; // clear existing options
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
        xhr.open('POST', './assgn.php?ajax=1', true);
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
  // Get the upper range values and update the lower range options
  var upperRangeSelects = document.querySelectorAll('select[name^="upper_range"]');
  upperRangeSelects.forEach(function(upperRangeSelect) {
    var upperRangeValue = upperRangeSelect.value;
    var lowerRangeId = 'lower_range' + upperRangeSelect.id.replace('upper_range', '');
    updateLowerRangeOptions(upperRangeValue, lowerRangeId);
  });
  var selectFields = document.querySelectorAll('select');
  selectFields.forEach(function(field) {
    var id = field.id;
    var storedValue = sessionStorage.getItem(id);
    if (storedValue) {
      field.value = storedValue;
    }
  });
  var totalmarksField = document.getElementById('totalmarks');
var storedValue = sessionStorage.getItem(totalmarksField.id);
if (storedValue) {
  totalmarksField.value = storedValue;
}
});
/*window.onload = function() {
  var selectFields = document.querySelectorAll('select');
  selectFields.forEach(function(field) {
    var id = field.id;
    var storedValue = sessionStorage.getItem(id);
    if (storedValue) {
      field.value = storedValue;
    }
  });
}
*/
</script>

<script>
function updateTT1() {
  const idValue = '<?php echo $_COOKIE['common_id'];?>';// Replace with the actual ID of the row you want to update
  const xhr = new XMLHttpRequest();
  xhr.open("POST", "update_a1.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.send("common_id=" + idValue);
}
</script>

</body>
  <?php
}}
?>

<?php echo"<br><br><br><br>"; if (!isset($_GET['ajax']) || $_GET['ajax'] !== '1') {include 'esefooter.php';}?>
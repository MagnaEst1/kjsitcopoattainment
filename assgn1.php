<?php

require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
session_start();// Check if the user is logged in
include 'eseheader.php';
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    // Redirect to login page if not logged in
    header('Location: login.html');
    exit;
}
else{
  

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
  $target_score = ($target_value / 100) * 10;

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
  
echo "<head>";
echo "    <link rel='stylesheet' type='text/css' href='at.css'>";
echo "</head>";
echo "<div class=\"colevelstt\">";
  echo "Percentage of students meeting/exceeding target: ". number_format($percentage, 2). "%<br>";
  echo "Level for Question: $level";
  echo "<br><br>";
  $pattern =$_COOKIE['pattern'];
 if ($pattern=='Pattern 2') {
  echo "<button onclick=\"location.href='eseq/ese.php'\">Continue</button>";
  echo " ";
  echo "<button onclick=\"history.go(-1)\">Back</button>";
  echo "</div>";
 }
 else {
echo "<button onclick=\"location.href='ia.php'\">Continue</button>";
echo " ";
echo "<button onclick=\"history.go(-1)\">Back</button>";
echo "</div>";
 }
  $conn = mysqli_connect("localhost", "root", "magnathegreat", "save_data");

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
  <head><link rel="stylesheet" type="text/css" href="assgn.css">
</head>
  <h1>Assignment 2</h1>
  <body>
  <form method="post"  enctype="multipart/form-data">
  <div class="file-input-wrapper">
  <input type="file" name="excel_file" accept=".xlsx" required>
  <span>Choose File</span>
  </div><br><br>
  <label for="co">Select CO:</label>  
    <input type="checkbox" id="co1" name="co[]" value="CO1"> CO1
    <input type="checkbox" id="co2" name="co[]" value="CO2"> CO2
    <input type="checkbox" id="co3" name="co[]" value="CO3"> CO3
    <input type="checkbox" id="co4" name="co[]" value="CO4"> CO4
    <input type="checkbox" id="co5" name="co[]" value="CO5"> CO5
    <input type="checkbox" id="co6" name="co[]" value="CO6"> CO6<br><br>
    
    <label for="target_value">Enter target value:</label>
    <input type="number" id="target_value" name="target_value" required><br><br>
    <label for="upper_range">Enter upper range:</label>
    <input type="number" id="upper_range" name="upper_range" required><br><br>
    <label for="lower_range">Enter lower range:</label>
    <input type="number" id="lower_range" name="lower_range" required><br><br>
    <input type="submit" value="Submit" id="butt">
    
  </form></body>
  <?php
}}
?>
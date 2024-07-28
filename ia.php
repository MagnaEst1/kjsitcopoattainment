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
  include 'eseheader.php';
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

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  // Check if the file was uploaded successfully
  if ($_FILES['file']['error'] != 0) {
    echo "Error uploading file: " . $_FILES['file']['error'];
    exit;
  }
  // Step 2: Define the target scores based on percentage criteria
  $target_value = $_POST['target_value']; // Get the target value from a form submission
  $target_score = ($target_value / 100) * 10;

  // Step 1: Read the Excel data into a PhpSpreadsheet object
  //$file_path = 'IA.xlsx'; // Update the path to your file
  $file_path = $_FILES['file']['tmp_name']; // Get the uploaded file
  $reader = new Xlsx();
  $spreadsheet = $reader->load($file_path);
  $sheet = $spreadsheet->getActiveSheet();
  $data = array_slice($sheet->toArray(), 1);
  
  // Step 3: Calculate the number of students meeting or exceeding target for each question
  $above_target = array_map(function($row) use ($target_score) {
    return $row[1] >= $target_score; // Assuming the marks are in the first column
  }, $data);

  // Step 4: Calculate the percentage of students meeting or exceeding target for each question
  $num_students = count($data);
  $percentage = array_sum($above_target) / $num_students * 100;
    
echo "<head>";
echo "    <link rel='stylesheet' type='text/css' href='at.css'>";
echo "</head>";
echo "<div class=\"colevelstt\">";
  echo "Percentage of students meeting/exceeding target: " . number_format($percentage, 2) . "%";

  // Step 5: Determine levels based on the percentages
  $upper_range = $_POST['upper_range'];
  $lower_range = $_POST['lower_range'];
  $level = determine_level($percentage, $upper_range, $lower_range);

  // Step 6: Print or use the levels as needed
  ?>
  <html>
    
    
  <br></html><?php

  echo "Level for Question: $level";
  echo "<br>";
  $conn = mysqli_connect("localhost", "root", "magnathegreat", "save_data");
  
  echo "<button onclick=\"location.href='eseq/ese.php'\">Continue</button>";

  echo " ";
echo "<button onclick=\"history.go(-1)\">Back</button>";
echo "</div>";
if (!$conn) {
    die("Connection failed: ". mysqli_connect_error());
}

//$common_id =  mt_rand(1, 1000000); // Generate a unique Common_ID
$common_id =$_COOKIE['common_id'];
for ($i = 1; $i <= 6; $i++) {
  $co="CO".$i;
  //$sql = "INSERT INTO co_levels (Common_ID, CO, IA) VALUES ('$common_id', '$co', '$level')";
  $sql = "UPDATE co_levels SET IA='$level' where Common_ID='$common_id' AND CO='$co'";
  mysqli_query($conn, $sql);
} 
} else {
  // Display the form if the request method is not POST
  ?>
  <!-- HTML form to input target value, upper range, and lower range -->
  <head>
    <link rel="stylesheet" type="text/css" href="ia.css">
    <body></body>
    </head>
  <h1 id="title">Internal Assessment</h1>
  <form method="post" enctype="multipart/form-data">
    <label for="file"></label>
    <div class="file-input-wrapper">
    <input type="file" id="file" name="file" accept=".xlsx">
    <span>Choose File</span>
  </div><br><br>
    <label for="target_value">Enter the target value:</label>
    <input type="number" id="target_value" name="target_value"><br><br>
    <label for="upper_range">Enter the upper range:</label>
    <input type="number" id="upper_range" name="upper_range"><br><br>
    <label for="lower_range">Enter the lower range:</label>
    <input type="number" id="lower_range" name="lower_range"><br><br>
    <input type="submit" value="Submit" id="butt">
  </form>
  <?php
  
}
 /* UPDATE co_levels t
JOIN (
  SELECT ID,
  AVG(val) AS avg_val
  FROM (
    SELECT ID, TT1_Level AS val FROM co_levels WHERE TT1_Level IS NOT NULL AND TT1_Level <> '' UNION ALL
    SELECT ID, TT2_Level FROM co_levels WHERE TT2_Level IS NOT NULL AND TT2_Level <> '' UNION ALL
    SELECT ID, Assignment FROM co_levels WHERE Assignment IS NOT NULL AND Assignment <> '' UNION ALL
    SELECT ID, IA FROM co_levels WHERE IA IS NOT NULL AND IA <> ''
  ) AS subquery
  GROUP BY ID
) AS avg_table
ON t.ID = avg_table.ID
SET t.avg_row = avg_table.avg_val;
  exit; */
  }?>






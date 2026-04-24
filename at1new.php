<?php
require_once 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
$db_host = 'localhost';
$db_username = 'coporoot';
$db_password = 'ouT5sHs4UbBAKG6';
$db_name = 'coponew';
//var_dump($_COOKIE);
// Create a connection to the database
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);
// Retrieve question settings from database
if (isset($_COOKIE['pattern']) && $_COOKIE['pattern']!='Pattern 0') {
    $pattern = $_COOKIE['pattern'];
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
  $query = "SELECT * FROM patterns WHERE id = '$pattern'";
  $result = $conn->query($query);
  $patterns = $result->fetch_assoc();
  
  if ($patterns) {
      $numQuestions = $patterns['num_questions'];
      $labels = explode(',', $patterns['labels']);
      $maxMarks = explode(',', $patterns['max_marks']);
  } else {
      $numQuestions = 8;
      $labels = array('Q1a', 'Q1b', 'Q1c', 'Q2a', 'Q2b', 'Q2c', 'Q3a', 'Q3B');
      $maxMarks = array(10, 10, 10, 20, 20, 20, 30, 30); // default max marks
  }
  
  for ($i = 1; $i <= $numQuestions; $i++) {
      ${"maxMarksQ$i"} = $maxMarks[$i-1];
  }
  
  // Form data
  for ($i = 1; $i <= $numQuestions; $i++) {
      ${"targetValueQ$i"} = isset($_POST["targetValueQ$i"]) ? (float) $_POST["targetValueQ$i"] : null;
      ${"lowerRangeQ$i"} = isset($_POST["lowerRangeQ$i"]) ? (float) $_POST["lowerRangeQ$i"] : null;
      ${"upperRangeQ$i"} = isset($_POST["upperRangeQ$i"]) ? (float) $_POST["upperRangeQ$i"] : null;
  }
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
  for ($i = 1; $i <= $numQuestions; $i++) {
      ${"targetScoreQ$i"} = (${"targetValueQ$i"} / 100) * ${"maxMarksQ$i"};
  }
  
  // Step 3: Calculate the number of students meeting or exceeding target for each question
  
  for ($i = 1; $i <= $numQuestions; $i++) {
      ${"marksQ$i"} = $worksheet->rangeToArray(chr(64 + $i + 2) . '2:' . chr(64 + $i + 2) . $worksheet->getHighestRow());
  }
  
  for ($i = 1; $i <= $numQuestions; $i++) {
      $varName = 'q' . $i . 'AboveTarget';
      ${$varName} = 0;
      foreach (${'marksQ' . $i} as $cell) {
          if (isset($cell[0]) && $cell[0] >= ${'targetScoreQ' . $i}) {
              $$varName++;
          }
      }
  }
  
  
  // Step 4: Calculate the percentage of students meeting or exceeding target for each question
  $numStudents = $worksheet->getHighestRow()-1;
  for ($i = 1; $i <= $numQuestions; $i++) {
      ${"percentageQ$i"} = (${"q$i"."AboveTarget"} / $numStudents) * 100;
  }
  for ($i = 1; $i <= $numQuestions; $i++) {
      ${"levelQ$i"} = determineLevel(${"percentageQ$i"}, ${"upperRangeQ$i"}, ${"lowerRangeQ$i"});
  }
  // output the result
  
      /*$result = "Percentages of students meeting/exceeding target:<br>";
  $result .= "Question 1a: " . number_format($percentageQ1, 0) . "%<br>";
  $result .= "Question 1b: " . number_format($percentageQ2, 0) . "%<br>";
  $result .= "Question 1c: " . number_format($percentageQ3, 0) . "%<br>";
  $result .= "Question 2a: " . number_format($percentageQ4, 0) . "%<br>";
  $result .= "Question 2b: " . number_format($percentageQ5, 0) . "%<br><br>";
  $result .= "Question 2c: " . number_format($percentageQ6, 0) . "%<br><br>";
  $result .= "Question 3a: " . number_format($percentageQ7, 0) . "%<br><br>";
  $result .= "Question 3b: " . number_format($percentageQ8, 0) . "%<br><br>";*/
  $result = "Percentages of students meeting/exceeding target:<br>";
  for ($i = 1; $i <= $numQuestions; $i++) {
      $label = $labels[$i-1];
      $result .= "$label: " . number_format(${"percentageQ$i"}, 0) . "%<br>";
  }
  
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


foreach ($coLevels as $co => $data) {
    $averageLevel = $data['sum'] / $data['count'];
    $result .= "Level for $co: $averageLevel (average of " . implode(', ', $data['levels']) . ")<br>";
}
// output the result in the container
echo "<script>document.getElementById('result').innerHTML = '$result';</script>";
echo $result;

echo "<br><br>";
echo "<button id=\"butt\" onclick=\"location.href='ia.php'\">Continue</button>";
echo " ";
echo "<button id=\"butt\" onclick=\"history.go(-1)\">Back</button>";

// echo "</div>";
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$common_id =$_COOKIE['common_id'];

$db_name = 'coposave_data';

mysqli_close($conn);
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

//$common_id =  mt_rand(1, 1000000); // Generate a unique Common_ID
//setcookie('common_id', $common_id, time() + 18000);
// Truncate TT2_Level column
$sql = "UPDATE co_levels SET TT2_Level = NULL WHERE Common_ID='$common_id'";
mysqli_query($conn, $sql);
foreach ($coLevels as $co => $data) {
    $averageLevel = $data['sum'] / $data['count'];
    //$sql = "UPDATE co_levels SET TT2_Level='$averageLevel' where Common_ID='$common_id' AND CO='$co'";
    //$sql = "INSERT INTO co_levels (Common_ID, CO, TT2_Level) VALUES ('$common_id', '$co', '$averageLevel')";
    
    $sql = "SELECT * FROM co_levels WHERE Common_ID='$common_id' AND CO='$co'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $sql = "UPDATE co_levels SET TT2_Level='$averageLevel' WHERE Common_ID='$common_id' AND CO='$co'";
    } else {
        $sql = "INSERT INTO co_levels (Common_ID, CO, TT2_Level) VALUES ('$common_id', '$co', '$averageLevel')";
    }
    mysqli_query($conn, $sql);
}

mysqli_close($conn);
}
else{
    echo "No pattern selected<br>";
    echo "Choose pattern on Test 2 page and continue.";

}



//header('Location: assgn.php');
?>

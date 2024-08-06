<?php
// Configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = 'magnathegreat';
$db_name = 'ngs1';

// Connect to database
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Retrieve question settings from database
if (isset($_POST['pattern'])) {
  $pattern = $_POST['pattern'];
  $query = "SELECT * FROM question_settings WHERE pattern_name = '$pattern'";
  $result = $conn->query($query);

  if ($result) {
    $question_settings = $result->fetch_assoc();
    $pattern_name = $question_settings['pattern_name'];
    $num_questions = $question_settings['num_questions'];
    $labels = explode(',', $question_settings['labels']);
  } else {
    $pattern_name = 'Pattern 0';
    $num_questions = 3;
    $labels = array('Q1a', 'Q1b', 'Q1c');
  }

  $html = '';
  for ($i = 1; $i <= $num_questions; $i++) {
    $html .= '<div class="q'.$i.'" id="targetqloup">
      <label for="targetValueQ'.$i.'">'.$labels[$i-1].':</label>
      <select name="targetValueQ'.$i.'" id="targetValueQ'.$i.'" required onchange="storeInputValue(\'targetValueQ'.$i.'\')" class="targetloupco">
        ';
    for ($j = 50; $j <= 100; $j += 10) {
      $html .= '<option value="'.$j.'">'.$j.'</option>';
    }
    $html .= '</select><br>

      <label for="coQ'.$i.'">CO:</label>
      <select name="coQ'.$i.'" id="coQ'.$i.'" class="targetloupco">
        <option value="CO1">CO1</option>
        <option value="CO2">CO2</option>
        <option value="CO3">CO3</option>
        <option value="CO4">CO4</option>
        <option value="CO5">CO5</option>
        <option value="CO6">CO6</option>
      </select>

      <h3>'.$labels[$i-1].':</h3>

      <label for="upperRangeQ'.$i.'">Upper Range:</label>
      <select name="upperRangeQ'.$i.'" id="upperRangeQ'.$i.'" required onchange="storeInputValue(\'upperRangeQ'.$i.'\')" class="targetloupco">
        ';
    for ($j = 50; $j <= 100; $j += 10) {
      $html .= '<option value="'.$j.'">'.$j.'</option>';
    }
    $html .= '</select><br>
      <label for="lowerRangeQ'.$i.'">Lower Range:</label>
      <select name="lowerRangeQ'.$i.'" id="lowerRangeQ'.$i.'" required onchange="storeInputValue(\'lowerRangeQ'.$i.'\')" class="targetloupco">
        ';
    for ($j = 50; $j <= 100; $j += 10) {
      $html .= '<option value="'.$j.'">'.$j.'</option>';
    }
    $html .= '</select><br>
    </div>
    <br>';
  }

  echo $html;
} else {
  echo 'No pattern selected';
}

$conn->close();
?>
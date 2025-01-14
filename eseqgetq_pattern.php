<?php
// Configuration
$db_host = 'localhost';
$db_username = 'coporoot';
$db_password = 'ouT5sHs4UbBAKG6';
$db_name = 'coponew';

// Connect to database
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Retrieve question settings from database
if (isset($_POST['pattern'])) {
  $pattern = $_POST['pattern'];
  $query = "SELECT * FROM esepatterns WHERE pattern_labels = '$pattern'";
  $result = $conn->query($query);

  if ($result) {
    $patterns = $result->fetch_assoc();
    $pattern_id = $patterns['id'];
    $query = "SELECT COUNT(DISTINCT qnumber) AS num_questions FROM esepatterns WHERE pattern_labels = '$pattern'";
    $num_questions = $conn->query($query);
    $num_questions = $num_questions->fetch_assoc();
    $num_questions = $num_questions['num_questions'];
  } else {
    $pattern_id = 'Pattern 0';
    $num_questions = 3;
    $labels = array('Q1a', 'Q1b', 'Q1c');
  }

  $html = '';
  $html.='<input type="hidden" name="num_questions" value="'. $num_questions.'">';
  for ($i = 1; $i <= $num_questions; $i++) {
    $html .= '<p>|Q'.$i.'|</p>';
    $query = "SELECT COUNT(DISTINCT subqnum) AS subq FROM esepatterns WHERE pattern_labels = '$pattern' AND qnumber='$i'";
      $subq = $conn->query($query);
      $subq = $subq->fetch_assoc();
      $subq = $subq['subq'];
      $query = "SELECT MAX(DISTINCT subqnum) AS num_subq FROM esepatterns WHERE pattern_labels = '$pattern' AND qnumber='$i'";
      $num_subq = $conn->query($query);
      $num_subq = $num_subq->fetch_assoc();
      $num_subq = $num_subq['num_subq'];
      $query = "SELECT DISTINCT max_marks AS max_marks FROM esepatterns WHERE pattern_labels = '$pattern' AND qnumber='$i'";
      $max_marks = $conn->query($query);
      $max_marks = $max_marks->fetch_assoc();
      $max_marks = $max_marks['max_marks'];
      $html .= '<div class="q'.$i.'" id="targetqloup"><label for="targetValueQ'.$i.'">Target Value for Q'.$i.':</label><input type="hidden" name="num_qsub'. $i. '"value="'. $num_subq .'"><input type="hidden" name="max_marks_'. $i. '"value="'. $max_marks .'">
      <select name="targetValueQ'.$i.'" id="targetValueQ'.$i.'" required onchange="storeInputValue(\'targetValueQ'.$i.'\')" class="targetloupco">
        ';
    for ($j = 50; $j <= 100; $j += 10) {
      $html .= '<option value="'.$j.'">'.$j.'</option>';
    }
    $html .= '</select><div style="flex-basis: 100%; height: 1px; background-color: #ccc; margin: 20px 0;"></div>';
    for ($subquestionKey=1; $subquestionKey <= $subq; $subquestionKey++) { 
      $query = "SELECT labels AS qlabels FROM esepatterns WHERE pattern_labels = '$pattern' AND qnumber='$i' AND subqnum='$subquestionKey'";
      $qlabels = $conn->query($query);
      $qlabels = $qlabels->fetch_assoc();
      $qlabels = $qlabels['qlabels'];
      /* $query = "SELECT max_marks FROM esepatterns WHERE pattern_labels = '$pattern' AND qnumber='$i' AND subqnum='$subquestionKey'";
      $result = $conn->query($query);

      // Check if the query was successful and if there are results
      if ($result && $result->num_rows > 0) {
          $max_marks_row = $result->fetch_assoc(); // Fetch the associative array
          $max_marks = $max_marks_row['max_marks']; // Access max_marks from the associative array
      } else {
          // Handle the case where no results are found or the query fails
          $max_marks = 0; // Default value if no results
      }
      $html .= '<input type="hidden" name="max_marks_'. $i.'_'. $subquestionKey. '"value="'. $max_marks .'">'; */
      /* $html .= '<div class="q'.$i.'" id="targetqloup"><label for="targetValueQ'.$i."_". $subquestionKey.'">'.$qlabels.':</label>
      <select name="targetValueQ'.$i."_". $subquestionKey.'" id="targetValueQ'.$i."_". $subquestionKey.'" required onchange="storeInputValue(\'targetValueQ'.$i."_". $subquestionKey.'\')" class="targetloupco">
        ';
    for ($j = 50; $j <= 100; $j += 10) {
      $html .= '<option value="'.$j.'">'.$j.'</option>';
    }
    $html .= '</select><br> */
    $html .= '<label for="coQ'.$i."_". $subquestionKey.'">'. $qlabels.' CO:</label>
    <select name="coQ'.$i."_". $subquestionKey.'" id="coQ'.$i."_". $subquestionKey.'" class="targetloupco">';

    for ($k = 1; $k <= 6; $k++) {
        if ($subquestionKey % 6 == $k % 6) {
            $html .= '<option value="CO'.$k.'" selected>CO'.$k.'</option>';
        } else {
            $html .= '<option value="CO'.$k.'">CO'.$k.'</option>';
        }
    }

$html .= '</select>';
    /*   $html .=  <h3>'.$qlabels.':</h3>

      <label for="upperRangeQ'.$i."_". $subquestionKey.'">Upper Range:</label>
      <select name="upperRangeQ'.$i."_". $subquestionKey.'" id="upperRangeQ'.$i."_". $subquestionKey.'" required onchange="storeInputValue(\'upperRangeQ'.$i."_". $subquestionKey.'\'); updateLowerRangeValues();" class="targetloupco">
        ';
    for ($j = 60; $j <= 100; $j += 10) {
      $html .= '<option value="'.$j.'">'.$j.'</option>';
    }
    $html .= '</select><br>
      <label for="lowerRangeQ'.$i."_". $subquestionKey.'">Lower Range:</label>
      <select name="lowerRangeQ'.$i."_". $subquestionKey.'" id="lowerRangeQ'.$i."_". $subquestionKey.'" required onchange="storeInputValue(\'lowerRangeQ'.$i."_". $subquestionKey.'\')" class="targetloupco">
        ';
    for ($j = 50; $j <= 100; $j += 10) {
      $html .= '<option value="'.$j.'">'.$j.'</option>';
     // $html .= '<option value="50">50</option>';
   } </select>*/
    $html .= '<br>
    <br>';
  }
  $html .=  '<div style="flex-basis: 100%; height: 1px; background-color: #ccc; margin: 20px 0;"></div><label for="upperRangeQ'.$i.'">Upper Range:</label>
      <select name="upperRangeQ'.$i.'" id="upperRangeQ'.$i.'" required onchange="storeInputValue(\'upperRangeQ'.$i.'\'); updateLowerRangeOptions(this.value, \'lowerRangeQ' . $i. '\')" class="targetloupco">
        ';
    for ($j = 60; $j <= 100; $j += 10) {
      $html .= '<option value="'.$j.'">'.$j.'</option>';
    }
    $html .= '</select><br>
      <label for="lowerRangeQ'.$i.'">Lower Range:</label>
      <select name="lowerRangeQ'.$i.'" id="lowerRangeQ'.$i.'" required onchange="storeInputValue(\'lowerRangeQ'.$i.'\')" class="targetloupco">
        ';
    for ($j = 50; $j <= 100; $j += 10) {
      //$html .= '<option value="'.$j.'">'.$j.'</option>';
     // $html .= '<option value="50">50</option>';
   }
  $html .= '</select></div><div style="flex-basis: 100%; height: 1px; background-color: #ccc; margin: 20px 0;"></div>';
}
  $html .= '<button type="submit" id="butt">Calculate Attainment</button>';
  echo $html;
} else {
  echo 'No pattern selected';
}

$conn->close();
?>
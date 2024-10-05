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
  $query = "SELECT * FROM patterns WHERE pattern_name = '$pattern'";
  $result = $conn->query($query);

  if ($result) {
    $patterns = $result->fetch_assoc();
    $pattern_name = $patterns['pattern_name'];
    $num_questions = $patterns['num_questions'];
    $labels = explode(',', $patterns['labels']);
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
      <select name="coQ'.$i.'" id="coQ'.$i.'" class="targetloupco">';
      if (isset($_GET['tt1'])) {
        if ($i == 1 ) {
          $html .= '<option value="CO1" selected>CO1</option>';
          $html .= '<option value="CO2">CO2</option>';
          $html .= '<option value="CO3">CO3</option>';
          $html .= '<option value="CO4">CO4</option>';
          $html .= '<option value="CO5">CO5</option>';
          $html .= '<option value="CO6">CO6</option>';
        } elseif ($i == 2 ) {
          $html .= '<option value="CO1">CO1</option>';
          $html .= '<option value="CO2"selected>CO2</option>';
          $html .= '<option value="CO3">CO3</option>';
          $html .= '<option value="CO4">CO4</option>';
          $html .= '<option value="CO5">CO5</option>';
          $html .= '<option value="CO6">CO6</option>';
        } elseif ($i == 3 ) {
          $html .= '<option value="CO1">CO1</option>';
          $html .= '<option value="CO2">CO2</option>';
          $html .= '<option value="CO3" selected>CO3</option>';
          $html .= '<option value="CO4">CO4</option>';
          $html .= '<option value="CO5">CO5</option>';
          $html .= '<option value="CO6">CO6</option>';
        } else {
          $html .= '<option value="CO1" selected >CO1</option>';
          $html .= '<option value="CO2">CO2</option>';
          $html .= '<option value="CO3">CO3</option>';
          $html .= '<option value="CO4">CO4</option>';
          $html .= '<option value="CO5">CO5</option>';
          $html .= '<option value="CO6">CO6</option>';
        }
      }
      if (isset($_GET['tt2'])) {
        if ($i == 1) {
          $html .= '<option value="CO1" >CO1</option>';
          $html .= '<option value="CO2">CO2</option>';
          $html .= '<option value="CO3">CO3</option>';
          $html .= '<option value="CO4" selected>CO4</option>';
          $html .= '<option value="CO5">CO5</option>';
          $html .= '<option value="CO6">CO6</option>';
        } elseif ($i == 2) {
          $html .= '<option value="CO1">CO1</option>';
          $html .= '<option value="CO2" >CO2</option>';
          $html .= '<option value="CO3">CO3</option>';
          $html .= '<option value="CO4">CO4</option>';
          $html .= '<option value="CO5" selected>CO5</option>';
          $html .= '<option value="CO6">CO6</option>';
        } elseif ($i == 3) {
          $html .= '<option value="CO1">CO1</option>';
          $html .= '<option value="CO2">CO2</option>';
          $html .= '<option value="CO3">CO3</option>';
          $html .= '<option value="CO4">CO4</option>';
          $html .= '<option value="CO5">CO5</option>';
          $html .= '<option value="CO6" selected>CO6</option>';
        } else {
          $html .= '<option value="CO1">CO1</option>';
          $html .= '<option value="CO2">CO2</option>';
          $html .= '<option value="CO3">CO3</option>';
          $html .= '<option value="CO4" selected>CO4</option>';
          $html .= '<option value="CO5">CO5</option>';
          $html .= '<option value="CO6">CO6</option>';
        }
      }
      
        
    $html .= '  </select>

      <h3>'.$labels[$i-1].':</h3>

      <label for="upperRangeQ'.$i.'">Upper Range:</label>
      <select name="upperRangeQ'.$i.'" id="upperRangeQ'.$i.'" required onchange="storeInputValue(\'upperRangeQ'.$i.'\'); updateLowerRangeOptions(this.value, \'lowerRangeQ' . $i. '\')" class="targetloupco">
        ';
    for ($j = 60; $j <= 100; $j += 10) {
      $html .= '<option value="'.$j.'">'.$j.'</option>';
    }
    $html .= '</select><br>
      <label for="lowerRangeQ'.$i.'">Lower Range:</label>
      <select name="lowerRangeQ'.$i.'" id="lowerRangeQ'.$i.'" required onchange="storeInputValue(\'lowerRangeQ'.$i.'\')" class="targetloupco">
        ';
    //for ($j = 50; $j <= 100; $j += 10) {
     // $html .= '<option value="'.$j.'">'.$j.'</option>';
    //  $html .= '<option value="50">50</option>';
   // }
    $html .= '</select><br>
    </div><script>
   
    </script>
    <br>';
  }

  echo $html;
} else {
  echo 'No pattern selected';
}

$conn->close();
?>
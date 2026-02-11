
<?php 
  session_start();// Check if the user is logged in
  ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('memory_limit','2048M');
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: manageusers/login.html');
      exit;
}
  else{
    include 'eseheader.php';
  // Configuration
$db_host = 'localhost';
$db_username = 'coporoot';
$db_password = 'ouT5sHs4UbBAKG6';
$db_name = 'coponew';

// Connect to database
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

if ($conn->connect_error) {
  die("Connection failed: ". $conn->connect_error);
}
    //include '.\\manageusers\\header.php';?>
    <!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1" />

  <link rel="stylesheet" type="text/css" href="at.css">

  <title>Test 1 Attainment</title>

</head>
<body>
<h1>Test 1 Attainment</h1>
<b>

<div class="op"  id="atmain"> 
<form method="post" action="atnew.php" enctype="multipart/form-data" id="atForm">
  <label for="pattern">Select Test Pattern:</label>
<select name="pattern" id="pattern" onchange="showQuestions(this.value)">
  <?php
  // Retrieve patterns from database
  $query = "SELECT * FROM patterns";
  $result = $conn->query($query);

  while ($row = $result->fetch_assoc()) {
    $pattern_id = $row['id'];
    $pattern_labels = $row['pattern_labels'];
    echo "<option value='$pattern_id'>$pattern_labels</option>";
  }
 ?>
</select>
<input type="file" name="excel_file" accept=".xlsx" class="inputfile" required>
<a class="format-btn" href="./copoformats/Theory/tt.xlsx">Format</a>

  
<h2>Target Values (Percentages):</h2>
<div class="ques" id='ques'>

<?php 


// Retrieve question settings from database
$query = "SELECT * FROM patterns";
$result = $conn->query($query);

$patterns = $result->fetch_assoc();

if ($patterns) {
  $pattern_id = $patterns['id'];
  $num_questions = $patterns['num_questions'];
  $labels = explode(',', $patterns['labels']);
} else {
  $pattern_id = 'Pattern 0';
  $num_questions = 8;
  $labels = array('Q1a', 'Q1b', 'Q1c', 'Q2a', 'Q2b', 'Q2c', 'Q3a', 'Q3b');
}
for ($i = 1; $i <= $num_questions; $i++) {?>
  <div class="q<?php echo $i;?>" id="targetqloup">
    <label for="targetValueQ<?php echo $i;?>"><?php echo $labels[$i-1]; ?>:</label>
    <select class="targetloupco" name="targetValueQ<?php echo $i;?>" id="targetValueQ<?php echo $i;?>" required onchange="storeInputValue('targetValueQ<?php echo $i;?>')">
      <?php for ($j = 50; $j <= 100; $j += 10) {?>
        <option value="<?php echo $j;?>"><?php echo $j;?></option>
      <?php }?>
    </select><br>
        
    <label for="coQ<?php echo $i;?>">CO:</label>
    <select name="coQ<?php echo $i;?>" id="coQ<?php echo $i;?>" class="targetloupco">
      <?php if ($i == 1) { 
        echo '<option value="CO1" selected>CO1</option>';
        echo '<option value="CO2">CO2</option>';
        echo '<option value="CO3">CO3</option>';
        echo '<option value="CO4">CO4</option>';
        echo '<option value="CO5">CO5</option>';
        echo '<option value="CO6">CO6</option>';
         } elseif ($i == 2) { 
        echo '<option value="CO1">CO1</option>';
        echo '<option value="CO2" selected>CO2</option>';
        echo '<option value="CO3">CO3</option>';
        echo '<option value="CO4">CO4</option>';
        echo '<option value="CO5">CO5</option>';
        echo '<option value="CO6">CO6</option>';
         } elseif ($i == 3) { 
          

          echo '<option value="CO1">CO1</option>';
        echo '<option value="CO2">CO2</option>';
        echo '<option value="CO3" selected >CO3</option>';
        echo '<option value="CO4">CO4</option>';
        echo '<option value="CO5">CO5</option>';
        echo '<option value="CO6">CO6</option>';
       }  
       else { echo '<option value="CO1" selected>CO1</option>';
        echo '<option value="CO2">CO2</option>';
        echo '<option value="CO3"  >CO3</option>';
        echo '<option value="CO4">CO4</option>';
        echo '<option value="CO5">CO5</option>';
        echo '<option value="CO6">CO6</option>';}
        ?>
    </select>
    

    <h3><?php echo $labels[$i-1]; ?>:</h3>

    <label for="upperRangeQ<?php echo $i;?>">Upper Range:</label>
    <select name="upperRangeQ<?php echo $i;?>" id="upperRangeQ<?php echo $i;?>" required onchange="storeInputValue('upperRangeQ<?php echo $i;?>'); updateLowerRangeOptions(this.value, 'lowerRangeQ<?php echo $i;?>')" class="targetloupco">
      <?php for ($j = 60; $j <= 100; $j += 10) {?>
        <option value="<?php echo $j;?>"><?php echo $j;?></option>
      <?php }?>
    </select><br>
    <label for="lowerRangeQ<?php echo $i;?>">Lower Range:</label>
    <select name="lowerRangeQ<?php echo $i;?>" id="lowerRangeQ<?php echo $i;?>" required onchange="storeInputValue('lowerRangeQ<?php echo $i;?>')"class="targetloupco">
    <!---  <?php /* for ($j = 50; $j <= 100; $j += 10) {?>
       <option value="<?php echo $j;?>"><?php echo $j;?></option>
      <?php } */?>--->
    </select><br>
  </div>
  <br>
<?php }?>

 
  
    <!---<h2>Level Ranges:</h2>--->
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
  function showQuestions(pattern) {
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'get_qpattern.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.send('pattern=' + pattern);

    xhr.onload = function() {
      if (xhr.status === 200) {
        var response = xhr.responseText;
        document.getElementById('ques').innerHTML = response;
        setTimeout(function() {
        var upperRangeSelects = document.querySelectorAll('select[name^="upperRangeQ"]');
        upperRangeSelects.forEach(function(upperRangeSelect) {
          var upperRangeValue = upperRangeSelect.value;
          var lowerRangeId = 'lowerRangeQ' + upperRangeSelect.id.replace('upperRangeQ', '');
          updateLowerRangeOptions(upperRangeValue, lowerRangeId);
        });
      }, 20);
      }
    }
  }
  document.addEventListener('DOMContentLoaded', function(){
  document.getElementById('pattern').addEventListener('change', function(){
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'get_qpattern.php?tt1=true', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.send('pattern=' + this.value);

    xhr.onload = function() {
      if (xhr.status === 200) {
        var response = xhr.responseText;
        var quesElement = document.getElementById('ques');
        if (quesElement) {
          quesElement.innerHTML = response;
        } else {
          console.error('Element with id "ques" not found');
        }
      } else {
        console.error('Request failed. Returned status of ' + xhr.status);
      }
    }
  });
});
</script>
<script>
		function printDiv(divName){
			var printContents = document.getElementById(divName).innerHTML;
			var originalContents = document.body.innerHTML;

			document.body.innerHTML = printContents;

			window.print();

			document.body.innerHTML = originalContents;

		}
	</script>
  
  </div>
<br><br>
<input type="hidden" name="common_id" value="<?php echo $common_id; ?>">

<input type="submit" id="butt" onclick="updateTT1()" value="Calculate Attainment Level">
<input type="submit" id="butt" value="Save" onclick="updateTT1()">

<button id="butt" onclick="printDiv('result')">Print</button>
  
  </form>
  
<div id="result"></div>

  </div>
  <br>
  <br><br>
  <script>
document.getElementById('atForm').addEventListener('submit', function(event) {
  event.preventDefault();

  // Get form data
  var formData = new FormData(this);
  // Send form data to at.php using AJAX
  var xhr = new XMLHttpRequest();
  xhr.open('POST', 'atnew.php', true);
  xhr.onload = function() {
    if (xhr.status === 200) {
      // Display the result
      document.getElementById('result').innerHTML = xhr.responseText;
    } else {
      alert('Request failed.  Returned status of ' + xhr.status);
    }
  };
  
  xhr.send(formData);
  xhr.send('pattern=' + pattern);

});
function storeInputValue(id) {
  var value = document.getElementById(id).value;
  sessionStorage.setItem(id, value);
}

//window.onload = function() {
//}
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
  var upperRangeSelects = document.querySelectorAll('select[name^="upperRangeQ"]');
  upperRangeSelects.forEach(function(upperRangeSelect) {
    var upperRangeValue = upperRangeSelect.value;
    var lowerRangeId = 'lowerRangeQ' + upperRangeSelect.id.replace('upperRangeQ', '');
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
});
</script>
</body>
<br><br>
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
?>
<script>
function updateTT1() {
  const idValue = '<?php echo $_COOKIE['common_id'];?>';// Replace with the actual ID of the row you want to update
  const xhr = new XMLHttpRequest();
  xhr.open("POST", "update_tt1.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.send("common_id=" + idValue);
}
</script>

<?php
} include 'esefooter.php'; exit;?>

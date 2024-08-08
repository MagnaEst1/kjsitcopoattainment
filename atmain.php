
  <?php 
  session_start();// Check if the user is logged in
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: manageusers/login.html');
      exit;
}
  else{
    include 'eseheader.php';
  
    //include '.\\manageusers\\header.php';?>
    <!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" type="text/css" href="at.css">

  <title>Test 1 Attainment</title>

</head>
<body>
<h1>Test 1 Attainment</h1>
<b>

<div class="op"  id="atmain"> 
<form method="post" action="at.php" enctype="multipart/form-data" id="atForm">
  <label for="pattern">Select Test Pattern:</label>
  <select name="pattern" id="pattern" onchange="showQuestions(this.value)">
    <option value="Pattern 1">Pattern 1 (30 marks)</option>
    <option value="Pattern 2">Pattern 2 (20 marks)</option>
    <option value="Pattern 3">Pattern 3 (15 marks)</option>
  </select><br>
<input type="file" name="excel_file" accept=".xlsx" class="inputfile" required>

  
  
  <h2>Target Values (Percentages):</h2>
  <div class="ques">


  
<div class="q1a">
  <label for="targetValueQ1">Q1a:</label>
   <select name="targetValueQ1" id="targetValueQ1" required onchange="storeInputValue('targetValueQ1')">
    <?php for ($i = 50; $i <= 100; $i+=10) { ?>
      <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
    <?php } ?></select><br>
    <label for="coQ1">CO:</label>
  <select name="coQ1" id="coQ1">
    <option value="CO1">CO1</option>
    <option value="CO2">CO2</option>
    <option value="CO3">CO3</option>
    <option value="CO4">CO4</option>
    <option value="CO5">CO5</option>
    <option value="CO6">CO6</option>
  </select>
  <h3>Q1a:</h3>
  <label for="upperRangeQ1">Upper Range:</label>
<select name="upperRangeQ1" id="upperRangeQ1" required onchange="storeInputValue('upperRangeQ1')">
  <?php for ($i = 50; $i <= 100; $i += 10) { ?>
    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
  <?php } ?>
</select>
<label for="lowerRangeQ1">Lower Range:</label>
<select name="lowerRangeQ1" id="lowerRangeQ1" required onchange="storeInputValue('lowerRangeQ1')">
  <?php for ($i = 50; $i <= 100; $i += 10) { ?>
    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
  <?php } ?>
</select><br>

  
</div>
  <br>

  <div class="q1b">
  <label for="targetValueQ2">Q1b:</label>
  <select name="targetValueQ2" id="targetValueQ2" required onchange="storeInputValue('targetValueQ2')">
    <?php for ($i = 50; $i <= 100; $i+=10) { ?>
      <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
    <?php } ?></select><br>

<label for="coQ2">CO:</label>
  <select name="coQ2" id="coQ2">
    <option value="CO1">CO1</option>
    <option value="CO2">CO2</option>
    <option value="CO3">CO3</option>
    <option value="CO4">CO4</option>
    <option value="CO5">CO5</option>
    <option value="CO6">CO6</option>
  </select>
  <h3>Q1b:</h3>

  <label for="upperRangeQ2">Upper Range:</label>
<select name="upperRangeQ2" id="upperRangeQ2" required onchange="storeInputValue('upperRangeQ2')">
  <?php for ($i = 50; $i <= 100; $i += 10) { ?>
    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
  <?php } ?>
</select>
<label for="lowerRangeQ2">Lower Range:</label>
<select name="lowerRangeQ2" id="lowerRangeQ2" required onchange="storeInputValue('lowerRangeQ2')">
  <?php for ($i = 50; $i <= 100; $i += 10) { ?>
    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
  <?php } ?>
</select><br>
</div>
  <br>

  <div class="q2">
  <label for="targetValueQ3">Q2:</label>
  <select name="targetValueQ3" id="targetValueQ3" required onchange="storeInputValue('targetValueQ3')">
    <?php for ($i = 50; $i <= 100; $i+=10) { ?>
      <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
    <?php } ?></select><br>

<label for="coQ3">CO:</label>
  <select name="coQ3" id="coQ3">
    <option value="CO1">CO1</option>
    <option value="CO2" selected>CO2</option>
    <option value="CO3">CO3</option>
    <option value="CO4">CO4</option>
    <option value="CO5">CO5</option>
    <option value="CO6">CO6</option>
  </select>
  <h3 id="p2">Q2:</h3>
  <label for="upperRangeQ3">Upper Range:</label>
<select name="upperRangeQ3" id="upperRangeQ3" required onchange="storeInputValue('upperRangeQ3')">
  <?php for ($i = 50; $i <= 100; $i += 10) { ?>
    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
  <?php } ?>
</select>
<label for="lowerRangeQ3">Lower Range:</label>
<select name="lowerRangeQ3" id="lowerRangeQ3" required onchange="storeInputValue('lowerRangeQ3')">
  <?php for ($i = 50; $i <= 100; $i += 10) { ?>
    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
  <?php } ?>
</select><br>

</div>
  <br>

<div class="q3">
  <label for="targetValueQ4">Q3</label>
  <select name="targetValueQ4" id="targetValueQ4" required onchange="storeInputValue('targetValueQ4')">
    <?php for ($i = 50; $i <= 100; $i+=10) { ?>
      <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
    <?php } ?></select><br>

<label for="coQ4">CO:</label>
  <select name="coQ4" id="coQ4">
    <option value="CO1">CO1</option>
    <option value="CO2">CO2</option>
    <option value="CO3"selected>CO3</option>
    <option value="CO4">CO4</option>
    <option value="CO5">CO5</option>
    <option value="CO6">CO6</option>
  </select>
  <h3 id="p21">Q3:</h3>
<label for="upperRangeQ4">Upper Range:</label>
<select name="upperRangeQ4" id="upperRangeQ4" required onchange="storeInputValue('upperRangeQ4')">
  <?php for ($i = 50; $i <= 100; $i += 10) { ?>
    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
  <?php } ?>
</select>
<label for="lowerRangeQ4">Lower Range:</label>
<select name="lowerRangeQ4" id="lowerRangeQ4" required onchange="storeInputValue('lowerRangeQ4')">
  <?php for ($i = 50; $i <= 100; $i += 10) { ?>
    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
  <?php } ?>
</select><br> </div>

  <!-- Only show Q5 for Pattern 2 -->
  <div id="q5-container" style="display: none;">
    <label for="targetValueQ5">Q3:</label>
    <select name="targetValueQ5" id="targetValueQ5" required onchange="storeInputValue('targetValueQ5')">
    <?php for ($i = 50; $i <= 100; $i+=10) { ?>
      <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
    <?php } ?></select><br>

<label for="coQ5">CO:</label>
    <select name="coQ5" id="coQ5">
      <option value="CO1">CO1</option>
      <option value="CO2">CO2</option>
      <option value="CO3">CO3</option>
      <option value="CO4">CO4</option>
      <option value="CO5">CO5</option>
      <option value="CO6">CO6</option>
    </select>
    <h3>Q3:</h3>
    <label for="upperRangeQ5">Upper Range:</label>
<select name="upperRangeQ5" id="upperRangeQ5" required onchange="storeInputValue('upperRangeQ5')">
  <?php for ($i = 50; $i <= 100; $i += 10) { ?>
    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
  <?php } ?>
</select>
<label for="lowerRangeQ5">Lower Range:</label>
<select name="lowerRangeQ5" id="lowerRangeQ5" required onchange="storeInputValue('lowerRangeQ5')">
  <?php for ($i = 50; $i <= 100; $i += 10) { ?>
    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
  <?php } ?>
</select><br>

    <br>
  </div>

 
  <script>
    function showQuestions(pattern) {
  if (pattern == "Pattern 2"||pattern == "Pattern 3") {
    document.getElementById("q5-container").style.display = "block";
    document.getElementById("p2").textContent = "Q2a:";
    document.getElementById("p21").textContent = "Q2b:";
    document.querySelector("label[for='targetValueQ3']").textContent = "Q2a:";
    document.querySelector("label[for='targetValueQ4']").textContent = "Q2b:";
    
  } else {
    document.getElementById("q5-container").style.display = "none";
    document.querySelector("label[for='targetValueQ3']").textContent = "Q2:";
    document.querySelector("label[for='targetValueQ4']").textContent = "Q3:";
    document.getElementById("p2").textContent = "Q2:";
  }
}
  </script>
    <!---<h2>Level Ranges:</h2>--->
  

  
  </div>
<br><br>
<input type="hidden" name="common_id" value="<?php echo $common_id; ?>">

<input type="submit" id="butt" onclick="updateTT1()" value="Calculate Attainment Level">
<input type="submit" id="butt" value="Save" onclick="updateTT1()">
<input type="submit" id="butt" onclick="window.print()" value="Print">
  
  </form>
  
<div id="result"></div>
  </div>
  <script>
document.getElementById('atForm').addEventListener('submit', function(event) {
  event.preventDefault();

  // Get form data
  var formData = new FormData(this);

  // Send form data to at.php using AJAX
  var xhr = new XMLHttpRequest();
  xhr.open('POST', 'at.php', true);
  xhr.onload = function() {
    if (xhr.status === 200) {
      // Display the result
      document.getElementById('result').innerHTML = xhr.responseText;
    } else {
      alert('Request failed.  Returned status of ' + xhr.status);
    }
  };
  xhr.send(formData);
});
function storeInputValue(id) {
  var value = document.getElementById(id).value;
  sessionStorage.setItem(id, value);
}

window.onload = function() {
  var selectFields = document.querySelectorAll('select');
  selectFields.forEach(function(field) {
    var id = field.id;
    var storedValue = sessionStorage.getItem(id);
    if (storedValue) {
      field.value = storedValue;
    }
  });
}
</script>
  <h2>Level Ranges:</h2>
  <h3>Q1a:</h3>
  <label for="upperRangeQ1">Upper Range:</label> <input type="number" name="upperRangeQ1" id="upperRangeQ1" min="0" max="100" required>
 

  <label for="lowerRangeQ1">Lower Range:</label>
  <input type="number" name="lowerRangeQ1" id="lowerRangeQ1" min="0" max="100" required onchange="storeInputValue('lowerRangeQ1')">
  

  <h3>Q1b:</h3>
  <label for="upperRangeQ2">Upper Range:</label>
  <input type="number" name="upperRangeQ2" id="upperRangeQ2" min="0" max="100" required onchange="storeInputValue('upperRangeQ2')">
  

  <label for="lowerRangeQ2">Lower Range:</label>
  <input type="number" name="lowerRangeQ2" id="lowerRangeQ2" min="0" max="100" required onchange="storeInputValue('lowerRangeQ2')">
  

  <h3 id="p2">Q2:</h3>
  <label for="upperRangeQ3">Upper Range:</label>
  <input type="number" name="upperRangeQ3" id="upperRangeQ3" min="0" max="100" required onchange="storeInputValue('upperRangeQ3')">
  

  <label for="lowerRangeQ3">Lower Range:</label>
  <input type="number" name="lowerRangeQ3" id="lowerRangeQ3" min="0" max="100" required onchange="storeInputValue('lowerRangeQ3')">
  <h3 id="p21">Q3:</h3>
  <label for="upperRangeQ4">Upper Range:</label>
  <input type="number" name="upperRangeQ4" id="upperRangeQ4" min="0" max="100" required onchange="storeInputValue('upperRangeQ4')">
  <label for="lowerRangeQ4">Lower Range:</label>
  <input type="number" name="lowerRangeQ4" id="lowerRangeQ4" min="0" max="100" required onchange="storeInputValue('lowerRangeQ4')">
  <div id="q5-container1" style="display: none;">
  <h3>Q3:</h3>
  <label for="upperRangeQ5">Upper Range:</label>
  <input type="number" name="upperRangeQ5" id="upperRangeQ5" min="0" max="100" onchange="storeInputValue('upperRangeQ5')">
  <label for="lowerRangeQ5" >Lower Range:</label>
  <input type="number" name="lowerRangeQ5" id="lowerRangeQ5" min="0" max="100" onchange="storeInputValue('lowerRangeQ5')"><br>
</div>
<br><br>
<input type="hidden" name="common_id" value="<?php echo $common_id; ?>">

<input type="submit" id="butt" value="Submit">

<input type="submit" id="butt" value="Print">
  
  </form>
  
<div id="result"></div>
  </div>

<div id="result"></div>
  </b>
</body>
  <?php 

// Configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = 'magnathegreat';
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
} exit;?>
</html>
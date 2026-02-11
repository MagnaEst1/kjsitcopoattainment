<?php 
session_start();// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    // Redirect to login page if not logged in
    header('Location: login.html');
    exit;
}else {
?>
<!DOCTYPE html>
<html>

<head>
  <link rel="stylesheet" type="text/css" href="ese.css">

  <title>End Semester Exam Q1 Attainment</title>

</head>
<body>
  <style>
    body{overflow:hidden;}
    </style>
<h1> |Q.1| </h1>

<div class="op">
<form method="post" action="eseQ1.php" enctype="multipart/form-data">
  <input type="file" name="excel_file" accept=".xlsx" class="inputfile" required>
  <a class="format-btn" href="../copoformats/Theory/ESE.xlsx">Format</a>
  
  <h2>Target Values (Percentages):</h2>
  <label>Target Percentage</label><select name="targetValueQ1" id="targetValueQ1">
  <option value="50">50</option>
  <option value="60">60</option>
  <option value="70">70</option>
  <option value="80">80</option>
  <option value="90">90</option>
  <option value="100">100</option>
</select>
  <br><label for="targetValueQ1">Q1</label>
  <label for="coQ1">CO:</label>
  <select name="coQ1" id="coQ1">
    <option value="CO1"selected>CO1</option>
    <option value="CO2">CO2</option>
    <option value="CO3">CO3</option>
    <option value="CO4">CO4</option>
    <option value="CO5">CO5</option>
    <option value="CO6">CO6</option>
  </select>
 
  <label for="targetValueQ2">Q2</label>
  <label for="coQ2">CO:</label>
  <select name="coQ2" id="coQ2">
    <option value="CO1">CO1</option>
    <option value="CO2"selected>CO2</option>
    <option value="CO3">CO3</option>
    <option value="CO4">CO4</option>
    <option value="CO5">CO5</option>
    <option value="CO6">CO6</option>
  </select>
  

  <label for="targetValueQ3">Q3</label>
  <label for="coQ3">CO:</label>
  <select name="coQ3" id="coQ3">
    <option value="CO1">CO1</option>
    <option value="CO2">CO2</option>
    <option value="CO3"selected>CO3</option>
    <option value="CO4">CO4</option>
    <option value="CO5">CO5</option>
    <option value="CO6">CO6</option>
  </select>
  

  <label for="targetValueQ4">Q4</label>
  <label for="coQ4">CO:</label>
  <select name="coQ4" id="coQ4">
    <option value="CO1">CO1</option>
    <option value="CO2">CO2</option>
    <option value="CO3">CO3</option>
    <option value="CO4" selected>CO4</option>
    <option value="CO5">CO5</option>
    <option value="CO6">CO6</option>
  </select>
  

  <label for="targetValueQ5">Q5</label>
  <label for="coQ5">CO:</label>
  <select name="coQ5" id="coQ5">
    <option value="CO1">CO1</option>
    <option value="CO2">CO2</option>
    <option value="CO3">CO3</option>
    <option value="CO4">CO4</option>
    <option value="CO5" selected>CO5</option>
    <option value="CO6">CO6</option>
  </select>


  <label for="targetValueQ6">Q6</label>
  <label for="coQ6">CO:</label>
  <select name="coQ6" id="coQ6">
    <option value="CO1">CO1</option>
    <option value="CO2">CO2</option>
    <option value="CO3">CO3</option>
    <option value="CO4">CO4</option>
    <option value="CO5">CO5</option>
    <option value="CO6" selected>CO6</option>
  </select>

  <label for="targetValueQ7">Q7</label>
    <label for="coQ7">CO:</label>
  <select name="coQ7" id="coQ7">
    <option value="CO1"selected>CO1</option>
    <option value="CO2">CO2</option>
    <option value="CO3">CO3</option>
    <option value="CO4">CO4</option>
    <option value="CO5">CO5</option>
    <option value="CO6">CO6</option>
  </select>
  <label for="targetValueQ8">Q8</label>
  <label for="coQ8">CO:</label>
  <select name="coQ8" id="coQ8">
    <option value="CO1">CO1</option>
    <option value="CO2"selected>CO2</option>
    <option value="CO3">CO3</option>
    <option value="CO4">CO4</option>
    <option value="CO5">CO5</option>
    <option value="CO6">CO6</option>
  </select>
  <h2>Level Ranges:</h2>
  <label for="upperRangeQ1">Upper Range:</label>
  <select name="upperRangeQ1" id="upperRangeQ1" onchange="storeInputValue('upperRangeQ1');updateLowerRangeOptions(this.value, 'lowerRangeQ1')">
    <option value="60">60</option>
    <option value="70">70</option>
    <option value="80">80</option>
    <option value="90">90</option>
    <option value="100">100</option>
  </select>
  <br>

  <label for="lowerRangeQ1">Lower Range:</label>
  <select name="lowerRangeQ1" id="lowerRangeQ1">
  </select>
  <br><br>
  <input type="hidden" name="common_id" value="<?php echo $common_id; ?>">
<input type="submit" id="butt" value="Calculate Attainment Level">
</form>
</div>

<div id="result"></div>
</body>
<script>
  function storeInputValue(id) {
  var value = document.getElementById(id).value;
  sessionStorage.setItem(id, value);
}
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
</html>
<?php }?>
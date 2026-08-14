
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
<head><meta name="viewport" content="width=device-width, initial-scale=1" />

  <link rel="stylesheet" type="text/css" href="at.css">

  <title>Course Exit Attainment</title>

  <style>
  .archive-status {
    margin: 10px 0 16px;
    padding: 10px 12px;
    border-radius: 8px;
    font-weight: 600;
    display: inline-block;
  }
  .archive-status.info {
    background: #e3f2fd;
    color: #0d47a1;
    border: 1px solid #90caf9;
  }
  input[type="checkbox"] {
    background-color: #fff;
    margin: 0 5px 0 15px;
    font: inherit;
    color: currentColor;
    width: 1.15em;
    height: 1.15em;
    border: 0.15em solid;
    border-radius: 0.15em;
    vertical-align: middle;
  }
  </style>
</head>
<body>
<h1>Course Exit Attainment</h1>

<div class="op" style="margin-bottom:18%;"> 
<p class="archive-status info" style="font-size: 0.85em; margin-bottom: 15px;">
  <i class="fa-solid fa-circle-info"></i> Default: all the COs are mapped. 
  <button type="button" onclick="toggleCoSelection()" style="background: none; border: none; color: #0d47a1; text-decoration: underline; font-weight: bold; cursor: pointer; font-size: 1em; padding: 0; margin-left: 10px;">Change</button>
</p>

<form method="post" action="course.php" enctype="multipart/form-data" id="courseForm">
  
  <div id="co-selection-container" style="display: none; margin-top: 10px; margin-bottom: 20px;">
    <label for="co" style="display: inline-block; font-weight: bold; margin-right: 10px;">Select CO:</label>  
    <input type="checkbox" id="co1" name="co[]" value="CO1" checked> CO1
    <input type="checkbox" id="co2" name="co[]" value="CO2" checked> CO2
    <input type="checkbox" id="co3" name="co[]" value="CO3" checked> CO3
    <input type="checkbox" id="co4" name="co[]" value="CO4" checked> CO4
    <input type="checkbox" id="co5" name="co[]" value="CO5" checked> CO5
    <input type="checkbox" id="co6" name="co[]" value="CO6" checked> CO6
  </div>

  <input type="file" name="excel_file" accept=".xlsx" class="inputfile" required>
  <a class="format-btn" href="./copoformats/Theory/course.xlsx">Format</a><br>
  <input type="submit" id="butt" onclick="updateTT1()" value="Calculate Attainment Level">
</form>

<div id="result"></div> 
</div>
<script>
document.getElementById('courseForm').addEventListener('submit', function(event) {
  event.preventDefault();

  // Get form data
  var formData = new FormData(this);

  // Send form data to course.php using AJAX
  var xhr = new XMLHttpRequest();
  xhr.open('POST', 'course.php', true);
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
function toggleCoSelection() {
  var container = document.getElementById('co-selection-container');
  if (container.style.display === 'none') {
    container.style.display = 'block';
  } else {
    container.style.display = 'none';
  }
}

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
}</script>

<script>
function updateTT1() {
  const idValue = '<?php echo $_COOKIE['common_id'];?>';// Replace with the actual ID of the row you want to update
  const xhr = new XMLHttpRequest();
  xhr.open("POST", "update_ce.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.send("common_id=" + idValue);
}
</script>
</body> 
  <?php } include 'esefooter.php'; exit;?>

 
</html>
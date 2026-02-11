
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

</head>
<body>
<h1>Course Exit Attainment</h1>

<div class="op" style="margin-bottom:18%;"> 
<form method="post" action="course.php" enctype="multipart/form-data" id="courseForm">
  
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
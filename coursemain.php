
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

  <title>Course Exit Attainment</title>

</head>
<body>
<h1>Course Exit Attainment</h1>

<div class="op"> 
<form method="post" action="course.php" enctype="multipart/form-data" id="courseForm">
  
<input type="file" name="excel_file" accept=".xlsx" class="inputfile" required>

<input type="submit" id="butt" value="Calculate Attainment Level">
  </form>

<div id="result"></div> </div>
<script>
document.getElementById('courseForm').addEventListener('submit', function(event) {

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
</body> 
  <?php } exit;?>
</html>
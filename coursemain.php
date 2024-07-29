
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

<div class="op"> 
<form method="post" action="course.php" enctype="multipart/form-data">
  
  <h2>Target Values (Percentages):</h2>
  <form method="post" action="at.php" enctype="multipart/form-data">

<input type="file" name="excel_file" accept=".xlsx" class="inputfile" required>

<input type="submit" id="butt" value="Calculate Attainment Level">
  </form>

<div id="result"></div>
</body>
  <?php } exit;?>
</html>
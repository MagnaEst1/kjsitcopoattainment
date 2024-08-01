<?php 
session_start();// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    // Redirect to login page if not logged in
    header('Location: login.html');
    exit;
}else {
  include 'eseheader.php';
  
$common_id =$_COOKIE['common_id'];
?><!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" type="text/css" href="ese.css">

  <title>End Semester Exam Attainment</title>
  <style>

    
    iframe {
      width: 100%;
      height: 600px;
      border: none;
    }
  </style>
</head>
<body>
  
  <h1>End Semester Exam Attainment</h1>

    <iframe src="eseQ1main.php"></iframe>

 
    <iframe src="eseQ2main.php"></iframe>

  
    <iframe src="eseQ3main.php"></iframe>
    <iframe src="eseQ4main.php"></iframe>
   

<script>
function updateTT1() {
  const idValue = '<?php echo $_COOKIE['common_id'];?>';// Replace with the actual ID of the row you want to update
  const xhr = new XMLHttpRequest();
  xhr.open("POST", "../update_ese.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.send("common_id=" + idValue);
}
</script>
<button id="butt" onclick="updateTT1()">Set ESE to TRUE</button>

    <button id="butt" onclick="location.href='../showtable.php?run_query=true&common_id=<?php echo $common_id; ?>&save=true'">Continue</button> </body>
</html>
  <?php }?>
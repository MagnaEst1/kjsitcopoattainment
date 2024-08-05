<?php

// Configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = 'magnathegreat';
$db_name = 'ngs1';
// Connect to database
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: ". $conn->connect_error);
}

// Update question settings in database
$pattern_name = $_POST['pattern_name'];
$num_questions = $_POST['num_questions'];
$labels = implode(',', $_POST['labels']);

$query = "UPDATE question_settings SET pattern_name = '$pattern_name', num_questions = '$num_questions', labels = '$labels'";
$conn->query($query);

// Redirect back to the main page
header('Location: index.php');
exit;
?>
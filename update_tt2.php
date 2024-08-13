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
// PHP script to update TT2 (update_tt1.php)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $idValue = $_POST["common_id"];
  $query = "UPDATE entries SET TT2 = 1 WHERE common_id =?";
  $stmt = $conn->prepare($query);
  $stmt->bind_param("i", $idValue);
  $stmt->execute();
  if ($stmt->affected_rows == 1) {
    echo "TT2 set to TRUE for row $idValue";
  } else {
    echo "Error updating TT2";
  }
  $stmt->close();
  $conn->close();
}
?>
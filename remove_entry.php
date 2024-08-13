<?php
// Database connection settings
$servername = "localhost";
$username = "coporoot";
$password = "ouT5sHs4UbBAKG6";
$dbname = "coponew";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get the id of the entry to remove
$id = $_GET["id"];

// Remove the entry from the database
$sql = "DELETE FROM user_data WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

// Check if the entry was removed successfully
if ($stmt->affected_rows > 0) {
  echo "Entry removed successfully.";
} else {
  echo "Failed to remove entry.";
}

$conn->close();
header("Refresh: 2; URL=user_dashboard.php");
exit;
?>
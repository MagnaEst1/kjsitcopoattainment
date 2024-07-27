<?php
// Database connection settings
$servername = "localhost";
$username = "root";
$password = "magnathegreat";
$dbname = "ngs1";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get user data from the database
$sql = "SELECT * FROM user_data WHERE username = ? AND common_id IN (SELECT DISTINCT common_id FROM user_data WHERE username = ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $_COOKIE["username"], $_COOKIE["username"]);
$stmt->execute();
$result = $stmt->get_result();

// Create a dropdown menu with the user data
echo "<form method='post'>";
echo "<select name='id' onchange='this.form.submit()'>";
while($row = $result->fetch_assoc()) {
  echo "<option value='" . $row["id"] . "'>" . $row["common_id"] . " - " . $row["subject_name"] . " - " . $row["department_name"] . "</option>";
}
echo "</select>";
echo "<input type='submit' value='Show data'>";
echo "</form>";

// If the form is submitted, show the data for the selected id
if (isset($_POST["id"])) {
  $id = $_POST["id"];
  $sql = "SELECT * FROM user_data WHERE id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();
  $row = $result->fetch_assoc();

  // Show the data for the selected id
  echo "<h2>Your Data:</h2>";
  echo "<table border='1'>";
  echo "<tr><th>ID</th><th>Session ID</th><th>Subject</th><th>Department</th><th>Internal Average</th><th>End Semester Average</th><th>Direct Average Attainment</th><th>Actions</th></tr>";
  echo "<tr>";
  echo "<td>" . $row["id"] . "</td>";
  echo "<td>" . $row["common_id"] . "</td>";
  echo "<td>" . $row["subject_name"] . "</td>";
  echo "<td>" . $row["department_name"] . "</td>";
  echo "<td>" . number_format($row["avg_tt"], 2) . "</td>";
  echo "<td>" . number_format($row["avg_ese"], 2) . "</td>";
  echo "<td>" . number_format($row["average"], 2) . "</td>";
  echo "<td>";
  echo "<button onclick='location.href=\"remove_entry.php?id=" . $row["id"] . "\"'>Remove</button>";
  echo "<button onclick='location.href=\"showtable.php?common_id=" . $row["common_id"] . "\"'>Show Full Table</button>";
  echo "</td>"; 
  echo "</tr>";
  echo "</table>";
}

$conn->close();
?>
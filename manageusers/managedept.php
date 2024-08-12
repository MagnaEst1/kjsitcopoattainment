<?php

session_start();// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || $_SESSION['user_role'] != 'admin') {
  // Redirect to login page if not logged in
  header('Location: adminlogin.html');
  exit;
}else {
include 'header.php';
// Database configuration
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

// Add department
if (isset($_POST["add_department"])) {
  $department_name = $_POST["department_name"];

  // Get the last ID from the departments table
  $last_id_sql = "SELECT id FROM departments ORDER BY id DESC LIMIT 1";
  $last_id_result = $conn->query($last_id_sql);
  $last_id_row = $last_id_result->fetch_assoc();
  $new_id = $last_id_row["id"] + 1;

  $sql = "INSERT INTO departments (id, department_name) VALUES ('$new_id', '$department_name')";

  if ($conn->query($sql) === TRUE) {
    echo "New department added successfully";
  } else {
    echo "Error: ". $sql. "<br>". $conn->error;
  }
}
// Remove department
if (isset($_POST["remove_department"])) {
  $department_id = $_POST["department_id"];

  $sql = "DELETE FROM departments WHERE id=$department_id";

  if ($conn->query($sql) === TRUE) {
    echo "Department removed successfully";
  } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }
}

// Get departments
$sql = "SELECT * FROM departments";
$result = $conn->query($sql);

if (!$result) {
  echo "Error: " . $sql . "<br>" . $conn->error;
}
?>

<!DOCTYPE html>
<html>
  
<head>
  <title>Department Management</title>
  <link rel="stylesheet" type="text/css" href="deptstyle.css">
</head>
<body>

<h1>Department Management</h1>
<div class="glassmorphism-box add-dept-box">
<h2>Add Department</h2>
<form method="post">
  <label for="department_name">Department Name:</label>
  <input type="text" id="department_name" name="department_name" required>
  <input type="submit" id="butt" name="add_department" value="Add Department">
</form>
</div>
<div class="glassmorphism-box remove-dept-box">
<h2>Remove Department</h2>
<form method="post">
  <label for="department_id">Department ID:</label>
  <select id="department_id" name="department_id" required>
    <?php
    if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
        echo "<option value='" . $row["id"] . "'>" . $row["department_name"] . "</option>";
      }
    } else {
      echo "<option value=''>No departments found</option>";
    }
    ?>
  </select>
  <input type="submit" id="butt" name="remove_department" value="Remove Department">
</form>
  </div>
<h2>Departments</h2>
<table id="department-table" border="3">
  <tr>
    <th>ID</th>
    <th>Department Name</th>
  </tr>
  <?php
  $conn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coponew");
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }
  $sql = "SELECT id, department_name FROM departments";
  $result = $conn->query($sql);
  if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
      echo "<tr>";
      echo "<td>" . $row["id"] . "</td>";
      echo "<td>" . $row["department_name"] . "</td>";
      echo "</tr>";
    }
  } else {
    echo "<tr><td colspan='2'>No departments found</td></tr>";
  }
  $conn->close();
  ?>
</table>
</body>
</html><?php }?>
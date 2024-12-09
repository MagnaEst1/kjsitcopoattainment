<?php 
$selectedValue = $_POST["common_id"];
  list($commonId, $subject_id) = explode(",", $selectedValue);

  // Database connection details
  $servername = "localhost";
  $username = "coporoot";
  $password = "ouT5sHs4UbBAKG6";
  $dbname = "coposave_data";

  // Create connection
  $conn = new mysqli($servername, $username, $password, $dbname);

  // Check connection
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  // Get data for the selected common ID
  $sql = "SELECT id, lo1, lo2, lo3, lo4, lo5, lo6
          FROM sat 
          WHERE common_id='" . $commonId . "' AND subject_id='" . $subject_id . "' AND username='" . $_COOKIE["username"] . "'";
  $result = $conn->query($sql);
// Display the table
if ($result->num_rows > 0) {
    $headers = array("", "TW");
    $los = array("SO1", "SO2", "SO3", "SO4", "SO5", "SO6");
    $data = array();
  
    while($row = $result->fetch_assoc()) {
      $data["SO1"] = array($row["lo1"]);
      $data["SO2"] = array($row["lo2"]);
      $data["SO3"] = array($row["lo3"]);
      $data["SO4"] = array($row["lo4"]);
      $data["SO5"] = array($row["lo5"]);
      $data["SO6"] = array($row["lo6"]);

    }
  
    echo "<table id=\"tab\" border='1'>";
  
    // Print headers
    echo "<tr>";echo "<th>SO</th>";
    for ($i = 1; $i < count($headers); $i++) {
      echo "<th>" . $headers[$i] . "</th>";
    }
    echo "</tr>";
  
    // Print LO rows
    for ($j = 0; $j < count($los); $j++) {
      echo "<tr>";
      echo "<td>" . $los[$j] . "</td>";
      for ($i = 0; $i < count($data[$los[$j]]); $i++) {
        echo "<td>" . $data[$los[$j]][$i] . "</td>";
      }
      echo "</tr>";
    }
  
    echo "</table><br>";
    ?>
    <?php
  } else {
    echo "No data available";
  }

$conn->close();

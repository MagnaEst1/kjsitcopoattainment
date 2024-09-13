<head> <link rel="stylesheet" type="text/css" href="prac.css"></head>

<h1>Select ID and Subject</h1>
<div class="op">
<form method="post" id ='common-id-form'>
  
  
    <?php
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

    // Get unique common_ids and subjects
    $sql = "SELECT DISTINCT common_id, subject_name,datetime FROM practicals WHERE username='" . $_COOKIE["username"] . "'";
    $result = $conn->query($sql);

    // Populate the dropdown with unique values
    if ($result->num_rows > 0) {
      ?><select name="common_id" id="common_id" onchange="document.getElementById('common-id-form').submit()"><?php
      while($row = $result->fetch_assoc()) {
        $selected = $_POST["common_id"] == $row["common_id"] . "," . $row["subject_name"] ? "selected" : "";
        echo "<option value='" . $row["common_id"] . "," . $row["subject_name"] . "' $selected>". $row["datetime"]. " - " .  $row["subject_name"] . " - " . $row["common_id"].  "</option>";
      }
      ?></select>

      <button id="butt" type="submit">Show Table</button>
      <?php
      
    } else {
      echo "<p>No data available</p>";
    }

    $conn->close();
    ?>
  
</form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $selectedValue = $_POST["common_id"];
  list($commonId, $subjectName) = explode(",", $selectedValue);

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
  $sql = "SELECT id, lo1, lo2, lo3, lo4, lo5, lo6, E_LO1, E_LO2, E_LO3, E_LO4, E_LO5, E_LO6, Avg_LO1, Avg_LO2, Avg_LO3, Avg_LO4, Avg_LO5, Avg_LO6, avg_row, E_avg, T_avg
          FROM practicals 
          WHERE common_id='" . $commonId . "' AND subject_name='" . $subjectName . "' AND username='" . $_COOKIE["username"] . "'";
  $result = $conn->query($sql);
// Display the table
if ($result->num_rows > 0) {
    $headers = array("", "TW", "Exit", "Average");
    $los = array("LO1", "LO2", "LO3", "LO4", "LO5", "LO6", "Average");
    $data = array();
  
    while($row = $result->fetch_assoc()) {
      $data["LO1"] = array($row["lo1"], $row["E_LO1"],$row["Avg_LO1"]);
      $data["LO2"] = array($row["lo2"], $row["E_LO2"],$row["Avg_LO2"]);
      $data["LO3"] = array($row["lo3"], $row["E_LO3"],$row["Avg_LO3"]);
      $data["LO4"] = array($row["lo4"], $row["E_LO4"],$row["Avg_LO4"]);
      $data["LO5"] = array($row["lo5"], $row["E_LO5"],$row["Avg_LO5"]);
      $data["LO6"] = array($row["lo6"], $row["E_LO6"],$row["Avg_LO6"]);
      $data["Average"] = array($row["avg_row"], $row["E_avg"],$row["T_avg"]);
    }
  
    echo "<table  id=\"tab\" border='1'>";
  
    // Print headers
    echo "<tr>";
    for ($i = 0; $i < count($headers); $i++) {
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
    ?><button type="button" id="butt" onclick="window.location.href='practicalsshowtable.php?common_id=' + document.getElementById('common_id').value.split(',')[0];">Show Full Table</button>
    <?php
  } else {
    echo "No data available";
  }
  

$conn->close();
}

echo "<button id=\"butt\" onclick=\"history.go(-1)\">Back</button>";

echo "</div>";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    ?>
    <?php
  }
?>
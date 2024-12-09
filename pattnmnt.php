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
  $sql = "SELECT id, lo1, lo2, lo3, lo4, lo5, lo6, E_LO1, E_LO2, E_LO3, E_LO4, E_LO5, E_LO6, Avg_LO1, Avg_LO2, Avg_LO3, Avg_LO4, Avg_LO5, Avg_LO6, avg_row, E_avg, T_avg, O_LO
          FROM practicals 
          WHERE common_id='" . $commonId . "' AND subject_id='" . $subject_id . "' AND username='" . $_COOKIE["username"] . "'";
  $result = $conn->query($sql);
// Display the table
if ($result->num_rows > 0) {
  $headers = array("", "TW", "Exit","Orals", "Average");
  $los = array("LO1", "LO2", "LO3", "LO4", "LO5", "LO6", "Average");
  $data = array();

  while($row = $result->fetch_assoc()) {
    $data["LO1"] = array($row["lo1"], $row["E_LO1"], $row["O_LO"],  ($row["O_LO"] !== NULL) ? ($row["Avg_LO1"] * 0.4 + $row["O_LO"] * 0.6) : $row["Avg_LO1"]);
    $data["LO2"] = array($row["lo2"], $row["E_LO2"], $row["O_LO"], ($row["O_LO"] !== NULL) ? ($row["Avg_LO2"]*0.4+$row["O_LO"]*0.6) : $row["Avg_LO2"]);
    $data["LO3"] = array($row["lo3"], $row["E_LO3"], $row["O_LO"], ($row["O_LO"] !== NULL) ? ($row["Avg_LO3"]*0.4+$row["O_LO"]*0.6) : $row["Avg_LO3"]);
    $data["LO4"] = array($row["lo4"], $row["E_LO4"], $row["O_LO"], ($row["O_LO"] !== NULL) ? ($row["Avg_LO4"]*0.4+$row["O_LO"]*0.6) : $row["Avg_LO4"]);
    $data["LO5"] = array($row["lo5"], $row["E_LO5"], $row["O_LO"], ($row["O_LO"] !== NULL) ? ($row["Avg_LO5"]*0.4+$row["O_LO"]*0.6) : $row["Avg_LO5"]);
    $data["LO6"] = array($row["lo6"], $row["E_LO6"], $row["O_LO"], ($row["O_LO"] !== NULL) ? ($row["Avg_LO6"]*0.4+$row["O_LO"]*0.6) : $row["Avg_LO6"]);
    $data["Average"] = array($row["avg_row"], $row["E_avg"], $row["O_LO"],$row["T_avg"]);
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
  
    echo "</table><br>";}
    ?>
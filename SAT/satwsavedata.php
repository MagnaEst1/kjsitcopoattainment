<h1>Select Common ID and Subject</h1>
<head><link rel="stylesheet" type="text/css" href="prac.css"></head>
<div class="op">
<form method="post" id ='common-id-form' class="wsatform">
  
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
    $sql = "SELECT DISTINCT common_id, subject_name, datetime FROM satwavg WHERE username='" . $_COOKIE["username"] . "'";
    $result = $conn->query($sql);
    $selectedCommonId = isset($_GET['common_id'])? $_GET['common_id'] : (isset($_POST['common_id'])? explode(',', $_POST['common_id'])[0] : '');
    // Populate the dropdown with unique values
    if ($result->num_rows > 0) {?>
      <select name="common_id" id="common_id" onchange="document.getElementById('common-id-form').submit()"><?php
      while($row = $result->fetch_assoc()) {
        $selected = $selectedCommonId == $row["common_id"]? "selected" : "";
      echo "<option value='" . $row["common_id"] . "," . $row["subject_name"] . "' $selected>" . $row["datetime"]. " - " .  $row["subject_name"] . " - " . $row["common_id"].  "</option>";
      }?></select>

        <button id="butt" type="submit">Show Table</button><?php
      } else {
        echo "<p>No data available</p>";
      }
  
    $conn->close();
    ?>
<button type="button" id="butt" onclick="window.location.href='../user_dashboard.php'">Back</button>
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
  $sql = "SELECT id, lo1, lo2, lo3, lo4, lo5, lo6, avg_row
          FROM satwavg 
          WHERE common_id='" . $commonId . "' AND subject_name='" . $subjectName . "' AND username='" . $_COOKIE["username"] . "'";
  $result = $conn->query($sql);
// Display the table
if ($result->num_rows > 0) {
    $headers = array("", "TW");
    $los = array("SO1", "SO2", "SO3", "SO4", "SO5", "SO6", "Average");
    $data = array();
  
    while($row = $result->fetch_assoc()) {
      $data["SO1"] = array($row["lo1"]);
      $data["SO2"] = array($row["lo2"]);
      $data["SO3"] = array($row["lo3"]);
      $data["SO4"] = array($row["lo4"]);
      $data["SO5"] = array($row["lo5"]);
      $data["SO6"] = array($row["lo6"]);
      $data["Average"] = array($row["avg_row"]);
    }
  
    echo "<table id=\"tab\" border='1'>";
  
    // Print headers
    echo "<tr>";
    echo "<th>SO</th>";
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
    ?><button type="button" id="butt" onclick="window.location.href='satwshowtable.php?common_id=' + document.getElementById('common_id').value.split(',')[0];">Show Full Table</button>
    <?php
  } else {
    echo "No data available";
  }

$conn->close();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    ?>
    <?php
  }
?>
</div>
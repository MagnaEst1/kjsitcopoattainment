<?php
  session_start();// Check if the user is logged in
  ini_set('display_errors', 1);

  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
  } else {
    $sat = 'SAT Archives';
    include '../eseheader.php';
    ?>
    
    <h1>Archives</h1>
<head><link rel="stylesheet" type="text/css" href="prac.css"></head>
<div class="op">
<form method="post" id ='common-id-form' class="wsatform">
    <?php
    // Database connection settings
$servername = "localhost";
$username = "coporoot";
$password = "ouT5sHs4UbBAKG6";
$dbname = "coponew";

// Create connection
$connysuser = new mysqli($servername, $username, $password, $dbname);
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
    $sql = "SELECT DISTINCT common_id, subject_id,datetime FROM sat WHERE username='" . $_COOKIE["username"] . "'";
    $result = $conn->query($sql);
    $selectedCommonId = isset($_GET['common_id'])? $_GET['common_id'] : (isset($_POST['common_id'])? explode(',', $_POST['common_id'])[0] : '');
    // Populate the dropdown with unique values
    if ($result->num_rows > 0) {?>
      <select name="common_id" id="common_id" onchange="document.getElementById('common-id-form').submit()">
  <?php
      while($row = $result->fetch_assoc()) {
        // Fetch the subject name based on subject_id
        $subjectId = $row["subject_id"];
$subjectQuery = "SELECT subject_name, year FROM subjectssat WHERE subject_id = ?";
$stmt = $connysuser->prepare($subjectQuery);
$stmt->bind_param("s", $subjectId);
$stmt->execute();
$subjectResult = $stmt->get_result();

if ($subjectResult->num_rows > 0) {
    $subjectData = $subjectResult->fetch_assoc();
    $subject = $subjectData['subject_name'];
    $year = $subjectData['year'];
    
    $selected = $selectedCommonId == $row["common_id"]? "selected" : "";

    echo "<option value='" . $row["common_id"] . "," . $row["subject_id"] . "' $selected>" .  $subject . " - " . $year. " - " . $row["common_id"].  "</option>";
 
} else {
    $subject = 'Unknown Subject';
    $year = 'Unknown Year';
} }?></select>

      <button id="butt" type="submit">Show Table</button><button type="button" id="butt" onclick="window.location.href='../user_dashboard.php'">Back to Dashboard</button><?php
    } else {
      echo "<p>No data available</p>";
    }


    $conn->close();
    ?>
    
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
    echo "<button id=\"butt\" onclick='location.href=\"potablesavedata.php?view&common_id=" . $commonId . "\"'>Show PO table</button>";
  } else {
    echo "No data available";
  }

$conn->close();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    ?>
    <?php
  }}
?>
</div>
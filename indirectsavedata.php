<?php
  session_start();// Check if the user is logged in
  ini_set('display_errors', 1);

  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
  } else {
    $sat = 'Indirect Archives';
    include 'eseheader.php';
    ?>
    
    <h1>Archives</h1>
<head><link rel="stylesheet" type="text/css" href="sat/prac.css"></head>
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
    $sql = "SELECT DISTINCT common_id, subject_id FROM indirect";
    $result = $conn->query($sql);
    $selectedCommonId = isset($_GET['common_id'])? $_GET['common_id'] : (isset($_POST['common_id'])? explode(',', $_POST['common_id'])[0] : '');
    // Populate the dropdown with unique values
    if ($result->num_rows > 0) {?>
      <select name="common_id" id="common_id" onchange="document.getElementById('common-id-form').submit()">
  <?php
      while($row = $result->fetch_assoc()) {
        // Fetch the subject name based on subject_id
        $subjectId = $row["subject_id"];
$subjectQuery = "SELECT subject_name, year FROM subjects WHERE subject_id = ?";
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

  $sql = "SELECT * FROM indirect WHERE common_id = '$commonId'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Indirect Table</h2>";
    echo "<table id='tab' border='1'>";
    echo "<th>CO</th><th>Attainment</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["CO"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["levels"]) . "</td>";
        echo "</tr>";
    }
    echo "</table><br>";
} else {
    echo "<p>No data found in 'indirect' table.</p>";
}
    ?>
    <?php
    echo "<button id=\"butt\" onclick='location.href=\"indirectpotablesavedata.php?view&common_id=" . $commonId . "\"'>Show PO table</button>";
  } else {
   // echo "No data available";
  }

$conn->close();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    ?>
    <?php
  }
?>
</div>
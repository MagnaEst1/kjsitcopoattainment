<script> if (window.history.replaceState) {
    window.history.replaceState(null, '', window.location.href);
}
</script>
<?php
  session_start();// Check if the user is logged in
  ini_set('display_errors', 1);

  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
  } else {
    $practicals = 'Practicals Archives';
    include '../eseheader.php';
    ?>
    <head> <link rel="stylesheet" type="text/css" href="prac.css"></head>

<h1>Archives</h1>
<div class="op">
<form method="post" id ='common-id-form'>
  
  
    <?php
// if(isset($_GET['save'])){
//   $username=$_COOKIE['username'];
//   $commonid=$_COOKIE['common_id'];
//   $year = $_COOKIE['year'];
  
// // Retrieve the year from the cookie
// $conn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coponew");
// $stmt = $conn->prepare("SELECT subject_id FROM subjects WHERE subject_id = ?");
// $stmt->bind_param("s", $_COOKIE['subject_id']);

// $stmt->execute();

// $result = $stmt->get_result();
// $rowsubject= $result->fetch_assoc();
// $subject_id=$rowsubject['subject_id'];
// // Prepare the SELECT statement to retrieve the ys_id
// $stmt = $conn->prepare("SELECT ys_id FROM subjectyears WHERE year = ? AND subject_id=?");

// // Bind the year variable to the prepared statement
// $stmt->bind_param("ii", $year,$subject_id);

// // Execute the prepared statement
// $stmt->execute();

// // Store the result
// $result = $stmt->get_result();

// // Fetch the ys_id from the result
// if ($result->num_rows > 0) {
//     $row = $result->fetch_assoc();
//     $ys_id = $row['ys_id'];
// } else {
//     // Handle the case where no matching year is found
//     $ys_id = null;
// }

// // Close the statement and connection
// $stmt->close();

// // Check if a record already exists in ysuser table
// $stmt = $conn->prepare("SELECT * FROM ysuser WHERE username = ? AND commonid = ? AND ys_id = ?");
// $stmt->bind_param("ssi", $username, $commonid, $ys_id);
// $stmt->execute();
// $result = $stmt->get_result();

// if ($result->num_rows > 0) {
//     // Update the existing record
//     $stmt = $conn->prepare("UPDATE ysuser SET ys_id = ? WHERE username = ? AND commonid = ?");
//     $stmt->bind_param("iss", $ys_id, $username, $commonid);
//     $stmt->execute();
// } else {
//     // Insert a new record
//     $stmt = $conn->prepare("INSERT INTO ysuser (username, commonid, ys_id) VALUES (?, ?, ?)");
//     $stmt->bind_param("ssi", $username, $commonid, $ys_id);
//     $stmt->execute();
// }

// // Close the statement and connection
// $stmt->close();


// }else {
//  //echo "Year not set";
// }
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
    $sql = "SELECT DISTINCT common_id, subject_id,datetime FROM practicals WHERE username='" . $_COOKIE["username"] . "'";
    $result = $conn->query($sql);

    // Populate the dropdown with unique values
    if ($result->num_rows > 0) {
      ?><select name="common_id" id="common_id" onchange="document.getElementById('common-id-form').submit()"><?php
      while($row = $result->fetch_assoc()) {
        $subjectId = $row["subject_id"];
$subjectQuery = "SELECT subject_name, year FROM subjectspracticals WHERE subject_id = ?";
$stmt = $connysuser->prepare($subjectQuery);
$stmt->bind_param("s", $subjectId);
$stmt->execute();
$subjectResult = $stmt->get_result();

if ($subjectResult->num_rows > 0) {
    $subjectData = $subjectResult->fetch_assoc();
    $subject = $subjectData['subject_name'];
    $year = $subjectData['year'];
} else {
    $subject = 'Unknown Subject';
    $year = 'Unknown Year';
}
          //echo "<option value='" . $row["id"] . "' $selected>"  . $row["subject_id"] . " - " . $rowysuser["year"]. " - "   . $row["department_name"] ." - ". $row["common_id"] . "</option>";
        
          $selected = $_POST["common_id"] == $row["common_id"] . "," . $row["subject_id"] ? "selected" : "";
          echo "<option value='" . $row["common_id"] . "," . $row["subject_id"] . "' $selected>".   $subject . " - " . $year. " - " .$row["common_id"].  "</option>";
      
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
  $sql = "SELECT id, lo1, lo2, lo3, lo4, lo5, lo6, E_LO1, E_LO2, E_LO3, E_LO4, E_LO5, E_LO6, Avg_LO1, Avg_LO2, Avg_LO3, Avg_LO4, Avg_LO5, Avg_LO6, avg_row, E_avg, T_avg, O_LO, Assgn_LO
          FROM practicals 
          WHERE common_id='" . $commonId . "' AND subject_id='" . $subject_id . "' AND username='" . $_COOKIE["username"] . "'";
  $result = $conn->query($sql);
// Display the table
if ($result->num_rows > 0) {
  $headers = array("", "TW", "Exit", "Orals", "Assignment", "Average");
  $los = array("LO1", "LO2", "LO3", "LO4", "LO5", "LO6", "Average");
  $data = array();

  while($row = $result->fetch_assoc()) {
    $data["LO1"] = array($row["lo1"], $row["E_LO1"], $row["O_LO"], $row["Assgn_LO"], ($row["O_LO"] !== NULL) ? ($row["Avg_LO1"] * 0.4 + $row["O_LO"] * 0.6) : $row["Avg_LO1"]);
    $data["LO2"] = array($row["lo2"], $row["E_LO2"], $row["O_LO"], $row["Assgn_LO"], ($row["O_LO"] !== NULL) ? ($row["Avg_LO2"]*0.4+$row["O_LO"]*0.6) : $row["Avg_LO2"]);
    $data["LO3"] = array($row["lo3"], $row["E_LO3"], $row["O_LO"], $row["Assgn_LO"], ($row["O_LO"] !== NULL) ? ($row["Avg_LO3"]*0.4+$row["O_LO"]*0.6) : $row["Avg_LO3"]);
    $data["LO4"] = array($row["lo4"], $row["E_LO4"], $row["O_LO"], $row["Assgn_LO"], ($row["O_LO"] !== NULL) ? ($row["Avg_LO4"]*0.4+$row["O_LO"]*0.6) : $row["Avg_LO4"]);
    $data["LO5"] = array($row["lo5"], $row["E_LO5"], $row["O_LO"], $row["Assgn_LO"], ($row["O_LO"] !== NULL) ? ($row["Avg_LO5"]*0.4+$row["O_LO"]*0.6) : $row["Avg_LO5"]);
    $data["LO6"] = array($row["lo6"], $row["E_LO6"], $row["O_LO"], $row["Assgn_LO"], ($row["O_LO"] !== NULL) ? ($row["Avg_LO6"]*0.4+$row["O_LO"]*0.6) : $row["Avg_LO6"]);
    $data["Average"] = array($row["avg_row"], $row["E_avg"], $row["O_LO"],$row["Assgn_LO"],$row["T_avg"]);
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
    echo "<button id=\"butt\" onclick='location.href=\"potablesavedata.php?view&common_id=" . $commonId . "\"'>Show PO table</button>";
  } else {
    echo "No data available";
  }
  

$conn->close();
}
if ($_SERVER["REQUEST_METHOD"] != "POST") {
echo "<button onclick=\"history.go(-1)\" id=\"butt\">Back</button>";}
elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
  echo "<button id=\"butt\" onclick=\"location.href='practicalssavedata.php'\">Back</button>";
}



echo "</div>";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    ?>
    <?php
  }}
?>
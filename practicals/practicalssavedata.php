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
    
    echo "<head>
<link rel=\"stylesheet\" href=\"../userdash.css\">
<link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css\">
<style>
.container {
  display: block;
  margin-left: auto;
  margin-right: auto;
  max-width: 78%;
  position: relative;
}

.archive-subtitle {
  margin-top: -10px;
  margin-bottom: 20px;
  color: #5c5c5c;
  font-size: 1rem;
  font-weight: 600;
}

.archive-filter {
  display: flex;
  gap: 10px;
  align-items: center;
  justify-content: center;
  margin-bottom: 18px;
  flex-wrap: wrap;
}

.archive-filter select {
  min-width: 380px;
  max-width: 100%;
  font-size: 1rem;
  height: 44px;
  padding: 0 12px;
}

.archive-filter .inbutt {
  min-width: 145px;
  margin-bottom: 0;
  height: 44px;
  padding: 0 14px;
  font-size: 1.05rem;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

.archive-filter .inbutt i {
  margin-right: 8px;
}

.archive-status {
  margin: 10px 0 16px;
  padding: 10px 12px;
  border-radius: 8px;
  font-weight: 600;
}

.archive-status.success {
  background: #e8f5e9;
  color: #1b5e20;
  border: 1px solid #a5d6a7;
}

.archive-status.info {
  background: #e3f2fd;
  color: #0d47a1;
  border: 1px solid #90caf9;
}

.archive-status.error {
  background: #ffebee;
  color: #b71c1c;
  border: 1px solid #ef9a9a;
}

.archive-actions-title {
  margin: 16px 0 8px;
  color: #a50c22;
}

.action-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(200px, 1fr));
  gap: 10px;
  margin-bottom: 14px;
}

.action-grid .inbutt {
  width: 100%;
  margin: 0;
  height: 44px;
  font-size: 0.95rem;
}

.action-grid .inbutt i {
  margin-right: 8px;
}

.archive-corner-holder {
  position: relative;
  height: 0;
}

.archive-corner-clear {
  position: absolute;
  top: -6px;
  right: 0;
  background: #b71c1c;
  border: none;
  color: white;
  height: 44px;
  width: 44px;
  padding: 0 12px;
  font-size: 1.05rem;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 4px;
  cursor: pointer;
  font-weight: 600;
  text-decoration: none;
  overflow: hidden;
  white-space: nowrap;
  transition: width 0.25s ease, background 0.2s ease;
}

.archive-corner-clear:hover,
.archive-corner-clear:focus-visible {
  width: 190px;
  background: #8e1515;
}

.archive-corner-clear i {
  flex: 0 0 auto;
}

.archive-corner-clear span {
  max-width: 0;
  opacity: 0;
  margin-left: 0;
  transition: max-width 0.25s ease, opacity 0.2s ease, margin-left 0.2s ease;
}

.archive-corner-clear:hover span,
.archive-corner-clear:focus-visible span {
  max-width: 130px;
  opacity: 1;
  margin-left: 8px;
}

@media only screen and (max-width: 900px) {
  .container {
    max-width: 95%;
  }

  .archive-corner-holder {
    height: auto;
    text-align: center;
    margin-bottom: 12px;
  }

  .archive-corner-clear {
    position: static;
    width: auto;
    padding: 0 14px;
  }

  .archive-corner-clear span {
    max-width: 130px;
    opacity: 1;
    margin-left: 8px;
  }

  .archive-filter select {
    min-width: 100%;
  }

  .action-grid {
    grid-template-columns: 1fr;
  }
}
</style>
</head>";

$clearStatus = isset($_GET['clear_status']) ? $_GET['clear_status'] : '';
if ($clearStatus === 'success') {
  echo "<p class='archive-status success'><i class='fa-solid fa-circle-check'></i> All practicals archive data has been cleared.</p>";
} elseif ($clearStatus === 'empty') {
  echo "<p class='archive-status info'><i class='fa-solid fa-circle-info'></i> No practicals archive data found to clear.</p>";
} elseif ($clearStatus === 'error') {
  echo "<p class='archive-status error'><i class='fa-solid fa-triangle-exclamation'></i> Could not clear practicals archive data. Please try again.</p>";
}

$removeStatus = isset($_GET['remove_status']) ? $_GET['remove_status'] : '';
if ($removeStatus === 'success') {
  echo "<p class='archive-status success'><i class='fa-solid fa-circle-check'></i> Archive record removed successfully.</p>";
} elseif ($removeStatus === 'error') {
  echo "<p class='archive-status error'><i class='fa-solid fa-triangle-exclamation'></i> Could not remove archive record.</p>";
}

$editStatus = isset($_GET['edit_status']) ? $_GET['edit_status'] : '';
if ($editStatus === 'missing') {
  echo "<p class='archive-status error'><i class='fa-solid fa-triangle-exclamation'></i> Missing archive details for edit.</p>";
} elseif ($editStatus === 'not_found') {
  echo "<p class='archive-status error'><i class='fa-solid fa-triangle-exclamation'></i> Selected practicals archive record was not found.</p>";
} elseif ($editStatus === 'error') {
  echo "<p class='archive-status error'><i class='fa-solid fa-triangle-exclamation'></i> Could not open practicals archive in edit mode.</p>";
}

echo "<div class=\"container\">";
echo "<h2 class=\"userdata\">Archives:</h2>";
echo "<p class=\"archive-subtitle\"><i class='fa-solid fa-folder-open'></i> Select a saved record to view tables, download report, or continue editing.</p>";
if ($_SERVER["REQUEST_METHOD"] != "POST") {
  echo "<div class='archive-corner-holder'>";
  echo "<a href='../clear_all_archives.php?type=pracs' class='archive-corner-clear' onclick=\"return confirm('This will permanently clear all your practicals archive data. Continue?');\"><i class='fa-solid fa-trash-can'></i><span>Clear All Data</span></a>";
  echo "</div>";
}
?>

<form method="post" id ='common-id-form' class='archive-filter'>
  
  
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
    $hasArchiveData = $result->num_rows > 0;

    // Populate the dropdown with unique values
    if ($hasArchiveData) {
      $selectedCommonId = $_POST["common_id"] ?? "";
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
        
          $selected = $selectedCommonId === ($row["common_id"] . "," . $row["subject_id"]) ? "selected" : "";
          echo "<option value='" . $row["common_id"] . "," . $row["subject_id"] . "' $selected>".   $subject . " - " . $year. " - " .$row["common_id"].  "</option>";
      
         }
      ?></select>

      <button id="butt" class="inbutt" type="submit"><i class='fa-solid fa-table-list'></i> Show Data</button>
      </form>

<?php
      
    } else {
      echo "<p><i class='fa-regular fa-folder-open'></i> No archived data available.</p>";
      echo "</form>";
    }

    $conn->close();
    ?>

<?php

$hasDisplayData = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $selectedValue = $_POST["common_id"] ?? "";
  $parts = explode(",", $selectedValue, 2);

  if (count($parts) < 2 || $parts[0] === "" || $parts[1] === "") {
    echo "<p><i class='fa-solid fa-circle-info'></i> No data available.</p>";
  } else {
    list($commonId, $subject_id) = $parts;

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
  $hasDisplayData = true;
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
  
    $showFullUrl = "practicalsshowtable.php?common_id=" . rawurlencode($commonId);
    $poUrl = "potablesavedata.php?view&common_id=" . rawurlencode($commonId);
    $editUrl = "practicalsedit.php?common_id=" . rawurlencode($commonId) . "&subject_id=" . rawurlencode($subject_id);
    $removeUrl = "../remove_archive_item.php?type=pracs&common_id=" . rawurlencode($commonId) . "&subject_id=" . rawurlencode($subject_id);

    echo "</table>";
    echo "<h3 class='archive-actions-title'><i class='fa-solid fa-screwdriver-wrench'></i> Actions</h3>";
    echo "<div class='action-grid'>";
    echo "<button class='inbutt' type='button' onclick='location.href=\"" . $showFullUrl . "\"'><i class='fa-solid fa-table'></i> Show Full Table</button>";
    echo "<button class='inbutt' type='button' onclick='location.href=\"" . $poUrl . "\"'><i class='fa-solid fa-diagram-project'></i> Show PO Table</button>";
    echo "<button class='inbutt' type='button' onclick='location.href=\"" . $editUrl . "\"'><i class='fa-solid fa-pen-to-square'></i> Edit</button>";
    echo "<button class='inbutt' type='button' onclick=\"if(confirm('Remove this practicals archive record?')){location.href='" . $removeUrl . "';}\"><i class='fa-solid fa-trash'></i> Remove</button>";
    echo "</div>";
  } else {
    echo "No data available";
  }
  

$conn->close();
}
}
if ($_SERVER["REQUEST_METHOD"] != "POST") {
echo "<button type=\"button\" onclick=\"location.href='../user_dashboard.php'\" id=\"butt\"><i class='fa-solid fa-arrow-left'></i> Back to Dashboard</button>";}
elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
  if ($hasDisplayData) {
    echo "<button type=\"button\" id=\"butt\" onclick=\"location.href='practicalssavedata.php'\"><i class='fa-solid fa-arrow-left'></i> Back</button>";
  } else {
    echo "<button type=\"button\" onclick=\"location.href='../user_dashboard.php'\" id=\"butt\"><i class='fa-solid fa-arrow-left'></i> Back to Dashboard</button>";
  }
}

echo "</div>";
echo "<br><br>";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    ?>
    <?php
  }}
?>
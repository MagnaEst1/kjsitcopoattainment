<?php
  session_start();// Check if the user is logged in
  
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
  } else {
    $dashboard = 'Theory Archives';
    include 'eseheader.php';
   // Database connection settings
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
// Get user's name from the users table
$sql_name = "SELECT name FROM users WHERE username = ?";
$stmt_name = $conn->prepare($sql_name);
$stmt_name->bind_param("s", $_COOKIE["username"]);
$stmt_name->execute();
$result_name = $stmt_name->get_result();
$row_name = $result_name->fetch_assoc();
$name = $row_name["name"];

// Get user's department from the users and departments tables
$sql_dept = "SELECT d.department_name FROM users u JOIN departments d ON u.department_id = d.id WHERE u.username = ?";
$stmt_dept = $conn->prepare($sql_dept);
$stmt_dept->bind_param("s", $_COOKIE["username"]);
$stmt_dept->execute();
$result_dept = $stmt_dept->get_result();
$row_dept = $result_dept->fetch_assoc();
$department = $row_dept["department_name"];

echo "<head>
<link rel=\"stylesheet\" href=\"userdash.css\">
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

.archive-table th,
.archive-table td {
  font-size: 1.1rem;
  padding: 12px 10px;
}

.archive-table th i {
  color: #a50c22;
  margin-right: 6px;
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

.action-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(200px, 1fr));
  gap: 10px;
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

.action-grid .remove-button {
  background-color: #a50c22;
  color: #fff;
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
</style></head>";
// Display welcome message with department
// $sql = "SELECT id, common_id, s.subject_name, department_name FROM user_data u JOIN subjects s ON u.subject_id=s.subject_id";
// $result = $conn->query($sql);
$sql = "SELECT id, common_id, s.subject_name, s.year, department_name,datetime FROM user_data u JOIN subjects s ON u.subject_id=s.subject_id WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $_COOKIE["username"]);
$stmt->execute();
$result = $stmt->get_result();
$hasArchiveData = $result->num_rows > 0;

// Create a dropdown menu with the user data
echo "<div class=\"container\">";

$clearStatus = isset($_GET['clear_status']) ? $_GET['clear_status'] : '';
if ($clearStatus === 'success') {
  echo "<p class='archive-status success'><i class='fa-solid fa-circle-check'></i> All archive data has been cleared.</p>";
} elseif ($clearStatus === 'empty') {
  echo "<p class='archive-status info'><i class='fa-solid fa-circle-info'></i> No archive data found to clear.</p>";
} elseif ($clearStatus === 'error') {
  echo "<p class='archive-status error'><i class='fa-solid fa-triangle-exclamation'></i> Could not clear archive data. Please try again.</p>";
}

echo "<h2 class=\"userdata\">Archives:</h2>";
echo "<p class=\"archive-subtitle\"><i class='fa-solid fa-folder-open'></i> Select a saved record to view tables, download report, or continue editing.</p>";
if ($_SERVER["REQUEST_METHOD"] != "POST") {
  echo "<div class='archive-corner-holder'>";
  echo "<a href='clear_all_archives.php?type=theory' class='archive-corner-clear' onclick=\"return confirm('This will permanently clear all your theory archive data. Continue?');\"><i class='fa-solid fa-trash-can'></i><span>Clear All Data</span></a>";
  echo "</div>";
}
if ($hasArchiveData) {
echo "<form method='post' class='archive-filter'>";
echo "<select name='id' onchange='this.form.submit()'>";

while($row = $result->fetch_assoc()) {
//   $sqlysuser = "SELECT year FROM subjects WHERE ys_id = (SELECT ys_id FROM ysuser WHERE username=? AND commonid=? )";
// $stmtysuser = $conn->prepare($sqlysuser);
// $stmtysuser->bind_param("ss", $_COOKIE["username"], $row["common_id"]);
// $stmtysuser->execute();
// $resultysuser = $stmtysuser->get_result();
// $rowysuser = $resultysuser->fetch_assoc();
  $selected = (isset($_POST["id"]) && $_POST["id"] == $row["id"]) ? "selected" : "";
 
  echo "<option value='" . $row["id"] . "' $selected>"  . $row["subject_name"] . " - " . $row["year"]. " - "   . $row["department_name"] ." - ". $row["common_id"] . "</option>";
}
echo "</select>";

echo "<button type='submit' class=\"inbutt\"><i class='fa-solid fa-table-list'></i> Show Data</button>";
echo "</form>";
}
else {
  echo "<p><i class='fa-regular fa-folder-open'></i> No archived data available.</p>";
}



    // If the form is submitted, show the data for the selected id
    if (isset($_POST["id"])) {
      $id = $_POST["id"];
      $sql = "SELECT * FROM user_data WHERE id = ?";
      $sql = "SELECT *, s.subject_name FROM user_data u JOIN subjects s ON u.subject_id=s.subject_id WHERE id=?";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("i", $id);
      $stmt->execute();
      $result = $stmt->get_result();
      $row = $result->fetch_assoc();
      
      // Show the data for the selected id
      echo "<table id=\"tab\" class=\"archive-table\" border='1'>";
      echo "<tr><th><i class='fa-solid fa-book'></i>Subject</th><th><i class='fa-solid fa-building'></i>Department</th><th><i class='fa-solid fa-chart-line'></i>Internal Average</th><th><i class='fa-solid fa-graduation-cap'></i>End Semester Average</th><th><i class='fa-solid fa-bullseye'></i>Direct Attainment</th><th><i class='fa-solid fa-screwdriver-wrench'></i>Actions</th></tr>";
      echo "<tr>";
      echo "<td>" . $row["subject_name"] . "</td>";
      echo "<td>" . $row["department_name"] . "</td>";
      echo "<td>" . number_format($row["avg_tt"], 2) . "</td>";
      echo "<td>" . number_format($row["avg_ese"], 2) . "</td>";
      echo "<td>" . number_format($row["average"], 2) . "</td>";
      echo "<td>";
      echo "<div class=\"action-grid\">";
      echo "<button class=\"inbutt\" onclick='location.href=\"showtable.php?run_query=true&common_id=" . $row["common_id"] . "\"'><i class='fa-solid fa-table'></i> Attainment Table</button>";
      echo "<button class=\"inbutt\" onclick='location.href=\"theoryclosurelpsavedata.php?view&commonid=" . $row["common_id"] . "\"'><i class='fa-solid fa-list-check'></i> Closure Table</button>";
      echo "<button class=\"inbutt\" onclick='location.href=\"potablesavedata.php?view&common_id=" . $row["common_id"] . "\"'><i class='fa-solid fa-diagram-project'></i> PO Table</button>";
      echo "<button class=\"inbutt\" onclick='location.href=\"theorysavedata.php?view&common_id=" . $row["common_id"] . "\"'><i class='fa-solid fa-download'></i> Download Excel Sheet</button>";
      echo "<button class=\"inbutt edit-button\" data-subject=\"" . htmlspecialchars($row["subject_name"] ?? '', ENT_QUOTES) . "\" data-department=\"" . htmlspecialchars($row["department_name"] ?? '', ENT_QUOTES) . "\" data-common=\"" . htmlspecialchars($row["common_id"] ?? '', ENT_QUOTES) . "\" data-subjectid=\"" . htmlspecialchars($row["subject_id"] ?? '', ENT_QUOTES) . "\" data-year=\"" . htmlspecialchars($row["year"] ?? '', ENT_QUOTES) . "\" data-semester=\"" . htmlspecialchars($row["semester_id"] ?? '', ENT_QUOTES) . "\"><i class='fa-solid fa-pen-to-square'></i> Edit</button>";
      echo "<button class=\"inbutt remove-button\" onclick='location.href=\"remove_entry.php?id=" . $row["id"] . "\"'><i class='fa-solid fa-trash'></i> Remove</button>";
      echo "</div>";
      echo "</td>"; 
      echo "</tr>";
      echo "</table>";
      
    }
    
    echo "<button id=\"butt\" onclick=\"location.href='user_dashboard.php'\"><i class='fa-solid fa-arrow-left'></i> Back to Dashboard</button>";
    echo "</div>";
    echo "<br><br>";
    

    $conn->close();
  }
?>
<script>
  function setCookies(subjectName, departmentName, commonId, subject_id, year, semester) {
    document.cookie = 'subject_name=' + subjectName + '; path=/';
    document.cookie = 'department_name=' + departmentName + '; path=/';
    document.cookie = 'common_id=' + commonId + '; path=/';
    document.cookie = 'subject_id=' + subject_id + '; path=/';
    if (year) document.cookie = 'year=' + year + '; path=/';
    if (semester) document.cookie = 'semester_id=' + semester + '; path=/';
    document.cookie = 'editing_mode=1; path=/';
    location.href = 'atmainnew.php?from_edit=1'; // redirect to edit entry page
  }

  document.addEventListener('DOMContentLoaded', function() {
    var editButtons = document.getElementsByClassName('edit-button');
    for (var i = 0; i < editButtons.length; i++) {
      editButtons[i].addEventListener('click', function() {
        var subjectName = this.dataset.subject;
        var departmentName = this.dataset.department;
        var commonId = this.dataset.common;
        var subject_id = this.dataset.subjectid;
        var year = this.dataset.year;
        var semester = this.dataset.semester;
        setCookies(subjectName, departmentName, commonId, subject_id, year, semester);
      });
    }
  });
</script>

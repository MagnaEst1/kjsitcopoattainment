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

echo "<head> <link rel=\"stylesheet\" href=\"userdash.css\">
<style>
.inbutt,select{
font-size:1rem;
  }
.inbutt:hover{
font-size:1rem;
  }
th,tr{
font-size:1.35rem;
  }
th{
width:auto;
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

// Create a dropdown menu with the user data
echo "<div class=\"container\">";

echo "<h2 class=\"userdata\">Archives:</h2>";
if ($result->num_rows > 0) {
echo "<form method='post'>";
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

echo "<input type='submit' class=\"inbutt\" value='Show data'>";
echo "</form>";
}
else {
  echo "No data available";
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
      echo "<table id=\"tab\" border='1'>";
      echo "<tr><th>Subject</th><th>Department</th><th>Internal Average</th><th>End Semester Average</th><th>Direct Attainment</th><th>Actions</th></tr>";
      echo "<tr>";
      echo "<td>" . $row["subject_name"] . "</td>";
      echo "<td>" . $row["department_name"] . "</td>";
      echo "<td>" . number_format($row["avg_tt"], 2) . "</td>";
      echo "<td>" . number_format($row["avg_ese"], 2) . "</td>";
      echo "<td>" . number_format($row["average"], 2) . "</td>";
      echo "<td>";
      echo "<div class=\"incell\">";
      echo "<button class=\"inbutt\" onclick='location.href=\"remove_entry.php?id=" . $row["id"] . "\"'>Remove</button>";
      echo "<button class=\"inbutt\" onclick='location.href=\"showtable.php?run_query=true&common_id=" . $row["common_id"] . "\"'>Show Full Table</button>";
      echo "<button class=\"inbutt\" onclick='location.href=\"theoryclosurelpsavedata.php?view&commonid=" . $row["common_id"] . "\"'>Show Closure Table </button>";
      echo "<button class=\"inbutt\" onclick='location.href=\"potablesavedata.php?view&common_id=" . $row["common_id"] . "\"'>Show PO table</button>";
      echo "<button class=\"inbutt\" onclick='location.href=\"theorysavedata.php?view&common_id=" . $row["common_id"] . "\"'>Download</button>";
      echo "<button class=\"inbutt edit-button\">Edit</button>";
      echo "</div>";
      echo "</td>"; 
      echo "</tr>";
      echo "</table>";
      
    }
    
    echo "<button id=\"butt\" onclick=\"location.href='user_dashboard.php'\">Back to Dashboard</button>";
    echo "</div>";
    echo "<br><br>";
    

    $conn->close();
  }
?>
<script>
  function setCookies(subjectName, departmentName, commonId, subject_id) {
    document.cookie = 'subject_name=' + subjectName;
    document.cookie = 'department_name=' + departmentName;
    document.cookie = 'common_id=' + commonId;

    document.cookie = 'subject_id=' +subject_id;
    location.href = 'atmainnew.php'; // redirect to edit entry page
  }

  document.addEventListener('DOMContentLoaded', function() {
    var editButtons = document.getElementsByClassName('edit-button');
    for (var i = 0; i < editButtons.length; i++) {
      editButtons[i].addEventListener('click', function() {
        var subjectName = '<?php echo $row["subject_name"];?>';
        var departmentName = '<?php echo $row["department_name"];?>';
        var commonId = '<?php echo $row["common_id"];?>';
        var subject_id = '<?php echo $row["subject_id"] ?>';
        setCookies(subjectName, departmentName, commonId, subject_id);
      });
    }
  });
</script>

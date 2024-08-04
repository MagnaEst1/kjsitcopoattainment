<?php
  session_start();// Check if the user is logged in
  
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
  } else {
    
   // Database connection settings
    $servername = "localhost";
    $username = "root";
    $password = "magnathegreat";
    $dbname = "ngs1";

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

echo "<head> <link rel=\"stylesheet\" href=\"userdash.css\"></head>";


// Create a dropdown menu with the user data
echo "<div class=\"container\">";
// Display welcome message with department
echo "<h2 id='i'>Welcome, $name from $department!</h2>";
$sql = "SELECT id, common_id, subject_name, department_name FROM user_data";
$result = $conn->query($sql);
$sql = "SELECT id, common_id, subject_name, department_name FROM user_data WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $_COOKIE["username"]);
$stmt->execute();
$result = $stmt->get_result();
echo "<form method='post'>";
echo "<select name='id' onchange='this.form.submit()'>";
while($row = $result->fetch_assoc()) {
  $selected = (isset($_POST["id"]) && $_POST["id"] == $row["id"]) ? "selected" : "";
  echo "<option value='" . $row["id"] . "' $selected>" . $row["common_id"] . " - " . $row["subject_name"] . " - " . $row["department_name"] . "</option>";
}
echo "</select>";
echo "<input type='submit' id=\"inbutt\" value='Show data'>";
echo "</form>";

    // If the form is submitted, show the data for the selected id
    if (isset($_POST["id"])) {
      $id = $_POST["id"];
      $sql = "SELECT * FROM user_data WHERE id = ?";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("i", $id);
      $stmt->execute();
      $result = $stmt->get_result();
      $row = $result->fetch_assoc();
      
      // Show the data for the selected id
      echo "<h2 class=\"userdata\">Archives:</h2>";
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
      echo "<button id=\"inbutt\" onclick='location.href=\"remove_entry.php?id=" . $row["id"] . "\"'>Remove</button>";
      echo "<button id=\"inbutt\" onclick='location.href=\"showtable.php?common_id=" . $row["common_id"] . "\"'>Show Full Table</button>";
      echo "<button id=\"inbutt\" class=\"edit-button\">Edit</button>";
      echo "</div>";
      echo "</td>"; 
      echo "</tr>";
      echo "</table>";
      
    }
    echo "</div>";
    echo "<br><br>";
    
    echo "<div class=\"butt-wrap\" >";
    /*echo "<h3 id=\"userdata\">Calculate Attainment for new subject</h3>";*/
    echo "<div class=\"lowbutt\">";
    echo "<label id=\"userdata\">Theory: </label>"; echo"<br>";
    echo "<label id=\"userdata\">Calculate Attainment for a new subject :  </label>";
    echo "<button id=\"butt\" onclick=\"sessionStorage.clear(); location.href='subj.php'\">Add</button><br><br>";
    
    echo "<label id=\"userdata\">Continue progress from the last session: </label>";
    echo "<button id=\"butt\" onclick='location.href=\"edit.php\"'>Edit</button><br><br>";
    echo "</div>";
   
    echo "<div class=\"lowbutt\">";
    echo "<label id=\"userdata\">Practicals: </label>"; echo"<br>";
    
    echo "<label id=\"userdata\">Calculate Attainment for a new subject :  </label>";
    echo "<button id=\"butt\" onclick=\"sessionStorage.clear(); location.href='Practicals/practicalsmain.php'\">Add</button><br><br>";
    echo "</div>";

    echo "</div>";
    echo "<button id=\"butt\" onclick='location.href=\"logout.php\"'>Logout</button>";
    
    $conn->close();
  }
?>
<script>
  function setCookies(subjectName, departmentName, commonId) {
    document.cookie = 'subject_name=' + subjectName;
    document.cookie = 'department_name=' + departmentName;
    document.cookie = 'common_id=' + commonId;
    location.href = 'atmain.php'; // redirect to edit entry page
  }

  document.addEventListener('DOMContentLoaded', function() {
    var editButtons = document.getElementsByClassName('edit-button');
    for (var i = 0; i < editButtons.length; i++) {
      editButtons[i].addEventListener('click', function() {
        var subjectName = '<?php echo $row["subject_name"];?>';
        var departmentName = '<?php echo $row["department_name"];?>';
        var commonId = '<?php echo $row["common_id"];?>';
        setCookies(subjectName, departmentName, commonId);
      });
    }
  });
</script>

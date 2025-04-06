
<?php
  session_start();// Check if the user is logged in
  ini_set('display_errors', 1);

  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
  } else {
    $dashboard = 'User Dashboard';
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
<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\" />
 <link rel=\"stylesheet\" href=\"userdash.css\"></head>";

// Create a dropdown menu with the user data
echo "<div class=\"container\">";
// Display welcome message with department
echo "<h2 id='i'>Welcome, $name from $department!</h2>";
// $sql = "SELECT id, common_id, subject_name, department_name FROM user_data";
// $result = $conn->query($sql);
// $sql = "SELECT id, common_id, subject_name, department_name FROM user_data WHERE username = ?";
// $stmt = $conn->prepare($sql);
// $stmt->bind_param("s", $_COOKIE["username"]);
// $stmt->execute();
// $result = $stmt->get_result();

echo "<div class=\"butt-wrap\" >";
echo "<div class=\"butt-wrap-internal\" >";
// echo "<h1 style=\"align-items=\"center\",justify-content=\"center\">Direct</h1>";

    echo "<div class=\"lowbutt\">";
    echo "<label id=\"userdata1\"><u>Theory:</u></label>"; echo"<br>";
    echo "<label id=\"userdata\">Calculate Attainment for a new subject :  </label>";
    echo "<button id=\"butt\" onclick=\"location.href='subj.php'\">Add</button><br><br>";
    echo "<label id=\"userdata\">Continue progress from the last session: </label>";
    echo "<button id=\"butt\" onclick='location.href=\"edit.php\"'>Edit</button><br><br>";
    echo "<label id=\"userdata\">Archives: </label>";
    echo "<button id=\"butt\" onclick=\"location.href='added.php'\">Show</button><br><br>";
    echo "</div>";

    echo "<div class=\"lowbutt\">";
    echo "<label id=\"userdata1\"><u>Practicals:</u></label>"; echo"<br>";
    echo "<label id=\"userdata\">Calculate Attainment for a new subject :  </label>";
    echo "<button id=\"butt\" onclick=\"sessionStorage.clear(); location.href='practicals/subj.php'\">Add</button><br><br>";
    echo "<label id=\"userdata\">Archives:  </label>";
    echo "<button id=\"butt\" onclick=\"location.href='practicals/practicalssavedata.php'\">Show</button><br><br>";
    echo "</div>";

    echo "<div class=\"lowbutt\">";
    echo "<label id=\"userdata1\"><u>SAT: </label></u>"; echo"<br>";
    echo "<label id=\"userdata\">Calculate Attainment for a new subject :  </label>";
    echo "<button id=\"butt\" onclick=\"sessionStorage.clear(); location.href='SAT/subj.php'\">Add</button><br><br>";
    echo "<label id=\"userdata\">Archives:  </label>";
    echo "<button id=\"butt\" onclick=\"location.href='SAT/satsavedata.php'\">Show</button><br><br>";
    echo "</div>";

    echo "</div>";

    echo "<div class=\"butt-wrap-internal\" >";
    // echo "<h1 style=\"align-items=\"center\",justify-content=\"center\">Indirect</h1>";
    echo "<div class=\"lowbutt\">";
    echo "<label id=\"userdata1\"><u>Indirect: </label></u>"; echo"<br>";
    echo "<label id=\"userdata\">Calculate Attainment for a new subject :  </label>";
    echo "<button id=\"butt\" onclick=\"sessionStorage.clear(); location.href='subjindirect.php'\">Add</button><br><br>";
    echo "<label id=\"userdata\">Archives:  </label>";
    echo "<button id=\"butt\" onclick=\"location.href='indirectsavedata.php'\">Show</button><br><br>";
    echo "</div>";

    echo "</div>";



    
    echo "</div><br><br>";
    echo "<button id=\"butt\" onclick='location.href=\"logout.php\"'>Logout</button>";
    $conn->close();
  }
/*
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
*/?></div> 


<?php  include 'esefooter.php';?>
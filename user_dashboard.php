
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
<link rel=\"stylesheet\" href=\"userdash.css\">
<link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css\">
</head>";
echo "<div class=\"container\">";
echo "<h2 id='i'>Welcome, $name from $department!</h2>";

echo "<div class=\"butt-wrap\">";
echo "<div class=\"butt-wrap-internal\">";

echo "<div class=\"lowbutt\">";
echo "<label id=\"userdata1\"><u>Theory: </u></label><br>";
echo "<label id=\"userdata\">Calculate Attainment for a new subject: </label>";
echo "<button id=\"butt\" onclick=\"location.href='subj.php'\"><i class='fas fa-plus'></i> Add</button><br><br>";
echo "<label id=\"userdata\">Continue progress from the last session: </label>";
echo "<button id=\"butt\" onclick='location.href=\"edit.php\"'><i class='fas fa-edit'></i> Edit</button><br><br>";
echo "<label id=\"userdata\">Archives: </label>";
echo "<button id=\"butt\" onclick=\"location.href='added.php'\"><i class='fas fa-folder-open'></i> Show</button><br><br>";
echo "</div>";

echo "<div class=\"lowbutt\">";
echo "<label id=\"userdata1\"><u>Practicals: </u></label><br>";
echo "<label id=\"userdata\">Calculate Attainment for a new subject: </label>";
echo "<button id=\"butt\" onclick=\"sessionStorage.clear(); location.href='practicals/subj.php'\"><i class='fas fa-plus'></i> Add</button><br><br>";
echo "<label id=\"userdata\">Archives: </label>";
echo "<button id=\"butt\" onclick=\"location.href='practicals/practicalssavedata.php'\"><i class='fas fa-folder-open'></i> Show</button><br><br>";
echo "</div>";

echo "<div class=\"lowbutt\">";
echo "<label id=\"userdata1\"><u>SAT: </u></label><br>";
echo "<label id=\"userdata\">Calculate Attainment for a new subject: </label>";
echo "<button id=\"butt\" onclick=\"sessionStorage.clear(); location.href='SAT/subj.php'\"><i class='fas fa-plus'></i> Add</button><br><br>";
echo "<label id=\"userdata\">Archives: </label>";
echo "<button id=\"butt\" onclick=\"location.href='SAT/satsavedata.php'\"><i class='fas fa-folder-open'></i> Show</button><br><br>";
echo "</div>";

echo "</div>";

echo "<div class=\"butt-wrap-internal\">";

echo "<div class=\"lowbutt\">";
echo "<label id=\"userdata1\"><u>Indirect: </u></label><br>";
echo "<label id=\"userdata\">Calculate Attainment for a new subject: </label>";
echo "<button id=\"butt\" onclick=\"sessionStorage.clear(); location.href='subjindirect.php'\"><i class='fas fa-plus'></i> Add</button><br><br>";
echo "<label id=\"userdata\">Archives: </label>";
echo "<button id=\"butt\" onclick=\"location.href='indirectsavedata.php'\"><i class='fas fa-folder-open'></i> Show</button><br><br>";
echo "</div>";

echo "</div>";
echo "</div><br><br>";

echo "<div class=\"butt-wrap-internal\">";

echo "<div class=\"lowbutt\">";
echo "<label id=\"userdata1\"><u>Attainment Reports: </u></label><br>";
echo "<label id=\"userdata\">Total Attainment: </label>";
echo "<button id=\"butt\" onclick=\"location.href='totalattainment.php'\"><i class='fas fa-file-excel'></i> Generate</button><br><br>";
/* 
echo "<label id=\"userdata\">View Direct Attainment: </label>";
echo "<button id=\"butt\" onclick=\"location.href='excelfile.php'\"><i class='fas fa-bullseye'></i> Direct</button><br><br>";
echo "<label id=\"userdata\">View Indirect Attainment: </label>";
echo "<button id=\"butt\" onclick=\"location.href='indirectexcelfile.php'\"><i class='fas fa-file-alt'></i> Indirect</button><br><br>";
echo "<label id=\"userdata\">Total Attainment Calculator: </label>";
echo "<button id=\"butt\" onclick=\"location.href='pattnment.php'\"><i class='fas fa-chart-line'></i> Calculate</button><br><br>";
*/echo "</div>"; 

echo "</div><br><br>";

echo "<button id=\"butt\" onclick='location.href=\"logout.php\"'><i class='fas fa-sign-out-alt'></i> Logout</button>";
$conn->close();
  }
  ?></div> 
<?php  include 'esefooter.php';?>
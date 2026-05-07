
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
$displayDepartment = (stripos($department, 'BSH') === 0) ? 'BSH' : $department;

echo "<head>
<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\" />
<link rel=\"stylesheet\" href=\"userdash.css\">
<link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css\">
</head>";
echo "<div class=\"container\">";
echo "<h2 id='i'>Welcome, $name from $displayDepartment!</h2>";
echo "<div class=\"dashboard-grid\">";

echo "<div class=\"dash-card\">";
echo "<h3 class=\"dash-title\">Theory</h3>";
echo "<div class=\"dash-action\"><span class=\"dash-label\">New Attainment</span><button class=\"butt\" onclick=\"location.href='subj.php'\"><i class='fas fa-plus'></i> Add</button></div>";
echo "<div class=\"dash-action\"><span class=\"dash-label\">Continue Session</span><button class=\"butt\" onclick='location.href=\"edit.php\"'><i class='fas fa-edit'></i> Edit</button></div>";
echo "<div class=\"dash-action\"><span class=\"dash-label\">Archives</span><button class=\"butt\" onclick=\"location.href='added.php'\"><i class='fas fa-folder-open'></i> Show</button></div>";
echo "</div>";

echo "<div class=\"dash-card\">";
echo "<h3 class=\"dash-title\">Practicals</h3>";
echo "<div class=\"dash-action\"><span class=\"dash-label\">New Attainment</span><button class=\"butt\" onclick=\"sessionStorage.clear(); location.href='practicals/subj.php'\"><i class='fas fa-plus'></i> Add</button></div>";
echo "<div class=\"dash-action\"><span class=\"dash-label\">Archives</span><button class=\"butt\" onclick=\"location.href='practicals/practicalssavedata.php'\"><i class='fas fa-folder-open'></i> Show</button></div>";
echo "</div>";
echo "<div class=\"dash-card\">";
echo "<h3 class=\"dash-title\">SAT</h3>";
echo "<div class=\"dash-action\"><span class=\"dash-label\">New Attainment</span><button class=\"butt\" onclick=\"sessionStorage.clear(); location.href='SAT/subj.php'\"><i class='fas fa-plus'></i> Add</button></div>";
echo "<div class=\"dash-action\"><span class=\"dash-label\">Archives</span><button class=\"butt\" onclick=\"location.href='SAT/satsavedata.php'\"><i class='fas fa-folder-open'></i> Show</button></div>";
echo "</div>";

echo "<div class=\"dash-card\">";
echo "<h3 class=\"dash-title\">Indirect</h3>";
echo "<div class=\"dash-action\"><span class=\"dash-label\">New Attainment</span><button class=\"butt\" onclick=\"sessionStorage.clear(); location.href='subjindirect.php'\"><i class='fas fa-plus'></i> Add</button></div>";
echo "<div class=\"dash-action\"><span class=\"dash-label\">Archives</span><button class=\"butt\" onclick=\"location.href='indirectsavedata.php'\"><i class='fas fa-folder-open'></i> Show</button></div>";
echo "</div>";

echo "<div class=\"dash-card\">";
echo "<h3 class=\"dash-title\">Attainment Reports</h3>";
echo "<div class=\"dash-action\"><span class=\"dash-label\">Total Attainment</span><button class=\"butt\" onclick=\"location.href='totalattainment.php?view=user'\"><i class='fas fa-file-excel'></i> Generate</button></div>";
echo "</div>";

echo "</div>";

if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
echo "<button class=\"butt logout-btn\" onclick='location.href=\"manageusers/dashboard.php\"'><i class='fas fa-user-shield'></i> Switch to Admin Dashboard</button>";
}

echo "<button class=\"butt logout-btn\" onclick='location.href=\"logout.php\"'><i class='fas fa-sign-out-alt'></i> Logout</button>";
$conn->close();
  }
  ?></div> 
<?php  include 'esefooter.php';?>







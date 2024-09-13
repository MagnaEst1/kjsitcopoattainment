<?php session_start();// Check if the user is logged in
  $common_id = mt_rand(1, 1000000);

  // Set the cookie
  setcookie('common_id', $common_id, time() + 18000, '/');
  $pattern = isset($_POST["pattern"]) ? $_POST["pattern"] : '';
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
  } else {

// Connect to database
$con = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coponew");

// Check connection
if (!$con) {
    die("Connection failed: ". mysqli_connect_error());
}

// Get departments and semesters from database
$departments_sql = "SELECT * FROM departments";
$semesters_sql = "SELECT * FROM semesters";

$departments_result = mysqli_query($con, $departments_sql);
if (!$departments_result) {
    die("Departments query failed: ". mysqli_error($con));
}

$semesters_result = mysqli_query($con, $semesters_sql);
if (!$semesters_result) {
    die("Semesters query failed: ". mysqli_error($con));
}

// Set default values for department and semester
$department_id = isset($_POST["department"]) ? $_POST["department"] : '';
$semester_id = isset($_POST["semester"]) ? $_POST["semester"] : '';

// Create dropdown menus
echo "<head> <link rel=\"stylesheet\" type=\"text/css\" href=\"subj.css\"></head>";
echo "<h1>SELECT SUBJECTS</h1>";
echo "<form method='POST' id=\"box\">";
echo "<label>Department:</label>";
echo "<select name='department' id=\"dep\" onchange='this.form.submit()'>";
while ($department = mysqli_fetch_array($departments_result, MYSQLI_ASSOC)) {
    $selected = ($department_id == $department["id"]) ? " selected" : "";
    echo "<option value='". $department["id"]. "'" . $selected . ">". $department["department_name"]. "</option>";
}
echo "</select><br><br>";

echo "<label>Semester:</label>";
echo "<select name='semester' onchange='this.form.submit()'>";
while ($semester = mysqli_fetch_array($semesters_result, MYSQLI_ASSOC)) {
    $selected = ($semester_id == $semester["semester_id"]) ? " selected" : "";
    echo "<option value='". $semester["semester_id"]. "'" . $selected . ">". $semester["semester_name"]. "</option>";
}
echo "</select><br><br>";



// Filter subjects based on department and semester
if ($department_id && $semester_id) {
    $subjects_sql = "SELECT * FROM subjects WHERE department_id = '$department_id' AND semester_id = '$semester_id'";
    $subjects_result = mysqli_query($con, $subjects_sql);

    if (!$subjects_result) {
        die("Subjects query failed: ". mysqli_error($con));
    }
    
    echo "<h2 id=\"subs\" >Subjects:</h2>";
    echo "<select name='subject' id='subject'>";
    while ($subject = mysqli_fetch_array($subjects_result, MYSQLI_ASSOC)) {
        echo "<option value='". $subject["subject_name"]. "'>". $subject["subject_name"]. "</option>";
    }
    echo "</select>";
    echo "<br><br>";

}
echo "<label>Pattern:</label>";
echo "<select name='pattern'>";
echo "<option value='With TW' ". ($pattern == 'With TW' ? 'selected' : '') .">With TW</option>";
echo "<option value='Without TW' ". ($pattern == 'Without TW' ? 'selected' : '') .">Without TW</option>";
echo "</select>";

echo "</form>";
echo "<button id='butt' onclick=\"setCookiesAndRedirect()\">Continue</button>";

echo "<script>
function setCookiesAndRedirect() {
    var departmentId = document.querySelector('select[name=\"department\"]').value;
    var semesterId = document.querySelector('select[name=\"semester\"]').value;
    var subject = document.getElementById('subject').value;
    var pattern = document.querySelector('select[name=\"pattern\"]').value;
document.cookie = 'Pattern=' + pattern + '; expires=Fri, 31 Dec 9999 23:59:59 GMT;';
    document.cookie = 'semester_id=' + semesterId + '; expires=Fri, 31 Dec 9999 23:59:59 GMT;';
    document.cookie = 'department_name=' + getDepartmentName(departmentId) + '; expires=Fri, 31 Dec 9999 23:59:59 GMT;';
    document.cookie = 'subject_name=' + subject + '; expires=Fri, 31 Dec 9999 23:59:59 GMT;';
    document.cookie = 'department_id=' + departmentId +'; expires=Fri, 31 Dec 9999 23:59:59 GMT;';
    if (pattern == 'With TW') {
        window.location.href = 'satwithtwmain.php';
    } else if (pattern == 'Without TW') {
        window.location.href = 'satmain.php';
    }
}

function getDepartmentName(departmentId) {
    var departments = document.querySelector('select[name=\"department\"]').options;
    for (var i = 0; i < departments.length; i++) {
        if (departments[i].value == departmentId) {
            return departments[i].text;
        }
    }
    return '';
}
</script>";}
?>
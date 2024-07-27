<?php

include 'header.php';
// Connect to database
$con = mysqli_connect("localhost", "root", "magnathegreat", "ngs1");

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
echo "<select name='department' onchange='this.form.submit()'>";
while ($department = mysqli_fetch_array($departments_result, MYSQLI_ASSOC)) {
    $selected = ($department_id == $department["id"]) ? " selected" : "";
    echo "<option value='". $department["id"]. "'" . $selected . ">". $department["department_name"]. "</option>";
}
echo "</select>";

echo "<label>Semester:</label>";
echo "<select name='semester' onchange='this.form.submit()'>";
while ($semester = mysqli_fetch_array($semesters_result, MYSQLI_ASSOC)) {
    $selected = ($semester_id == $semester["semester_id"]) ? " selected" : "";
    echo "<option value='". $semester["semester_id"]. "'" . $selected . ">". $semester["semester_name"]. "</option>";
}
echo "</select>";


// Filter subjects based on department and semester
if ($department_id && $semester_id) {
    $subjects_sql = "SELECT * FROM subjects WHERE department_id = '$department_id' AND semester_id = '$semester_id'";
    $subjects_result = mysqli_query($con, $subjects_sql);

    if (!$subjects_result) {
        die("Subjects query failed: ". mysqli_error($con));
    }
    
    echo "<h2 id=\"subs\" >Subjects:</h2>";
    echo "<select name='subject'>";
    while ($subject = mysqli_fetch_array($subjects_result, MYSQLI_ASSOC)) {
        echo "<option value='". $subject["subject_id"]. "'>". $subject["subject_name"]. "</option>";
    }
    echo "</select>";
    echo "<br>";

}


if (isset($_POST["subject"])) {
    setcookie("subject_id", $_POST["subject"], time() + 3600); // expires in 1 hour
}
echo "<button id=\"butt\" onclick=\"location.href='at.html'\">Continue</button>";
echo "</form>";
// Close database connection
mysqli_close($con);
?>
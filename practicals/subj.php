
<script> if (window.history.replaceState) {
    window.history.replaceState(null, '', window.location.href);
}
</script>
<?php session_start();// Check if the user is logged in
  $common_id = mt_rand(1, 1000000);

  // Set the cookie
  setcookie('common_id', $common_id, time() + 18000, '/');
  setcookie('pattern', 'Pattern 0', time() + 18000, '/');
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
  } else { $practicals = 'Practicals';
    include '../eseheader.php';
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
$year_id=isset($_POST["year"]) ? $_POST["year"] : '';
// Create dropdown menus
echo "<head><meta name=\"viewport\" content=\"width=device-width, initial-scale=1\" />
 <link rel=\"stylesheet\" type=\"text/css\" href=\"subj.css\">
 <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css\"></head>";
echo "<form method='POST' id=\"box\">";
echo "<h1><i class='fa-solid fa-flask-vial'></i> Select Subject</h1>";
echo "<p class='sub-note'>Choose Department, Semester, Year, and Subject to continue.</p>";
echo "<div class='field-row'>";
echo "<label for='department'><i class='fa-solid fa-building'></i> Department</label>";
echo "<select name='department' id=\"dep\" onchange='this.form.submit();setdepartmentcookie();'>";
echo "<option value='' >Select a department</option>";
while ($department = mysqli_fetch_array($departments_result, MYSQLI_ASSOC)) {
    $selected = ($department_id == $department["id"]) ? " selected" : "";
    echo "<option value='". $department["id"]. "'" . $selected . ">". $department["department_name"]. "</option>";
}
echo "</select>";
echo "</div>";

echo "<div class='field-row'>";
echo "<label for='sem'><i class='fa-solid fa-calendar-days'></i> Semester</label>";
echo "<select name='semester' id=\"sem\" onchange='this.form.submit()'>";
echo "<option value=''>Select a semester</option>";
while ($semester = mysqli_fetch_array($semesters_result, MYSQLI_ASSOC)) {
    $selected = ($semester_id == $semester["semester_id"]) ? " selected" : "";
    echo "<option value='". $semester["semester_id"]. "'" . $selected . ">". $semester["semester_name"]. "</option>";
}
echo "</select>";
echo "</div>";

echo "<div class='field-row'>";
echo "<label for='year'><i class='fa-solid fa-layer-group'></i> Year</label>";
echo "<select name='year' id='year' onchange='this.form.submit()'>";

// Add a default option
echo "<option value=''>Select a year</option>";

// Fetch distinct years based on selected department and semester
$years_sql = "SELECT DISTINCT year FROM subjectspracticals 
              WHERE department_id='$department_id' AND semester_id='$semester_id'
              ORDER BY CAST(SUBSTRING_INDEX(year, '-', 1) AS UNSIGNED) ASC";
$years_result = mysqli_query($con, $years_sql);

// Loop through the years and create options
while ($year = mysqli_fetch_array($years_result, MYSQLI_ASSOC)) {
    if ($year["year"]!=NULL) {
    // Check if this year is the selected year
    $selected = ($year_id == $year["year"]) ? " selected" : "";
    echo "<option value='". $year["year"]. "'" . $selected . ">". $year["year"]. "</option>";    
    }
    
}

echo "</select>";
echo "</div>";
// Filter subjects based on department and semester
if ($department_id && $semester_id) {
    $subjects_sql = "SELECT * FROM subjectspracticals WHERE department_id = '$department_id' AND semester_id = '$semester_id' AND year='$year_id'";
    $subjects_result = mysqli_query($con, $subjects_sql);

    if (!$subjects_result) {
        die("Subjects query failed: ". mysqli_error($con));
    }
    
    echo "<div class='field-row'>";
    echo "<label for='subject'><i class='fa-solid fa-book'></i> Subject</label>";
    echo "<select name='subject' id='subject'  onchange='this.form.submit()'>";
    echo "<option value='' >Select a subject</option>";
    while ($subject = mysqli_fetch_array($subjects_result, MYSQLI_ASSOC)) {
        if (isset($_POST['subject'])) {
            $selected = ($subject["subject_name"] == $_POST['subject']) ? " selected" : "";
        } else {
            $selected = ""; // or set a default value
        }
        echo "<option value='". $subject["subject_name"]. "'  data-id='" . $subject["subject_id"]. "'". $selected .">". $subject["subject_name"]. "</option>";
    }
    echo "</select>";
    echo "</div>";

}
if (isset($_POST['subject']) && $_POST['subject']!= "") {
// echo "<label id=\"subs\">Year:</label><br>";
// echo "<select name='year' id='year'>";
//     $subject_name = $_POST['subject'];
// $years_sql = "SELECT DISTINCT year FROM subjectyears 
//               WHERE subject_id = (SELECT subject_id FROM subjectspracticals 
//                                   WHERE subject_name = '$subject_name' AND department_id='$department_id')";
//     $years_result = mysqli_query($con, $years_sql);
//     while ($year = mysqli_fetch_array($years_result, MYSQLI_ASSOC)) {
//         echo "<option value='". $year["year"]. "'>". $year["year"]. "</option>";
//     }
    
// echo "</select><br>";
echo "<div class='field-row'>";
echo "<label for='pattern'><i class='fa-solid fa-shapes'></i> Pattern</label>";
echo "<select name='pattern'>";
echo "<option value='Only TW' ". ($pattern == 'Only TW' ? 'selected' : '') .">Only TW</option>";
echo "<option value='With Orals' ". ($pattern == 'With Orals' ? 'selected' : '') .">With Orals</option>";
echo "</select>";
echo "</div>";
echo "<div class='field-row'>";
echo "<label for='assignment'><i class='fa-solid fa-clipboard-check'></i> Assignment</label>";
echo "<select name='assignment'>";
echo "<option value='No'>No</option>";
echo "<option value='Yes'>Yes</option>";
echo "</select>";
echo "</div>";
}




echo "</form>";
echo "<div class='action-row'>";
if (isset($_POST['subject']) && $_POST['subject']!= "") {
echo "<button class='centerbutton primary' onclick=\"setCookiesAndRedirect()\"><i class='fa-solid fa-arrow-right'></i> Continue</button>";
}
echo "<button class=\"centerbutton secondary\" onclick=\"location.href='../user_dashboard.php'\"><i class='fa-solid fa-house'></i> Dashboard</button>";
echo "</div>";

echo "<script>
function setCookiesAndRedirect() {
    
    var subjectSelect = document.getElementById('subject');
    var selectedOption = subjectSelect.options[subjectSelect.selectedIndex];

    if (selectedOption) {
        var subjectId = selectedOption.getAttribute('data-id'); // Get the subject_id from data-id
        document.cookie = 'subject_id=' + subjectId + '; expires=Fri, 31 Dec 9999 23:59:59 GMT;'; // Set subject_id cookie
    }
    var departmentId = document.querySelector('select[name=\"department\"]').value;
    var semesterId = document.querySelector('select[name=\"semester\"]').value;
    var subject = document.getElementById('subject').value;
    var year= document.getElementById('year').value;
    var pattern = document.querySelector('select[name=\"pattern\"]').value;
    var assignment = document.querySelector('select[name=\"assignment\"]').value;
    document.cookie = 'Pattern=' + pattern + '; expires=Fri, 31 Dec 9999 23:59:59 GMT;';
    document.cookie = 'year='+year+';expires=Fri, 31 Dec 9999 23:59:59 GMT;';
    document.cookie = 'semester_id=' + semesterId + '; expires=Fri, 31 Dec 9999 23:59:59 GMT;';
    document.cookie = 'department_name=' + getDepartmentName(departmentId) + '; expires=Fri, 31 Dec 9999 23:59:59 GMT;';
    document.cookie = 'subject_name=' + subject + '; expires=Fri, 31 Dec 9999 23:59:59 GMT;';
    document.cookie = 'department_id=' + departmentId +'; expires=Fri, 31 Dec 9999 23:59:59 GMT;';
    if (assignment == 'Yes') {
     if (pattern == 'Only TW') {
        window.location.href = 'practicalsmain.php?withoutorals=true&&withassgn=true';
    } else if (pattern == 'With Orals') {
        window.location.href = 'practicalsmain.php?withorals=true&&withassgn=true';
}} else{
    if (pattern == 'Only TW') {
        window.location.href = 'practicalsmain.php?withoutorals=true&&withoutassgn=true';
    } else if (pattern == 'With Orals') {
        window.location.href = 'practicalsmain.php?withorals=true&&withoutassgn=true';
}}
    
}

function getDepartmentName(departmentId) {
    var departments = document.querySelector('select[name=\"department\"]').options;
    for (var i = 0; i < departments.length; i++) {
        if (departments[i].value == departmentId) {
            return departments[i].text;
        }
    }
    return '';}
   function setdepartmentcookie(){
 var departmentId = document.querySelector('select[name=\"department\"]').value;
 document.cookie = 'department_id=' + departmentId +'; expires=Fri, 31 Dec 9999 23:59:59 GMT;';}
</script>";}








?>
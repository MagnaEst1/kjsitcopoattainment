<?php
// Connect to database
$conn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coponew");

// Check connection
if (!$conn) {
    die("Connection failed: ". mysqli_connect_error());
}

// Get current username from cookie
$username = $_COOKIE['username'];

// Query to get sessions for current username with subject names, sorted by updated_at
$query = "SELECT DISTINCT e.common_id, e.updated_at, s.subject_name
          FROM entries e
          LEFT JOIN subjects s ON e.subject_id = s.subject_id
          WHERE e.username = '$username'
          ORDER BY e.updated_at DESC";
$result = mysqli_query($conn, $query);


$htmls = '<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" type="text/css" href="edit.css">
</head>';

// Create dropdown menu
$htmls.= "<head> <link rel=\"stylesheet\" type=\"text/css\" href=\"edit.css\"> </head>";
$htmls.= "<body> <h1>Continue from Previous Session<h1>";
$htmls.= "<div class=\"op\">";
$htmls.= "<form method='post'>";
$htmls.= "<label for='common_id' name='common_id'>Choose Session : </label>";
$htmls.= "<select name='common_id' onchange='this.form.submit()'>";
while ($row = mysqli_fetch_assoc($result)) {
    $datetime = date("Y-m-d H:i:s", strtotime($row['updated_at'])); // format the timestamp
    $selected = (isset($_POST['common_id']) && $row['common_id'] == $_POST['common_id']) ? ' selected' : '';
    $subject_label = !empty($row['subject_name']) ? $row['subject_name'] : $row['common_id'];
 // check if this option was previously selected
    $htmls.= "<option value='". $row['common_id']. "'$selected>". $subject_label. " (". $datetime. ")" . "</option>";
}
$htmls.= "</select>";
$htmls.= "<input type='submit' id=\"butt\" value='Submit'>";
$htmls.= "</form>";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $common_id = $_POST['common_id'];

    $query = "SELECT TT1, TT2, A1, A2, IA, ESE, CE, department_id, semester_id, subject_id FROM entries WHERE common_id = '$common_id' AND username = '$username'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    
    if (mysqli_num_rows($result) > 0) {
        // Set cookies
        setcookie("common_id", $common_id);
        setcookie("department_id", $row['department_id']);
        setcookie("semester_id", $row['semester_id']);
        setcookie("subject_id", $row['subject_id']);
        // Get department_name and subject_name
$department_id = $row['department_id'];
$subject_id = $row['subject_id'];
$query = "SELECT department_name FROM departments WHERE id = '$department_id'";
$result = mysqli_query($conn, $query);
$department_name = mysqli_fetch_assoc($result)['department_name'];
$query = "SELECT subject_name,year FROM subjects WHERE subject_id = '$subject_id'";
$result = mysqli_query($conn, $query);
$subject_data = mysqli_fetch_assoc($result);
$subject_name = $subject_data['subject_name'] ?? '';
$year = $subject_data['year'] ?? '';
setcookie("department_name", $department_name);
setcookie("subject_name", $subject_name);

setcookie("year", $year);
        // Display table
        $htmls .= "<table id=\"tab\" border='1'>";
$htmls .= "<tr><th>Column</th><th>Value</th><th>Actions</th></tr>";

$htmls .= "<tr><td><i class='fas fa-pen'></i> TT1</td><td>" . (boolval($row['TT1']) ? "<i class='fas fa-check text-green'></i>" : "") . "</td><td><a href='atmainnew.php'><i class='fas fa-edit'></i> Edit</a></td></tr>";

$htmls .= "<tr><td><i class='fas fa-pen'></i> TT2</td><td>" . (boolval($row['TT2']) ? "<i class='fas fa-check text-green'></i>" : "") . "</td><td><a href='at1mainnew.php'><i class='fas fa-edit'></i> Edit</a></td></tr>";

$htmls .= "<tr><td><i class='fas fa-file-alt'></i> A1</td><td>" . (boolval($row['A1']) ? "<i class='fas fa-check text-green'></i>" : "") . "</td><td><a href='assgn.php'><i class='fas fa-edit'></i> Edit</a></td></tr>";

$htmls .= "<tr><td><i class='fas fa-file-alt'></i> A2</td><td>" . (boolval($row['A2']) ? "<i class='fas fa-check text-green'></i>" : "") . "</td><td><a href='assgn1.php'><i class='fas fa-edit'></i> Edit</a></td></tr>";

$htmls .= "<tr><td><i class='fas fa-clipboard-check'></i> IA</td><td>" . (boolval($row['IA']) ? "<i class='fas fa-check text-green'></i>" : "") . "</td><td><a href='ia.php'><i class='fas fa-edit'></i> Edit</a></td></tr>";

$htmls .= "<tr><td><i class='fas fa-graduation-cap'></i> ESE</td><td>" . (boolval($row['ESE']) ? "<i class='fas fa-check text-green'></i>" : "") . "</td><td><a href='eseq.php'><i class='fas fa-edit'></i> Edit</a></td></tr>";

$htmls .= "<tr><td><i class='fas fa-award'></i> CE</td><td>" . (boolval($row['CE']) ? "<i class='fas fa-check text-green'></i>" : "") . "</td><td><a href='coursemain.php'><i class='fas fa-edit'></i> Edit</a></td></tr>";

$htmls .= "</table>";

    } else {
        $htmls.= "No data found for common_id: $common_id";
        
    }
}

$htmls.= "<button id=\"butt\" onclick=\"history.go(-1)\">Back</button>";
$htmls.= "</div>";
echo $htmls;
// Close connection
mysqli_close($conn);
?>
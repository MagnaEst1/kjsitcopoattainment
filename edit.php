<?php
// Connect to database
$conn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coponew");

// Check connection
if (!$conn) {
    die("Connection failed: ". mysqli_connect_error());
}

// Get current username from cookie
$username = $_COOKIE['username'];

// Query to get common_id values for current username, sorted by updated_at
$query = "SELECT DISTINCT common_id, updated_at FROM entries WHERE username = '$username' ORDER BY updated_at DESC";
$result = mysqli_query($conn, $query);

// Create dropdown menu
echo "<head> <link rel=\"stylesheet\" type=\"text/css\" href=\"edit.css\"> </head>";
echo "<body> <h1>Continue from Previous Session<h1>";
echo "<div class=\"op\">";
echo "<form method='post'>";
echo "<label for='common_id' name='common_id'>Choose Session : </label>";
echo "<select name='common_id' onchange='this.form.submit()'>";
while ($row = mysqli_fetch_assoc($result)) {
    $datetime = date("Y-m-d H:i:s", strtotime($row['updated_at'])); // format the timestamp
    $selected = ($row['common_id'] == $_POST['common_id']) ? ' selected' : ''; // check if this option was previously selected
    echo "<option value='". $row['common_id']. "'$selected>". $row['common_id']. " (". $datetime. ")" . "</option>";
}
echo "</select>";
echo "<input type='submit' id=\"butt\" value='Submit'>";
echo "</form>";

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
$subject_name = mysqli_fetch_assoc($result)['subject_name'];
$result = mysqli_query($conn, $query);
$year = mysqli_fetch_assoc($result)['year'];
setcookie("department_name", $department_name);
setcookie("subject_name", $subject_name);

setcookie("year", $year);
        // Display table
        echo "<table id=\"tab\" border='1'>";
        echo "<tr><th>Column</th><th>Value</th><th>Actions</th></tr>";
        echo "<tr><td>TT1</td><td>". (boolval($row['TT1'])? "&#10004;" : ""). "</td><td><a href='atmainnew.php'>Edit</a></td></tr>";
        echo "<tr><td>TT2</td><td>". (boolval($row['TT2'])? "&#10004;" : ""). "</td><td><a href='at1mainnew.php'>Edit</a></td></tr>";
        echo "<tr><td>A1</td><td>". (boolval($row['A1'])? "&#10004;" : ""). "</td><td><a href='assgn.php'>Edit</a></td></tr>";
        echo "<tr><td>A2</td><td>". (boolval($row['A2'])? "&#10004;" : ""). "</td><td><a href='assgn1.php'>Edit</a></td></tr>";
        echo "<tr><td>IA</td><td>". (boolval($row['IA'])? "&#10004;" : ""). "</td><td><a href='ia.php'>Edit</a></td></tr>";
        echo "<tr><td>ESE</td><td>". (boolval($row['ESE'])? "&#10004;" : ""). "</td><td><a href='eseq/ese.php'>Edit</a></td></tr>";
        echo "<tr><td>CE</td><td>". (boolval($row['CE'])? "&#10004;" : ""). "</td><td><a href='coursemain.php'>Edit</a></td></tr>";
        echo "</table>";
    } else {
        echo "No data found for common_id: $common_id";
        
    }
}

echo "<button id=\"butt\" onclick=\"history.go(-1)\">Back</button>";
echo "</div>";
// Close connection
mysqli_close($conn);
?>
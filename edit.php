<?php
// Connect to database
$conn = mysqli_connect("localhost", "root", "magnathegreat", "ngs1");

// Check connection
if (!$conn) {
    die("Connection failed: ". mysqli_connect_error());
}

// Query to get all common_id values
$query = "SELECT DISTINCT common_id FROM entries";
$result = mysqli_query($conn, $query);

// Create dropdown menu
echo "<form method='post'>";
echo "<select name='common_id'>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<option value='". $row['common_id']. "'>". $row['common_id']. "</option>";
}
echo "</select>";
echo "<input type='submit' value='Submit'>";
echo "</form>";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $common_id = $_POST['common_id'];

    $query = "SELECT TT1, TT2, A1, A2, IA, ESE, CE, department_id, semester_id, subject_id, username FROM entries WHERE common_id = '$common_id'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    
    if (mysqli_num_rows($result) > 0) {
        // Check if username matches the cookie
        if ($row['username'] == $_COOKIE['username']) {
            // Set cookies
            setcookie("common_id", $common_id);
            setcookie("department_id", $row['department_id']);
            setcookie("semester_id", $row['semester_id']);
            setcookie("subject_id", $row['subject_id']);

            // Display table
            echo "<table border='1'>";
            echo "<tr><th>Column</th><th>Value</th><th>Actions</th></tr>";
            echo "<tr><td>TT1</td><td>". (boolval($row['TT1'])? "&#10004;" : ""). "</td><td><a href='name.php'>Edit</a></td></tr>";
            echo "<tr><td>TT2</td><td>". (boolval($row['TT2'])? "&#10004;" : ""). "</td><td><a href='name.php'>Edit</a></td></tr>";
            echo "<tr><td>A1</td><td>". (boolval($row['A1'])? "&#10004;" : ""). "</td><td><a href='name.php'>Edit</a></td></tr>";
            echo "<tr><td>A2</td><td>". (boolval($row['A2'])? "&#10004;" : ""). "</td><td><a href='name.php'>Edit</a></td></tr>";
            echo "<tr><td>IA</td><td>". (boolval($row['IA'])? "&#10004;" : ""). "</td><td><a href='name.php'>Edit</a></td></tr>";
            echo "<tr><td>ESE</td><td>". (boolval($row['ESE'])? "&#10004;" : ""). "</td><td><a href='name.php'>Edit</a></td></tr>";
            echo "<tr><td>CE</td><td>". (boolval($row['CE'])? "&#10004;" : ""). "</td><td><a href='name.php'>Edit</a></td></tr>";
            echo "</table>";
        } else {
            echo "You do not have permission to view this data.";
        }
    } else {
        echo "No data found for common_id: $common_id";
    }
}

// Close connection
mysqli_close($conn);
?>
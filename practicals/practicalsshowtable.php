<script> if (window.history.replaceState) {
    window.history.replaceState(null, '', window.location.href);
}
</script>
<?php
// Configuration
$db_host = 'localhost';
$db_username = 'coporoot';
$db_password = 'ouT5sHs4UbBAKG6';
$db_name = 'coposave_data';

// Connect to database
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if common_id is set
if (!isset($_GET['common_id'])) {
    echo "No common ID specified.";
    exit;
}

// Get common_id from URL
$common_id = $_GET['common_id'];

// Get username from cookie
$username = $_COOKIE['username'];

// SQL query to select data
$sql = "SELECT * FROM experiments WHERE common_id = '$common_id' AND username = '$username'";

// Execute query
$result = $conn->query($sql);

// Check if there are results
if ($result->num_rows > 0) {
    // Create table
    echo "<head><link rel=\"stylesheet\" type=\"text/css\" href=\"prac.css\"</head>";
    echo "<body> <h1>Showing Previous Data</h1>";
    echo "<div class=\"op\">";
    echo "<table id=\"tab\" border='1'>";
    echo "<tr>";
    echo "<th>Experiment</th>";
    echo "<th>LO1</th>";
    echo "<th>LO2</th>";
    echo "<th>LO3</th>";
    echo "<th>LO4</th>";
    echo "<th>LO5</th>";
    echo "<th>LO6</th>";
    echo "</tr>";

    // Loop through results
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["experiment_id"] . "</td>";
        echo "<td>" . $row["lo1"] . "</td>";
        echo "<td>" . $row["lo2"] . "</td>";
        echo "<td>" . $row["lo3"] . "</td>";
        echo "<td>" . $row["lo4"] . "</td>";
        echo "<td>" . $row["lo5"] . "</td>";
        echo "<td>" . $row["lo6"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No results found or you do not have permission to view this data";
}

echo "<br><br>";
echo "<button onclick=\"location.href='../user_dashboard.php'\" id=\"butt\">Continue</button>";
echo " ";
echo "<button id=\"butt\" onclick=\"history.go(-1);\">Back</button>";
echo "</div>";
echo "</body>";

// Close connection
$conn->close();
?>
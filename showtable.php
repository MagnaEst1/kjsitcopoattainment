<?php
$conn = mysqli_connect("localhost", "root", "magnathegreat", "save_data");
$common_id = $_COOKIE['common_id'];
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
session_start();// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    // Redirect to login page if not logged in
    header('Location: login.html');
    exit;
}else {


if (isset($_GET['run_query'])) {
    $query = "UPDATE co_levels t
              JOIN (
                SELECT ID,
                AVG(val) AS avg_val
                FROM (
                  SELECT ID, TT1_Level AS val FROM co_levels WHERE TT1_Level IS NOT NULL AND TT1_Level <> '' UNION ALL
                  SELECT ID, TT2_Level FROM co_levels WHERE TT2_Level IS NOT NULL AND TT2_Level <> '' UNION ALL
                  SELECT ID, Assignment FROM co_levels WHERE Assignment IS NOT NULL AND Assignment <> '' UNION ALL
                  SELECT ID, IA FROM co_levels WHERE IA IS NOT NULL AND IA <> ''
                ) AS subquery
                GROUP BY ID
              ) AS avg_table
              ON t.ID = avg_table.ID
              SET t.avg_row = avg_table.avg_val";
    mysqli_query($conn, $query);
    $query = " UPDATE co_levelsese t
    JOIN (
      SELECT ID,
      AVG(val) AS avg_val
      FROM (
        SELECT ID, ESEQ1 AS val FROM co_levelsese WHERE ESEQ1 IS NOT NULL AND ESEQ1 <> '' UNION ALL
        SELECT ID, ESEQ2 FROM co_levelsese WHERE ESEQ2 IS NOT NULL AND ESEQ2 <> '' UNION ALL
        SELECT ID, ESEQ3 FROM co_levelsese WHERE ESEQ3 IS NOT NULL AND ESEQ3 <> '' UNION ALL
        SELECT ID, ESEQ4 FROM co_levelsese WHERE ESEQ4 IS NOT NULL AND ESEQ4 <> ''
      ) AS subquery
      GROUP BY ID
    ) AS avg_table
    ON t.ID = avg_table.ID
    SET t.avg_row = avg_table.avg_val;
    ";
    mysqli_query($conn, $query);
  }
// Get all unique Common_ID values from the table
$sql = "SELECT DISTINCT Common_ID, Attained_Date FROM co_levels";
$result = mysqli_query($conn, $sql);

echo "<head> <link rel=\"stylesheet\" href=\"showtab.css\"></head>";
// Create a dropdown menu with the Common_ID values and Attained_Dates
echo "<form method='post'>";
echo "<div class=\"container\">";
/*echo "<select name='common_id' onchange='this.form.submit()'>";
while ($row = mysqli_fetch_assoc($result)) {
    $selected = ($row['Common_ID'] == $common_id) ? 'selected' : '';
    echo "<option value='" . $row['Common_ID'] . "' $selected>" . $row['Common_ID'] . " (" . $row['Attained_Date'] . ")</option>";
}
echo "</select>";
echo "<input id=\"inbutt\" type='submit' value='Show columns'>";
*/echo "</form>";

// If the form is submitted, show the columns for the selected Common_ID
if (isset($_POST['common_id'])|| isset($_GET['common_id'])) {
    $common_id=0;
    if (isset($_GET['common_id'])) {
        $common_id = $_GET['common_id'];
    }
    if (isset($_POST['common_id'])){$common_id = $_POST['common_id'];}
    
    $sql = "SELECT * FROM co_levels WHERE Common_ID = '$common_id'";
    $result = mysqli_query($conn, $sql);

    $sql_ese = "SELECT * FROM co_levelsese WHERE Common_ID = '$common_id'";
    $result_ese = mysqli_query($conn, $sql_ese);

    // Show the columns for the selected Common_ID
    echo "<br>";
    echo "<table id=\"tab\" border='1'>";
    echo "<tr>";
    echo "<th>CO</th>";
    echo "<th>TT1_Level</th>";
    echo "<th>TT2_Level</th>";
    echo "<th>Assignment</th>";
    echo "<th>IA</th>";
    echo "<th>Continuous Average</th>";
    echo "<th>Average ESE</th>";
    echo "<th>Course Exit</th>";
    echo "<th>CO Attainment</th>";
    echo "<th>Date</th>"; // Add Attained Date column
    // Add more columns as needed
    echo "</tr>";
    $sum_ce = 0;
$count_ce = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        $row_ese = mysqli_fetch_assoc($result_ese);
        echo "<tr>";
        echo "<td>" . $row['CO'] . "</td>";
        echo "<td>" . $row['TT1_Level'] . "</td>";
        echo "<td>" . $row['TT2_Level'] . "</td>";
        echo "<td>" . $row['Assignment'] . "</td>";
        echo "<td>" . $row['IA'] . "</td>";
        echo "<td>" . $row['avg_row'] . "</td>";
        echo "<td>" . $row_ese['avg_row'] . "</td>";
        
        echo "<td>" . number_format($row['CE'], 2) . "</td>";
        if ($row['CE'] != '') {
          $sum_ce += $row['CE'];
          $count_ce++;
      }
      $weighted_average = (0.4 * $row['avg_row'] + 0.6 * $row_ese['avg_row'])*0.8 + (0.2 * $row['CE']);
      echo "<td>" . number_format($weighted_average, 2) . "</td>"; // Added this line
    
        echo "<td>" . $row_ese['Attained_Date'] . "</td>";
        echo "</tr>";
        
    }
    
    echo "</table><br>";
    
    $query = "SELECT avg_row FROM co_levels WHERE common_id = '$common_id'";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }
    
    $sum = 0;
    $count = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        $sum += $row['avg_row'];
        $count++;
    }
    if ($count > 0) {
        $average = $sum / $count;
        echo "The average of the Term Tests, Assignment, IA is: ". number_format($average, 2). "<br> <br>";
    } else {
        echo "No data available to calculate average.";
    }
    
    
}



$avg_tt=$average;
$query = "SELECT avg_row FROM co_levelsese WHERE common_id = '$common_id'";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$sum = 0;
$count = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $sum += $row['avg_row'];
    $count++;
}

if ($count > 0) {
    $average = $sum / $count;
    echo "The average of the End Sem Exam is: ". number_format($average, 2). "<br><br>";
} else {
    echo "No data available to calculate average.";
}
$avg_ese=$average;

$average=(0.4*$avg_tt+0.6*$avg_ese);
echo "The Average Direct Attainment is: ". number_format($average, 2). "<br>";
if ($count_ce > 0) {
  $ceaverage = $sum_ce / $count_ce;
  echo "The average of the CE is: ". number_format($ceaverage, 2). "<br> <br>";
} else {
  echo "No data available to calculate average.";
}
$daverage=(0.8*$average+0.2*$ceaverage);
echo "The Total Attainment is: ". number_format($daverage, 2). "<br>";
echo "</div>";
echo "<button id=\"butt\" onclick=\"location.href='user_dashboard.php'\">Continue</button>";
mysqli_close($conn);

// Configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = 'magnathegreat';
$db_name = 'ngs1';

// Connect to database
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get cookie values
$common_id = $_COOKIE['common_id'];
$subject_name = $_COOKIE['subject_name'];
$username = $_COOKIE['username'];
$department_name = $_COOKIE['department_name'];

$query = "CREATE TABLE IF NOT EXISTS `user_data` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `common_id` varchar(255) NOT NULL UNIQUE,
    `username` varchar(255) NOT NULL,
    `subject_name` varchar(255) NOT NULL,
    `department_name` varchar(255) NOT NULL,
    `avg_tt` float NOT NULL,
    `avg_ese` float NOT NULL,
    `average` float NOT NULL,
    PRIMARY KEY (`id`),
    KEY `username` (`username`),
    KEY `subject_name` (`subject_name`),
    KEY `department_name` (`department_name`),
    CONSTRAINT `user_data_ibfk_1` FOREIGN KEY (`username`) REFERENCES `users` (`username`),
    CONSTRAINT `user_data_ibfk_2` FOREIGN KEY (`subject_name`) REFERENCES `subjects` (`subject_name`),
    CONSTRAINT `user_data_ibfk_3` FOREIGN KEY (`department_name`) REFERENCES `departments` (`department_name`)
  )";
  
  $conn->query($query);

// Check if common_id exists
$query = "SELECT * FROM `user_data` WHERE `common_id` = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $common_id);
$stmt->execute();
$result = $stmt->get_result();
if (isset($_GET['save'])) {
   
if ($result->num_rows > 0) {
  // Update existing entry
  $query = "UPDATE `user_data` SET `username` = ?, `subject_name` = ?, `department_name` = ?, `avg_tt` = ?, `avg_ese` = ?, `average` = ? WHERE `common_id` = ?";
  $stmt = $conn->prepare($query);
  $stmt->bind_param("sssssss", $username, $subject_name, $department_name, $avg_tt, $avg_ese, $daverage, $common_id);
  $stmt->execute();
} else {
  // Insert new entry
  $query = "INSERT INTO `user_data` (`common_id`, `username`, `subject_name`, `department_name`, `avg_tt`, `avg_ese`, `average`) VALUES (?, ?, ?, ?, ?, ?, ?)";
  $stmt = $conn->prepare($query);
  $stmt->bind_param("sssssss", $common_id, $username, $subject_name, $department_name, $avg_tt, $avg_ese, $daverage);
  $stmt->execute();
}}
// Close connection
$conn->close();
}

if (!isset($_GET['save'])) {
    
$subject_name = 0;
$department_name = 0;

}
?>
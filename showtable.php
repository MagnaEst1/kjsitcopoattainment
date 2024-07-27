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

// Create a dropdown menu with the Common_ID values and Attained_Dates
echo "<form method='post'>";
echo "<select name='common_id' onchange='this.form.submit()'>";
while ($row = mysqli_fetch_assoc($result)) {
    $selected = ($row['Common_ID'] == $common_id) ? 'selected' : '';
    echo "<option value='" . $row['Common_ID'] . "' $selected>" . $row['Common_ID'] . " (" . $row['Attained_Date'] . ")</option>";
}
echo "</select>";
echo "<input type='submit' value='Show columns'>";
echo "</form>";

// If the form is submitted, show the columns for the selected Common_ID
if (isset($_POST['common_id'])) {
    $common_id = $_POST['common_id'];
    $sql = "SELECT * FROM co_levels WHERE Common_ID = '$common_id'";
    $result = mysqli_query($conn, $sql);

    $sql_ese = "SELECT * FROM co_levelsese WHERE Common_ID = '$common_id'";
    $result_ese = mysqli_query($conn, $sql_ese);

    // Show the columns for the selected Common_ID
    echo "<table border='1'>";
    echo "<tr>";
    echo "<th>CO</th>";
    echo "<th>TT1_Level</th>";
    echo "<th>TT2_Level</th>";
    echo "<th>Assignment</th>";
    echo "<th>IA</th>";
    echo "<th>Average TT</th>";
    echo "<th>Average ESE</th>";
    echo "<th>Date</th>"; // Add Attained Date column
    // Add more columns as needed
    echo "</tr>";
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
        echo "<td>" . $row_ese['Attained_Date'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";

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
        echo "The average of the TT, Assgn, IA is: ". number_format($average, 2). " <br>";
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
    echo "The average of the ESE is: ". number_format($average, 2). "<br>";
} else {
    echo "No data available to calculate average.";
}
$avg_ese=$average;

$average=(0.4*$avg_tt+0.6*$avg_ese);
echo "The average direct attainment is: ". number_format($average, 2). "<br>";
echo "<button onclick=\"location.href='.php'\">Continue</button>";
mysqli_close($conn);
}
?>
<?php
  session_start();// Check if the user is logged in
  
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
}


  else{
    include 'eseheader.php';?>
 <head> <link rel="stylesheet" type="text/css" href="potable.css"></head><style>
  #potable {
    border-collapse: collapse;
    table-layout: fixed;
  }
  #potable th, #potable td {
    border: 1px solid #ccc;
    
  }
  input{
    border: 0px;
    -moz-appearance: textfield;
    width: 25px;
  }
  input::-webkit-outer-spin-button, input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
</style>
<?php
// Configuration
$db_host = 'localhost';
$db_username = 'coporoot';
$db_password = 'ouT5sHs4UbBAKG6';
$db_name = 'coposave_data';

// Create connection
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$common_id=$_GET['common_id'];
// Retrieve data from database
$query = "SELECT * FROM co_pso_data WHERE commonid = '$common_id'";
$result = $conn->query($query);

// Display data in a table
if ($result->num_rows > 0) {
    echo "<div class=\"op\">";
    echo "<table class=\"tab\" border='1' id='potable'>";
    echo "<tr>";
    echo "<th>CO</th>";
    for ($i = 1; $i <= 12; $i++) {
        echo "<th>PO$i</th>";
    }
    for ($i = 1; $i <= 3; $i++) {
        echo "<th>PSO$i</th>";
    }
    echo "<th>Sum</th>";
    echo "</tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["co"] . "</td>";
        for ($i = 1; $i <= 12; $i++) {
            echo "<td>" . $row["po$i"] . "</td>";
        }
        for ($i = 1; $i <= 3; $i++) {
            echo "<td>" . $row["pso$i"] . "</td>";
        }
        echo "<td>" . $row["sum"] . "</td>";
        echo "</tr>";
    }
    // Add a row for the sums
    echo "<tr>";
    echo "<td>Sum</td>";
    $poSums = array();
    for ($i = 1; $i <= 12; $i++) {
        $poSum = 0;
        $result->data_seek(0);
        while ($row = $result->fetch_assoc()) {
            $poSum += $row["po$i"];
        }
        echo "<td>$poSum</td>";
        $poSums[] = $poSum;
    }
    $psoSums = array();
    for ($i = 1; $i <= 3; $i++) {
        $psoSum = 0;
        $result->data_seek(0);
        while ($row = $result->fetch_assoc()) {
            $psoSum += $row["pso$i"];
        }
        echo "<td>$psoSum</td>";
        $psoSums[] = $psoSum;
    }
    $totalSum = array_sum($poSums) + array_sum($psoSums);
    echo "<td>$totalSum</td>";
    echo "</tr>";

    echo "</table>";
    if (isset($_GET['view'])) { 
        echo "<br><button id=\"butt\" onclick=\"location.href='added.php'\">Back to Dashboard</button>";
    }
    else{
        echo "<br><button id=\"butt\" onclick=\"location.href='user_dashboard.php'\">Continue</button>";
    }
} else {
    echo "No data found.";
}

// Close the connection
$conn->close();
}
?></div>
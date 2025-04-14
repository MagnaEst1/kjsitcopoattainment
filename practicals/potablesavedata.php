<script> if (window.history.replaceState) {
    window.history.replaceState(null, '', window.location.href);
}
</script>
<?php
  session_start();// Check if the user is logged in
  
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
}


  else{$dashboard = 'Practicals';include '../eseheader.php';
    ?>
 <head> <link rel="stylesheet" type="text/css" href="../potable.css"></head><style>body{padding: 0;}</style><style>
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
    $commonid = $_GET['common_id'];

    // Connect to the database
    $servername = "localhost";
    $username = "coporoot";
    $password = "ouT5sHs4UbBAKG6";
    $dbname = "coposave_data";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Query to get the CurrentYr attainment
    $sql = "SELECT 
            CASE 
                WHEN O_LO IS NOT NULL THEN (Avg_LO1 * 0.4 + O_LO * 0.6) 
                ELSE Avg_LO1 
            END AS Calculated_LO1,
            CASE 
                WHEN O_LO IS NOT NULL THEN (Avg_LO2 * 0.4 + O_LO * 0.6) 
                ELSE Avg_LO2 
            END AS Calculated_LO2,
            CASE 
                WHEN O_LO IS NOT NULL THEN (Avg_LO3 * 0.4 + O_LO * 0.6) 
                ELSE Avg_LO3 
            END AS Calculated_LO3,
            CASE 
                WHEN O_LO IS NOT NULL THEN (Avg_LO4 * 0.4 + O_LO * 0.6) 
                ELSE Avg_LO4 
            END AS Calculated_LO4,
            CASE 
                WHEN O_LO IS NOT NULL THEN (Avg_LO5 * 0.4 + O_LO * 0.6) 
                ELSE Avg_LO5 
            END AS Calculated_LO5,
            CASE 
                WHEN O_LO IS NOT NULL THEN (Avg_LO6 * 0.4 + O_LO * 0.6) 
                ELSE Avg_LO6 
            END AS Calculated_LO6
        FROM practicals 
        WHERE common_id='" . $commonid . "'";
$result = $conn->query($sql);

$currentYrAttainment = array();
if ($result->num_rows > 0) {
    // Fetch the first row from the result set
    $row = $result->fetch_assoc(); // Fetch the row here

    for ($i = 1; $i <= 6; $i++) {
        // Construct the key for the learning outcome
        $loKey = "LO" . $i; // This will be "LO1", "LO2", ..., "LO6"
        $calculatedKey = "Calculated_LO" . $i; // This will be "Calculated_LO1", "Calculated_LO2", ..., "Calculated_LO6"
        
        // Assign the calculated value to the currentYrAttainment array
        $currentYrAttainment[$loKey] = $row[$calculatedKey];
    }
    
   
    } else {
        echo "No results found";
        $currentYrAttainment = array();
        for ($i = 1; $i <= 6; $i++) {
            $currentYrAttainment["LO$i"] = 0;
        }}
    
// Configuration
$db_host = 'localhost';
$db_username = 'coporoot';
$db_password = 'ouT5sHs4UbBAKG6';
$db_name = 'coposave_data';

function determineLevel($percentage, $upperRange, $lowerRange) {
    if ($percentage >= $upperRange) {
        return 3;
    } elseif ($lowerRange <= $percentage && $percentage < $upperRange) {
        return 2;
    } else {
        return 1;
    }
}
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
    

    if (isset($_GET['att'])) {
        echo "<h1>PO Attainment Levels</h1>";
    } else{
        echo "<h1>PO Attainment</h1>";
    }
    echo "<div class=\"op\">";
    echo "<table class=\"tab\" border='1' id='potable'>";
    echo "<tr>";
    echo "<th>LO</th>";
    echo "<th style=\"width: 10%;\">Attainment</th>";
    for ($i = 1; $i <= 12; $i++) {
        echo "<th>PO$i</th>";
    }
    for ($i = 1; $i <= 3; $i++) {
        echo "<th>PSO$i</th>";
    }
    //echo "<th>Sum</th>";
    echo "</tr>";
    
    $j=0;
    while ($row = $result->fetch_assoc()) {
        $j++;
        echo "<tr>";
        echo "<td>" . $row["co"] . "</td>";
        echo "<td>" . number_format($currentYrAttainment["LO$j"],2) . "</td>";
        for ($i = 1; $i <= 12; $i++) {
            if ($row["sum"] == 0||$row["po$i"]==0) {
                echo "<td>0</td>";
            }else{ 
                if (isset($_GET['att'])) {
                    echo "<td>" .determineLevel(($row["po$i"]*100 /  $row["sum"]),40,25). "</td>";
                } else{
                echo "<td>" .number_format(($currentYrAttainment["LO$j"]*determineLevel(($row["po$i"]*100 /  $row["sum"]),40,25))/3,2) . "</td>";
            }}
            
           
        }
        for ($i = 1; $i <= 3; $i++) {
            if ($row["sum"] == 0||$row["pso$i"]==0) {
                echo "<td>0</td>";
            }else{ 
                if (isset($_GET['att'])) {
                    echo "<td>" .determineLevel(($row["pso$i"]*100 /  $row["sum"]),40,25). "</td>";
                } 
                else{
                echo "<td>" . number_format(($currentYrAttainment["LO$j"]*determineLevel(($row["pso$i"]*100 /  $row["sum"]),40,25))/3,2) . "</td>";
            }}
        }
        echo "</tr>";
    }
   /* // Add a row for the sums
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
*/
    echo "</table>";
    if (isset($_GET['view'])) { 
        echo "<br><br><button id=\"butt\" onclick=\"history.go(-1)\">Back</button>";
    }
    if (!isset($_GET['view'])&&!isset($_GET['att'])){
        echo "<br><button id=\"butt\" onclick=\"location.href='../user_dashboard.php'\">Continue</button>";
        echo "<br><br><button id=\"butt\" onclick=\"history.go(-1)\">Back</button>";
    }
    if (isset($_GET['att'])) {
        echo "<br><button id=\"butt\" onclick=\"location.href='potablesavedata.php?common_id=$commonid'\">Continue</button>";
        echo "<br><br><button id=\"butt\" onclick=\"history.go(-1)\">Back</button>";
    } 
    
} else {
    echo "No data found.";
}

// Close the connection
$conn->close();
}
?></div>
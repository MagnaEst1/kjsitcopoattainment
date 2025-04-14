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


  else{$dashboard = 'Indirect';include 'eseheader.php';
    ?>
 <head> <link rel="stylesheet" type="text/css" href="potable.css"></head><style>body{padding: 0;}</style><style>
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
    $sql = "SELECT CO, levels AS CurrentYr FROM indirect WHERE common_id = '$commonid' AND CO IN ('CO1', 'CO2', 'CO3', 'CO4', 'CO5', 'CO6')";

    // Execute the query
    $result = $conn->query($sql);

    // Check if there are any results
    if ($result->num_rows > 0) {
        // Initialize an empty array to store the CurrentYr attainment
        $currentYrAttainment = array(
            "CO1" => 0,
            "CO2" => 0,
            "CO3" => 0,
            "CO4" => 0,
            "CO5" => 0,
            "CO6" => 0
        );
        

        // Loop through the results and store the CurrentYr attainment in the array
        while($row = $result->fetch_assoc()) {
            $currentYrAttainment[$row["CO"]] = $row["CurrentYr"];
        }

        // Close the connection
        
    } else {
        echo "No results found";
        $currentYrAttainment = array();
        for ($i = 1; $i <= 6; $i++) {
            $currentYrAttainment["CO$i"] = 0;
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
    echo "<th>CO</th>";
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
        echo "<td>" . number_format($currentYrAttainment["CO$j"],2) . "</td>";
        for ($i = 1; $i <= 12; $i++) {
            if ($row["sum"] == 0||$row["po$i"]==0) {
                echo "<td>0</td>";
            }else{ 
                if (isset($_GET['att'])) {
                    echo "<td>" .determineLevel(($row["po$i"]*100 /  $row["sum"]),40,25). "</td>";
                } else{
                echo "<td>" .number_format(($currentYrAttainment["CO$j"]*determineLevel(($row["po$i"]*100 /  $row["sum"]),40,25))/3,2) . "</td>";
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
                echo "<td>" . number_format(($currentYrAttainment["CO$j"]*determineLevel(($row["pso$i"]*100 /  $row["sum"]),40,25))/3,2) . "</td>";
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
        echo "<br><button id=\"butt\" onclick=\"location.href='user_dashboard.php'\">Back to Dashboard</button>";
    }
    if (!isset($_GET['view'])&&!isset($_GET['att'])){
        echo "<br><button id=\"butt\" onclick=\"location.href='user_dashboard.php'\">Continue</button>";
        echo "<br><br><button id=\"butt\" onclick=\"history.go(-1)\">Back</button>";
    }
    if (isset($_GET['att'])) {
        echo "<br><button id=\"butt\" onclick=\"location.href='indirectpotablesavedata.php?common_id=$commonid'\">Continue</button>";
        echo "<br><br><button id=\"butt\" onclick=\"history.go(-1)\">Back</button>";
    } 
    
} else {
    echo "No data found.";
}

// Close the connection
$conn->close();
}
?></div>
<?php $conn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coposave_data");
function determineLevel($percentage, $upperRange, $lowerRange) {
    if ($percentage >= $upperRange) {
        return 3;
    } elseif ($lowerRange <= $percentage && $percentage < $upperRange) {
        return 2;
    } else {
        return 1;
    }
}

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
    echo "<table id=\"tab\" border='1'>";?>
    <tr>
    <th colspan=9>ISE</th>
    <th rowspan=3>ESE</th>
    <th rowspan=3>CO Attainment</th>
    </tr>
    <tr><th></th>
    <th colspan=4>Direct</th>
    <th colspan=3>Indirect</th>
    <th rowspan=2>Average</th>
    </tr>
    <?php
    echo "<tr>";
    echo "<th>CO</th>";
    echo "<th>TT1_Level</th>";
    echo "<th>TT2_Level</th>";
    echo "<th>IA</th>";
    echo "<th>Average TTIA</th>";
    echo "<th>Assignment</th>";
    echo "<th>Course Exit</th>";
    echo "<th>Average AssgnCE</th>";
    //echo "<th>Average</th>";
    //echo "<th>ESE</th>";
    //echo "<th>CO Attainment</th>";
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
        echo "<td>" . $row['IA'] . "</td>";
        echo "<td>" . $row['avg_row'] . "</td>";
        
        echo "<td>" . $row['Assignment'] . "</td>";
        echo "<td>" . number_format($row['CE'], 2) . "</td>";
        if ($row['CE'] != '') {
          $sum_ce += $row['CE'];
          $count_ce++;
      }
      if ($row['Assignment'] == '') {
        echo"<td>".(0.2 * $row['CE'])."</td>";
        $avg_assgnce=(0.2 * $row['CE']);
    }
    else{
      echo"<td>".((0.1 * $row['CE'])+(0.1 * $row['Assignment']))."</td>";
      $avg_assgnce=((0.1 * $row['CE'])+(0.1 * $row['Assignment']));
    }
      echo"<td>".((0.8*$row['avg_row'])+$avg_assgnce)."</td>";
      $avg_ttassgn=((0.8*$row['avg_row'])+$avg_assgnce);
      echo "<td>" . $row_ese['avg_row'] . "</td>";
      $weighted_average = (0.4 * $avg_ttassgn + 0.6 * $row_ese['avg_row']);
      echo "<td>" . number_format($weighted_average, 2) . "</td>"; // Added this line
      
        echo "</tr>";
        
    }
    echo "</table><br>";
    
    // Query to get the attainment data
    $sql = "SELECT co, prevyr_attainment, current_attainment, reason FROM attainment_data WHERE commonid = '$common_id'";

    // Execute the query
    $result = $conn->query($sql);

    // Check if there are any results
    if ($result->num_rows > 0) {
        // Initialize an empty array to store the attainment data
        $attainmentData = array();

        // Loop through the results and store the attainment data in the array
        while($row = $result->fetch_assoc()) {
            $attainmentData[$row["co"]] = array(
                "PrevYrAttainment" => $row["prevyr_attainment"],
                "CurrentAttainment" => $row["current_attainment"],
                "Reason" => $row["reason"]
            );
        }

        

        // Display the data
        ?>
         <?php
        echo "";
        echo "<table class=\"tab\" border='1'>";
        echo "<tr><th>CO</th><th>Prev Yr Attainment</th><th>Current Attainment</th><th>Reason</th></tr>";
        foreach ($attainmentData as $co => $data) {
            echo "<tr><td>$co</td><td>{$data['PrevYrAttainment']}</td><td>{$data['CurrentAttainment']}</td><td>{$data['Reason']}</td></tr>";
        }
        echo "</table><br>";
    } else {
        echo "No results found";
    }
 // Query to get the CurrentYr attainment
 $sql = "SELECT CO, attainment AS CurrentYr FROM coattainment WHERE commonid = '$common_id' AND CO IN ('CO1', 'CO2', 'CO3', 'CO4', 'CO5', 'CO6')";

 // Execute the query
 $result = $conn->query($sql);

 // Check if there are any results
 if ($result->num_rows > 0) {
     // Initialize an empty array to store the CurrentYr attainment
     $currentYrAttainment = array();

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
// Retrieve data from database
$query = "SELECT * FROM co_pso_data WHERE commonid = '$common_id'";
$result = $conn->query($query);

// Display data in a table
if ($result->num_rows > 0) {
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
}
    echo "</table>";
} else {
    echo "Commonid is not set";
}


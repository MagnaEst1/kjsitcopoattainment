
<script> if (window.history.replaceState) {
    window.history.replaceState(null, '', window.location.href);
}
</script>
<?php
$conn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coposave_data");
$common_id = $_COOKIE['common_id'];
$commonid = $_COOKIE['common_id'];
$username=$_COOKIE['username'];
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
session_start();// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    // Redirect to login page if not logged in
    header('Location: login.html');
    exit;
}else {
  $dashboard = 'Theory Attainment Table';include 'eseheader.php';

if (isset($_GET['run_query'])) {
    $query = "UPDATE co_levels t 
JOIN (
    SELECT ID,
           AVG(val) AS avg_val
    FROM (
        SELECT ID, TT1_Level AS val FROM co_levels WHERE TT1_Level IS NOT NULL AND TT1_Level <> '' 
        UNION ALL
        SELECT ID, TT2_Level FROM co_levels WHERE TT2_Level IS NOT NULL AND TT2_Level <> '' 
    ) AS subquery
    GROUP BY ID
) AS avg_table ON t.ID = avg_table.ID
LEFT JOIN (
    SELECT ID, IA FROM co_levels
) AS ia_table ON t.ID = ia_table.ID
SET t.avg_row = CASE 
    WHEN ia_table.IA IS NOT NULL AND ia_table.IA <> '' THEN 
        avg_table.avg_val * 0.8 + ia_table.IA * 0.2 
    ELSE 
        avg_table.avg_val 
END
";
    mysqli_query($conn, $query);
    /* $query = " UPDATE co_levelsese t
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
    mysqli_query($conn, $query); */
  }
// Get all unique Common_ID values from the table
$sql = "SELECT DISTINCT Common_ID, Attained_Date FROM co_levels";
$result = mysqli_query($conn, $sql);

echo "<head> <link rel=\"stylesheet\" href=\"showtab.css\"></head>";

  echo "<div id='formulaHeaderRow'><h1 id='formulaTitle'>Attainment Table</h1><button id='formulaInfoBtn' type='button' onclick='openFormulaPopup()'>Info</button></div>";
  echo "
  <style>
    #formulaHeaderRow {
      width: 70%;
      margin: 4% auto 12px auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      flex-wrap: wrap;
    }
    #formulaTitle {
      margin: 0;
      color: #a50c22;
      font-family: 'Fira Sans Condensed', sans-serif;
      font-size: 2rem;
      text-align: left;
    }
    #formulaInfoBtn {
      background: #0f4c81;
      color: #fff;
      border: 0;
      border-radius: 8px;
      padding: 8px 16px;
      font-weight: 600;
      cursor: pointer;
      font-family: 'Fira Sans Condensed', sans-serif;
      font-size: 1rem;
    }
    #formulaInfoBtn:hover {
      background: #0b3b63;
    }
    #formulaPopup {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(10, 18, 30, 0.52);
      z-index: 9999;
      padding: 16px;
    }
    #formulaCard {
      background: #ffffff;
      max-width: 520px;
      margin: 5vh auto;
      padding: 16px;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18);
      max-height: 82vh;
      overflow: auto;
      border: 1px solid #d9e2ec;
    }
    #formulaCard h2 {
      margin: 0 0 8px 0;
      font-size: 1.1rem;
      color: #102a43;
    }
    #formulaCard p {
      margin: 8px 0;
      padding: 8px 10px;
      border-radius: 8px;
      background: #f7fafc;
      border-left: 3px solid #0f4c81;
      line-height: 1.35;
      font-size: 0.94rem;
      color: #243b53;
    }
    #formulaPopupClose {
      background: #334e68;
      color: #fff;
      border: 0;
      border-radius: 8px;
      padding: 7px 13px;
      cursor: pointer;
      font-weight: 600;
    }
    #formulaPopupClose:hover {
      background: #243b53;
    }
  </style>
  <div id='formulaPopup'>
    <div id='formulaCard'>
      <h2>Calculation Formulas</h2>
      <p><strong>1) TTIA </strong><br>
      IA available: (Average of TT1_Level and TT2_Level) x 80% + IA x 20%<br>
      IA not available: Average of TT1_Level and TT2_Level</p>

      <p><strong>2) AssgnCE</strong><br>
      Assignment available: Assignment x 10% + CE x 10%<br>
      Assignment not available: CE x 20%</p>

      <p><strong>3) ISE Attainment</strong><br>
      ISE Attainment = TTIA x 80% + AssgnCE</p>

      <p><strong>4) CO Attainment (Final)</strong><br>
      CO Attainment = ISE Attainment x 40% + ESE x 60%</p>

      <p><strong>5) Overall Direct Average</strong><br>
      (Average of all CO ISE values) x 40% + (Average of all CO ESE values) x 60%</p>

      <p><strong>6) Total Attainment Used for Save</strong><br>
      Overall Direct Average x 80% + (Average CE) x 20%</p>

      <div style='display:flex;justify-content:flex-end;margin-top:10px;'>
        <button id='formulaPopupClose' type='button' onclick='closeFormulaPopup()'>Close</button>
      </div>
    </div>
  </div>
  <script>
    function openFormulaPopup() {
      var popup = document.getElementById('formulaPopup');
      if (popup) {
        popup.style.display = 'block';
      }
    }

    function closeFormulaPopup() {
      var popup = document.getElementById('formulaPopup');
      if (popup) {
        popup.style.display = 'none';
      }
    }

    window.addEventListener('click', function (event) {
      var popup = document.getElementById('formulaPopup');
      if (popup && event.target === popup) {
        closeFormulaPopup();
      }
    });
  </script>";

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

    /* $sql_ese = "SELECT * FROM co_levelsese WHERE Common_ID = '$common_id'";
    $result_ese = mysqli_query($conn, $sql_ese); */

    // Show the columns for the selected Common_ID
    echo "<br>";
    echo "<table id=\"tab\" border='1'>";?>
    <tr>
    <th colspan=9>ISE</th>
    <th rowspan=3>ESE</th>
    <th rowspan=3>CO Attainment</th>
    </tr>
    <tr><th></th>
    <th colspan=4>Direct</th>
    <th colspan=3>Indirect</th>
    <th rowspan=2>ISE Attainment</th>
    </tr>
    <?php
    echo "<tr>";
    echo "<th>CO</th>";
    echo "<th>TT1_Level</th>";
    echo "<th>TT2_Level</th>";
    echo "<th>IA</th>";
    echo "<th>TTIA</th>";
    echo "<th>Assignment</th>";
    echo "<th>Course Exit</th>";
    echo "<th>AssgnCE</th>";
    //echo "<th>Average</th>";
    //echo "<th>ESE</th>";
    //echo "<th>CO Attainment</th>";
    // Add more columns as needed
    echo "</tr>";
    $sum_ce = 0;
$count_ce = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        // $row_ese = mysqli_fetch_assoc($result_ese);
        echo "<tr>";
        echo "<td>" . $row['CO'] . "</td>";
        echo "<td>" . $row['TT1_Level'] . "</td>";
        echo "<td>" . $row['TT2_Level'] . "</td>";
        echo "<td>" . $row['IA'] . "</td>";
        echo "<td>" . $row['avg_row'] . "</td>";
        
        echo "<td>" . $row['Assignment'] . "</td>";
        if ($row['CE']!= '') {
          echo "<td>" . number_format($row['CE'], 2) . "</td>";
        }
        else{
          $row['CE']=0;
          echo "<td>" . $row['CE']. "</td>";
        }
        if ($row['CE'] != '') {
          $sum_ce += $row['CE'];
          $count_ce++;
      }
      if ($row['Assignment'] == '') {
        echo"<td>".($row['CE'])."</td>";
        $avg_assgnce=(0.2 * $row['CE']);
    }
    else{
      echo"<td>".(( $row['CE'] + $row['Assignment'])/2)."</td>";
      $avg_assgnce=((0.1 * $row['CE'])+(0.1 * $row['Assignment']));
    }
      echo"<td>".((0.8*$row['avg_row'])+$avg_assgnce)."</td>";
      $avg_ttassgn=((0.8*$row['avg_row'])+$avg_assgnce);
      echo "<td>" . $row['ESE'] . "</td>";
      $weighted_average = (0.4 * $avg_ttassgn + 0.6 * $row['ESE']);
      echo "<td>" . number_format($weighted_average, 2) . "</td>"; // Added this line
      
      $username = $_COOKIE['username'];
      
      $query = "INSERT INTO coattainment (CO, username, commonid, attainment) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE attainment = VALUES(attainment)";
      $stmt = $conn->prepare($query);
    $stmt->bind_param("ssid", $row['CO'], $username, $common_id, $weighted_average);
      $stmt->execute();
    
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
        //echo "The average of the Term Tests, Assignment, IA is: ". number_format($average, 2). "<br> <br>";
    } else {
        echo "No data available to calculate average.";
    }
    
    
}



$avg_tt=$average;
$query = "SELECT ESE FROM co_levels WHERE common_id = '$common_id'";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$sum = 0;
$count = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $sum += $row['ESE'];
    $count++;
}

if ($count > 0) {
    $average = $sum / $count;
    //echo "The average of the End Sem Exam is: ". number_format($average, 2). "<br><br>";
} else {
    echo "No data available to calculate average.";
}
$avg_ese=$average;

$average=(0.4*$avg_tt+0.6*$avg_ese);
//echo "The Average Direct Attainment is: ". number_format($average, 2). "<br>";
if ($count_ce > 0) {
  $ceaverage = $sum_ce / $count_ce;
  //echo "The average of the CE is: ". number_format($ceaverage, 2). "<br> <br>";
} else {
  echo "No data available to calculate average.";
}
$daverage=(0.8*$average+0.2*$ceaverage);
//echo "The Total Attainment is: ". number_format($daverage, 2). "<br>";
echo "</div>";
mysqli_close($conn);

// Configuration
$db_host = 'localhost';
$db_username = 'coporoot';
$db_password = 'ouT5sHs4UbBAKG6';
$db_name = 'coponew';

// Connect to database
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get cookie values
$common_id = $_COOKIE['common_id'];
if (isset($_COOKIE['subject_id'])) {   
$subject_id = $_COOKIE['subject_id'];
}
if (isset($_COOKIE['department_name'])) {
$department_name = $_COOKIE['department_name']; 
  }
  
$username = $_COOKIE['username'];

// Check if common_id exists
$query = "SELECT * FROM `user_data` WHERE `common_id` = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $common_id);
$stmt->execute();
$result = $stmt->get_result();
if (isset($_GET['save'])) {
   
if ($result->num_rows > 0) {
  // Update existing entry
  $query = "UPDATE `user_data` SET `username` = ?, `subject_id` = ?, `department_name` = ?, `avg_tt` = ?, `avg_ese` = ?, `average` = ? WHERE `common_id` = ?";
  $stmt = $conn->prepare($query);
  $stmt->bind_param("sssssss", $username, $subject_id, $department_name, $avg_tt, $avg_ese, $daverage, $common_id);
  $stmt->execute();
} else {
  // Insert new entry
  $query = "INSERT INTO `user_data` (`common_id`, `username`, `subject_id`, `department_name`, `avg_tt`, `avg_ese`, `average`) VALUES (?, ?, ?, ?, ?, ?, ?)";
  $stmt = $conn->prepare($query);
  $stmt->bind_param("sssssss", $common_id, $username, $subject_id, $department_name, $avg_tt, $avg_ese, $daverage);
  $stmt->execute();
}

// if(isset($_COOKIE['year'])){
//   $year = $_COOKIE['year'];
//   //SELECT ID, Assignment FROM co_levels WHERE Assignment IS NOT NULL AND Assignment <> '' UNION ALL
// // Retrieve the year from the cookie
// $conn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coponew");
// $stmt = $conn->prepare("SELECT subject_id FROM subjects WHERE subject_id = ?");
// $stmt->bind_param("s", $_COOKIE['subject_id']);

// $stmt->execute();

// $result = $stmt->get_result();
// $rowsubject= $result->fetch_assoc();
// $subject_id=$rowsubject['subject_id'];
// // Prepare the SELECT statement to retrieve the ys_id
// $stmt = $conn->prepare("SELECT ys_id FROM subjectyears WHERE year = ? AND subject_id=?");

// // Bind the year variable to the prepared statement
// $stmt->bind_param("ii", $year,$subject_id);

// // Execute the prepared statement
// $stmt->execute();

// // Store the result
// $result = $stmt->get_result();

// // Fetch the ys_id from the result
// if ($result->num_rows > 0) {
//     $row = $result->fetch_assoc();
//     $ys_id = $row['ys_id'];
// } else {
//     // Handle the case where no matching year is found
//     $ys_id = null;
// }

// // Close the statement and connection
// $stmt->close();

// // Check if a record already exists in ysuser table
// $stmt = $conn->prepare("SELECT * FROM ysuser WHERE username = ? AND commonid = ? AND ys_id = ?");
// $stmt->bind_param("ssi", $username, $commonid, $ys_id);
// $stmt->execute();
// $result = $stmt->get_result();

// if ($result->num_rows > 0) {
//     // Update the existing record
//     $stmt = $conn->prepare("UPDATE ysuser SET ys_id = ? WHERE username = ? AND commonid = ?");
//     $stmt->bind_param("iss", $ys_id, $username, $commonid);
//     $stmt->execute();
// } else {
//     // Insert a new record
//     $stmt = $conn->prepare("INSERT INTO ysuser (username, commonid, ys_id) VALUES (?, ?, ?)");
//     $stmt->bind_param("ssi", $username, $commonid, $ys_id);
//     $stmt->execute();
// }

// // Close the statement and connection
// $stmt->close();


// }else {
//  //echo "Year not set";
// }
}
// Close connection
$conn->close();
}

if (isset($_GET['save'])) {
  echo "<button id=\"butt\" onclick=\"location.href='theoryclosurelp.php?commonid=$common_id'\">Continue</button>";
  echo "<button id=\"butt\" onclick=\"history.go(-1)\">Back</button>";
}
else{
echo "<button id=\"butt\" onclick=\"location.href='user_dashboard.php'\">Back to Dashboard</button>";

}
echo "<div style='margin-bottom:2%' ></div>";
//echo "</div>";

include 'esefooter.php';
?>
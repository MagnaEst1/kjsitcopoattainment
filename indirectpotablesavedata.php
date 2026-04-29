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
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" type="text/css" href="potable.css">
    <script>
      function openPoInfoModal() {
        document.getElementById('poInfoModal').style.display = 'block';
      }

      function closePoInfoModal() {
        document.getElementById('poInfoModal').style.display = 'none';
      }

      window.onclick = function(event) {
        const modal = document.getElementById('poInfoModal');
        if (event.target === modal) {
          modal.style.display = 'none';
        }
      }
    </script>
</head>
<style>body{padding: 0;}</style>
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
        echo "<div class=\"po-title-container\"><h1>PO Attainment Levels</h1><button class=\"info-button\" onclick=\"openPoInfoModal()\">i</button></div>";
    } else{
        echo "<div class=\"po-title-container\"><h1>PO Attainment</h1><button class=\"info-button\" onclick=\"openPoInfoModal()\">i</button></div>";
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
    echo "</div>"; // close .op
    
} else {
    echo "No data found.";
}

// Close the connection
$conn->close();
}
?>

<!-- PO Info Modal -->
<div id="poInfoModal" class="po-info-modal">
  <div class="po-modal-content">
    <div class="po-modal-header">
      <h2>Program Outcomes (PO) & Knowledge (WK) Information</h2>
      <span class="po-modal-close" onclick="closePoInfoModal()">&times;</span>
    </div>

    <!-- WK vs PO Mapping Table -->
    <div class="po-modal-section">
      <h3>WK vs PO Mapping</h3>
      <table class="po-mapping-table">
        <tr>
          <th>Program Outcome</th>
          <th>WK1</th>
          <th>WK2</th>
          <th>WK3</th>
          <th>WK4</th>
          <th>WK5</th>
          <th>WK6</th>
          <th>WK7</th>
          <th>WK8</th>
          <th>WK9</th>
        </tr>
        <tr>
          <td><strong>PO1</strong> - Engineering Knowledge</td>
          <td><span class="po-mapping-checkmark">✓</span></td>
          <td><span class="po-mapping-checkmark">✓</span></td>
          <td><span class="po-mapping-checkmark">✓</span></td>
          <td><span class="po-mapping-checkmark">✓</span></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td><strong>PO2</strong> - Problem Analysis</td>
          <td><span class="po-mapping-checkmark">✓</span></td>
          <td><span class="po-mapping-checkmark">✓</span></td>
          <td><span class="po-mapping-checkmark">✓</span></td>
          <td><span class="po-mapping-checkmark">✓</span></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td><strong>PO3</strong> - Design/Development of Solutions</td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td><span class="po-mapping-checkmark">✓</span></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td><strong>PO4</strong> - Conduct Investigations</td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td><span class="po-mapping-checkmark">✓</span></td>
          <td></td>
        </tr>
        <tr>
          <td><strong>PO5</strong> - Engineering Tool Usage</td>
          <td></td>
          <td><span class="po-mapping-checkmark">✓</span></td>
          <td></td>
          <td></td>
          <td></td>
          <td><span class="po-mapping-checkmark">✓</span></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td><strong>PO6</strong> - The Engineer and The World</td>
          <td><span class="po-mapping-checkmark">✓</span></td>
          <td></td>
          <td></td>
          <td></td>
          <td><span class="po-mapping-checkmark">✓</span></td>
          <td></td>
          <td><span class="po-mapping-checkmark">✓</span></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td><strong>PO7</strong> - Ethics</td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td><span class="po-mapping-checkmark">✓</span></td>
        </tr>
        <tr>
          <td><strong>PO8</strong> - Individual and Collaborative Team work</td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td><strong>PO9</strong> - Communication</td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td><strong>PO10</strong> - Project Management and Finance</td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td><strong>PO11</strong> - Life-Long Learning</td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td><span class="po-mapping-checkmark">✓</span></td>
          <td></td>
        </tr>
      </table>
    </div>

    <!-- Program Outcomes (POs) -->
    <div class="po-modal-section">
      <h3>Program Outcomes (POs)</h3>
      <table class="po-list-table">
        <tr>
          <th>PO</th>
          <th>Description</th>
        </tr>
        <tr>
          <td><strong>PO1</strong></td>
          <td>Engineering Knowledge: Apply knowledge of mathematics, natural science, computing, engineering fundamentals and an engineering specialization as specified in WK1 to WK4 respectively to develop to the solution of complex engineering problems.</td>
        </tr>
        <tr>
          <td><strong>PO2</strong></td>
          <td>Problem Analysis: Identify, formulate, review research literature and analyze complex engineering problems reaching substantiated conclusions with consideration for sustainable development. (WK1 to WK4)</td>
        </tr>
        <tr>
          <td><strong>PO3</strong></td>
          <td>Design/Development of Solutions: Design creative solutions for complex engineering problems and design/develop systems/components/processes to meet identified needs with consideration for the public health and safety, whole-life cost, net zero carbon, culture, society and environment as required. (WK5)</td>
        </tr>
        <tr>
          <td><strong>PO4</strong></td>
          <td>Conduct Investigations of Complex Problems: Conduct investigations of complex engineering problems using research-based knowledge including design of experiments, modelling, analysis & interpretation of data to provide valid conclusions. (WK8)</td>
        </tr>
        <tr>
          <td><strong>PO5</strong></td>
          <td>Engineering Tool Usage: Create, select and apply appropriate techniques, resources and modern engineering & IT tools, including prediction and modelling recognizing their limitations to solve complex engineering problems. (WK2 and WK6)</td>
        </tr>
        <tr>
          <td><strong>PO6</strong></td>
          <td>The Engineer and The World: Analyze and evaluate societal and environmental aspects while solving complex engineering problems for its impact on sustainability with reference to economy, health, safety, legal framework, culture and environment. (WK1, WK5, and WK7)</td>
        </tr>
        <tr>
          <td><strong>PO7</strong></td>
          <td>Ethics: Apply ethical principles and commit to professional ethics, human values, diversity and inclusion; adhere to national & international laws. (WK9)</td>
        </tr>
        <tr>
          <td><strong>PO8</strong></td>
          <td>Individual and Collaborative Team work: Function effectively as an individual, and as a member or leader in diverse/multi-disciplinary teams.</td>
        </tr>
        <tr>
          <td><strong>PO9</strong></td>
          <td>Communication: Communicate effectively and inclusively within the engineering community and society at large, such as being able to comprehend and write effective reports and design documentation, make effective presentations considering cultural, language, and learning differences</td>
        </tr>
        <tr>
          <td><strong>PO10</strong></td>
          <td>Project Management and Finance: Apply knowledge and understanding of engineering management principles and economic decision-making and apply these to one's own work, as a member and leader in a team, and to manage projects and in multidisciplinary environments.</td>
        </tr>
        <tr>
          <td><strong>PO11</strong></td>
          <td>Life-Long Learning: Recognize the need for, and have the preparation and ability for i) independent and life-long learning ii) adaptability to new and emerging technologies and iii) critical thinking in the broadest context of technological change. (WK8)</td>
        </tr>
      </table>
    </div>

    <!-- Knowledge (WK) -->
    <div class="po-modal-section">
      <h3>Knowledge & Attitude Profile (WK)</h3>
      <table class="po-list-table">
        <tr>
          <th>WK</th>
          <th>Description</th>
        </tr>
        <tr>
          <td><strong>WK1</strong></td>
          <td>A systematic, theory-based understanding of the natural sciences applicable to the discipline and awareness of relevant social sciences.</td>
        </tr>
        <tr>
          <td><strong>WK2</strong></td>
          <td>Conceptually-based mathematics, numerical analysis, data analysis, statistics and formal aspects of computer and information science to support detailed analysis and modelling applicable to the discipline.</td>
        </tr>
        <tr>
          <td><strong>WK3</strong></td>
          <td>A systematic, theory-based formulation of engineering fundamentals required in the engineering discipline.</td>
        </tr>
        <tr>
          <td><strong>WK4</strong></td>
          <td>Engineering specialist knowledge that provides theoretical frameworks and bodies of knowledge for the accepted practice areas in the engineering discipline; much is at the forefront of the discipline.</td>
        </tr>
        <tr>
          <td><strong>WK5</strong></td>
          <td>Knowledge, including efficient resource use, environmental impacts, whole-life cost, reuse of resources, net zero carbon, and similar concepts, that supports engineering design and operations in a practice area.</td>
        </tr>
        <tr>
          <td><strong>WK6</strong></td>
          <td>Knowledge of engineering practice (technology) in the practice areas in the engineering discipline.</td>
        </tr>
        <tr>
          <td><strong>WK7</strong></td>
          <td>Knowledge of the role of engineering in society and identified issues in engineering practice in the discipline, such as the professional responsibility of an engineer to public safety and sustainable development.</td>
        </tr>
        <tr>
          <td><strong>WK8</strong></td>
          <td>Engagement with selected knowledge in the current research literature of the discipline, awareness of the power of critical thinking and creative approaches to evaluate emerging issues.</td>
        </tr>
        <tr>
          <td><strong>WK9</strong></td>
          <td>Ethics, inclusive behavior and conduct. Knowledge of professional ethics, responsibilities, and norms of engineering practice. Awareness of the need for diversity by reason of ethnicity, gender, age, physical ability etc. with mutual understanding and respect, and of inclusive attitudes.</td>
        </tr>
      </table>
    </div>
  </div>
</div>
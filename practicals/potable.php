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


  else{
    $practicals = 'Practicals';include '../eseheader.php';
    ?>
    <head> <link rel="stylesheet" type="text/css" href="../potable.css"><style>body{padding: 0;}</style>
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
    <style>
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
</style><div class="po-title-container">
  <h1>PO Table</h1>
  <button class="info-button" onclick="openPoInfoModal()">i</button>
</div>
<div class="op">
<?php
$commonid = $_GET['commonid'] ?? '';

$db_host = 'localhost';
$db_username = 'coporoot';
$db_password = 'ouT5sHs4UbBAKG6';
$db_name = 'coposave_data';

$conn = new mysqli($db_host, $db_username, $db_password, $db_name);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$existingPoData = array();
if ($commonid !== '') {
  $prefillStmt = $conn->prepare("SELECT co, po1, po2, po3, po4, po5, po6, po7, po8, po9, po10, po11, po12, pso1, pso2, pso3, sum FROM co_pso_data WHERE commonid = ?");
  if ($prefillStmt) {
    $prefillStmt->bind_param("s", $commonid);
    $prefillStmt->execute();
    $prefillResult = $prefillStmt->get_result();
    while ($prefillResult && ($prefillRow = $prefillResult->fetch_assoc())) {
      $existingPoData[$prefillRow['co']] = $prefillRow;
    }
    $prefillStmt->close();
  }
}
?>
<form method="post" id="potableform" onsubmit="return validateChecksums()">
<table border="1" id="potable" class="tab">
  <tr>
    <th>LO</th>
    <?php for ($i = 1; $i <= 12; $i++) { ?>
    <th>PO<?php echo $i; ?></th>
    <?php } ?>
    <?php for ($i = 1; $i <= 3; $i++) { ?>
    <th>PSO<?php echo $i; ?></th>
    <?php } ?><th style="width: 10%;">Total Lectures</th>
  </tr>
  <?php
  $sumArray = array_fill(0, 16, 0); // Column totals for PO1-12, PSO1-3, Total Lectures
  for ($j = 1; $j <= 6; $j++) {
    $coKey = "LO$j";
    $rowData = isset($existingPoData[$coKey]) ? $existingPoData[$coKey] : array();
  ?>
  <tr>
    <td>LO<?php echo $j; ?></td>
    <?php for ($i = 1; $i <= 12; $i++) { ?>
    <?php
      $value = isset($rowData["po$i"]) && $rowData["po$i"] !== null && $rowData["po$i"] !== '' ? $rowData["po$i"] : 0;
      $sumArray[$i - 1] += (float)$value;
    ?>
    <td><input type="number" min="0" value="<?php echo htmlspecialchars((string)$value); ?>" step="0.5" oninput="validity.valid||(value='');"  name="po<?php echo $j; ?>[]" id="po_<?php echo $j; ?>_<?php echo $i;?>" onchange="updateSum(this, <?php echo $i-1; ?>); checkSum(this.parentNode.parentNode, <?php echo $j; ?>); storeInputValue(this.id);" onfocus="clearDefaultValue(this);"></td>
    <?php } ?>
    <?php for ($i = 1; $i <= 3; $i++) { ?>
    <?php
      $value = isset($rowData["pso$i"]) && $rowData["pso$i"] !== null && $rowData["pso$i"] !== '' ? $rowData["pso$i"] : 0;
      $sumArray[$i + 11] += (float)$value;
    ?>
    <td><input type="number" min="0"  value="<?php echo htmlspecialchars((string)$value); ?>" step="0.5" oninput="validity.valid||(value='');"  name="pso<?php echo $j; ?>[]" id="pso_<?php echo $j; ?>_<?php echo $i;?>" onchange="updateSum(this, <?php echo $i+11; ?>); checkSum(this.parentNode.parentNode, <?php echo $j; ?>);  storeInputValue(this.id);" onfocus="clearDefaultValue(this);"></td>
   <?php } 
      $rowSum = isset($rowData['sum']) && $rowData['sum'] !== null && $rowData['sum'] !== '' ? $rowData['sum'] : 0;
      $sumArray[15] += (float)$rowSum;
    ?><td><input type="number" min="0"  value="<?php echo htmlspecialchars((string)$rowSum); ?>" step="0.5"  oninput="validity.valid||(value='');"  name="sum<?php echo $j; ?>" id="num_<?php echo $j; ?>" onchange="updateSum(this, 15);checkSum(this.parentNode.parentNode, <?php echo $j; ?>);  storeInputValue(this.id);" onfocus="clearDefaultValue(this);"><span id="error_<?php echo $j; ?>"></span></td>
    
</tr>
  <?php } ?>
  <tr id="totalRow">
    <td>Sum</td>
    <?php for ($i = 0; $i < 16; $i++) { ?>
    <td id="sum_<?php echo $i; ?>"><?php echo $sumArray[$i]; ?></td>
    <?php } ?>
  </tr>
</table> <br>
<button type="submit" id="butt" name="submit">Continue</button>

</form>
<br><button id="butt" onclick='window.history.go(-1)'>Back</button><br>
</div>
<script>
  setInterval(checkEmptyFields, 1); // Check every 100ms
  function clearDefaultValue(inputField) {
    if (inputField.value === '0') {
        inputField.value = '';
    }
}

function checkEmptyFields() {
    var inputFields = document.querySelectorAll('input[type="number"]');
    inputFields.forEach(function(inputField) {
        if (inputField.value === '' && document.activeElement !== inputField) {
            inputField.value = '0';
        }
    });
}
  function storeInputValue(id) {
  var value = document.getElementById(id).value;
  sessionStorage.setItem(id, value);
}
window.onload = function() {
  var editingMode = document.cookie.indexOf('editing_mode=1') !== -1;
  if (editingMode) {
    return;
  }
  var selectFields = document.querySelectorAll('input');
  selectFields.forEach(function(field) {
    var id = field.id;
    var storedValue = sessionStorage.getItem(id);
    if (storedValue) {
      field.value = storedValue;
    }
  });
}
function updateSum(input, index) {
  var table = document.getElementById("potable");
  var totalRow = table.rows[table.rows.length - 1];
  var sumCell = totalRow.cells[index + 1];
  var currentValue = parseFloat(input.value);
  if (isNaN(currentValue)|| currentValue < 0) {
    input.value = 0;
    currentValue = 0; // Set to 0 if NaN
  }
  var sum = 0;
  for (var i = 0; i < table.rows.length - 1; i++) {
    var cellValue = parseFloat(table.rows[i].cells[index + 1].firstChild.value);
    if (!isNaN(cellValue)) {
      sum += cellValue;
    }
  }
  sumCell.innerText = sum;
}
function checkSum(row, rowNumber) {
  var sum = 0;
  for (var i = 1; i < row.cells.length - 1; i++) {
    sum += parseFloat(row.cells[i].firstChild.value);
  }
  var numInput = row.cells[row.cells.length - 1].firstChild;
  if (numInput.value != sum) {
    numInput.style.color = "red";
    document.getElementById("error_" + rowNumber).style.color = "red";
    document.getElementById("error_" + rowNumber).innerHTML = "Invalid sum";
    return false;
  } else {
    numInput.style.color = "black";
    document.getElementById("error_" + rowNumber).innerHTML = "";
    return true;
  }
}





function validateChecksums() {
  var table = document.getElementById("potable");
  for (var i = 1; i <= 6; i++) {
    var row = table.rows[i];
    if (!checkSum(row, i)) {
      return false;
    }
  }
  return true;
}
</script>

<?php
if (isset($_POST['submit'])) {
    for ($j = 1; $j <= 6; $j++) {
        $co = "LO$j";
        $po1 = $_POST["po$j"][0];
        $po2 = $_POST["po$j"][1];
        $po3 = $_POST["po$j"][2];
        $po4 = $_POST["po$j"][3];
        $po5 = $_POST["po$j"][4];
        $po6 = $_POST["po$j"][5];
        $po7 = $_POST["po$j"][6];
        $po8 = $_POST["po$j"][7];
        $po9 = $_POST["po$j"][8];
        $po10 = $_POST["po$j"][9];
        $po11 = $_POST["po$j"][10];
        $po12 = $_POST["po$j"][11];
        $pso1 = $_POST["pso$j"][0];
        $pso2 = $_POST["pso$j"][1];
        $pso3 = $_POST["pso$j"][2];
        $sum = $_POST["sum$j"];

        $query = "INSERT INTO co_pso_data (commonid, co, po1, po2, po3, po4, po5, po6, po7, po8, po9, po10, po11, po12, pso1, pso2, pso3, sum) 
                   VALUES ('$commonid', '$co', '$po1', '$po2', '$po3', '$po4', '$po5', '$po6', '$po7', '$po8', '$po9', '$po10', '$po11', '$po12', '$pso1', '$pso2', '$pso3', '$sum')
                   ON DUPLICATE KEY UPDATE 
                   po1 = '$po1', 
                   po2 = '$po2', 
                   po3 = '$po3', 
                   po4 = '$po4', 
                   po5 = '$po5', 
                   po6 = '$po6', 
                   po7 = '$po7', 
                   po8 = '$po8', 
                   po9 = '$po9', 
                   po10 = '$po10', 
                   po11 = '$po11', 
                   po12 = '$po12', 
                   pso1 = '$pso1', 
                   pso2 = '$pso2', 
                   pso3 = '$pso3',
                   
                   
                   
                   
                   sum = '$sum'";
        $conn->query($query);
    }

            echo "<script>window.location.href='potablesavedata.php?common_id=$commonid';</script>";
            exit;
}

// Close the connection
$conn->close();
if (isset($_GET['t'])) {
  ?>
  
  <script>
document.addEventListener('DOMContentLoaded', function() {
    // Example 2D array with values to fill the table
    const da = [
        [1, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 3], // CO1
        [0, 5, 0, 0, 0, 0, 2, 0, 0, 0, 0, 0, 0, 0, 0, 7], // CO2
        [1, 0, 1, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 1, 5], // CO3
        [1, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 3], // CO4
        [1, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 3], // CO5
        [1, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 3], // CO6
    ];

    // Loop through each row of the 2D array
    for (let j = 0; j < 6; j++) {
        // Loop through each column of the current row
        for (let i = 0; i < 12; i++) {
            const inputField = document.getElementById(`po_${j + 1}_${i + 1}`);
            if (inputField) {
                inputField.value = da[j][i]; // Set the value from the array
            }
        }
        // Loop through PSO inputs
        for (let i = 0; i < 3; i++) {
            const inputField = document.getElementById(`pso_${j + 1}_${i + 1}`);
            if (inputField) {
                inputField.value = da[j][i + 12]; // Set the value from the array
            }
        }
        // Set the total sum field
        const sumField = document.getElementById(`num_${j + 1}`);
        if (sumField) {
            sumField.value = da[j][15]; // Set the total value from the array
        }
    }

    // Update the total row sums
    updateTotalRow();
});

function updateTotalRow() {
    const totalRow = document.getElementById('totalRow');
    const sumCells = totalRow.getElementsByTagName('td');
    
    for (let i = 0; i < 16; i++) {
        let sum = 0;
        for (let j = 1; j <= 6; j++) {
            const inputField = document.getElementById(`po_${j}_${i + 1}`) || document.getElementById(`pso_${j}_${i - 11}`);
            if (inputField) {
                sum += Number(inputField.value) || 0;
            }
        }
        sumCells[i+1].innerText = sum; // Update the sum in the table
    }
}
</script>
  <?php
}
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
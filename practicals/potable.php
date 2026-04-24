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
    <head> <link rel="stylesheet" type="text/css" href="../potable.css"><style>body{padding: 0;}</style></head>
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
</style><h1>PO Table</h1>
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
?></div>
<?php
session_start();
// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: manageusers/login.html');
    exit;
}

// Check if user is admin or regular user
$is_admin = isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
$back_url = $is_admin ? 'manageusers/dashboard.php' : 'user_dashboard.php';

$dashboard = 'Attainment';
include 'eseheader.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" type="text/css" href="at.css">
  <title>COPO Attainment</title>
  <style>
    .data-table {
      border-collapse: collapse;
      margin: 20px auto;
      width: 95%;
    }
    .data-table td {
      border: 1px solid #999;
      padding: 8px;
      text-align: center;
    }
    .label-cell {
      background-color: #e0e0e0;
      font-weight: bold;
    }
    .page-title {
      text-align: center;
      margin-top: 30px;
    }
    .input-container {
      text-align: center;
      margin: 20px;
    }
    .action-button {
      margin: 10px;
      padding: 8px 16px;
    }
  </style>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
</head>
<body>

<h2 class="page-title">Attainment Calculator</h2>


<!-- Direct Table -->
<table id="directTable" class="data-table tab">
  <tr>
    <td class="label-cell">Direct</td>
    <?php for ($i = 0; $i < 15; $i++): ?>
      <td contenteditable="true" class="editable-cell" data-row="direct"></td>
    <?php endfor; ?>
  </tr>
</table>

<!-- Indirect Table -->
<table id="indirectTable" class="data-table">
  <tr>
    <td class="label-cell">Indirect</td>
    <?php for ($i = 0; $i < 15; $i++): ?>
      <td contenteditable="true" class="editable-cell" data-row="indirect"></td>
    <?php endfor; ?>
  </tr>
</table>

<!-- Output Table -->
<table id="outputTable" class="data-table" style="display:none;">
  <tr>
    <td class="label-cell">Score</td>
    <?php for ($i = 0; $i < 15; $i++): ?>
      <td id="score-<?= $i ?>"></td>
    <?php endfor; ?>
  </tr>
</table>

<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.editable-cell').forEach(cell => {
    cell.addEventListener('paste', function (e) {
      e.preventDefault();
      const clipboard = (e.clipboardData || window.clipboardData).getData('text');
      const values = clipboard.split(/\t|\n/).map(val => val.trim()).filter(val => val !== '');
      const currentRow = this.closest('tr').cells;
      let startIdx = Array.from(currentRow).indexOf(this);

      for (let i = 0; i < values.length && (startIdx + i) < currentRow.length; i++) {
        currentRow[startIdx + i].innerText = values[i];
      }
    });
  });
});

function processData() {
  const directCells = document.getElementById('directTable').rows[0].cells;
  const indirectCells = document.getElementById('indirectTable').rows[0].cells;

  const direct = [], indirect = [], result = [];

  for (let i = 1; i <= 15; i++) {
    const d = parseFloat(directCells[i].innerText) || 0;
    const ind = parseFloat(indirectCells[i].innerText) || 0;
    const final = (d * 0.8 + ind * 0.2).toFixed(2);
    document.getElementById('score-' + (i - 1)).innerText = final;

    direct.push(d);
    indirect.push(ind);
    result.push(final);
  }

  document.getElementById('outputTable').style.display = 'table';
  document.getElementById('downloadBtn').style.display = 'inline-block';

  window.outputData = [
    ['Direct', ...direct],
    ['Indirect', ...indirect],
    ['Score', ...result]
  ];
}

function downloadExcel() {
  const wb = XLSX.utils.book_new();
  const ws = XLSX.utils.aoa_to_sheet(window.outputData);
  XLSX.utils.book_append_sheet(wb, ws, 'Attainment');
  XLSX.writeFile(wb, 'attainment_results.xlsx');
}
</script>



<div class="input-container">
  <button class="action-button butt" onclick="processData()">Calculate</button>
  <button class="action-button butt" onclick="downloadExcel()" id="downloadBtn" style="display:none;">Download Excel</button>
  <button class="action-button butt" onclick="location.href='<?php echo $back_url; ?>'">Back to Dashboard</button>

</div>

</body>
</html>

<?php
include 'esefooter.php';
?>

<?php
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
      width: 90%;
    }
    .data-table th,
    .data-table td {
      border: 1px solid #999;
      padding: 8px;
      text-align: center;
    }
    .data-table th {
      background-color: #f0f0f0;
    }
    .page-title {
      text-align: center;
      margin-top: 30px;
    }
    .input-container {
      text-align: center;
      margin: 20px;
    }
    .input-container textarea {
      width: 80%;
      max-width: 100%;
    }
    .action-button {
      margin: 10px;
      padding: 8px 16px;
    }
  </style>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
</head>
<body>

<h2 class="page-title">Attainment</h2>

<div class="input-container">
  <textarea id="directInput" rows="5" cols="80" placeholder="Paste Direct row (15 tab-separated values)"></textarea><br><br>
  <textarea id="indirectInput" rows="5" cols="80" placeholder="Paste Indirect row (15 tab-separated values)"></textarea><br><br>
  <button class="action-button" onclick="processData()">Calculate</button>
  <button class="action-button" onclick="downloadExcel()" style="display:none;" id="downloadBtn">Download as Excel</button>
</div>

<!-- Output Table -->
<table id="outputTable" class="data-table" style="display:none;">
  <tbody id="outputBody"></tbody>
</table>

<script>
function processData() {
  const directRow = document.getElementById('directInput').value.trim().split('\t');
  const indirectRow = document.getElementById('indirectInput').value.trim().split('\t');
  const outputBody = document.getElementById('outputBody');
  outputBody.innerHTML = '';

  if (directRow.length !== 15 || indirectRow.length !== 15) {
    alert("Each row must contain exactly 15 columns.");
    return;
  }

  const direct = [], indirect = [], results = [];

  for (let i = 0; i < 15; i++) {
    const a = parseFloat(directRow[i]) || 0;
    const b = parseFloat(indirectRow[i]) || 0;
    const res = (a * 0.8 + b * 0.2).toFixed(2);
    direct.push(a);
    indirect.push(b);
    results.push(res);
  }

  const labels = ['Direct', 'Indirect', 'Score'];
  const data = [direct, indirect, results];

  for (let i = 0; i < data.length; i++) {
    const row = document.createElement('tr');
    row.innerHTML = `<td><strong>${labels[i]}</strong></td>` + data[i].map(v => `<td>${v}</td>`).join('');
    outputBody.appendChild(row);
  }

  document.getElementById('outputTable').style.display = 'table';
  document.getElementById('downloadBtn').style.display = 'inline-block';

  // Save for Excel
  window.outputData = [
    ['Direct', ...direct],
    ['Indirect', ...indirect],
    ['Score', ...results]
  ];
}

function downloadExcel() {
  const wb = XLSX.utils.book_new();
  const ws = XLSX.utils.aoa_to_sheet(window.outputData);
  XLSX.utils.book_append_sheet(wb, ws, 'Results');
  XLSX.writeFile(wb, 'results.xlsx');
}
</script>

</body>
<br><br><br><br><br><br><br><br>
</html>

<?php
include 'esefooter.php';
?>

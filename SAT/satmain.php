<?php 
  session_start();// Check if the user is logged in
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: manageusers/login.html');
      exit;
}
  else{
    $sat = 'SAT';include '../eseheader.php';
    ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="prac.css">
    <title>SAT</title>
    
    
</head>
<body>
  <div class="op">
    <h1>SAT</h1>
    <form id="marks-form" action="sat.php" method="post" enctype="multipart/form-data">
    
    <label for="marks">Marks:</label>
    <input type="file" class="inputfile" accept=".xlsx" name="marks_file" required><a class="format-btn" href="../copoformats/SAT/satmarks.xlsx">Format</a>
    
        <label for="marks">Total Marks:</label>
        <input type="number" id="marks" name="marks" required value="20" onchange="storeInputValue('marks');"><br>

        <label for="targetPercentage">Target Percentage:</label>
        <select id="targetPercentage" name="targetPercentage" onchange="storeInputValue('targetPercentage');">
            <?php for ($i = 50; $i <= 100; $i += 10) : ?>
                <option value="<?php echo $i; ?>"><?php echo $i; ?>%</option>
            <?php endfor; ?>
        </select><br>


        <label for="upperRange">Upper Range:</label>
        <select id="upperRange" name="upperRange" onchange="storeInputValue('upperRange'); updateLowerRangeOptions(this.value, 'lowerRange');">
            <?php for ($i = 60; $i <= 100; $i += 10) : ?>
                <option value="<?php echo $i; ?>"><?php echo $i; ?>%</option>
            <?php endfor; ?>
        </select><br>
        
        <label for="lowerRange">Lower Range:</label>
        <select id="lowerRange" name="lowerRange">

        </select><br>

        

        <input type="submit" id="butt"  value="Submit">
    </form>
    <script>
   function updateLowerRangeOptions(upperRangeValue, lowerRangeId) {
    const lowerRangeSelect = document.getElementById(lowerRangeId);
    lowerRangeSelect.innerHTML = ''; // clear existing options
    for (let j = 50; j < upperRangeValue; j += 10) {
      const option = document.createElement('option');
      option.value = j;
      option.text = j +'%';
      lowerRangeSelect.appendChild(option);
    }
  }
  
  function storeInputValue(id) {
  var value = document.getElementById(id).value;
  sessionStorage.setItem(id, value);
}
        document.addEventListener('DOMContentLoaded', function() {
   var selectFields = document.querySelectorAll('select');
  selectFields.forEach(function(field) {
    var id = field.id;
    var storedValue = sessionStorage.getItem(id);
    if (storedValue) {
      field.value = storedValue;
    }
  });
  var totalmarksField = document.getElementById('marks');
var storedValue = sessionStorage.getItem(totalmarksField.id);
if (storedValue) {
  totalmarksField.value = storedValue;
}
  // Get the upper range values and update the lower range options
  var upperRangeSelects = document.querySelectorAll('select[name^="upperRange"]');
  upperRangeSelects.forEach(function(upperRangeSelect) {
    var upperRangeValue = upperRangeSelect.value;
    var lowerRangeId = 'lowerRange' + upperRangeSelect.id.replace('upperRange', '');
    updateLowerRangeOptions(upperRangeValue, lowerRangeId);
  });
  var selectFields = document.querySelectorAll('select');
  selectFields.forEach(function(field) {
    var id = field.id;
    var storedValue = sessionStorage.getItem(id);
    if (storedValue) {
      field.value = storedValue;
    }
  });
});
</script>
    <?php echo "<button id=\"butt\" onclick=\"location.href='../user_dashboard.php'\">Back to Dashboard</button>";?>
    <div id="result"></div>
            </div>

    
</body>

<script>
        const form = document.getElementById('marks-form');
        const resultDiv = document.getElementById('result');

        form.addEventListener('submit', (e) => {
            e.preventDefault(); 
            const formData = new FormData(form);
            fetch('sat.php?save=true', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then((data) => {
                resultDiv.innerHTML = data;
            })
            .catch((error) => {
                console.error(error);
            });
        });
    </script>
</html>
<head>
  
<?php
}
?>
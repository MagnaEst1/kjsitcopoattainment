<script> if (window.history.replaceState) {
    window.history.replaceState(null, '', window.location.href);
}
</script>
<?php 
  session_start();// Check if the user is logged in
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: manageusers/login.html');
      exit;
}
  else{
    $practicals = 'Practicals';
    include '../eseheader.php';
    ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><style>body{padding: 0;}</style>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="prac.css">
    <title>Practicals</title>
    
    
    <style>
    input::-webkit-outer-spin-button, input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}</style>
</head>
<body><h1>Practicals Attainment</h1>
  <div class="op">
    
    <form id="marks-form" action="practicals.php" method="post" enctype="multipart/form-data">
    
    <label for="marks">Marks:</label>
    <input type="file" class="inputfile" accept=".xlsx" name="marks_file" required><a class="format-btn" href="../copoformats/Practicals/PracticalsMarks.xlsx">Format</a>
    
    <label for="marks">Mapping:</label>
    <input type="file" class="inputfile" accept=".xlsx" name="mapping_file" required><a class="format-btn" href="../copoformats/Practicals/PracticalsMapping.xlsx">Format</a>
        <label for="marks">Total Marks:</label>
        <input type="number" id="marks" name="marks" value="20" required onchange="storeInputValue('marks'); "><br>

        <label for="targetPercentage">Target Percentage:</label>
        <select id="targetPercentage" name="targetPercentage" onchange="storeInputValue('targetPercentage'); ">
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

        
        <input type="submit" id="butt" style=''  value="Submit">
    </form>
    
    <?php echo "<button id=\"butt\" onclick=\"location.href='../user_dashboard.php'\">Back to Dashboard</button>";?>
    <div id="result"></div>
            </div>

           
</body>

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
        const form = document.getElementById('marks-form');
        const resultDiv = document.getElementById('result');

        form.addEventListener('submit', (e) => {
            e.preventDefault(); 
            const formData = new FormData(form);
            fetch('practicals.php', {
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
</html>



    

<head>
  

  <title>Practicals Exit Attainment</title>

</head>
<body>
<h1>Practicals Exit Attainment</h1>

<div class="op"> 
<form method="post" action="practicalse.php" enctype="multipart/form-data" id="courseForm">
  
<input type="file" name="excel_file" accept=".xlsx" class="inputfile" required><a class="format-btn" href="../copoformats/Practicals/PracticalsCourseExit.xlsx">Format</a><br>

<input type="submit" id="butt" onclick="updateTT1()" value="Calculate Attainment Level">
  </form>

<div id="result1"></div> 
</div>
<script>
document.getElementById('courseForm').addEventListener('submit', function(event) {
  event.preventDefault();

  // Get form data
  var formData = new FormData(this);

  // Send form data to course.php using AJAX
  var xhr = new XMLHttpRequest();
  <?php
  if(isset($_GET['withorals']) && isset($_GET['withassgn'])){
    ?>
  xhr.open('POST', 'practicalse.php?withorals=true&&withassgn=true', true);
  <?php
  }
  if(isset($_GET['withoutorals']) && isset($_GET['withassgn'])){?>
    xhr.open('POST', 'practicalse.php?withoutorals=true&&withassgn=true', true);
    <?php
    }
  ?><?php
  if(isset($_GET['withorals']) && isset($_GET['withoutassgn'])){
    ?>
  xhr.open('POST', 'practicalse.php?withorals=true&&withoutassgn=true', true);
  <?php
  }
  if(isset($_GET['withoutorals']) && isset($_GET['withoutassgn'])){?>
    xhr.open('POST', 'practicalse.php?withoutorals=true&&withoutassgn=true', true);
    <?php
    }
  ?>
  xhr.onload = function() {
    if (xhr.status === 200) {
      // Display the result
      document.getElementById('result1').innerHTML = xhr.responseText;
    } else {
      alert('Request failed.  Returned status of ' + xhr.status);
    }
  };
  xhr.send(formData);
});
function storeInputValue(id) {
  var value = document.getElementById(id).value;
  sessionStorage.setItem(id, value);
}

window.onload = function() {
  var selectFields = document.querySelectorAll('select');
  selectFields.forEach(function(field) {
    var id = field.id;
    var storedValue = sessionStorage.getItem(id);
    if (storedValue) {
      field.value = storedValue;
    }
  });
}</script>

<script>
function updateTT1() {
  const idValue = '<?php echo $_COOKIE['common_id'];?>';// Replace with the actual ID of the row you want to update
  const xhr = new XMLHttpRequest();
  xhr.open("POST", "update_ce.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.send("common_id=" + idValue);
}
</script>

</body> 
  <?php }
  if(isset($_GET['withorals'])){
    
    //echo "hello";
  } exit;?>
</html>
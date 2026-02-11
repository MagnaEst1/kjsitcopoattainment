<?php 

  session_start();// Check if the user is logged in
  
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
}


  else{
    include 'eseheader.php';?>
    <!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <link rel="stylesheet" type="text/css" href="at.css">

  <title>Test 2 Attainment</title>

</head>
<body>
<main class="content">
<h1>Test 2 Attainment</h1>
<?php 
if (isset($_COOKIE['pattern'])&& $_COOKIE['pattern']!='Pattern 0') {?>
<div class="op">

<form method="post" action="at1.php" enctype="multipart/form-data" id="atForm">
  <input type="file" name="excel_file" accept=".xlsx" class="inputfile" required>
  <a class="format-btn" href="./copoformats/Theory/tt.xlsx">Format</a>

  <h2>Target Values (Percentages):</h2>
  <div class="ques" id='ques'>

</div><br><br>
<input type="hidden" name="common_id" value="<?php echo $common_id; ?>">
<input type="submit" id="butt" onclick="updateTT1()" value="Calculate Attainment Level">
<input type="submit" id="butt" value="Save" onclick="updateTT1()">
<input type="submit" id="butt" onclick="window.print()" value="Print">
</form>

<div id="result"></div>
  </div>
  </div>
  
  <script>
   function showQuestions(pattern, callback) {
  var xhr = new XMLHttpRequest();
  xhr.open('POST', 'get_qpattern.php?tt2=true', true);
  xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
  xhr.send('pattern=' + pattern);

  xhr.onload = function() {
    if (xhr.status === 200) {
      var response = xhr.responseText;
      document.getElementById('ques').innerHTML = response;
      callback(); // Call the callback function
    }
  }
}
function updateLowerRangeOptions(upperRangeValue, lowerRangeId) {
    const lowerRangeSelect = document.getElementById(lowerRangeId);
    lowerRangeSelect.innerHTML = ''; // clear existing options
    for (let j = 50; j < upperRangeValue; j += 10) {
      const option = document.createElement('option');
      option.value = j;
      option.text = j;
      lowerRangeSelect.appendChild(option);
    }
  }

window.onload = function() {
  
  var selectedPattern = '<?php echo $_COOKIE['pattern']; ?>';
  console.log(selectedPattern);
  showQuestions(selectedPattern, function() {
    var selectFields = document.querySelectorAll('select');
    selectFields.forEach(function(field) {
      var id = field.id;
      var storedValue = sessionStorage.getItem(id);
      if (storedValue) {
        field.value = storedValue;
      }
    });
    // Get the upper range values and update the lower range options
  var upperRangeSelects = document.querySelectorAll('select[name^="upperRangeQ"]');
  upperRangeSelects.forEach(function(upperRangeSelect) {
    var upperRangeValue = upperRangeSelect.value;
    var lowerRangeId = 'lowerRangeQ' + upperRangeSelect.id.replace('upperRangeQ', '');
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
  
   
}

  </script>

<script>
document.getElementById('atForm').addEventListener('submit', function(event) {
  event.preventDefault();

  // Get form data
  var formData = new FormData(this);

  // Send form data to at.php using AJAX
  var xhr = new XMLHttpRequest();
  xhr.open('POST', 'at1new.php', true);
  xhr.onload = function() {
    if (xhr.status === 200) {
      // Display the result
      document.getElementById('result').innerHTML = xhr.responseText;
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

/*window.onload = function() {
    
    var selectedPattern = '<?php //echo $_COOKIE['pattern']; ?>';
    console.log(selectedPattern);
    showQuestions(selectedPattern);
  var selectFields = document.querySelectorAll('select');
  selectFields.forEach(function(field) {
    var id = field.id;
    var storedValue = sessionStorage.getItem(id);
    if (storedValue) {
      field.value = storedValue;
    }
  });
}*/
</script>

<script>
function updateTT1() {
  const idValue = '<?php echo $_COOKIE['common_id'];?>';// Replace with the actual ID of the row you want to update
  const xhr = new XMLHttpRequest();
  xhr.open("POST", "update_tt2.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.send("common_id=" + idValue);
}
</script>

</main>
</body>

</html>
<?php }else {
    echo "No pattern selected<br>";
    echo "Choose pattern in TT1 page";
} }

include 'esefooter.php'; ?>
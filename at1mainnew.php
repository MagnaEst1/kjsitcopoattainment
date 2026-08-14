<?php 

  session_start();// Check if the user is logged in
  
  ob_start();
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
}


  else{
    include 'eseheader.php';
    $conn = new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coponew');
    if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
    }

    $common_id = $_COOKIE['common_id'] ?? '';
    
    // Determine the default pattern:
    // If cookie is set and not 'Pattern 0', use it. Otherwise, use the first pattern in the database.
    $default_pattern = '';
    if (isset($_COOKIE['pattern']) && $_COOKIE['pattern'] != 'Pattern 0') {
      $default_pattern = $_COOKIE['pattern'];
    } else {
      $pattern_result = $conn->query("SELECT id FROM patterns ORDER BY id LIMIT 1");
      if ($pattern_result && $row = $pattern_result->fetch_assoc()) {
        $default_pattern = $row['id'];
      }
    }

    $tt1Filled = false;
    if (isset($_COOKIE['common_id']) && isset($_COOKIE['username'])) {
      $tt1Stmt = $conn->prepare('SELECT TT1 FROM entries WHERE common_id = ? AND username = ? LIMIT 1');
      if ($tt1Stmt) {
        $tt1Stmt->bind_param('ss', $_COOKIE['common_id'], $_COOKIE['username']);
        $tt1Stmt->execute();
        $tt1Result = $tt1Stmt->get_result();
        $tt1Row = $tt1Result ? $tt1Result->fetch_assoc() : null;
        if ($tt1Row && !empty($tt1Row['TT1']) && $tt1Row['TT1'] !== '0') {
          $tt1Filled = true;
        }
        $tt1Stmt->close();
      }
    }
?>
    <!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <link rel="stylesheet" type="text/css" href="at.css">

  <title>Test 2 Attainment</title>

  <style>
  .archive-status {
    margin: 10px 0 16px;
    padding: 10px 12px;
    border-radius: 8px;
    font-weight: 600;
    display: inline-block;
  }
  .archive-status.success {
    background: #e8f5e9;
    color: #1b5e20;
    border: 1px solid #a5d6a7;
  }
  .archive-status.info {
    background: #e3f2fd;
    color: #0d47a1;
    border: 1px solid #90caf9;
  }
  </style>
</head>
<body>
<main class="content">
<h1>Test 2 Attainment</h1>
<div class="op">
<?php
    if ($tt1Filled) {
      echo "<p class='archive-status success' style='font-size: 0.85em; margin: 5px 0;'>";
      echo "<i class='fa-solid fa-circle-check'></i> Default pattern applied. ";
      echo "<button type='button' onclick='togglePatternSelection()' style='background: none; border: none; color: #1b5e20; text-decoration: underline; font-weight: bold; cursor: pointer; font-size: 1em; padding: 0; margin-left: 10px;'>Change</button>";
      echo "</p>";
    } else {
      echo "<p class='archive-status info' style='font-size: 0.85em; margin: 5px 0;'>";
      echo "<i class='fa-solid fa-circle-info'></i> Please choose a pattern to continue. ";
      echo "<button type='button' onclick='togglePatternSelection()' style='background: none; border: none; color: #0d47a1; text-decoration: underline; font-weight: bold; cursor: pointer; font-size: 1em; padding: 0; margin-left: 10px;'>Change</button>";
      echo "</p>";
    }
?>

<form method="post" action="at1.php" enctype="multipart/form-data" id="atForm">
  
  <div id="pattern-selection-container" style="display: none; margin-top: 10px; margin-bottom: 20px;">
    <label for="pattern">Select Test Pattern:</label>
    <select name="pattern" id="pattern" onchange="changePattern(this.value)">
      <?php
      $query = "SELECT * FROM patterns";
      $result = $conn->query($query);
      while ($row = $result->fetch_assoc()) {
        $pattern_id = $row['id'];
        $pattern_labels = $row['pattern_labels'];
        $selected = ($pattern_id == $default_pattern) ? 'selected' : '';
        echo "<option value='$pattern_id' $selected>$pattern_labels</option>";
      }
      ?>
    </select>
  </div>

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
function togglePatternSelection() {
  var container = document.getElementById('pattern-selection-container');
  if (container.style.display === 'none') {
    container.style.display = 'block';
  } else {
    container.style.display = 'none';
  }
}

function changePattern(patternValue) {
  document.cookie = "pattern=" + encodeURIComponent(patternValue) + "; path=/; max-age=18000";
  showQuestions(patternValue, function() {
    var upperRangeSelects = document.querySelectorAll('select[name^="upperRangeQ"]');
    upperRangeSelects.forEach(function(upperRangeSelect) {
      var upperRangeValue = upperRangeSelect.value;
      var lowerRangeId = 'lowerRangeQ' + upperRangeSelect.id.replace('upperRangeQ', '');
      updateLowerRangeOptions(upperRangeValue, lowerRangeId);
    });
  });
}

function showQuestions(pattern, callback) {
  var xhr = new XMLHttpRequest();
  xhr.open('POST', 'get_qpattern.php?tt2=true', true);
  xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
  xhr.send('pattern=' + pattern);

  xhr.onload = function() {
    if (xhr.status === 200) {
      var response = xhr.responseText;
      document.getElementById('ques').innerHTML = response;
      if (callback) callback(); // Call the callback function
    }
  }
}
function updateLowerRangeOptions(upperRangeValue, lowerRangeId) {
    const lowerRangeSelect = document.getElementById(lowerRangeId);
    if (!lowerRangeSelect) return;
    lowerRangeSelect.innerHTML = ''; // clear existing options
    for (let j = 35; j < upperRangeValue; j += 5) {
      const option = document.createElement('option');
      option.value = j;
      option.text = j;
      lowerRangeSelect.appendChild(option);
    }
  }

window.onload = function() {
  var selectedPattern = '<?php echo $default_pattern; ?>';
  // Ensure cookie matches the default pattern on load
  document.cookie = "pattern=" + encodeURIComponent(selectedPattern) + "; path=/; max-age=18000";
  
  // Set the dropdown value to match selectedPattern
  var patternSelect = document.getElementById('pattern');
  if (patternSelect) {
    patternSelect.value = selectedPattern;
  }
  
  console.log(selectedPattern);
  showQuestions(selectedPattern, function() {
    var selectFields = document.querySelectorAll('select');
    selectFields.forEach(function(field) {
      var id = field.id;
      if (id === 'pattern') return; // Skip pattern select dropdown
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
      if (id === 'pattern') return; // Skip pattern select dropdown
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
</script>

<script>
function updateTT1() {
  const idValue = '<?php echo $_COOKIE['common_id'] ?? '';?>';// Replace with the actual ID of the row you want to update
  const xhr = new XMLHttpRequest();
  xhr.open("POST", "update_tt2.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.send("common_id=" + idValue);
}
</script>

</main>
</body>

</html>
<?php 
  $conn->close();
} 
include 'esefooter.php'; 
ob_end_flush(); 
?>
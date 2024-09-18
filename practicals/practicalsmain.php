<?php 
  session_start();// Check if the user is logged in
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: manageusers/login.html');
      exit;
}
  else{
    ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="prac.css">
    <title>Practicals</title>
    
    
</head>
<body>
  <div class="op">
    <h1>Practicals</h1>
    <form id="marks-form" action="practicals.php" method="post" enctype="multipart/form-data">
    
    <label for="marks">Marks:</label>
    <input type="file" class="inputfile" accept=".xlsx" name="marks_file" required>
    
    <label for="marks">Mapping:</label>
    <input type="file" class="inputfile" accept=".xlsx" name="mapping_file" required>
        <label for="marks">Total Marks:</label>
        <input type="number" id="marks" name="marks" required>

        <label for="targetPercentage">Target Percentage:</label>
        <select id="targetPercentage" name="targetPercentage">
            <?php for ($i = 50; $i <= 100; $i += 10) : ?>
                <option value="<?php echo $i; ?>"><?php echo $i; ?>%</option>
            <?php endfor; ?>
        </select>


        <label for="upperRange">Upper Range:</label>
        <select id="upperRange" name="upperRange">
            <?php for ($i = 50; $i <= 100; $i += 10) : ?>
                <option value="<?php echo $i; ?>"><?php echo $i; ?>%</option>
            <?php endfor; ?>
        </select>
        
        <label for="lowerRange">Lower Range:</label>
        <select id="lowerRange" name="lowerRange">
            <?php for ($i = 50; $i <= 100; $i += 10) : ?>
                <option value="<?php echo $i; ?>"><?php echo $i; ?>%</option>
            <?php endfor; ?>
        </select>

        

        <input type="submit" id="butt"  value="Submit">
    </form>
    

    <div id="result"></div>
            </div>

    
</body>

<script>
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
    </script>
</html>



    

<head>
  

  <title>Practicals Exit Attainment</title>

</head>
<body>
<h1>Practicals Exit Attainment</h1>

<div class="op"> 
<form method="post" action="practicalse.php" enctype="multipart/form-data" id="courseForm">
  
<input type="file" name="excel_file" accept=".xlsx" class="inputfile" required><br>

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
  if(isset($_GET['withoutorals'])){
    ?>
  xhr.open('POST', 'practicalse.php?withoutorals=true', true);
  <?php
  }
  if(isset($_GET['withorals'])){?>
    xhr.open('POST', 'practicalse.php?withorals=true', true);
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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practicals</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 0 auto;
            padding: 2rem;
        }

        h1 {
            text-align: center;
            margin-bottom: 2rem;
        }

        form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
        }

        input[type="number"] {
            padding: 0.5rem;
            width: 100%;
        }

        select {
            padding: 0.5rem;
            width: 100%;
        }

        input[type="submit"] {
            grid-column: 1 / 3;
            margin-top: 2rem;
        }

        #result, #result1{
            margin-top: 2rem;
            padding: 1rem;
            border: 1px solid #ccc;
            border-radius: 0.5rem;
            background-color: #f9f9f9;
        }
    </style>
   <link rel="stylesheet" type="text/css" href="practicalsmain.css"> 
</head>
<body>
    <h1>Practicals</h1>
    <form id="marks-form" action="practicals.php" method="post" enctype="multipart/form-data">
    
    <label for="marks">Marks:</label><input type="file" name="marks_file" required>
    
    <label for="marks">Mapping:</label>
    <input type="file" name="mapping_file" required>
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

        

        <input type="submit" value="Submit" id="butt">
    </form>

    <div id="result"></div>

    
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


<?php 
  session_start();// Check if the user is logged in
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: manageusers/login.html');
      exit;
}
  else{
    //include 'eseheader.php';
  
    //include '.\\manageusers\\header.php';?>
    <!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" type="text/css" href="at.css">

  <title>Practicals Exit Attainment</title>

</head>
<body>
<h1>Practicals Exit Attainment</h1>

<div class="op"> 
<form method="post" action="practicalse.php" enctype="multipart/form-data" id="courseForm">
  
<input type="file" name="excel_file" accept=".xlsx" class="inputfile" required>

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
  xhr.open('POST', 'practicalse.php', true);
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
  <?php } exit;?>
</html>
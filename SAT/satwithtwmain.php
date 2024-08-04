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
    <h1>SAT with TW</h1>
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
            fetch('satw.php', {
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
  

</body> 
  <?php } exit;?>

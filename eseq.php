<?php
  session_start();// Check if the user is logged in
  
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
      // Redirect to login page if not logged in
      header('Location: login.html');
      exit;
  } else {
    include 'eseheader.php';

}

?>
<html lang="en">
<head><link rel="stylesheet" type="text/css" href="at.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">   
</head>
<body>
    <div class="op">
        <select name="pattern" id="pattern" onchange="showQuestions(this.value)"><option selected disabled>Select Pattern</option>
            <?php 
            // Database connection settings
    $servername = "localhost";
    $username = "coporoot";
    $password = "ouT5sHs4UbBAKG6";
    $dbname = "coponew";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
    }
    $pattern_labels = "SELECT DISTINCT pattern_labels FROM esepatterns";
    $stmt = $conn->prepare($pattern_labels);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()){
        echo '<option value="'. $row["pattern_labels"]. '">'. $row["pattern_labels"].'</option>';
    }
             ?>
        </select><a class="format-btn" href="./copoformats/Theory/ESE.xlsx">Format</a>
        <form action="/eseqsave.php" method="post" enctype="multipart/form-data" id="atForm"><input type="file" name="excel_file" accept=".xlsx" class="inputfile" required><div class="ques" id="ques" style="flex-wrap:wrap"></div></form>
        <div id="result"></div></div></body><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#atForm').on('submit', function(event) {
        event.preventDefault(); // Prevent the default form submission

        // Create a FormData object to hold the form data
        var formData = new FormData(this);

        $.ajax({
            url: 'eseqsave.php', // The URL to send the request to
            type: 'POST', // The request type
            data: formData, // Use FormData object
            processData: false, // Prevent jQuery from automatically transforming the data into a query string
            contentType: false, // Set content type to false to let the browser set it
            success: function(response) {
                $('#result').html(response); // Replace the content of the result div with the response
            },
            error: function(xhr, status, error) {
                $('#result').html('An error occurred: ' + error); // Handle errors
            }
        });
    });
});
</script>
<script>
    function storeInputValue(id) {
  var value = document.getElementById(id).value;
  sessionStorage.setItem(id, value);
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
  function showQuestions(pattern) {
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'eseqgetq_pattern.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.send('pattern=' + pattern);

    xhr.onload = function() {
      if (xhr.status === 200) {
        var response = xhr.responseText;
        document.getElementById('ques').innerHTML = response;
        setTimeout(function() {
        var upperRangeSelects = document.querySelectorAll('select[name^="upperRangeQ"]');
        upperRangeSelects.forEach(function(upperRangeSelect) {
          var upperRangeValue = upperRangeSelect.value;
          var lowerRangeId = 'lowerRangeQ' + upperRangeSelect.id.replace('upperRangeQ', '');
          updateLowerRangeOptions(upperRangeValue, lowerRangeId);
        });
      }, 50);
      }
    }
  }
  document.addEventListener('DOMContentLoaded', function(){
  document.getElementById('pattern').addEventListener('change', function(){
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'eseqgetq_pattern.php?tt1=true', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.send('pattern=' + this.value);

    xhr.onload = function() {
      if (xhr.status === 200) {
        var response = xhr.responseText;
        var quesElement = document.getElementById('ques');
        if (quesElement) {
          quesElement.innerHTML = response;
        } else {
          console.error('Element with id "ques" not found');
        }
      } else {
        console.error('Request failed. Returned status of ' + xhr.status);
      }
    }
  });
});
</script>

<?php
include 'esefooter.php';
?>
<script> if (window.history.replaceState) {
    window.history.replaceState(null, '', window.location.href);
}
</script>
<?php
require_once '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

session_start();// Check if the user is logged in

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    // Redirect to login page if not logged in
    header('Location: login.html');
    exit;
}
else{
  if (!isset($_GET['ajax']) || $_GET['ajax'] !== '1') {
    $practicals = 'Practicals';
  include '../eseheader.php';
}
// Function to determine the level based on percentage and given ranges
function determine_level($percentage, $upper_range, $lower_range) {
  if ($percentage >= $upper_range) {
    return 3;
  } elseif ($lower_range <= $percentage && $percentage < $upper_range) {
    return 2;
  } else {
    return 1;
  }
}

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  // Check if the file was uploaded successfully
  if ($_FILES['file']['error'] != 0) {
    echo "Error uploading file: " . $_FILES['file']['error'];
    exit;
  }
  $totalmarks = $_POST['totalmarks'];
  // Step 2: Define the target scores based on percentage criteria
  $target_value = $_POST['target_value']; // Get the target value from a form submission
  $target_score = ($target_value / 100) * $totalmarks;

  // Step 1: Read the Excel data into a PhpSpreadsheet object
  //$file_path = 'IA.xlsx'; // Update the path to your file
  $file_path = $_FILES['file']['tmp_name']; // Get the uploaded file
  $reader = new Xlsx();
  $spreadsheet = $reader->load($file_path);
  $sheet = $spreadsheet->getActiveSheet();
  $data = array_slice($sheet->toArray(), 1);
  
  // Step 3: Calculate the number of students meeting or exceeding target for each question
  $above_target = array_map(function($row) use ($target_score) {
    return $row[1] >= $target_score; // Assuming the marks are in the first column
  }, $data);

  // Step 4: Calculate the percentage of students meeting or exceeding target for each question
  $num_students = count($data);
  $percentage = array_sum($above_target) / $num_students * 100;
    

  echo "Percentage of students meeting/exceeding target: " . number_format($percentage, 2) . "%";

  // Step 5: Determine levels based on the percentages
  $upper_range = $_POST['upper_range'];
  $lower_range = $_POST['lower_range'];
  $level = determine_level($percentage, $upper_range, $lower_range);

  // Step 6: Print or use the levels as needed
  ?>
  <html>
    
    
  <br></html><?php
$common_id =$_COOKIE['common_id'];

  echo "Level for Question: $level";
  echo "<br><br>";
  $conn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coposave_data");
  if (isset($_GET['withassgn'])) {
    echo "<button id=\"butt\" onclick=\"location.href='practicalsassgn.php'\">Continue</button>";
}else{
  echo "<button id=\"butt\" onclick=\"location.href='potable.php?commonid=$common_id'\">Continue</button>";
}
if (!$conn) {
    die("Connection failed: ". mysqli_connect_error());
}

//$common_id =  mt_rand(1, 1000000); // Generate a unique Common_ID

  $sql = "UPDATE practicals SET O_LO= '$level' WHERE common_id='$common_id'";
  mysqli_query($conn, $sql);
} else {
  // Display the form if the request method is not POST
  ?>
  <!-- HTML form to input target value, upper range, and lower range -->
  <head>
    <link rel="stylesheet" type="text/css" href="../ia.css">
    <style>
    input::-webkit-outer-spin-button, input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}</style>
    </head>
  <h1 id="title">Orals</h1>
  <body><div class="op">
  <form method="post" enctype="multipart/form-data" id="myForm">
    <label for="file"></label>
    <input type="file" id="file" name="file" accept=".xlsx" class="inputfile" required><a class="format-btn" href="../copoformats/Practicals/PracticalsOrals.xlsx">Format</a>
    <br><br>
    <label for="totalmarks">Enter Marks:</label>
    <input type="number" id="totalmarks" name="totalmarks" value="20"><br>
    <label for="target_value">Enter the target value:</label>
    <select name="target_value" id="target_value" required onchange="storeInputValue('target_value')">
    <?php for ($i = 50; $i <= 100; $i+=10) { ?>
      <option id="option" value="<?php echo $i; ?>"><?php echo $i; ?></option>
    <?php } ?></select><br>
    <label for="upper_range">Enter the upper range:</label>
    
    <select name="upper_range" id="upper_range" required onchange="storeInputValue('upper_range')">
  <?php for ($i = 50; $i <= 100; $i += 10) { ?>
    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
  <?php } ?>
</select><br>
<label for="lower_range">Enter the lower range:</label>
    <select name="lower_range" id="lower_range" required onchange="storeInputValue('lower_range')">
  <?php for ($i = 50; $i <= 100; $i += 10) { ?>
    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
  <?php } ?>
</select><br></body><br>
<input type="submit" value="Submit" id="butt" onclick="updateTT1()"><br>
    
 

    
  </form><button onclick="history.go(-1)" id="butt">Back</button>
  <div id="result"></div></div>
  <script>
    document.getElementById('butt').addEventListener('click', function(event) {
        event.preventDefault();
        var formData = new FormData(document.getElementById('myForm'));
        var xhr = new XMLHttpRequest();
        xhr.open('POST', './practicalswmain.php?ajax=1<?php if (isset($_GET['withassgn'])) { echo '&&withassgn=true'; }?>', true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                document.getElementById('result').innerHTML = xhr.responseText;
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
}
</script>

<!---<script>
function updateTT1() {
  const idValue = '<?php //echo $_COOKIE['common_id'];?>';// Replace with the actual ID of the row you want to update
  const xhr = new XMLHttpRequest();
  xhr.open("POST", "update_ia.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.send("common_id=" + idValue);
}
</script>--->
  <?php
   
   
}

  }?>






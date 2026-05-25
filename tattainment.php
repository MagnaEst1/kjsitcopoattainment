<script src="htmx.js"></script><?php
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
//Theory
for ($i=0; $i < 6; $i++) { 
$sql = "SELECT id, common_id, s.subject_name, s.year, department_name,datetime FROM user_data u JOIN subjects s ON u.subject_id=s.subject_id";
$stmt = $conn->prepare($sql);
//$stmt->bind_param("s", $_COOKIE["username"]);
$stmt->execute();
$result = $stmt->get_result();

// Create a dropdown menu with the user data
echo "<div class=\"container". $i . "\" style='display:flex; '>";
    if ($result->num_rows > 0) {
echo "<form><select name='common_id' id=". $i ." class='subjects'>";

while($row = $result->fetch_assoc()) {

 
  echo "<option value='" . $row["common_id"] . "'>"  . $row["subject_name"] . " - " . $row["year"]. " - "   . $row["department_name"] ." - ". $row["common_id"] . "</option>";
}
echo "<option value='None'>None</option></select>";

echo "<button type='submit' class=\"inbutt\" hx-post=\"/attainment.php\" hx-target=\"#res". $i ."\">Show data</button></form><div id='res". $i. "'></div></div>";
}
else {
  echo "No data available";
}
}
?><script>
// Get all elements with the class 'subjectPracticals'
var selects = document.getElementsByClassName('subjects');
var buttons = document.getElementsByClassName('inbutt');

// Loop through each select element and add an event listener
for (var j = 0; j < selects.length; j++) {
    (function(index) {
        selects[index].addEventListener('change', function() {
            var button = buttons[index]; // Get the corresponding button
            if (this.value === 'None') {
                button.style.display = 'none'; // Hide button
            } else {
                button.style.display = 'block'; // Show button
            }
        });
    })(j); // Immediately invoke the function with the current index
}
</script>
<?php
/*DELIMITER //

-- Trigger for subjects table
CREATE TRIGGER remove_newline_before_insert_subjects
BEFORE INSERT ON subjects
FOR EACH ROW
BEGIN
    SET NEW.subject_name = REPLACE(NEW.subject_name, '\n', ' ');
END; //

CREATE TRIGGER remove_newline_before_update_subjects
BEFORE UPDATE ON subjects
FOR EACH ROW
BEGIN
    SET NEW.subject_name = REPLACE(NEW.subject_name, '\n', ' ');
END; //

-- Trigger for subjects_practicals table
CREATE TRIGGER remove_newline_before_insert_subjects_practicals
BEFORE INSERT ON subjectspracticals
FOR EACH ROW
BEGIN
    SET NEW.subject_name = REPLACE(NEW.subject_name, '\n', '');
END; //

CREATE TRIGGER remove_newline_before_update_subjects_practicals
BEFORE UPDATE ON subjectspracticals
FOR EACH ROW
BEGIN
    SET NEW.subject_name = REPLACE(NEW.subject_name, '\n', ' ');
END; //

-- Trigger for subjects_sat table
CREATE TRIGGER remove_newline_before_insert_subjects_sat
BEFORE INSERT ON subjectssat
FOR EACH ROW
BEGIN
    SET NEW.subject_name = REPLACE(NEW.subject_name, '\n', ' ');
END; //

CREATE TRIGGER remove_newline_before_update_subjects_sat
BEFORE UPDATE ON subjectssat
FOR EACH ROW
BEGIN
    SET NEW.subject_name = REPLACE(NEW.subject_name, '\n', ' ');
END; //



DELIMITER ;*/
echo "<hr>"; //Practicals
// Database connection details
$servername = "localhost";
$username = "coporoot";
$password = "ouT5sHs4UbBAKG6";
$dbname = "coposave_data";

// Create connection
$connsavedata = new mysqli($servername, $username, $password, $dbname);
for ($i=0; $i < 6; $i++) { 
// Get unique common_ids and subjects
$sql = "SELECT DISTINCT common_id, subject_id,datetime FROM practicals";
$result = $connsavedata->query($sql);
// Populate the dropdown with unique values
if ($result->num_rows > 0) {
  ?><div style='display:flex'><form>
    <select name="common_id" class="subjectPracticals">
      <?php
  while($row = $result->fetch_assoc()) {
    $subjectId = $row["subject_id"];
$subjectQuery = "SELECT subject_name, year FROM subjectspracticals WHERE subject_id = ?";
$stmt = $conn->prepare($subjectQuery);
$stmt->bind_param("s", $subjectId);
$stmt->execute();
$subjectResult = $stmt->get_result();

if ($subjectResult->num_rows > 0) {
$subjectData = $subjectResult->fetch_assoc();
$subject = $subjectData['subject_name'];
$year = $subjectData['year'];
} else {
$subject = 'Unknown Subject';
$year = 'Unknown Year';
}
      //echo "<option value='" . $row["id"] . "' $selected>"  . $row["subject_id"] . " - " . $rowysuser["year"]. " - "   . $row["department_name"] ." - ". $row["common_id"] . "</option>";
    
      //$selected = $_POST["common_id"] == $row["common_id"] . "," . $row["subject_id"] ? "selected" : "";
      echo "<option value='" . $row["common_id"] . "," . $row["subject_id"] . "'>".   $subject . " - " . $year. " - " .$row["common_id"].  "</option>";
  
     }
  ?><option value='None'>None</option>
  </select>

  <button class="practicals" type="submit" hx-post='/pattnmnt.php' hx-target='#resp<?php echo $i?>'>Show Table</button></form>
  <div id="resp<?php echo $i?>"></div>
    </div>
    <script>
            // Get all elements with the class 'subjectPracticals'
            var selectsp = document.getElementsByClassName('subjectPracticals');
            var buttonsp = document.getElementsByClassName('practicals');

            // Loop through each select element and add an event listener
            for (var j = 0; j < selects.length; j++) {
                (function(index) {
                    selectsp[index].addEventListener('change', function() {
                        var buttonp = buttonsp[index]; // Get the corresponding button
                        if (this.value === 'None') {
                            buttonp.style.display = 'none'; // Hide button
                        } else {
                            buttonp.style.display = 'block'; // Show button
                        }
                    });
                })(j); // Immediately invoke the function with the current index
            }
        </script>
  <?php
  
} else {
  echo "<p>No data available</p>";
}

}
?><hr><?php 
for ($i=0; $i < 6; $i++) { ?>
<div class="op" style='display:flex'>
<form method="post" id ='common-id-form' class="wsatform">
    <?php
    // Database connection settings
$servername = "localhost";
$username = "coporoot";
$password = "ouT5sHs4UbBAKG6";
$dbname = "coponew";

// Create connection
$connysuser = new mysqli($servername, $username, $password, $dbname);
    // Database connection details
    $servername = "localhost";
    $username = "coporoot";
    $password = "ouT5sHs4UbBAKG6";
    $dbname = "coposave_data";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
    }

    // Get unique common_ids and subjects
    $sql = "SELECT DISTINCT common_id, subject_id,datetime FROM sat";
    $result = $conn->query($sql);
    $selectedCommonId = isset($_GET['common_id'])? $_GET['common_id'] : (isset($_POST['common_id'])? explode(',', $_POST['common_id'])[0] : '');
    // Populate the dropdown with unique values
    if ($result->num_rows > 0) {?>
      <select name="common_id" id="common_id" onchange="document.getElementById('common-id-form').submit()">
  <?php
      while($row = $result->fetch_assoc()) {
        // Fetch the subject name based on subject_id
        $subjectId = $row["subject_id"];
$subjectQuery = "SELECT subject_name, year FROM subjectssat WHERE subject_id = ?";
$stmt = $connysuser->prepare($subjectQuery);
$stmt->bind_param("s", $subjectId);
$stmt->execute();
$subjectResult = $stmt->get_result();

if ($subjectResult->num_rows > 0) {
    $subjectData = $subjectResult->fetch_assoc();
    $subject = $subjectData['subject_name'];
    $year = $subjectData['year'];
} else {
    $subject = 'Unknown Subject';
    $year = 'Unknown Year';
}

        echo "<option value='" . $row["common_id"] . "," . $row["subject_id"] . "' $selected>" .  $subject . " - " . $year. " - " . $row["common_id"].  "</option>";
      }?></select>

      <button id="butt" type="submit" hx-post='/sattnmnt.php' hx-target='#ress<?php echo $i?>'>Show Table</button></form><div id='ress<?php echo $i?>'></div></div><?php
    } else {
      echo "<p>No data available</p>";
    }

  }
    
    ?>
    


























    
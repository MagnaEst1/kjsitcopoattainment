

<?php 
include 'eseheader.php';
// Theory (common_id selection)
echo '<head>';
echo '<meta name="viewport" content="width=device-width, initial-scale=1" />';
echo '<link rel="stylesheet" type="text/css" href="at.css">';
echo '<style>@import url("https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed&display=swap");</style>';
echo '</head>';
echo "<div id='generated-url'></div>";
echo "<form method='POST' id='theory-form'>";

$servername = "localhost";
$username = "coporoot";
$password = "ouT5sHs4UbBAKG6";
$dbname = "coponew";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT id, common_id, s.subject_name, s.year, department_name, datetime FROM user_data u JOIN subjects s ON u.subject_id = s.subject_id";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
echo "<div class='op'>";
echo "<h3>Theory Section</h3>"; // Label for Theory
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='checkbox-container'>"; 
        echo "<label><input type='checkbox' name='common_id[]' value='" . $row["common_id"] . "' class='theory-checkbox'> " . $row["subject_name"] . " - " . $row["year"] . " - " . $row["department_name"] . "</label>";
        echo "</div>";
    }
} else {
    echo "No data available";
}
?>

<!-- Practicals (common_id selection) -->
<?php 
echo "<h3>Practicals Section</h3>"; // Label for Theory
// Additional PHP code for practicals...
$connsavedata = new mysqli($servername, $username, $password, "coposave_data");

$sql = "SELECT DISTINCT common_id, subject_id, datetime FROM practicals";
$result = $connsavedata->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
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
            echo "<div class='checkbox-container'>";
        echo "<label><input type='checkbox' name='practicalscommon_id[]' value='" . $row["common_id"] . "' class='practical-checkbox'> " . $subject . " - " . $year . " - " . $row["common_id"] . "</label>";
        echo "</div>";
        } else {
            $subject = 'Unknown Subject';
            $year = 'Unknown Year';
        }

        
    }
} else {
    echo "<p>No data available</p>";
}
?>
<?php 
echo "<h3>SAT Section</h3>"; // Label for Theory
// Database connection settings for coponew (for SAT section)
$servername = "localhost";
$username = "coporoot";
$password = "ouT5sHs4UbBAKG6";
$dbname = "coponew";

// Create connection for coponew (SAT section)
$connysuser = new mysqli($servername, $username, $password, $dbname);

// Database connection settings for coposave_data (for the rest of the functionality)
$servername = "localhost";
$username = "coporoot";
$password = "ouT5sHs4UbBAKG6";
$dbname = "coposave_data";

// Create connection for coposave_data
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection for coposave_data
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get unique common_ids and subjects from SAT table in coposave_data
$sql = "SELECT DISTINCT common_id, subject_id, datetime FROM sat";
$result = $conn->query($sql);

// Populate the dropdown with unique values from SAT
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Fetch the subject name and year based on subject_id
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
              // Add a checkbox for each SAT subject
        echo "<div class='checkbox-container'>";
        echo "<label><input type='checkbox' name='satcommon_id[]' value='" . $row["common_id"] . "' class='sat-checkbox'> " . $subject . " - " . $year . " - " . $row["common_id"] . "</label>";
        echo "</div>";
        } else {
            $subject = 'Unknown Subject';
            $year = 'Unknown Year';
        }

      
    }
    echo "</div><br>";
    echo "<button type='button' id='butt'>Generate URL</button>";
    echo "</form>";
} else {
    echo "<p>No data available for SAT section</p>";
}


include 'esefooter.php';
?>

<script>
// Ensure script runs after DOM is fully loaded
document.addEventListener('DOMContentLoaded', function () {

    document.querySelector('.generate-url-btn').addEventListener('click', function (e) {
        e.preventDefault(); // Prevent default form submission
        
        let selectedTheoryCommonIds = [];
        let selectedPracticalsCommonIds = [];
        let selectedSatCommonIds = [];

        // Collect selected common_ids for theory (example: add your theory section collection logic)
        document.querySelectorAll('.theory-checkbox:checked').forEach(function (checkbox) {
            selectedTheoryCommonIds.push(checkbox.value);
        });

        // Collect selected common_ids for practicals (example: add your practical section collection logic)
        document.querySelectorAll('.practical-checkbox:checked').forEach(function (checkbox) {
            selectedPracticalsCommonIds.push(checkbox.value);
        });

        // Collect selected common_ids for SAT
        document.querySelectorAll('.sat-checkbox:checked').forEach(function (checkbox) {
            selectedSatCommonIds.push(checkbox.value);
        });

        // Construct the URL if there are selected common_ids
        if (selectedTheoryCommonIds.length > 0 || selectedPracticalsCommonIds.length > 0 || selectedSatCommonIds.length > 0) {
            let url = 'http://localhost:5500/potableexcelfile.php?' + 
                      (selectedTheoryCommonIds.length > 0 ? 'common_id=' + selectedTheoryCommonIds.join(',') : '') +
                      (selectedPracticalsCommonIds.length > 0 ? '&practicalscommon_id=' + selectedPracticalsCommonIds.join(',') : '') +
                      (selectedSatCommonIds.length > 0 ? '&satcommon_id=' + selectedSatCommonIds.join(',') : '');

            console.log('Generated URL: ', url); // Display the generated URL

            // Show the URL in a div
            //document.getElementById('generated-url').textContent = url;
            window.location.href=url;
        } else {
            //alert("Please select at least one subject.");
        }
    });

});
</script>

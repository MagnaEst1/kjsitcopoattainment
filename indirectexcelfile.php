<?php 
include 'eseheader.php';
echo '<head>';
echo '<meta name="viewport" content="width=device-width, initial-scale=1" />';
echo '<link rel="stylesheet" type="text/css" href="at.css">';
echo '<style>@import url("https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed&display=swap");</style>';
echo '</head>';

$servername = "localhost";
$username = "coporoot";
$password = "ouT5sHs4UbBAKG6";
$dbname = "coponew";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "<h3>Indirect Section</h3>"; // Label for Theory
// Additional PHP code for practicals...
$connsavedata = new mysqli($servername, $username, $password, "coposave_data");

$sql = "SELECT DISTINCT common_id, subject_id FROM indirect";
$result = $connsavedata->query($sql);

// Start the form
echo "<form id='commonIdForm' method='GET' onsubmit='return submitForm()'>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $subjectId = $row["subject_id"];
        $subjectQuery = "SELECT subject_name, year FROM subjects WHERE subject_id = ?";
        $stmt = $conn->prepare($subjectQuery);
        $stmt->bind_param("s", $subjectId);
        $stmt->execute();
        $subjectResult = $stmt->get_result();

        if ($subjectResult->num_rows > 0) {
            $subjectData = $subjectResult->fetch_assoc();
            $subject = $subjectData['subject_name'];
            $year = $subjectData['year'];
            echo "<div class='checkbox-container'>";
            echo "<label><input type='checkbox' name='common_id[]' value='" . $row["common_id"] . "' class='practical-checkbox'> " . $subject . " - " . $year . " - " . $row["common_id"] . "</label>";
            echo "</div>";
        } else {
            $subject = 'Unknown Subject';
            $year = 'Unknown Year';
        }
    }
} else {
    echo "<p>No data available</p>";
}


echo "<br><button id='butt' type='submit'>Submit</button>";

// End the form
echo "</form>";
include 'esefooter.php';
?>

<script>
function submitForm() {
    // Get all checked checkboxes
    const checkboxes = document.querySelectorAll('input[name="common_id[]"]:checked');
    const commonIds = Array.from(checkboxes).map(checkbox => checkbox.value);
    
    // Construct the URL with selected common_ids
    const url = 'http://localhost:5500/indirectpotableexcelfile.php?common_id=' + commonIds.join(',');

    // Redirect to the constructed URL
    window.location.href = url;

    // Prevent the form from submitting the traditional way
    return false;
}
</script>
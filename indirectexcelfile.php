<?php 
$dashboard = 'Indirect';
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
$con = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coponew");
$departments_sql = "SELECT * FROM departments";
$departments_result = mysqli_query($con, $departments_sql);
if (!$departments_result) {
    die("Departments query failed: ". mysqli_error($con));
}
echo "<h3>Indirect Section</h3>"; 
$connsavedata = new mysqli($servername, $username, $password, "coposave_data");

$sql = "SELECT DISTINCT common_id, subject_id FROM indirect";
$result = $connsavedata->query($sql);
?>
<form method='POST' id='theory-form'>
    <div class='form-filter'>
        <label for='year'>Select Year:</label>
        <select name='filter_year' id='year'>
            <option value=''>-- Select Year --</option>
            <option value='2022-23'>2022-23</option>
            <option value='2023-24'>2023-24</option>
            <option value='2024-25'>2024-25</option>
            <option value='2025-26'>2025-26</option>
        </select>

        <label>Department:</label>
        <select name='department' id="dep">
            <option value=''>-- Select Department --</option>
            <?php
            while ($department = mysqli_fetch_array($departments_result, MYSQLI_ASSOC)) {
                $selected = (isset($_POST['department']) && $_POST['department'] == $department["id"]) ? " selected" : "";
                echo "<option value='". $department["id"]. "'$selected>". $department["department_name"]. "</option>";
            }
            ?>
        </select>

        <button type='submit' id="butt" name='filter_submit'>Filter</button>
    </div>
</form>
<?php
// Start the form
echo "<form id='commonIdForm' method='GET' onsubmit='return submitForm()'>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $subjectId = $row["subject_id"];
        $subjectQuery = "SELECT subject_name, year FROM subjects WHERE subject_id = ?";
$params = [$subjectId];
$types = "s";

if (!empty($_POST['filter_year'])) {
    $subjectQuery .= " AND year = ?";
    $params[] = $_POST['filter_year'];
    $types .= "s";
}

if (!empty($_POST['department'])) {
    $subjectQuery .= " AND department_id = ?";
    $params[] = $_POST['department'];
    $types .= "s";
}

        $stmt = $conn->prepare($subjectQuery);
        $stmt->bind_param($types, ...$params);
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
    const baseUrl = "<?php
    $host = $_SERVER['HTTP_HOST'];
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';

    if ($host === 'localhost') {
        echo $protocol . '://localhost:5500';
    } elseif ($host === 'copo.kjsieit.in') {
        echo $protocol . '://copo.kjsieit.in';
    } else {
        echo $protocol . '://' . $host;
    }
?>";// Construct the URL with selected common_ids
    const url = baseUrl +'/indirectpotableexcelfile.php?common_id=' + commonIds.join(',');

    // Redirect to the constructed URL
    window.location.href = url;

    // Prevent the form from submitting the traditional way
    return false;
}
</script>
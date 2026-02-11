

<?php 
session_start();
// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: manageusers/login.html');
    exit;
}

// Check if username cookie exists
if (!isset($_COOKIE['username'])) {
    header('Location: manageusers/login.html');
    exit;
}

// Check if user is admin or regular user
$is_admin = isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
$current_username = $_COOKIE['username'];

$dashboard = 'Direct';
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
$filter_year = $_POST['filter_year'] ?? '';
$department_id = $_POST['department'] ?? '';

$sql = "SELECT id, common_id, s.subject_name, s.year, department_name, datetime 
        FROM user_data u 
        JOIN subjects s ON u.subject_id = s.subject_id 
        WHERE 1";

// Add username filter for regular users
if (!$is_admin) {
    $sql .= " AND u.username = '" . $conn->real_escape_string($current_username) . "'";
}

if (!empty($filter_year)) {
    $sql .= " AND s.year = '" . $conn->real_escape_string($filter_year) . "'";
}
if (!empty($department_id)) {
    $sql .= " AND s.department_id = '" . $conn->real_escape_string($department_id) . "'";
}
$selected_year = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the selected year and department from the POST data
    $selected_year = isset($_POST['filter_year']) ? $_POST['filter_year'] : '';
    }

$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
echo "<div class='op'>";
$con = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coponew");
$departments_sql = "SELECT * FROM departments";
$departments_result = mysqli_query($con, $departments_sql);
if (!$departments_result) {
    die("Departments query failed: ". mysqli_error($con));
}?>
<form method='POST' id='theory-form'>
    <div class='form-filter'>
        <label for='year'>Select Year:</label>
        <select name='filter_year' id='year'>
        <option value=''>-- Select Year --</option>
        <option value='2022-23' <?php echo ($selected_year == '2022-23') ? 'selected' : ''; ?>>2022-23</option>
        <option value='2023-24' <?php echo ($selected_year == '2023-24') ? 'selected' : ''; ?>>2023-24</option>
        <option value='2024-25' <?php echo ($selected_year == '2024-25') ? 'selected' : ''; ?>>2024-25</option>
        <option value='2025-26' <?php echo ($selected_year == '2025-26') ? 'selected' : ''; ?>>2025-26</option>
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
echo "<h3>Theory Section</h3>"; // Label for Theory
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='checkbox-container'>"; 
        echo "<label><input type='checkbox' name='common_id[]' value='" . $row["common_id"] . "' class='theory-checkbox'> " . $row["subject_name"] . " - " . $row["year"] . " - " .$row["common_id"]. " - " . $row["department_name"] . "</label>";
        echo "</div>";
    }
} else {
    //echo "No data available";
}
?>

<!-- Practicals (common_id selection) -->
<?php 
echo "<h3>Practicals Section</h3>"; // Label for Theory
// Additional PHP code for practicals...
$connsavedata = new mysqli($servername, $username, $password, "coposave_data");

$sql = "SELECT DISTINCT common_id, subject_id, datetime FROM practicals";
// Add username filter for regular users
if (!$is_admin) {
    $sql .= " WHERE username = '" . $connsavedata->real_escape_string($current_username) . "'";
}
$result = $connsavedata->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $subjectId = $row["subject_id"];
        $subjectQuery = "SELECT subject_name, year FROM subjectspracticals WHERE subject_id = ?";

if (!empty($filter_year) || !empty($department_id)) {
    $subjectQuery .= " AND";

    $conditions = [];
    if (!empty($filter_year)) {
        $conditions[] = " year = '" . $conn->real_escape_string($filter_year) . "'";
    }
    if (!empty($department_id)) {
        $conditions[] = " department_id = '" . $conn->real_escape_string($department_id) . "'";
    }
    $subjectQuery .= implode(" AND", $conditions);
}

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
// Add username filter for regular users
if (!$is_admin) {
    $sql .= " WHERE username = '" . $conn->real_escape_string($current_username) . "'";
}
$result = $conn->query($sql);

// Populate the dropdown with unique values from SAT
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Fetch the subject name and year based on subject_id
        $subjectId = $row["subject_id"];
        $subjectQuery = "SELECT subject_name, year FROM subjectssat WHERE subject_id = ?";
        $params = [$subjectId];
        $types = "s"; // for subject_id (string)
        
        if (!empty($filter_year)) {
            $subjectQuery .= " AND year = ?";
            $params[] = $filter_year;
            $types .= "s";
        }
        
        if (!empty($department_id)) {
            $subjectQuery .= " AND department_id = ?";
            $params[] = $department_id;
            $types .= "s";
        }
        $stmt = $connysuser->prepare($subjectQuery);
$stmt->bind_param($types, ...$params);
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
    echo "<br>";
    echo "<button type='button' class='generate-url-btn' id='butt'>Submit</button>";
    echo "</form></div>";
} else {
    echo "<p>No data available for SAT section</p>";
}

// Determine back button based on user role
$back_url = $is_admin ? 'manageusers/dashboard.php' : 'user_dashboard.php';
echo "<div style='text-align: center;'><button id=\"butt\" style=\"width:30%\" onclick=\"location.href='$back_url'\">Back to Dashboard</button></div>";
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
?>";
            let url =  baseUrl + '/potableexcelfile.php?' + 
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

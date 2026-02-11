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

$dashboard = 'Total Attainment';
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

$filter_year = $_POST['filter_year'] ?? '';
$department_id = $_POST['department'] ?? '';

$selected_year = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selected_year = isset($_POST['filter_year']) ? $_POST['filter_year'] : '';
}

$con = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coponew");
$departments_sql = "SELECT * FROM departments";
$departments_result = mysqli_query($con, $departments_sql);
if (!$departments_result) {
    die("Departments query failed: ". mysqli_error($con));
}
?>

<h2 style="text-align: center; margin: 20px 0;">Total Attainment Report</h2>

<form method='POST' id='filter-form'>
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
            mysqli_data_seek($departments_result, 0);
            while ($department = mysqli_fetch_array($departments_result, MYSQLI_ASSOC)) {
                $selected = (isset($_POST['department']) && $_POST['department'] == $department["id"]) ? " selected" : "";
                echo "<option value='". $department["id"]. "'$selected>". $department["department_name"]. "</option>";
            }
            ?>
        </select>

        <button type='submit' id="butt" name='filter_submit'>Filter</button>
    </div>
</form>

<form method='GET' action='totalattainmentexcel_export.php' id='comprehensive-form'>
<?php
// ========== THEORY SECTION ==========
echo "<h3>Theory (Direct) Section</h3>";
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

$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='checkbox-container'>"; 
        echo "<label><input type='checkbox' name='theory_common_id[]' value='" . $row["common_id"] . "' class='theory-checkbox'> " . $row["subject_name"] . " - " . $row["year"] . " - " .$row["common_id"]. " - " . $row["department_name"] . "</label>";
        echo "</div>";
    }
} else {
    echo "<p>No data available</p>";
}

// ========== PRACTICALS SECTION ==========
echo "<h3>Practicals Section</h3>";
$connsavedata = new mysqli($servername, $username, $password, "coposave_data");

$sql = "SELECT DISTINCT common_id, subject_id, datetime FROM practicals";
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
            echo "<label><input type='checkbox' name='practicals_common_id[]' value='" . $row["common_id"] . "' class='practical-checkbox'> " . $subject . " - " . $year . " - " . $row["common_id"] . "</label>";
            echo "</div>";
        }
    }
} else {
    echo "<p>No data available</p>";
}

// ========== SAT SECTION ==========
echo "<h3>SAT Section</h3>";
$connysuser = new mysqli($servername, $username, $password, $dbname);
$connsavedata2 = new mysqli($servername, $username, $password, "coposave_data");

if ($connsavedata2->connect_error) {
    die("Connection failed: " . $connsavedata2->connect_error);
}

$sql = "SELECT DISTINCT common_id, subject_id, datetime FROM sat";
if (!$is_admin) {
    $sql .= " WHERE username = '" . $connsavedata2->real_escape_string($current_username) . "'";
}
$result = $connsavedata2->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $subjectId = $row["subject_id"];
        $subjectQuery = "SELECT subject_name, year FROM subjectssat WHERE subject_id = ?";
        $params = [$subjectId];
        $types = "s";
        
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
            echo "<div class='checkbox-container'>";
            echo "<label><input type='checkbox' name='sat_common_id[]' value='" . $row["common_id"] . "' class='sat-checkbox'> " . $subject . " - " . $year . " - " . $row["common_id"] . "</label>";
            echo "</div>";
        }
    }
} else {
    echo "<p>No data available</p>";
}

// ========== INDIRECT SECTION ==========
echo "<h3>Indirect Section</h3>";
if (!$is_admin) {
    $entries_sql = "SELECT DISTINCT common_id FROM entries WHERE username = '" . $conn->real_escape_string($current_username) . "'";
    $entries_result = $conn->query($entries_sql);
    $user_common_ids = array();
    while ($entry_row = $entries_result->fetch_assoc()) {
        $user_common_ids[] = "'" . $connsavedata->real_escape_string($entry_row['common_id']) . "'";
    }
    
    if (count($user_common_ids) > 0) {
        $sql = "SELECT DISTINCT common_id, subject_id FROM indirect WHERE common_id IN (" . implode(',', $user_common_ids) . ")";
    } else {
        $sql = "SELECT DISTINCT common_id, subject_id FROM indirect WHERE 1=0";
    }
} else {
    $sql = "SELECT DISTINCT common_id, subject_id FROM indirect";
}
$result = $connsavedata->query($sql);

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
            echo "<label><input type='checkbox' name='indirect_common_id[]' value='" . $row["common_id"] . "' class='indirect-checkbox'> " . $subject . " - " . $year . " - " . $row["common_id"] . "</label>";
            echo "</div>";
        }
    }
} else {
    echo "<p>No data available</p>";
}

echo "<br><div style='text-align: center;'>";
echo "<button type='submit' id='butt' style='width:30%; margin: 10px;'>Generate Total Excel Report</button>";
$back_url = $is_admin ? 'manageusers/dashboard.php' : 'user_dashboard.php';
echo "<button type='button' id='butt' style='width:30%; margin: 10px;' onclick=\"location.href='$back_url'\">Back to Dashboard</button>";
echo "</div>";
echo "</form>";

include 'esefooter.php';
$conn->close();
?>

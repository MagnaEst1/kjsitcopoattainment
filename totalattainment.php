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
$view_mode = $_GET['view'] ?? ($_POST['view_mode'] ?? '');
$force_user_view = ($view_mode === 'user');
$effective_is_admin = $is_admin && !$force_user_view;
$current_username = $_COOKIE['username'];

$dashboard = 'Total Attainment';
if ($effective_is_admin) {
    include 'manageusers/header.php';
} else {
    include 'eseheader.php';
}

echo '<head>';
echo '<meta name="viewport" content="width=device-width, initial-scale=1" />';
echo '<link rel="stylesheet" type="text/css" href="at.css">';
echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">';
echo '<style>@import url("https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed&display=swap");</style>';
echo '<style>
.ta-page {
    width: min(1100px, 94%);
    margin: 18px auto 26px auto;
    font-family: "Fira Sans Condensed", sans-serif;
}

.ta-title {
    text-align: center;
    margin: 8px 0 16px 0;
    color: #a50c22;
    font-size: 2rem;
}

.ta-card {
    background-color: rgba(255, 255, 255, 0.24);
    border: 1px solid rgba(255, 255, 255, 0.56);
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.85);
    border-radius: 10px;
    backdrop-filter: blur(10px);
    padding: 14px;
    margin-bottom: 14px;
}

.ta-filter-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(170px, 1fr));
    gap: 10px;
    align-items: end;
}

.ta-filter-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    text-align: left;
}

.ta-filter-field label {
    font-size: 1rem;
    color: #8f0d20;
    font-weight: 700;
}

.ta-filter-field select {
    width: 100%;
    min-width: 0;
    height: 42px;
    font-size: 1rem;
}

.ta-filter-actions {
    display: flex;
    justify-content: flex-end;
}

.ta-section-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}

.ta-section-head h3 {
    margin: 0;
    color: #a50c22;
    font-size: 1.2rem;
}

.ta-mini-btn {
    border: 1px solid #333;
    background: #fff;
    border-radius: 6px;
    padding: 6px 10px;
    cursor: pointer;
    font-weight: 700;
}

.ta-mini-btn:hover {
    background: #a50c22;
    color: #fff;
    border-color: #fff;
}

.ta-items {
    display: grid;
    gap: 8px;
}

.ta-item {
    background: rgba(255, 255, 255, 0.66);
    border: 1px solid #e4d3d6;
    border-radius: 8px;
    padding: 8px 10px;
    text-align: left;
}

.ta-item label {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0;
    font-size: 1rem;
}

.ta-common-id-badge {
    margin-left: auto;
    padding: 3px 8px;
    border-radius: 12px;
    background: #a50c22;
    color: #fff;
    font-size: 0.8rem;
    font-weight: 700;
    white-space: nowrap;
}

.ta-empty {
    color: #5c5c5c;
    font-size: 0.95rem;
    margin: 6px 0;
}

.ta-actions {
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 12px;
}

.ta-actions #butt {
    min-width: 280px;
}

@media only screen and (max-width: 900px) {
    .ta-filter-grid {
        grid-template-columns: 1fr;
    }

    .ta-filter-actions {
        justify-content: stretch;
    }

    .ta-filter-actions #butt {
        width: 100%;
    }

    .ta-actions #butt {
        width: 100%;
        min-width: 0;
    }
}
</style>';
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

<div class="ta-page">
<h2 class="ta-title"><i class="fa-solid fa-chart-line"></i> Total Attainment Report</h2>

<form method='POST' id='filter-form' class='ta-card'>
    <input type='hidden' name='view_mode' value='<?php echo htmlspecialchars($view_mode); ?>'>
    <div class='ta-filter-grid'>
        <div class='ta-filter-field'>
            <label for='year'>Select Year</label>
            <select name='filter_year' id='year'>
                <option value=''>-- Select Year --</option>
                <option value='2022-23' <?php echo ($selected_year == '2022-23') ? 'selected' : ''; ?>>2022-23</option>
                <option value='2023-24' <?php echo ($selected_year == '2023-24') ? 'selected' : ''; ?>>2023-24</option>
                <option value='2024-25' <?php echo ($selected_year == '2024-25') ? 'selected' : ''; ?>>2024-25</option>
                <option value='2025-26' <?php echo ($selected_year == '2025-26') ? 'selected' : ''; ?>>2025-26</option>
            </select>
        </div>

        <div class='ta-filter-field'>
            <label for='dep'>Department</label>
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
        </div>

        <div class='ta-filter-actions'>
            <button type='submit' id="butt" name='filter_submit'><i class="fa-solid fa-filter"></i> Filter</button>
        </div>
    </div>
</form>

<form method='GET' action='totalattainmentexcel_export.php' id='comprehensive-form'>
<?php
// ========== THEORY SECTION ==========
echo "<section class='ta-card'><div class='ta-section-head'><h3>Theory (Direct) Section</h3><button type='button' class='ta-mini-btn' data-target='theory-checkbox'>Select All</button></div><div class='ta-items'>";
$sql = "SELECT u.id, u.common_id, s.subject_name, s.year, COALESCE(NULLIF(usr.name, ''), u.username) AS user_full_name, u.department_name, u.datetime
        FROM user_data u 
        JOIN subjects s ON u.subject_id = s.subject_id 
        LEFT JOIN users usr ON usr.username = u.username
        WHERE 1";

// Add username filter for regular users
if (!$effective_is_admin) {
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
        echo "<div class='ta-item'>";
        echo "<label><input type='checkbox' name='theory_common_id[]' value='" . htmlspecialchars($row["common_id"], ENT_QUOTES, 'UTF-8') . "' class='theory-checkbox'> " . htmlspecialchars($row["subject_name"], ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($row["year"], ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($row["department_name"], ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($row["user_full_name"], ENT_QUOTES, 'UTF-8') . "<span class='ta-common-id-badge'>ID: " . htmlspecialchars($row["common_id"], ENT_QUOTES, 'UTF-8') . "</span></label>";
        echo "</div>";
    }
} else {
    echo "<p class='ta-empty'>No data available</p>";
}
echo "</div></section>";

// ========== PRACTICALS SECTION ==========
echo "<section class='ta-card'><div class='ta-section-head'><h3>Practicals Section</h3><button type='button' class='ta-mini-btn' data-target='practical-checkbox'>Select All</button></div><div class='ta-items'>";
$connsavedata = new mysqli($servername, $username, $password, "coposave_data");

$sql = "SELECT DISTINCT p.common_id, p.subject_id, p.datetime,
               COALESCE(NULLIF(usr.name, ''), p.username, '') AS user_full_name,
               COALESCE(user_department.department_name, record_department.department_name, '') AS department_name
        FROM practicals p
        LEFT JOIN coponew.users usr ON usr.username = p.username
        LEFT JOIN coponew.departments user_department ON user_department.id = usr.department_id
        LEFT JOIN coponew.departments record_department ON record_department.id = p.department_id";
if (!$effective_is_admin) {
    $sql .= " WHERE p.username = '" . $connsavedata->real_escape_string($current_username) . "'";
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
            echo "<div class='ta-item'>";
            echo "<label><input type='checkbox' name='practicals_common_id[]' value='" . htmlspecialchars($row["common_id"], ENT_QUOTES, 'UTF-8') . "' class='practical-checkbox'> " . htmlspecialchars($subject, ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($year, ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($row["department_name"], ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($row["user_full_name"], ENT_QUOTES, 'UTF-8') . "<span class='ta-common-id-badge'>ID: " . htmlspecialchars($row["common_id"], ENT_QUOTES, 'UTF-8') . "</span></label>";
            echo "</div>";
        }
    }
} else {
    echo "<p class='ta-empty'>No data available</p>";
}
echo "</div></section>";

// ========== SAT SECTION ==========
echo "<section class='ta-card'><div class='ta-section-head'><h3>SAT Section</h3><button type='button' class='ta-mini-btn' data-target='sat-checkbox'>Select All</button></div><div class='ta-items'>";
$connysuser = new mysqli($servername, $username, $password, $dbname);
$connsavedata2 = new mysqli($servername, $username, $password, "coposave_data");

if ($connsavedata2->connect_error) {
    die("Connection failed: " . $connsavedata2->connect_error);
}

$sql = "SELECT DISTINCT sat.common_id, sat.subject_id, sat.datetime,
               COALESCE(NULLIF(usr.name, ''), sat.username, '') AS user_full_name,
               COALESCE(user_department.department_name, record_department.department_name, '') AS department_name
        FROM sat
        LEFT JOIN coponew.users usr ON usr.username = sat.username
        LEFT JOIN coponew.departments user_department ON user_department.id = usr.department_id
        LEFT JOIN coponew.departments record_department ON record_department.id = sat.department_id";
if (!$effective_is_admin) {
    $sql .= " WHERE sat.username = '" . $connsavedata2->real_escape_string($current_username) . "'";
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
            echo "<div class='ta-item'>";
            echo "<label><input type='checkbox' name='sat_common_id[]' value='" . htmlspecialchars($row["common_id"], ENT_QUOTES, 'UTF-8') . "' class='sat-checkbox'> " . htmlspecialchars($subject, ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($year, ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($row["department_name"], ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($row["user_full_name"], ENT_QUOTES, 'UTF-8') . "<span class='ta-common-id-badge'>ID: " . htmlspecialchars($row["common_id"], ENT_QUOTES, 'UTF-8') . "</span></label>";
            echo "</div>";
        }
    }
} else {
    echo "<p class='ta-empty'>No data available</p>";
}
echo "</div></section>";

// ========== INDIRECT SECTION ==========
echo "<section class='ta-card'><div class='ta-section-head'><h3>Indirect Section</h3><button type='button' class='ta-mini-btn' data-target='indirect-checkbox'>Select All</button></div><div class='ta-items'>";
if (!$effective_is_admin) {
    $entries_sql = "SELECT DISTINCT common_id FROM entries WHERE username = '" . $conn->real_escape_string($current_username) . "'";
    $entries_result = $conn->query($entries_sql);
    $user_common_ids = array();
    while ($entry_row = $entries_result->fetch_assoc()) {
        $user_common_ids[] = "'" . $connsavedata->real_escape_string($entry_row['common_id']) . "'";
    }
}

$sql = "SELECT DISTINCT i.common_id, i.subject_id,
                   COALESCE(NULLIF(usr.name, ''), e.username, '') AS user_full_name,
                   COALESCE(user_department.department_name, entry_department.department_name, '') AS department_name
            FROM indirect i
            LEFT JOIN coponew.entries e ON e.common_id = i.common_id
            LEFT JOIN coponew.users usr ON usr.username = e.username
            LEFT JOIN coponew.departments user_department ON user_department.id = usr.department_id
            LEFT JOIN coponew.departments entry_department ON entry_department.id = e.department_id";
if (!$effective_is_admin) {
    $sql .= count($user_common_ids) > 0
        ? " WHERE i.common_id IN (" . implode(',', $user_common_ids) . ")"
        : " WHERE 1=0";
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
                        echo "<div class='ta-item'>";
            echo "<label><input type='checkbox' name='indirect_common_id[]' value='" . htmlspecialchars($row["common_id"], ENT_QUOTES, 'UTF-8') . "' class='indirect-checkbox'> " . htmlspecialchars($subject, ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($year, ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($row["department_name"], ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($row["user_full_name"], ENT_QUOTES, 'UTF-8') . "<span class='ta-common-id-badge'>ID: " . htmlspecialchars($row["common_id"], ENT_QUOTES, 'UTF-8') . "</span></label>";
            echo "</div>";
        }
    }
} else {
        echo "<p class='ta-empty'>No data available</p>";
}
echo "</div></section>";

echo "<div class='ta-actions'>";
echo "<button type='submit' id='butt'><i class='fa-solid fa-file-excel'></i> Generate Total Excel Report</button>";
$back_url = $effective_is_admin ? 'manageusers/dashboard.php' : 'user_dashboard.php';
echo "<button type='button' id='butt' onclick=\"location.href='$back_url'\"><i class='fa-solid fa-house'></i> Back to Dashboard</button>";
echo "</div>";
echo "</form>";
echo "</div>";
echo "<script>
document.querySelectorAll('.ta-mini-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var targetClass = this.getAttribute('data-target');
        var checkboxes = document.querySelectorAll('.' + targetClass);
        if (!checkboxes.length) {
            return;
        }

        var allChecked = true;
        checkboxes.forEach(function(cb) {
            if (!cb.checked) {
                allChecked = false;
            }
        });

        checkboxes.forEach(function(cb) {
            cb.checked = !allChecked;
        });

        this.textContent = allChecked ? 'Select All' : 'Clear All';
    });
});
</script>";

include 'esefooter.php';
$conn->close();
?>

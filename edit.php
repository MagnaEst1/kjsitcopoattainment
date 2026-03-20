<?php
session_start();

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.html');
    exit;
}

$conn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coponew");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$username = $_COOKIE['username'] ?? '';

$selectedCommonId = '';
$selectedRow = null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['common_id'])) {
    $selectedCommonId = $_POST['common_id'];

    $entryStmt = mysqli_prepare(
        $conn,
        "SELECT TT1, TT2, A1, A2, IA, ESE, CE, department_id, semester_id, subject_id FROM entries WHERE common_id = ? AND username = ?"
    );
    mysqli_stmt_bind_param($entryStmt, "ss", $selectedCommonId, $username);
    mysqli_stmt_execute($entryStmt);
    $entryResult = mysqli_stmt_get_result($entryStmt);
    $selectedRow = mysqli_fetch_assoc($entryResult);

    if ($selectedRow) {
        setcookie("common_id", $selectedCommonId);
        setcookie("department_id", $selectedRow['department_id']);
        setcookie("semester_id", $selectedRow['semester_id']);
        setcookie("subject_id", $selectedRow['subject_id']);

        $departmentStmt = mysqli_prepare($conn, "SELECT department_name FROM departments WHERE id = ?");
        mysqli_stmt_bind_param($departmentStmt, "s", $selectedRow['department_id']);
        mysqli_stmt_execute($departmentStmt);
        $departmentResult = mysqli_stmt_get_result($departmentStmt);
        $departmentData = mysqli_fetch_assoc($departmentResult);
        $departmentName = $departmentData['department_name'] ?? '';

        $subjectStmt = mysqli_prepare($conn, "SELECT subject_name, year FROM subjects WHERE subject_id = ?");
        mysqli_stmt_bind_param($subjectStmt, "s", $selectedRow['subject_id']);
        mysqli_stmt_execute($subjectStmt);
        $subjectResult = mysqli_stmt_get_result($subjectStmt);
        $subjectData = mysqli_fetch_assoc($subjectResult);

        setcookie("department_name", $departmentName);
        setcookie("subject_name", $subjectData['subject_name'] ?? '');
        setcookie("year", $subjectData['year'] ?? '');
    }
}

$sessionsStmt = mysqli_prepare(
    $conn,
    "SELECT DISTINCT e.common_id, e.updated_at, s.subject_name
     FROM entries e
     LEFT JOIN subjects s ON e.subject_id = s.subject_id
     WHERE e.username = ?
     ORDER BY e.updated_at DESC"
);
mysqli_stmt_bind_param($sessionsStmt, "s", $username);
mysqli_stmt_execute($sessionsStmt);
$sessionsResult = mysqli_stmt_get_result($sessionsStmt);

$dashboard = 'Continue Session';
include 'eseheader.php';
?>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" type="text/css" href="edit.css">
  <style>
    body {
      background-image: linear-gradient(135deg, rgba(248, 235, 235, 0.7), rgba(240, 245, 255, 0.65));
      background-attachment: fixed;
    }

    .page-shell {
      position: relative;
      overflow: hidden;
    }

    .bg-icon {
      position: absolute;
      color: rgba(165, 12, 34, 0.08);
      z-index: 0;
      pointer-events: none;
    }

    .bg-icon.i1 { top: 120px; left: 4%; font-size: 64px; }
    .bg-icon.i2 { top: 180px; right: 6%; font-size: 72px; }
    .bg-icon.i3 { bottom: 80px; left: 10%; font-size: 78px; }
    .bg-icon.i4 { bottom: 110px; right: 12%; font-size: 58px; }

    .op {
      width: min(1120px, 92%);
      margin: 24px auto 30px auto;
      font-size: 1.15rem;
      position: relative;
      z-index: 1;
      padding: 20px;
    }

    .title-line {
      color: #a50c22;
      margin-top: 0;
      margin-bottom: 14px;
      font-size: 2rem;
    }

    .session-form {
      display: flex;
      gap: 12px;
      align-items: center;
      justify-content: center;
      flex-wrap: wrap;
      margin-bottom: 18px;
    }

    .session-form label {
      font-size: 1.25rem;
      color: #a50c22;
      font-weight: 700;
    }

    .session-form select {
      width: min(560px, 100%);
      font-size: 1rem;
      height: 45px;
      padding: 0 12px;
    }

    .session-form #butt {
      margin-left: 0;
      width: auto;
      min-width: 145px;
      height: 45px;
      font-size: 1.05rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .status-chip {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #fff;
      border: 1px solid #e8d8db;
      border-radius: 999px;
      padding: 6px 12px;
      font-size: 0.95rem;
      margin-bottom: 14px;
      color: #3b3b3b;
    }

    #tab {
      width: 100%;
      margin-top: 8px;
    }

    #tab th, #tab td {
      font-size: 1.05rem;
      width: auto;
    }

    .status-pill {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      border-radius: 999px;
      padding: 5px 12px 5px 6px;
      border: 1px solid transparent;
      font-weight: 700;
      font-size: 0.95rem;
      background: #fff;
    }

    .status-dot {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: 2px solid currentColor;
      background: #fff;
      font-size: 0.85rem;
    }

    .status-complete {
      color: #146c43;
      border-color: #b7e4c7;
      background: #eaf7ef;
    }

    .status-pending {
      color: #b02a37;
      border-color: #f1b5bd;
      background: #fff1f3;
    }

    .action-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      text-decoration: none;
      color: #a50c22;
      font-weight: 700;
      background: #fff;
      border: 1px solid #cfb1b6;
      border-radius: 6px;
      padding: 5px 10px;
    }

    .action-link:hover {
      background: #a50c22;
      color: #fff;
      border-color: #a50c22;
    }

    .bottom-actions {
      margin-top: 16px;
      display: flex;
      justify-content: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .bottom-actions #butt {
      margin-left: 0;
      min-width: 210px;
    }

    @media only screen and (max-width: 900px) {
      .session-form {
        align-items: stretch;
      }

      .session-form label {
        width: 100%;
        text-align: left;
      }

      .session-form #butt,
      .bottom-actions #butt {
        width: 100%;
      }

      .bg-icon { display: none; }
    }
  </style>
</head>
<div class="page-shell">
  <i class="fa-solid fa-clock-rotate-left bg-icon i1"></i>
  <i class="fa-solid fa-book-open bg-icon i2"></i>
  <i class="fa-solid fa-chart-column bg-icon i3"></i>
  <i class="fa-solid fa-pen-to-square bg-icon i4"></i>

  <div class="op">
    <h1 class="title-line">Continue from Previous Session</h1>

    <form method="post" class="session-form">
      <label for="common_id"><i class="fa-solid fa-database"></i> Choose Session:</label>
      <select id="common_id" name="common_id" onchange="this.form.submit()">
        <?php while ($sessionRow = mysqli_fetch_assoc($sessionsResult)) {
            $datetime = date("Y-m-d H:i:s", strtotime($sessionRow['updated_at']));
            $subjectLabel = !empty($sessionRow['subject_name']) ? $sessionRow['subject_name'] : $sessionRow['common_id'];
            $selected = ($selectedCommonId === $sessionRow['common_id']) ? 'selected' : '';
            echo "<option value='" . htmlspecialchars($sessionRow['common_id']) . "' $selected>" . htmlspecialchars($subjectLabel) . " (" . htmlspecialchars($datetime) . ")</option>";
        } ?>
      </select>
      <button type="submit" id="butt"><i class="fa-solid fa-check"></i> Submit</button>
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if ($selectedRow) {
            echo "<span class='status-chip'><i class='fa-solid fa-circle-info'></i> Session loaded. You can continue editing any section below.</span>";
            echo "<table id='tab' border='1'>";
            echo "<tr><th>Column</th><th>Status</th><th>Actions</th></tr>";

            $rows = array(
                array('TT1', 'fa-pen', $selectedRow['TT1'], 'atmainnew.php'),
                array('TT2', 'fa-pen', $selectedRow['TT2'], 'at1mainnew.php'),
                array('A1', 'fa-file-alt', $selectedRow['A1'], 'assgn.php'),
                array('A2', 'fa-file-alt', $selectedRow['A2'], 'assgn1.php'),
                array('IA', 'fa-clipboard-check', $selectedRow['IA'], 'ia.php'),
                array('ESE', 'fa-graduation-cap', $selectedRow['ESE'], 'eseq.php'),
                array('CE', 'fa-award', $selectedRow['CE'], 'coursemain.php')
            );

            foreach ($rows as $item) {
                $label = $item[0];
                $icon = $item[1];
                $value = $item[2];
                $link = $item[3];
                $statusCell = boolval($value)
                  ? "<span class='status-pill status-complete'><span class='status-dot'><i class='fas fa-check'></i></span>Completed</span>"
                  : "<span class='status-pill status-pending'><span class='status-dot'><i class='fa-regular fa-circle'></i></span>Pending</span>";

                echo "<tr>";
                echo "<td><i class='fas " . $icon . "'></i> " . htmlspecialchars($label) . "</td>";
                echo "<td>" . $statusCell . "</td>";
                echo "<td><a class='action-link' href='" . htmlspecialchars($link) . "'><i class='fas fa-edit'></i> Edit</a></td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "<span class='status-chip'><i class='fa-solid fa-triangle-exclamation'></i> No data found for selected session.</span>";
        }
    } ?>

    <div class="bottom-actions">
      <button id="butt" onclick="location.href='user_dashboard.php'" type="button"><i class="fa-solid fa-house"></i> Back to Dashboard</button>
    </div>
  </div>
</div>
<?php
mysqli_close($conn);
include 'esefooter.php';
?>
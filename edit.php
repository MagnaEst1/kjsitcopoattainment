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
$deleteStatus = $_GET['delete_status'] ?? '';
$clearStatus = $_GET['clear_status'] ?? '';
$clearScope = $_GET['clear_scope'] ?? 'all';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action']) && $_POST['action'] === 'delete_session') {
  $deleteCommonId = trim($_POST['common_id'] ?? '');

  if ($deleteCommonId === '' || $username === '') {
    header('Location: edit.php?delete_status=error');
    exit;
  }

  $deleteStmt = mysqli_prepare($conn, "DELETE FROM entries WHERE common_id = ? AND username = ?");
  if (!$deleteStmt) {
    header('Location: edit.php?delete_status=error');
    exit;
  }

  mysqli_stmt_bind_param($deleteStmt, "ss", $deleteCommonId, $username);
  $deleteOk = mysqli_stmt_execute($deleteStmt);
  $deletedRows = $deleteOk ? mysqli_stmt_affected_rows($deleteStmt) : 0;
  mysqli_stmt_close($deleteStmt);

  if ($deletedRows > 0) {
    $saveConn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coposave_data");
    if ($saveConn) {
      $cleanupTargets = array(
        array('attainment_data', 'commonid'),
        array('coattainment', 'commonid'),
        array('co_pso_data', 'commonid'),
        array('co_levels', 'common_id')
      );

      foreach ($cleanupTargets as $target) {
        $table = $target[0];
        $column = $target[1];
        $cleanupStmt = mysqli_prepare($saveConn, "DELETE FROM {$table} WHERE {$column} = ?");
        if ($cleanupStmt) {
          mysqli_stmt_bind_param($cleanupStmt, "s", $deleteCommonId);
          mysqli_stmt_execute($cleanupStmt);
          mysqli_stmt_close($cleanupStmt);
        }
      }
      mysqli_close($saveConn);
    }

    if (isset($_COOKIE['common_id']) && $_COOKIE['common_id'] === $deleteCommonId) {
      setcookie('common_id', '', time() - 3600);
    }

    header('Location: edit.php?delete_status=success');
    exit;
  }

  header('Location: edit.php?delete_status=error');
  exit;
}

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
  "SELECT DISTINCT e.common_id, e.updated_at, s.subject_name, s.year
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

    .session-form .danger-btn {
      background: #fff1f3;
      border: 1px solid #f1b5bd;
      color: #b02a37;
    }

    .session-form .danger-btn:hover {
      background: #b02a37;
      color: #fff;
      border-color: #b02a37;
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

    .session-clear-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      min-width: 210px;
      min-height: 45px;
      padding: 0 16px;
      border-radius: 8px;
      border: 1px solid #cfb1b6;
      background: #fff;
      color: #a50c22;
      font-weight: 700;
      text-decoration: none;
      transition: 0.2s ease;
    }

    .session-clear-link:visited {
      color: #a50c22;
    }

    .session-clear-link:hover {
      background: #a50c22;
      color: #fff;
      border-color: #a50c22;
    }

    .session-clear-link.danger {
      background: #fff1f3;
      border-color: #f1b5bd;
    }

    .session-clear-link.danger:hover,
    .session-clear-link.danger:focus-visible {
      background: #b02a37;
      color: #fff;
      border-color: #b02a37;
    }

    .session-corner-holder {
      position: relative;
      height: 0;
    }

    .session-corner-clear {
      position: absolute;
      right: 0;
      width: 44px;
      height: 44px;
      padding: 0 12px;
      border-radius: 4px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      text-decoration: none;
      overflow: hidden;
      white-space: nowrap;
      transition: width 0.25s ease, background 0.2s ease;
      z-index: 2;
    }

    .session-corner-clear.clear-older {
      top: -8px;
      background: #b02a37;
    }

    .session-corner-clear.clear-all {
      top: 42px;
      background: #a50c22;
    }

    .session-corner-clear:hover,
    .session-corner-clear:focus-visible {
      width: 250px;
      outline: none;
    }

    .session-corner-clear.clear-older:hover,
    .session-corner-clear.clear-older:focus-visible {
      background: #8f2230;
    }

    .session-corner-clear.clear-all:hover,
    .session-corner-clear.clear-all:focus-visible {
      background: #7d091a;
    }

    .session-corner-clear i {
      flex: 0 0 auto;
    }

    .session-corner-clear span {
      max-width: 0;
      opacity: 0;
      margin-left: 0;
      transition: max-width 0.25s ease, opacity 0.2s ease, margin-left 0.2s ease;
    }

    .session-corner-clear:hover span,
    .session-corner-clear:focus-visible span {
      max-width: 200px;
      opacity: 1;
      margin-left: 8px;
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

      .session-corner-holder {
        height: auto;
        margin: 0 0 12px 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
      }

      .session-corner-clear {
        position: static;
        width: 100%;
      }

      .session-corner-clear span {
        max-width: 220px;
        opacity: 1;
        margin-left: 8px;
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

    <?php if ($deleteStatus === 'success') { ?>
      <span class="status-chip"><i class="fa-solid fa-check"></i> Session deleted successfully.</span>
    <?php } elseif ($deleteStatus === 'error') { ?>
      <span class="status-chip"><i class="fa-solid fa-triangle-exclamation"></i> Could not delete session.</span>
    <?php } ?>

    <?php if ($clearStatus === 'success') { ?>
      <span class="status-chip"><i class="fa-solid fa-check"></i> <?php echo $clearScope === 'older30' ? 'Sessions older than 30 days have been cleared.' : 'All previous sessions have been cleared.'; ?></span>
    <?php } elseif ($clearStatus === 'empty') { ?>
      <span class="status-chip"><i class="fa-solid fa-circle-info"></i> No matching previous sessions were found to clear.</span>
    <?php } elseif ($clearStatus === 'error') { ?>
      <span class="status-chip"><i class="fa-solid fa-triangle-exclamation"></i> Could not clear previous sessions.</span>
    <?php } ?>

    <?php if ($selectedCommonId === '') { ?>
      <div class="session-corner-holder">
        <a
          href="clear_all_archives.php?type=theory_sessions&mode=older30"
          class="session-corner-clear clear-older"
          onclick="return confirm('Delete theory sessions older than 30 days?');"
        ><i class="fa-solid fa-clock-rotate-left"></i><span>Clear Older Than 30 Days</span></a>
        <a
          href="clear_all_archives.php?type=theory_sessions&mode=all"
          class="session-corner-clear clear-all"
          onclick="return confirm('Delete all previous theory sessions for this account?');"
        ><i class="fa-solid fa-trash-can"></i><span>Clear All Previous Sessions</span></a>
      </div>
    <?php } ?>

    <form method="post" class="session-form">
      <label for="common_id"><i class="fa-solid fa-database"></i> Choose Session:</label>
      <select id="common_id" name="common_id" onchange="this.form.submit()">
        <?php while ($sessionRow = mysqli_fetch_assoc($sessionsResult)) {
            $datetime = date("Y-m-d H:i:s", strtotime($sessionRow['updated_at']));
          if (!empty($sessionRow['subject_name'])) {
            $subjectLabel = $sessionRow['subject_name'];
            if (!empty($sessionRow['year'])) {
              $subjectLabel .= " (" . $sessionRow['year'] . ")";
            }
          } else {
            $subjectLabel = $sessionRow['common_id'];
          }
            $selected = ($selectedCommonId === $sessionRow['common_id']) ? 'selected' : '';
            echo "<option value='" . htmlspecialchars($sessionRow['common_id']) . "' $selected>" . htmlspecialchars($subjectLabel) . " (" . htmlspecialchars($datetime) . ")</option>";
        } ?>
      </select>
      <button type="submit" id="butt"><i class="fa-solid fa-check"></i> Submit</button>
      <?php if ($selectedCommonId !== '') { ?>
      <button
        type="submit"
        id="butt"
        name="action"
        value="delete_session"
        class="danger-btn"
        onclick="return confirm('Delete this session and its saved data?');"
      ><i class="fa-solid fa-trash"></i> Delete Session</button>
      <?php } ?>
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if ($selectedRow) {
        $tt1Completed = !empty($selectedRow['TT1']) && $selectedRow['TT1'] !== '0';
        $tt2Completed = !empty($selectedRow['TT2']) && $selectedRow['TT2'] !== '0';
        $a1Completed = !empty($selectedRow['A1']) && $selectedRow['A1'] !== '0';
        $a2Completed = !empty($selectedRow['A2']) && $selectedRow['A2'] !== '0';
        $iaCompleted = !empty($selectedRow['IA']) && $selectedRow['IA'] !== '0';
        $eseCompleted = !empty($selectedRow['ESE']) && $selectedRow['ESE'] !== '0';
        $ceCompleted = !empty($selectedRow['CE']) && $selectedRow['CE'] !== '0';
        $closureCompleted = false;
        $poCompleted = false;

        $saveConn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coposave_data");
        if ($saveConn) {
          $levelsStmt = mysqli_prepare(
            $saveConn,
            "SELECT
              MAX(CASE WHEN TT1_Level IS NOT NULL THEN 1 ELSE 0 END) AS has_tt1,
              MAX(CASE WHEN TT2_Level IS NOT NULL THEN 1 ELSE 0 END) AS has_tt2,
              MAX(CASE WHEN Assignment IS NOT NULL THEN 1 ELSE 0 END) AS has_assignment,
              MAX(CASE WHEN IA IS NOT NULL THEN 1 ELSE 0 END) AS has_ia,
              MAX(CASE WHEN ESE IS NOT NULL THEN 1 ELSE 0 END) AS has_ese,
              MAX(CASE WHEN CE IS NOT NULL THEN 1 ELSE 0 END) AS has_ce
             FROM co_levels
             WHERE common_id = ?"
          );
          if ($levelsStmt) {
            mysqli_stmt_bind_param($levelsStmt, "s", $selectedCommonId);
            mysqli_stmt_execute($levelsStmt);
            $levelsResult = mysqli_stmt_get_result($levelsStmt);
            $levelsRow = $levelsResult ? mysqli_fetch_assoc($levelsResult) : null;
            if ($levelsRow) {
              $tt1Completed = $tt1Completed || !empty($levelsRow['has_tt1']);
              $tt2Completed = $tt2Completed || !empty($levelsRow['has_tt2']);
              $a1Completed = $a1Completed || !empty($levelsRow['has_assignment']);
              $a2Completed = $a2Completed || !empty($levelsRow['has_assignment']);
              $iaCompleted = $iaCompleted || !empty($levelsRow['has_ia']);
              $eseCompleted = $eseCompleted || !empty($levelsRow['has_ese']);
              $ceCompleted = $ceCompleted || !empty($levelsRow['has_ce']);
            }
            mysqli_stmt_close($levelsStmt);
          }

          $closureStmt = mysqli_prepare($saveConn, "SELECT 1 FROM attainment_data WHERE commonid = ? LIMIT 1");
          if ($closureStmt) {
            mysqli_stmt_bind_param($closureStmt, "s", $selectedCommonId);
            mysqli_stmt_execute($closureStmt);
            $closureResult = mysqli_stmt_get_result($closureStmt);
            $closureCompleted = $closureResult && mysqli_num_rows($closureResult) > 0;
            mysqli_stmt_close($closureStmt);
          }

          $poStmt = mysqli_prepare($saveConn, "SELECT 1 FROM co_pso_data WHERE commonid = ? LIMIT 1");
          if ($poStmt) {
            mysqli_stmt_bind_param($poStmt, "s", $selectedCommonId);
            mysqli_stmt_execute($poStmt);
            $poResult = mysqli_stmt_get_result($poStmt);
            $poCompleted = $poResult && mysqli_num_rows($poResult) > 0;
            mysqli_stmt_close($poStmt);
          }

          mysqli_close($saveConn);
        }

            echo "<span class='status-chip'><i class='fa-solid fa-circle-info'></i> Your previous inputs are already saved. You can update them anytime from this page.</span>";
            echo "<table id='tab' border='1'>";
            echo "<tr><th>Column</th><th>Status</th><th>Actions</th></tr>";

            $rows = array(
              array('TT1', 'fa-pen', $tt1Completed, 'atmainnew.php'),
              array('TT2', 'fa-pen', $tt2Completed, 'at1mainnew.php'),
              array('A1', 'fa-file-alt', $a1Completed, 'assgn.php'),
              array('A2', 'fa-file-alt', $a2Completed, 'assgn1.php'),
              array('IA', 'fa-clipboard-check', $iaCompleted, 'ia.php'),
              array('ESE', 'fa-graduation-cap', $eseCompleted, 'eseq.php'),
              array('CE', 'fa-award', $ceCompleted, 'coursemain.php'),
                array('CLOSURE TABLE', 'fa-table', $closureCompleted, 'theoryclosurelp.php?commonid=' . rawurlencode($selectedCommonId)),
                array('PO TABLE', 'fa-table-cells', $poCompleted, 'potable.php?commonid=' . rawurlencode($selectedCommonId))
            );

            foreach ($rows as $item) {
                $label = $item[0];
                $icon = $item[1];
                $value = $item[2];
                $link = $item[3];
                $editLink = $link . (strpos($link, '?') === false ? '?' : '&') . 'from_edit=1';
                $statusCell = boolval($value)
                  ? "<span class='status-pill status-complete'><span class='status-dot'><i class='fas fa-check'></i></span>Completed</span>"
                  : "<span class='status-pill status-pending'><span class='status-dot'><i class='fa-regular fa-circle'></i></span>Pending</span>";

                echo "<tr>";
                echo "<td><i class='fas " . $icon . "'></i> " . htmlspecialchars($label) . "</td>";
                echo "<td>" . $statusCell . "</td>";
                echo "<td><a class='action-link' href='" . htmlspecialchars($editLink) . "' onclick=\"document.cookie='editing_mode=1; path=/';\"><i class='fas fa-edit'></i> Edit</a></td>";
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
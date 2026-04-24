<?php
session_start();

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
        header('Location: login.html');
        exit;
}

if (!isset($_COOKIE['username']) || $_COOKIE['username'] === '') {
        header('Location: practicalssavedata.php?edit_status=error');
        exit;
}

$commonId = isset($_GET['common_id']) ? trim($_GET['common_id']) : '';
$subjectId = isset($_GET['subject_id']) ? trim($_GET['subject_id']) : '';

if ($commonId === '' || $subjectId === '') {
        header('Location: practicalssavedata.php?edit_status=missing');
        exit;
}

$username = $_COOKIE['username'];

$saveConn = new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coposave_data');
$mainConn = new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coponew');

if ($saveConn->connect_error || $mainConn->connect_error) {
        header('Location: practicalssavedata.php?edit_status=error');
        exit;
}

$archiveStmt = $saveConn->prepare('SELECT department_id, lo1, lo2, lo3, lo4, lo5, lo6, E_LO1, E_LO2, E_LO3, E_LO4, E_LO5, E_LO6, O_LO, Assgn_LO FROM practicals WHERE username = ? AND common_id = ? AND subject_id = ? LIMIT 1');
if (!$archiveStmt) {
        $saveConn->close();
        $mainConn->close();
        header('Location: practicalssavedata.php?edit_status=error');
        exit;
}

$archiveStmt->bind_param('sss', $username, $commonId, $subjectId);
$archiveStmt->execute();
$archiveResult = $archiveStmt->get_result();
$archiveRow = $archiveResult ? $archiveResult->fetch_assoc() : null;
$archiveStmt->close();

if (!$archiveRow) {
        $saveConn->close();
        $mainConn->close();
        header('Location: practicalssavedata.php?edit_status=not_found');
        exit;
}

$subjectStmt = $mainConn->prepare('SELECT subject_name, year, semester_id, department_id FROM subjectspracticals WHERE subject_id = ? LIMIT 1');
if (!$subjectStmt) {
        $saveConn->close();
        $mainConn->close();
        header('Location: practicalssavedata.php?edit_status=error');
        exit;
}

$subjectStmt->bind_param('s', $subjectId);
$subjectStmt->execute();
$subjectResult = $subjectStmt->get_result();
$subjectRow = $subjectResult ? $subjectResult->fetch_assoc() : null;
$subjectStmt->close();

if (!$subjectRow) {
        $saveConn->close();
        $mainConn->close();
        header('Location: practicalssavedata.php?edit_status=error');
        exit;
}

$poStmt = $saveConn->prepare('SELECT 1 FROM co_pso_data WHERE commonid = ? LIMIT 1');
$poCompleted = false;
if ($poStmt) {
        $poStmt->bind_param('s', $commonId);
        $poStmt->execute();
        $poResult = $poStmt->get_result();
        $poCompleted = $poResult && $poResult->num_rows > 0;
        $poStmt->close();
}

$saveConn->close();
$mainConn->close();

$isPresent = function ($value) {
        return $value !== null && $value !== '';
};

$twCompleted =
        $isPresent($archiveRow['lo1']) &&
        $isPresent($archiveRow['lo2']) &&
        $isPresent($archiveRow['lo3']) &&
        $isPresent($archiveRow['lo4']) &&
        $isPresent($archiveRow['lo5']) &&
        $isPresent($archiveRow['lo6']);

$exitCompleted =
        $isPresent($archiveRow['E_LO1']) &&
        $isPresent($archiveRow['E_LO2']) &&
        $isPresent($archiveRow['E_LO3']) &&
        $isPresent($archiveRow['E_LO4']) &&
        $isPresent($archiveRow['E_LO5']) &&
        $isPresent($archiveRow['E_LO6']);

$oralsCompleted = $archiveRow['O_LO'] !== null;
$assignmentCompleted = $archiveRow['Assgn_LO'] !== null;

$cookieExpiry = time() + 18000;
$departmentId = !empty($archiveRow['department_id']) ? $archiveRow['department_id'] : ($subjectRow['department_id'] ?? '');
$hasOrals = $oralsCompleted;
$hasAssignment = $assignmentCompleted;

setcookie('common_id', $commonId, $cookieExpiry, '/');
setcookie('subject_id', $subjectId, $cookieExpiry, '/');
setcookie('subject_name', (string)($subjectRow['subject_name'] ?? ''), $cookieExpiry, '/');
setcookie('year', (string)($subjectRow['year'] ?? ''), $cookieExpiry, '/');
setcookie('semester_id', (string)($subjectRow['semester_id'] ?? ''), $cookieExpiry, '/');
setcookie('department_id', (string)$departmentId, $cookieExpiry, '/');
setcookie('Pattern', $hasOrals ? 'With Orals' : 'Only TW', $cookieExpiry, '/');
setcookie('editing_mode', '1', $cookieExpiry, '/');

if ($hasOrals && $hasAssignment) {
        $modeQuery = '?withorals=true&withassgn=true';
} elseif (!$hasOrals && $hasAssignment) {
        $modeQuery = '?withoutorals=true&withassgn=true';
} elseif ($hasOrals && !$hasAssignment) {
        $modeQuery = '?withorals=true&withoutassgn=true';
} else {
        $modeQuery = '?withoutorals=true&withoutassgn=true';
}

$mainFlowUrl = 'practicalsmain.php' . $modeQuery;
$oralsUrl = 'practicalswmain.php' . ($hasAssignment ? '?withassgn=true' : '');
$assignmentUrl = 'practicalsassgn.php';
$poUrl = 'potable.php?commonid=' . rawurlencode($commonId);

$dashboard = 'Continue Practicals Session';
include '../eseheader.php';
?>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../edit.css">
    <style>
        .op {
            width: min(980px, 92%);
            margin: 24px auto 30px auto;
            position: relative;
            z-index: 1;
            padding: 20px;
        }

        .title-line {
            color: #a50c22;
            margin-top: 0;
            margin-bottom: 12px;
            font-size: 2rem;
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

        #tab th,
        #tab td {
            font-size: 1.02rem;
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
            min-width: 220px;
        }
    </style>
</head>

<div class="op">
    <h2 class="title-line"><i class="fa-solid fa-pen-to-square"></i> Continue Practicals Session</h2>
    <p class="status-chip"><i class="fa-solid fa-circle-info"></i> Subject: <?php echo htmlspecialchars((string)($subjectRow['subject_name'] ?? ''), ENT_QUOTES); ?> | Common ID: <?php echo htmlspecialchars($commonId, ENT_QUOTES); ?></p>

    <table id="tab" border="1">
        <tr>
            <th>Section</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php
            $rows = array(
                    array('TW', 'fa-table-list', $twCompleted, $mainFlowUrl),
                    array('Exit', 'fa-graduation-cap', $exitCompleted, $mainFlowUrl),
                    array('Orals', 'fa-microphone-lines', $oralsCompleted, $oralsUrl),
                    array('Assignment', 'fa-file-lines', $assignmentCompleted, $assignmentUrl),
                    array('PO Table', 'fa-diagram-project', $poCompleted, $poUrl)
            );

            foreach ($rows as $item) {
                    $label = $item[0];
                    $icon = $item[1];
                    $isCompleted = (bool)$item[2];
                    $link = $item[3];
                    $statusCell = $isCompleted
                            ? "<span class='status-pill status-complete'><span class='status-dot'><i class='fas fa-check'></i></span>Completed</span>"
                            : "<span class='status-pill status-pending'><span class='status-dot'><i class='fa-regular fa-circle'></i></span>Pending</span>";

                    echo "<tr>";
                    echo "<td><i class='fas " . $icon . "'></i> " . htmlspecialchars($label, ENT_QUOTES) . "</td>";
                    echo "<td>" . $statusCell . "</td>";
                    echo "<td><a class='action-link' href='" . htmlspecialchars($link, ENT_QUOTES) . "'><i class='fas fa-edit'></i> Edit</a></td>";
                    echo "</tr>";
            }
        ?>
    </table>

    <div class="bottom-actions">
        <button id="butt" type="button" onclick="location.href='practicalssavedata.php'"><i class="fa-solid fa-arrow-left"></i> Back to Archives</button>
        <button id="butt" type="button" onclick="location.href='../user_dashboard.php'"><i class="fa-solid fa-house"></i> Back to Dashboard</button>
    </div>
</div>

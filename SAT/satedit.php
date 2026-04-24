<?php
session_start();

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.html');
    exit;
}

if (!isset($_COOKIE['username']) || $_COOKIE['username'] === '') {
    header('Location: satsavedata.php?edit_status=error');
    exit;
}

$commonId = isset($_GET['common_id']) ? trim($_GET['common_id']) : '';
$subjectId = isset($_GET['subject_id']) ? trim($_GET['subject_id']) : '';

if ($commonId === '' || $subjectId === '') {
    header('Location: satsavedata.php?edit_status=missing');
    exit;
}

$username = $_COOKIE['username'];

$saveConn = new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coposave_data');
$mainConn = new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coponew');

if ($saveConn->connect_error || $mainConn->connect_error) {
    header('Location: satsavedata.php?edit_status=error');
    exit;
}

$archiveStmt = $saveConn->prepare('SELECT department_id FROM sat WHERE username = ? AND common_id = ? AND subject_id = ? LIMIT 1');
if (!$archiveStmt) {
    $saveConn->close();
    $mainConn->close();
    header('Location: satsavedata.php?edit_status=error');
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
    header('Location: satsavedata.php?edit_status=not_found');
    exit;
}

$subjectStmt = $mainConn->prepare('SELECT subject_name, year, semester_id, department_id FROM subjectssat WHERE subject_id = ? LIMIT 1');
if (!$subjectStmt) {
    $saveConn->close();
    $mainConn->close();
    header('Location: satsavedata.php?edit_status=error');
    exit;
}

$subjectStmt->bind_param('s', $subjectId);
$subjectStmt->execute();
$subjectResult = $subjectStmt->get_result();
$subjectRow = $subjectResult ? $subjectResult->fetch_assoc() : null;
$subjectStmt->close();

$saveConn->close();
$mainConn->close();

if (!$subjectRow) {
    header('Location: satsavedata.php?edit_status=error');
    exit;
}

$cookieExpiry = time() + 18000;
$departmentId = !empty($archiveRow['department_id']) ? $archiveRow['department_id'] : ($subjectRow['department_id'] ?? '');

setcookie('common_id', $commonId, $cookieExpiry, '/');
setcookie('subject_id', $subjectId, $cookieExpiry, '/');
setcookie('subject_name', (string)($subjectRow['subject_name'] ?? ''), $cookieExpiry, '/');
setcookie('year', (string)($subjectRow['year'] ?? ''), $cookieExpiry, '/');
setcookie('semester_id', (string)($subjectRow['semester_id'] ?? ''), $cookieExpiry, '/');
setcookie('department_id', (string)$departmentId, $cookieExpiry, '/');
setcookie('editing_mode', '1', $cookieExpiry, '/');

header('Location: satmain.php');
exit;

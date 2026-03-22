<?php
session_start();

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.html');
    exit;
}

if (!isset($_COOKIE['username']) || $_COOKIE['username'] === '') {
    header('Location: login.html');
    exit;
}

$archiveType = isset($_GET['type']) ? $_GET['type'] : '';
$commonId = isset($_GET['common_id']) ? trim($_GET['common_id']) : '';
$subjectId = isset($_GET['subject_id']) ? trim($_GET['subject_id']) : '';
$username = $_COOKIE['username'];

$redirectMap = array(
    'pracs' => 'practicals/practicalssavedata.php',
    'sat' => 'SAT/satsavedata.php',
    'indirect' => 'indirectsavedata.php'
);

if (!isset($redirectMap[$archiveType])) {
    header('Location: login.html');
    exit;
}

$redirectPage = $redirectMap[$archiveType];

if ($commonId === '') {
    header('Location: ' . $redirectPage . '?remove_status=error');
    exit;
}

$saveConn = new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coposave_data');
if ($saveConn->connect_error) {
    header('Location: ' . $redirectPage . '?remove_status=error');
    exit;
}

$mainConn = null;

try {
    $rowsAffected = 0;

    if ($archiveType === 'pracs') {
        if ($subjectId === '') {
            throw new Exception('Missing subject_id for practicals delete.');
        }

        $stmt = $saveConn->prepare('DELETE FROM practicals WHERE username = ? AND common_id = ? AND subject_id = ?');
        if (!$stmt) {
            throw new Exception('Prepare failed: ' . $saveConn->error);
        }

        $stmt->bind_param('sss', $username, $commonId, $subjectId);
        if (!$stmt->execute()) {
            throw new Exception('Execute failed: ' . $stmt->error);
        }

        $rowsAffected = $stmt->affected_rows;
        $stmt->close();
    } elseif ($archiveType === 'sat') {
        if ($subjectId === '') {
            throw new Exception('Missing subject_id for SAT delete.');
        }

        $stmt = $saveConn->prepare('DELETE FROM sat WHERE username = ? AND common_id = ? AND subject_id = ?');
        if (!$stmt) {
            throw new Exception('Prepare failed: ' . $saveConn->error);
        }

        $stmt->bind_param('sss', $username, $commonId, $subjectId);
        if (!$stmt->execute()) {
            throw new Exception('Execute failed: ' . $stmt->error);
        }

        $rowsAffected = $stmt->affected_rows;
        $stmt->close();
    } elseif ($archiveType === 'indirect') {
        $isAdmin = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';

        if (!$isAdmin) {
            $mainConn = new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coponew');
            if ($mainConn->connect_error) {
                throw new Exception('Main DB connection failed: ' . $mainConn->connect_error);
            }

            $accessStmt = $mainConn->prepare('SELECT 1 FROM entries WHERE username = ? AND common_id = ? LIMIT 1');
            if (!$accessStmt) {
                throw new Exception('Prepare failed: ' . $mainConn->error);
            }

            $accessStmt->bind_param('ss', $username, $commonId);
            if (!$accessStmt->execute()) {
                throw new Exception('Execute failed: ' . $accessStmt->error);
            }

            $accessResult = $accessStmt->get_result();
            if ($accessResult->num_rows === 0) {
                $accessStmt->close();
                header('Location: ' . $redirectPage . '?remove_status=error');
                exit;
            }

            $accessStmt->close();
        }

        if ($subjectId !== '') {
            $stmt = $saveConn->prepare('DELETE FROM indirect WHERE common_id = ? AND subject_id = ?');
            if (!$stmt) {
                throw new Exception('Prepare failed: ' . $saveConn->error);
            }

            $stmt->bind_param('ss', $commonId, $subjectId);
        } else {
            $stmt = $saveConn->prepare('DELETE FROM indirect WHERE common_id = ?');
            if (!$stmt) {
                throw new Exception('Prepare failed: ' . $saveConn->error);
            }

            $stmt->bind_param('s', $commonId);
        }

        if (!$stmt->execute()) {
            throw new Exception('Execute failed: ' . $stmt->error);
        }

        $rowsAffected = $stmt->affected_rows;
        $stmt->close();
    }

    $status = $rowsAffected > 0 ? 'success' : 'error';
    header('Location: ' . $redirectPage . '?remove_status=' . $status);
    exit;
} catch (Exception $e) {
    error_log('Remove Archive Item Error [' . $archiveType . ']: ' . $e->getMessage());
    header('Location: ' . $redirectPage . '?remove_status=error');
    exit;
} finally {
    if ($mainConn instanceof mysqli) {
        $mainConn->close();
    }
    $saveConn->close();
}
?>
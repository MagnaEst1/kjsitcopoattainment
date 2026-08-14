<?php
session_start();

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.html');
    exit;
}

if (!isset($_GET['type']) || $_GET['type'] === '') {
    header('Location: login.html');
    exit;
}

if (!isset($_COOKIE['username']) || $_COOKIE['username'] === '') {
    header('Location: login.html');
    exit;
}

$archiveType = $_GET['type'];
$username = $_COOKIE['username'];

$redirectMap = array(
    'theory' => 'added.php',
    'pracs' => 'practicals/practicalssavedata.php',
    'sat' => 'SAT/satsavedata.php',
    'indirect' => 'indirectsavedata.php',
    'theory_sessions' => 'edit.php'
);

if (!isset($redirectMap[$archiveType])) {
    header('Location: login.html');
    exit;
}

$redirectPage = $redirectMap[$archiveType];
$clearMode = isset($_GET['mode']) ? $_GET['mode'] : 'all';

function buildPlaceholders(int $count): string
{
    return implode(',', array_fill(0, $count, '?'));
}

function executePrepared(mysqli $conn, string $sql, string $types, array $params): void
{
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }

    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }

    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }

    $stmt->close();
}

$mainConn = new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coponew');
$saveConn = new mysqli('localhost', 'coporoot', 'ouT5sHs4UbBAKG6', 'coposave_data');

if ($mainConn->connect_error || $saveConn->connect_error) {
    header("Location: {$redirectPage}?clear_status=error");
    exit;
}

try {
    $transactionsStarted = false;
    $commonIds = array();

    if ($archiveType === 'theory') {
        $selectStmt = $mainConn->prepare('SELECT common_id FROM user_data WHERE username = ?');
        if (!$selectStmt) {
            throw new Exception('Prepare failed: ' . $mainConn->error);
        }

        $selectStmt->bind_param('s', $username);
        if (!$selectStmt->execute()) {
            throw new Exception('Execute failed: ' . $selectStmt->error);
        }

        $result = $selectStmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $commonIds[] = $row['common_id'];
        }
        $selectStmt->close();

        if (count($commonIds) === 0) {
            header('Location: ' . $redirectPage . '?clear_status=empty');
            exit;
        }

        $mainConn->begin_transaction();
        $saveConn->begin_transaction();
        $transactionsStarted = true;

        $placeholders = buildPlaceholders(count($commonIds));
        $commonIdTypes = str_repeat('s', count($commonIds));

        $saveTableMap = array(
            array('co_levels', 'Common_ID'),
            array('co_levelsese', 'Common_ID'),
            array('attainment_data', 'commonid'),
            array('coattainment', 'commonid'),
            array('co_pso_data', 'commonid')
        );

        foreach ($saveTableMap as $tableConfig) {
            $tableName = $tableConfig[0];
            $columnName = $tableConfig[1];
            $sql = "DELETE FROM {$tableName} WHERE {$columnName} IN ({$placeholders})";
            executePrepared($saveConn, $sql, $commonIdTypes, $commonIds);
        }

        $entryDeleteSql = "DELETE FROM entries WHERE username = ? AND common_id IN ({$placeholders})";
        $entryDeleteTypes = 's' . $commonIdTypes;
        $entryDeleteParams = array_merge(array($username), $commonIds);
        executePrepared($mainConn, $entryDeleteSql, $entryDeleteTypes, $entryDeleteParams);

        executePrepared($mainConn, 'DELETE FROM user_data WHERE username = ?', 's', array($username));
    } elseif ($archiveType === 'theory_sessions') {
        if ($clearMode === 'older30') {
            $selectStmt = $mainConn->prepare('SELECT DISTINCT common_id FROM entries WHERE username = ? AND updated_at < (NOW() - INTERVAL 30 DAY)');
        } else {
            $selectStmt = $mainConn->prepare('SELECT DISTINCT common_id FROM entries WHERE username = ?');
        }

        if (!$selectStmt) {
            throw new Exception('Prepare failed: ' . $mainConn->error);
        }

        $selectStmt->bind_param('s', $username);
        if (!$selectStmt->execute()) {
            throw new Exception('Execute failed: ' . $selectStmt->error);
        }

        $result = $selectStmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $commonIds[] = $row['common_id'];
        }
        $selectStmt->close();

        if (count($commonIds) === 0) {
            header('Location: ' . $redirectPage . '?clear_status=empty&clear_scope=' . rawurlencode($clearMode));
            exit;
        }

        $mainConn->begin_transaction();
        $saveConn->begin_transaction();
        $transactionsStarted = true;

        $placeholders = buildPlaceholders(count($commonIds));
        $commonIdTypes = str_repeat('s', count($commonIds));

        $saveTableMap = array(
            array('co_levels', 'Common_ID'),
            array('co_levelsese', 'Common_ID'),
            array('attainment_data', 'commonid'),
            array('coattainment', 'commonid'),
            array('co_pso_data', 'commonid')
        );

        foreach ($saveTableMap as $tableConfig) {
            $tableName = $tableConfig[0];
            $columnName = $tableConfig[1];
            $sql = "DELETE FROM {$tableName} WHERE {$columnName} IN ({$placeholders})";
            executePrepared($saveConn, $sql, $commonIdTypes, $commonIds);
        }

        $entryDeleteSql = "DELETE FROM entries WHERE username = ? AND common_id IN ({$placeholders})";
        $entryDeleteTypes = 's' . $commonIdTypes;
        $entryDeleteParams = array_merge(array($username), $commonIds);
        executePrepared($mainConn, $entryDeleteSql, $entryDeleteTypes, $entryDeleteParams);
    } elseif ($archiveType === 'pracs') {
        $selectStmt = $saveConn->prepare('SELECT DISTINCT common_id FROM practicals WHERE username = ?');
        if (!$selectStmt) {
            throw new Exception('Prepare failed: ' . $saveConn->error);
        }

        $selectStmt->bind_param('s', $username);
        if (!$selectStmt->execute()) {
            throw new Exception('Execute failed: ' . $selectStmt->error);
        }

        $result = $selectStmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $commonIds[] = $row['common_id'];
        }
        $selectStmt->close();

        if (count($commonIds) === 0) {
            header('Location: ' . $redirectPage . '?clear_status=empty');
            exit;
        }

        $saveConn->begin_transaction();
        $transactionsStarted = true;

        $placeholders = buildPlaceholders(count($commonIds));
        $commonIdTypes = str_repeat('s', count($commonIds));

        executePrepared($saveConn, "DELETE FROM practicals WHERE username = ? AND common_id IN ({$placeholders})", 's' . $commonIdTypes, array_merge(array($username), $commonIds));
    } elseif ($archiveType === 'sat') {
        $selectStmt = $saveConn->prepare('SELECT DISTINCT common_id FROM sat WHERE username = ?');
        if (!$selectStmt) {
            throw new Exception('Prepare failed: ' . $saveConn->error);
        }

        $selectStmt->bind_param('s', $username);
        if (!$selectStmt->execute()) {
            throw new Exception('Execute failed: ' . $selectStmt->error);
        }

        $result = $selectStmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $commonIds[] = $row['common_id'];
        }
        $selectStmt->close();

        if (count($commonIds) === 0) {
            header('Location: ' . $redirectPage . '?clear_status=empty');
            exit;
        }

        $saveConn->begin_transaction();
        $transactionsStarted = true;

        $placeholders = buildPlaceholders(count($commonIds));
        $commonIdTypes = str_repeat('s', count($commonIds));

        executePrepared($saveConn, "DELETE FROM sat WHERE username = ? AND common_id IN ({$placeholders})", 's' . $commonIdTypes, array_merge(array($username), $commonIds));
    } elseif ($archiveType === 'indirect') {
        $selectStmt = $mainConn->prepare('SELECT DISTINCT common_id FROM entries WHERE username = ?');
        if (!$selectStmt) {
            throw new Exception('Prepare failed: ' . $mainConn->error);
        }

        $selectStmt->bind_param('s', $username);
        if (!$selectStmt->execute()) {
            throw new Exception('Execute failed: ' . $selectStmt->error);
        }

        $result = $selectStmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $commonIds[] = $row['common_id'];
        }
        $selectStmt->close();

        if (count($commonIds) === 0) {
            header('Location: ' . $redirectPage . '?clear_status=empty');
            exit;
        }

        $saveConn->begin_transaction();
        $transactionsStarted = true;

        $placeholders = buildPlaceholders(count($commonIds));
        $commonIdTypes = str_repeat('s', count($commonIds));

        executePrepared($saveConn, "DELETE FROM indirect WHERE common_id IN ({$placeholders})", $commonIdTypes, $commonIds);
    }

    $saveConn->commit();
    if ($archiveType === 'theory') {
        $mainConn->commit();
    } elseif ($archiveType === 'theory_sessions') {
        $mainConn->commit();
    }

    header('Location: ' . $redirectPage . '?clear_status=success&clear_scope=' . rawurlencode($clearMode));
    exit;
} catch (Exception $e) {
    if (isset($transactionsStarted) && $transactionsStarted) {
        $saveConn->rollback();
        if ($archiveType === 'theory' || $archiveType === 'theory_sessions') {
            $mainConn->rollback();
        }
    }

    error_log('Clear Archive Error [' . $archiveType . ']: ' . $e->getMessage());
    
    header('Location: ' . $redirectPage . '?clear_status=error&clear_scope=' . rawurlencode($clearMode));
    exit;
} finally {
    $saveConn->close();
    $mainConn->close();
}
?>



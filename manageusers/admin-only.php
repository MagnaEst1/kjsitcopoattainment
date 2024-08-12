<?php
session_start();

// Database connection settings
$dbHost = 'localhost';
$dbUser = 'coporoot';
$dbPassword = 'ouT5sHs4UbBAKG6';
$dbName = 'coponew';

// Create a MySQL connection
$conn = new mysqli($dbHost, $dbUser, $dbPassword, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: ". $conn->connect_error);
}

// List of restricted page URLs
$restrictedPages = array(
    '/add_user.html',
    '/users',
    '/settings',
    // Add more restricted page URLs here
);

// Function to check if user is logged in and has admin role
function isAdmin($conn, $restrictedPages) {
    // Check if user is logged in
    if (!isset($_SESSION['userId']) ||!isset($_SESSION['userRole'])) {
        http_response_code(401);
        echo json_encode(array('message' => 'You are not logged in'));
        exit;
    }

    // Get user data from database
    $userId = $_SESSION['userId'];
    $query = "SELECT role FROM users WHERE id =?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $userRole = $result->fetch_assoc()['role'];

    // Check if user has admin role
    if ($userRole!== 'admin') {
        // Check if requested page is in restricted list
        if (in_array($_SERVER['REQUEST_URI'], $restrictedPages)) {
            http_response_code(403);
            echo json_encode(array('message' => 'You do not have access to this page'));
            exit;
        }
    }
    return true;
}

// Check if user is admin
if (!isAdmin($conn, $restrictedPages)) {
    exit;
}

// Close database connection
$conn->close();
?>
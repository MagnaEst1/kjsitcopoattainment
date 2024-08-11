


<?php

session_start();

//include 'header.php';

// Verify the ID token
if (isset($_POST['credential'])) {
	require_once '../vendor/autoload.php';
$id_token = $_POST['credential'];
$guzzleClient = new GuzzleHttp\Client([
    'verify' => false,
]);
// Use the Google API Client Library to verify the ID token

$client = new Google_Client(['client_id' => '446155203969-tgdnsrqn857a0e5ca4if6fqmj19mk0ie.apps.googleusercontent.com']);
$client->setHttpClient($guzzleClient);
$payload = $client->verifyIdToken($id_token);

if ($payload) {
   
	$_SESSION['logged_in'] = true;
	$_SESSION['user_role'] = 'user';
	$common_id =  mt_rand(1, 1000000); // Generate a unique Common_ID
		setcookie('common_id', $common_id, time() + 18000, '/');
		
		$username = $payload['email'];
	setcookie('username', $username, time() + 18000, '/');
	// Check if user exists in database
    $db_host = 'localhost';
    $db_username = 'root';
    $db_password = 'ouT5sHs4UbBAKG6';
    $db_name = 'coponew';

    // Create connection
    $conn = new mysqli($db_host, $db_username, $db_password, $db_name);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: ". $conn->connect_error);
    }


    // Query to check if username exists
    $query = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        // User exists, proceed with login
        header('Location: ../user_dashboard.php');
        exit;
    } else {
        
    header('Location: loginmain.php?error=Not%20registered%20with%20us');
    exit; // stop script execution
    }
	
    header('Location: ../user_dashboard.php');
    exit;
} else {
    // The ID token is invalid, handle the error
    echo 'Invalid ID token';
    exit;
}  

}
// Get form data
$username = $_POST['email'];
$password = $_POST['password'];

// Check if email address ends with "@somaiya.edu"
if (substr($username, -12) != "@somaiya.edu") {
    header('Location: loginmain.php?error=Please%20use%20Somaiya%20ID');
    exit; // stop script execution
}

// Configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = 'ouT5sHs4UbBAKG6';
$db_name = 'coponew';

// Create connection
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
	die("Connection failed: ". $conn->connect_error);
}

// Get form data
$username = $_POST['email'];
$password = $_POST['password'];

// Query to check if username exists
$query = "SELECT password FROM users WHERE username='$username'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
	$row = $result->fetch_assoc();
	$hashed_password = $row['password'];
	// Verify password
	if (password_verify($password, $hashed_password)) {
		// Login successful, check user role
		$query = "SELECT role FROM users WHERE username='$username'";
		$result = $conn->query($query);
		$row = $result->fetch_assoc();
		$user_role = $row['role'];
		
		if ($user_role == 'user' || $user_role == 'admin') {
			// Admin user, allow access to dashboard	
		if ($user_role == 'admin') {header('Location: adminloginmain.php');
		exit;}
			$_SESSION['logged_in'] = true;
			$_SESSION['user_role'] = 'user';
			
		$common_id =  mt_rand(1, 1000000); // Generate a unique Common_ID
		setcookie('common_id', $common_id, time() + 18000, '/');
			setcookie('username', $username, time() + 18000, '/');?>
		<html>
			<head>
				<title>Login</title>
				<style>
					.popup {
						width: 40%;
  margin-top: 20%;
  margin-left: 30%;
  z-index: -1;
  font-family: "Fira Sans Condensed";
  padding: 10px;
  background-color: rgba(255, 255, 255, 0.2);
  border: 1px solid rgba(255, 255, 255, 0.5);
  box-shadow: 0 0 10px rgba(0, 0, 0, 1.0);
  border-radius: 10px;
  text-align: center;

  font-size: 20px;
  vertical-align: top;
  backdrop-filter: blur(10px);
  animation: slide-up 1s 0.1s;;
					}
				</style>
			</head>
			<body>
				<div class="popup">
					<h2>Login Successful!</h2>
					<p>You will be redirected to the dashboard.</p>
				</div>
				<script>
					setTimeout(function() {
						window.location.href = ".\\..\\user_dashboard.php";
					}, 2000); // redirect after 2 seconds
				</script>
			</body>
		</html>
		<?php
		exit; // stop script execution
	} }else {
		// Login failed, display error message
		header('Location: loginmain.php?error=Invalid%20Password');
		
		exit; // stop script execution
	}
} else {
	// Username not found, display error message
	header('Location: loginmain.php?error=Invalid%20Username');
	exit; // stop script execution
}

?>
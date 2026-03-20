


<?php
// Start a session
session_start();
//include 'header.php';

if (isset($_POST['credential'])) {
	require_once '../vendor/autoload.php';

	$id_token = $_POST['credential'];
	$guzzleClient = new GuzzleHttp\Client([
		'verify' => false,
	]);

	$client = new Google_Client(['client_id' => '446155203969-tgdnsrqn857a0e5ca4if6fqmj19mk0ie.apps.googleusercontent.com']);
	$client->setHttpClient($guzzleClient);
	$payload = $client->verifyIdToken($id_token);

	if (!$payload || empty($payload['email'])) {
		header('Location: adminloginmain.php?error=invalid_google_login');
		exit;
	}

	$username = $payload['email'];
	if (substr($username, -12) != "@somaiya.edu") {
		header('Location: adminloginmain.php?error=Please%20use%20Somaiya%20ID');
		exit;
	}

	$db_host = 'localhost';
	$db_username = 'coporoot';
	$db_password = 'ouT5sHs4UbBAKG6';
	$db_name = 'coponew';

	$conn = new mysqli($db_host, $db_username, $db_password, $db_name);
	if ($conn->connect_error) {
		die("Connection failed: " . $conn->connect_error);
	}

	$query = "SELECT role FROM users WHERE username='$username'";
	$result = $conn->query($query);

	if ($result->num_rows > 0) {
		$user = $result->fetch_assoc();
		if ($user['role'] === 'admin') {
			$_SESSION['logged_in'] = true;
			$_SESSION['user_role'] = 'admin';
			setcookie('username', $username, time() + 18000, '/');
			setcookie('common_id', mt_rand(1, 1000000), time() + 18000, '/');
			header('Location: dashboard.php');
			exit;
		}

		header('Location: adminloginmain.php?error=Access%20Denied');
		exit;
	}

	header('Location: adminloginmain.php?error=Not%20registered%20with%20us');
	exit;
}


// Get form data
$username = $_POST['email'];
$password = $_POST['password'];

// Check if email address ends with "@somaiya.edu"
if (substr($username, -12) != "@somaiya.edu") {
    header('Location: adminloginmain.php?error=invalid_email');
    exit; // stop script execution
}

// Configuration
$db_host = 'localhost';
$db_username = 'coporoot';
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
	
		if ($user_role == 'admin') {
			// Admin user, allow access to dashboard
			$_SESSION['logged_in'] = true;
			$_SESSION['user_role'] = 'admin';
			setcookie('username', $username, time() + 18000, '/');
		   ?>
			<html>
				<head>
					<title>Login</title>
					<style>
					   .popup {
							position: fixed;
							top: 50%;
							left: 50%;
							transform: translate(-50%, -50%);
							background-color: #f2f2f2;
							border: 1px solid #ccc;
							padding: 20px;
							border-radius: 10px;
							box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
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
							window.location.href = "dashboard.php";
						}, 2000); // redirect after 2 seconds
					</script>
				</body>
			</html>
			<?php
			exit; // stop script execution
		} else {
			// Non-admin user, deny access
		   ?>
			<html>
				<head>
					<title>Login</title>
					<style>
					   .popup {
							position: fixed;
							top: 50%;
							left: 50%;
							transform: translate(-50%, -50%);
							background-color: #f2f2f2;
							border: 1px solid #ccc;
							padding: 20px;
							border-radius: 10px;
							box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
						}
					</style>
				</head>
				<body>
					<div class="popup">
						<h2>Access Denied</h2>
						<p>You do not have permission to access this page, use faculty login page.</p>
					</div>
					<script>
						setTimeout(function() {
							window.location.href = "login.html"; // redirect back to login page
						}, 2000); // redirect after 2 seconds
					</script>
				</body>
			</html>
			<?php
			exit; // stop script execution
		}
	}  else {
		// Login failed, display error message
		header('Location: adminloginmain.php?error=invalid_usernameorpassword');
		exit; // stop script execution
	}
} else {
	// Username not found, display error message
	header('Location: adminloginmain.php?error=invalid_usernameorpassword');
	exit; // stop script execution
}

?>
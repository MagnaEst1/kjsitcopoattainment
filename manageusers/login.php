


<?php

session_start();

//include 'header.php';


// Get form data
$username = $_POST['email'];
$password = $_POST['password'];

// Check if email address ends with "@somaiya.edu"
if (substr($username, -12) != "@somaiya.edu") {
    header('Location: loginmain.php?error=invalid_email');
    exit; // stop script execution
}

// Configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = 'magnathegreat';
$db_name = 'ngs1';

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
			setcookie('username', $username, time() + 3600, '/');?>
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
	} else {
		// Login failed, display error message
		header('Location: loginmain.php?error=invalid_usernameorpassword');
		
		exit; // stop script execution
	}
} else {
	// Username not found, display error message
	header('Location: loginmain.php?error=invalid_usernameorpassword');
	exit; // stop script execution
}
}
?>
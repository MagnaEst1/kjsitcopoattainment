


<?php
// Start a session
session_start();
//include 'header.php';


// Get form data
$username = $_POST['email'];
$password = $_POST['password'];

// Check if email address ends with "@somaiya.edu"
if (substr($username, -12) != "@somaiya.edu") {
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
                <h2>Invalid Email</h2>
                <p>Please enter a valid Somaiya email address.</p>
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
	
		if ($user_role == 'admin') {
			// Admin user, allow access to dashboard
			$_SESSION['logged_in'] = true;
			$_SESSION['user_role'] = 'admin';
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
					<h2>Login Failed</h2>
					<p>Invalid username or password. Please try again.</p>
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
} else {
	// Username not found, display error message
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
				<h2>Login Failed</h2>
				<p>Invalid username or password. Please try again.</p>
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

?>
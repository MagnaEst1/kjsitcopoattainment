<!DOCTYPE html>
<html>
<head>
	<title>Main Page</title>
	<style>
		body {
			font-family: Arial, sans-serif;
			text-align: center;
		}
		.container {
			width: 50%;
			margin: 40px auto;
			padding: 20px;
			border: 1px solid #ccc;
			border-radius: 10px;
			box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
		}
		.button {
			background-color: #4CAF50;
			color: #fff;
			padding: 10px 20px;
			border: none;
			border-radius: 5px;
			cursor: pointer;
		}
		.button:hover {
			background-color: #3e8e41;
		}
	</style>
</head>
<body>
	<div class="container">
		<h1>Main Page</h1>
		<p>Please select a login option:</p>
		<button class="button" onclick="window.location.href = '.\\manageusers\\login.html';">
			Faculty Login
		</button>
		<button class="button" onclick="window.location.href = '.\\manageusers\\adminlogin.html';">
			Admin Login
		</button>
	</div>
</body>
</html>
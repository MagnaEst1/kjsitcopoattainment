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
			background-color: rgb(255, 255, 255);
    color: #000000;
    font-family:"Fira Sans Condensed", sans-serif;
    padding: 10px 20px;
    border-radius: 4px;
    border-color: black;
    
    cursor: pointer;
   width:auto;
   height:40px;
    transition: 0.3s all ease-in-out;
		}
		.button:hover { background-color: #a50c22;
    color: white;
    border-color: rgb(255, 255, 255);
    border-radius: 4px;
		}
	</style>
</head>
<body>
	<div class="container">
		<h1>Main Page</h1>
		<p>Please select a login option:</p>
		<button class="button" onclick="window.location.href = 'manageusers/login.html';">
			Faculty Login
		</button>
		<button class="button" onclick="window.location.href = 'manageusers/adminlogin.html';">
			Admin Login
		</button>
	</div>
</body>
</html>

<!DOCTYPE html>
<html>
    
<head>
    <title>COPO</title>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
    <style>
        .password-input {
            position: relative;
        }
        
        
    </style>
</head>
<body>
<script src="https://apis.google.com/js/platform.js" async defer></script>
<meta name="google-signin-client_id" content="446155203969-tgdnsrqn857a0e5ca4if6fqmj19mk0ie.apps.googleusercontent.com">
    <img src="kjsieit-logo.svg" class="logo1">
    <img src="somaiyatrust.svg" class="logo2">
    
	<h1 id="title">ATTAINMENT CALCULATION</h1>
    <div class="ripple-background">
        <div class="circle xxlarge shade1"></div>
        <div class="circle xlarge shade2"></div>
        <div class="circle large shade3"></div>
        <div class="circle mediun shade4"></div>
        <div class="circle small shade5"></div>
        <div class="circle2 xxlarge2 shade1"></div>
        <div class="circle2 xlarge2 shade2"></div>
        <div class="circle2 large2 shade3"></div>
        <div class="circle2 mediun2 shade4"></div>
        <div class="circle2 small2 shade5"></div>
      </div>
     
      
    <div class="container">
        <h2 id="title1">Faculty Login</h2>
        <p><b>Enter your account details</b><br>
			Only Somaiya IDs
		</p>
        <p></p>
        <form action="login.php" method="post">
            <label for="email">Email:</label>
            <input type="text" id="email" name="email" required value="username@somaiya.edu"   >

            <label for="password">Password:</label>
            <div class="password-input">
                <input type="password" id="password" name="password" required>
                <button type="button" id="show-password" onclick="togglePassword()">
					<i class="fas fa-eye" id="eye-icon" style="font-size: 15px;"></i>
				</button>
            </div>
            <?php if (isset($_GET['error'])) { ?>
                <p style="color: red;"><?php echo $_GET['error']; ?></p>
            <?php } ?>
            <input type="submit" value="Login">
        </form>
    </div>

    <script>
        function togglePassword() {
            var passwordInput = document.getElementById("password");
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }
        }
    </script>
	
</body>
</html>
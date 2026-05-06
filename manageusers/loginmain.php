
<!DOCTYPE html>
<html>
    
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://accounts.google.com/gsi/client" async defer></script>


</div>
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
            <input type="text" id="email" name="email" required value="@somaiya.edu"   >

            <label for="password">Password:</label>
            <div class="password-input">
                <input type="password" id="password" name="password" required oncopy="return false" onpaste="return false" >
                <button type="button" id="show-password" onclick="togglePassword()">
					<i class="fas fa-eye" id="eye-icon" style="font-size: 15px;"></i>
				</button>
            </div>
            <?php if (isset($_GET['error'])) { ?>
                <p style="color: red;"><?php echo $_GET['error']; ?></p>
            <?php } ?>
            <input type="submit" value="Login">
            
        </form>
        <button id="butt" onclick="window.location.href='/'">Back</button>
        <style>
  .centered {
    text-align: center;
    justify-content:center;
    
    
    
  }

  .g_id_signin{
   
   justify-content:center;
   
   
   
 }

 
</style>
        
<hr class="hr-text" data-content="or">
<div class="centered">
        
        <div id="g_id_onload"
     data-client_id="446155203969-tgdnsrqn857a0e5ca4if6fqmj19mk0ie.apps.googleusercontent.com"
     data-context="signin"
     data-ux_mode="popup"
     data-login_uri="/manageusers/login.php"
     data-hd="*"
     data-itp_support="true">
</div>

<div class="g_id_signin"
     data-type="standard"
     data-shape="rectangular"
     data-theme="outline"
     data-text="signin_with"
     data-size="large"
     data-logo_alignment="center"
     data-width="400">
</div></div>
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
<?php session_start(); 
if (isset($_SESSION['logged_in']) && $_SESSION['user_role'] == 'user') {
      // Redirect to login page if not logged in
      header('Location: user_dashboard.php');
      exit;
}
if (isset($_SESSION['logged_in']) && $_SESSION['user_role'] == 'admin') {
  // Redirect to login page if not logged in
  header('Location: manageusers/dashboard.php');
  exit;
}
?><!DOCTYPE html>
<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
	<title>COPO Attainment</title>
	<style>@import url('https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed&display=swap');
		body {
    font-family:"Fira Sans Condensed", sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    
    
  overflow-x: hidden;
  overflow-y: hidden;
}
#title1{
  font-family:"Fira Sans Condensed", sans-serif;
  font-style:normal;
  color: #a50c22;
  
  
}
@keyframes float-in {
    0% {
      transform: translateY(-20px);
      opacity: 0;
    }
    100% {
      transform: translateY(0);
      opacity: 1;
    }
  }
  
		
.container {
    background-color: #fff;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    padding: 30px;
    font-size:20px;
    width: 400px;
    background-color: rgba(255, 255, 255, 0.2);
  border: 1px solid rgba(255, 255, 255, 0.5);
  box-shadow: 0 0 10px rgba(0, 0, 0, 1.0);
  border-radius: 10px;
  backdrop-filter: blur(10px);
  animation: float-in 1s ease-in-out;
  
}
		.button {
			background-color: rgb(255, 255, 255);
    color: #000000;
    font-family:"Fira Sans Condensed", sans-serif;
    padding: 10px 20px;
    border-radius: 4px;
    border-color: black;
    font-size:20px;
    cursor: pointer;
   width:auto;
   height:50px;
    transition: 0.3s all ease-in-out;
		}
		.button:hover { background-color: #a50c22;
    color: white;
    border-color: rgb(255, 255, 255);
    border-radius: 4px;
    font-size:22px;
		}
		
  
		.circle{position: absolute;
    z-index: -1;
    border-radius: 50%;
    background: grey;
    animation: ripple 1s forwards ease-in-out;
    box-shadow: 0px 0px 1px 0px #508fb9;
  }
  
  .small{
    width: 200px;
    height: 200px;
    left: -100px;
    bottom: -100px;
  }
  
  .medium{
    width: 400px;
    height: 400px;
    left: -200px;
    bottom: -200px;
  }
  
  .large{
    width: 600px;
    height: 600px;
    left: -300px;
    bottom: -300px;
  }
  
  .xlarge{
    width: 800px;
    height: 800px;
    left: -400px;
    bottom: -400px;
  }
  
  .xxlarge{
    width: 1000px;
    height: 1000px;
    left: -500px;
    bottom: -500px;
  }
  
  .shade1{
    opacity: 0.2;
  }
  .shade2{
    opacity: 0.5;
  }
  
  .shade3{
    opacity: 0.7;
  }
  
  .shade4{
    opacity: 0.8;
  }
  
  .shade5{
    opacity: 0.9;
  }
  
  @keyframes ripple{
    0%{
      transform: scale(0.8);
    }

    100%{
      transform: scale(1.2);
    }
  }
  @keyframes float-in {
    0% {
      transform: translateY(-20px);
      opacity: 0;
    }
    100% {
      transform: translateY(0);
      opacity: 1;
    }
  }
  
  @keyframes slide-up {
    0% {
      transform: translateY(20px);
      opacity: 0;
    }
    100% {
      transform: translateY(0);
      opacity: 1;
    }
    
  }
  .circle{position: absolute;
    z-index: -1;
    border-radius: 50%;
    background: grey;
    animation: ripple 1s forwards ease-in-out;
    box-shadow: 0px 0px 1px 0px #508fb9;
  }
  
  .small{
    width: 200px;
    height: 200px;
    left: -100px;
    bottom: -100px;
  }
  
  .medium{
    width: 400px;
    height: 400px;
    left: -200px;
    bottom: -200px;
  }
  
  .large{
    width: 600px;
    height: 600px;
    left: -300px;
    bottom: -300px;
  }
  
  .xlarge{
    width: 800px;
    height: 800px;
    left: -400px;
    bottom: -400px;
  }
  
  .xxlarge{
    width: 1000px;
    height: 1000px;
    left: -500px;
    bottom: -500px;
  }
  
  .circle2{ /* new circle class */
    position: absolute;
    z-index: -1;
    border-radius: 50%;
    background: grey;
    animation: ripple 1s forwards ease-in-out;
    box-shadow: 0px 0px 1px 0px #508fb9;
    right: -100px; /* adjust the position to the right side */
    bottom: -100px;
  }
  
  .small2{
    width: 200px;
    height: 200px;
    right: -100px;
    bottom: -100px;
  }
  
  .medium2{
    width: 400px;
    height: 400px;
    right: -200px;
    bottom: -200px;
  }
  
  .large2{
    width: 600px;
    height: 600px;
    right: -300px;
    bottom: -300px;
  }
  
  .xlarge2{
    width: 800px;
    height: 800px;
    right: -400px;
    bottom: -400px;
  }
  
  .xxlarge2{
    width: 1000px;
    height: 1000px;
    right: -500px;
    bottom: -500px;
  }.logo1{
    display: flex;
    width: 235px;
    height: auto;
    position: absolute;
    top: 10px;
    left: 10px;
    animation: float-in 1s;
}
.logo2{
    display: flex;
    width: 195px;
    height: 50px;
    position: absolute;
    top: 10px;
    right: 10px;
    animation: float-in 1s;
}

@media only screen and (max-width: 760px) {
    .container {
        width: 90%;
        padding: 20px;
    }
    .logo1 {
        width: 160px;
        height: auto;
        top: 5px;
        left: 5px;
    }
    .logo2 {
        width: 130px;
        height: auto;
        top: 5px;
        right: 5px;
    }
    h1#title1 {
        font-size: 28px;
    }
    .button {
        font-size: 16px;
        height: auto;
        padding: 15px;
        width: 100%;
        margin-bottom: 10px;
    }
    .small { width: 100px !important; height: 100px !important; left: -50px !important; bottom: -50px !important; }
    .medium { width: 200px !important; height: 200px !important; left: -100px !important; bottom: -100px !important; }
    .large { width: 300px !important; height: 300px !important; left: -150px !important; bottom: -150px !important; }
    .xlarge { width: 400px !important; height: 400px !important; left: -200px !important; bottom: -200px !important; }
    .xxlarge { width: 500px !important; height: 500px !important; left: -250px !important; bottom: -250px !important; }

    .small2 { width: 100px !important; height: 100px !important; right: -50px !important; bottom: -50px !important; }
    .medium2 { width: 200px !important; height: 200px !important; right: -100px !important; bottom: -100px !important; }
    .large2 { width: 300px !important; height: 300px !important; right: -150px !important; bottom: -150px !important; }
    .xlarge2 { width: 400px !important; height: 400px !important; right: -200px !important; bottom: -200px !important; }
    .xxlarge2 { width: 500px !important; height: 500px !important; right: -250px !important; bottom: -250px !important; }
}
	</style>
</head><img src="kjsieit-logo.svg" class="logo1">
<img src="somaiyatrust.svg" class="logo2">
<body><div class="ripple-background">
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
		<h1 id="title1">COPO Attainment</h1>
		<p>Please select a login option:</p>
<button class="button" onclick="window.location.href = 'manageusers/login.html';">
  <i class="fa-solid fa-chalkboard-user" style="margin-right: 8px;"></i>
  Faculty Login
</button>
		<button class="button" onclick="window.location.href = 'manageusers/adminlogin.html';">
  <i class="fa-solid fa-user-shield" style="margin-right: 8px;"></i>
  Admin Login
</button>
	</div>
</body>
</html>
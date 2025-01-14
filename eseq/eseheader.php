<?php
// Your PHP code here
?>

<!-- HTML code -->
<html>
<head>
    <style>
      @import url('https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed&display=swap');

body {
            font-family: "Fira Sans Condensed", sans-serif;margin: 0%;
        }
        .logos {
    display: flex;
    padding: 10px;
    align-items: center;
    justify-content: space-between;
    background-color: #f8f4f4;
}

        .header {
            background-color: #f8f4f4; /* White */
            padding: 10px;
            
            /*margin-top: 30px; /* Add this line */
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size:20px;
            border: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid #cccccc;

        }
        .header ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }
        .header li {
            margin-right: 20px;
            padding-right: 20px;
            border-right: 2px solid #000000;
            padding-right: 10px;
            font-weight: bold;
            text-align: center; /* Add a vertical line separator */
        }
        
        .header li:last-child {
            border-right: none; /* Remove the vertical line separator for the last item */
        }
        .logo {
    width: 300;
    height: 100px;
    
}
.somaiyatrust {

    width: 195;
    height: 50px;
}
        .header a:hover {
    color: #b6212e;
}
        .header a {
            text-align: center;
            font-weight: bold;
            color: #333333; /* Dark Gray */
            text-decoration: none;
            position: relative; /* Add this */
        }
        .header a::before {
            text-align: center;
            content: "";
            position: absolute;
            width: 0;
            height: 2px;
            background-color: #333333; /* Dark Gray */
            bottom: 0;
            left: 50%; /* Start from the center */
            transform: translateX(-50%); /* Adjust the position */
            transition: width 0.2s ease-in-out; /* Add animation */
            visibility: hidden; /* Hide by default */
        }
        .header a:hover::before {
            color: #a50c22;
            width: 100%;
            visibility: visible; /* Show on hover */
        }
        .animate-float-in {
            animation: none;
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

.animate-slide-up {
    animation: none;
}

@keyframes slide-up {
  0% {
    opacity: 0;
    transform: translateY(100%);
  }
  100% {
    opacity: 1;
    transform: translateY(0);
  }
}
.active {
    color: #b6212e !important;
    border-bottom: 2.5px solid #b6212e;
    pointer-events: none;
}
    </style>
</head>
<body>
<nav class="header animate-slide-up">
    <div class="logos animate-float-in">
    <img src="kjsieit-logo.svg" alt="Logo" class="logo" onclick="location.href='../user_dashboard.php'" style="cursor:pointer;">
    </div>
    <ul>
        <li><a href="../user_dashboard.php" <?php if(basename($_SERVER['PHP_SELF']) == 'user_dashboard.php') echo 'class="active"'; ?>>DASHBOARD</a></li>
        <li><a href="../atmainnew.php" <?php if(basename($_SERVER['PHP_SELF']) == 'atmainnew.php') echo 'class="active"'; ?>>TERM TEST 1</a></li>
        <li><a href="../at1mainnew.php" <?php if(basename($_SERVER['PHP_SELF']) == 'at1mainnew.php') echo 'class="active"'; ?>>TERM TEST 2</a></li>
        
        <li><a href="../ia.php" <?php if(basename($_SERVER['PHP_SELF']) == 'ia.php') echo 'class="active"'; ?>>IA</a></li>
        <li><a href="../assgn.php" <?php if(basename($_SERVER['PHP_SELF']) == 'assgn.php') echo 'class="active"'; ?>>ASSIGNMENT 1</a></li>
        <li><a href="../assgn1.php" <?php if(basename($_SERVER['PHP_SELF']) == 'assgn1.php') echo 'class="active"'; ?>>ASSIGNMENT 2</a></li>
        <li><a href="ese.php" <?php if(basename($_SERVER['PHP_SELF']) == 'ese.php') echo 'class="active"'; ?>>END SEM</a></li>
        
        
        <li><a href="../coursemain.php" <?php if(basename($_SERVER['PHP_SELF']) == 'coursemain.php') echo 'class="active"'; ?>>COURSE EXIT</a></li>
        
        <li><a href="../logout.php" <?php if(basename($_SERVER['PHP_SELF']) == 'logout.php') echo 'class="active"'; ?>>LOGOUT</a></li>
    </ul>
    <div class="logos animate-float-in">
    <img class="somaiyatrust" src="somaiyatrust.svg" alt="Logo 2"> </div>
</nav>
</body>
</html> 
<?php
// Your PHP code here
?>

<!-- HTML code -->
<html>
<head>
    <style>
      @import url('https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed&display=swap');

body {
            font-family: "Fira Sans Condensed", sans-serif;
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
            font-size:15px;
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
        .header li:first-child {
            border-right: none; /* Remove the vertical line separator for the last item */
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
        .hamburger {
            display: block;
        }
        .hamburger span {
            display: block;
            width: 20px;
            height: 3px;
            background-color: #333333; /* Dark Gray */
            margin-bottom: 5px;
            border-radius: 5px;
        }
        .hamburger-menu {
            display: none;
            
            position: absolute;
            top:157;
            left: 10; /* Changed from right to left */
            background-color: #ffffff; /* White */
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }
        .hamburger-menu ul {
            text-align: center;
            flex-direction: column;
            align-items: center;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .hamburger-menu li {
            margin-bottom: 10px;

    border-right: none;

        }
        .hamburger-menu a {
            color: #333333; /* Dark Gray */
            text-decoration: none;
        }
        .hamburger-menu.show {
            display: block;
        }
        
        /* Show hamburger menu on mobile devices */
        @media only screen and (max-width: 768px) {
            .hamburger {
                display: block;
            }
            .header ul {
                display: none;
            }
        }
        .animate-float-in {
  animation: float-in 1s ease-in-out;
}

@keyframes float-in {
  0% {
    opacity: 0;
    transform: translateX(-100%);
  }
  100% {
    opacity: 1;
    transform: translateX(0);
  }
}

.animate-slide-up {
  animation: slide-up 1s ease-in-out;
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
    
    </style>
</head>
<body>
    <div class="logos animate-float-in ">
    <img src="kjsieit-logo.svg" alt="Logo" class="logo">
    <img class="somaiyatrust" src="somaiyatrust.svg" alt="Logo 2">
    </div>
    <div  class="header animate-slide-up">
        <ul>
            <li class="hamburger">
                
                <span></span>
                <span></span>
                <span></span>
            </li>
            <li><a href="../at.html">TERM TEST 1</a></li>
            <li><a href="../at1.html">TERM TEST 2</a></li>
            
            <li><a href="../ia.php">IA</a></li>
            <li><a href="../assgn.php">ASSIGNMENT 1</a></li>
            <li><a href="../assgn1.php">ASSIGNMENT 2</a></li>
            <li><a href="ese.php">END SEM</a></li>
            
            <li><a href="../logout.php">LOGOUT</a></li>
            
        </ul>
        
        <div class="hamburger-menu ">
            <ul>
                <li><a href="change_password.php">Change Password</a></li>
                <li><a href="home.php">Home</a></li>
                <li><a href="home.php">Home</a></li>
            
                <!-- Add more menu items here -->
            </ul>
        </div>
    </div>
    
    <script>
        const hamburger = document.querySelector('.hamburger');
const hamburgerMenu = document.querySelector('.hamburger-menu');

hamburger.addEventListener('click', () => {
    hamburgerMenu.classList.toggle('show');
});

// Add event listener to document to close menu when clicked outside
document.addEventListener('click', (event) => {
    if (!event.target.closest('.hamburger,.hamburger-menu')) {
        hamburgerMenu.classList.remove('show');
    }
});

        
    </script>
</body>
</html> 
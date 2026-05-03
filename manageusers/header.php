<?php
$isManageusersContext = strpos($_SERVER['PHP_SELF'], '/manageusers/') !== false;
$adminPrefix = $isManageusersContext ? '' : 'manageusers/';
$rootPrefix = $isManageusersContext ? '../' : '';
?>

<!-- HTML code -->
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="<?php echo $adminPrefix; ?>responsive.css">
    <style>
      @import url('https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed&display=swap');

body {
      font-family: "Fira Sans Condensed", sans-serif; margin: 0%;
      padding-bottom: 120px;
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
          display: grid;
          grid-template-columns: auto 1fr auto;
          column-gap: 14px;
            align-items: center;
          font-size: 18px;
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
            justify-content: center;
            gap: 8px 12px;
            align-items: center;
        }
        .header li {
            margin-right: 0;
            padding-right: 12px;
            border-right: 2px solid #000000;
            font-weight: bold;
            text-align: center; /* Add a vertical line separator */
        }
        
        .header li:last-child {
            border-right: none; /* Remove the vertical line separator for the last item */
        }
        .logo {
      width: 235px;
      height: auto;
    
}
.somaiyatrust {
  width: 195px;
  height: 50px;
  object-fit: contain;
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
          font-size: 1rem;
          white-space: nowrap;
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

@media only screen and (max-width: 1450px) {
  .header {
    font-size: 16px;
  }

  .header a {
    font-size: 0.9rem;
  }

  .header li {
    padding-right: 10px;
  }

  .logo {
    width: 200px;
  }

  .somaiyatrust {
    width: 195px;
    height: 50px;
  }
}

@media only screen and (max-width: 1180px) {
  .header {
    grid-template-columns: 1fr 1fr;
    row-gap: 8px;
  }

  .header > .logos:first-child {
    justify-content: flex-start;
  }

  .header > .logos:last-child {
    justify-content: flex-end;
  }

  .header ul {
    grid-column: 1 / 3;
  }
}

.hamburger-menu {
    display: none;
    font-size: 28px;
    cursor: pointer;
    color: #333;
    padding: 10px;
}

@media only screen and (max-width: 760px) {
  .header li {
    border-right: none;
    padding-right: 0;
    width: 100%;
    border-bottom: 1px solid #ddd;
    padding: 10px 0;
  }

  .header li:last-child {
    border-bottom: none;
  }

  .header ul {
    display: none; /* hidden by default on mobile */
    flex-direction: column;
    width: 100%;
    background: #f8f4f4;
    position: absolute;
    top: 70px;
    left: 0;
    z-index: 1000;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  }

  .header ul.show {
    display: flex;
  }

  .hamburger-menu {
    display: block;
    position: absolute;
    right: 20px;
    top: 15px;
    z-index: 1001;
  }

  .logo {
    width: 160px;
  }

  .somaiyatrust {
    width: 150px;
    height: auto;
  }
  
  .header > .logos:last-child {
      display: none; /* hide second logo on mobile to save space */
  }
}

.admin-footer {
  position: fixed;
  left: 0;
  right: 0;
  bottom: 0;
  z-index: 9999;
  background: #00397a;
  border-top: 1px solid rgba(255, 255, 255, 0.25);
  box-shadow: 0 -1px 4px rgba(0, 0, 0, 0.2);
  color: #ffffff;
  padding: 10px 16px;
}

.admin-footer-shell {
  display: flex;
  flex-direction: row;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
}

.admin-footer-left img {
  width: 140px;
  height: auto;
}

.admin-footer-center {
  text-align: center;
  flex: 1;
}

.admin-footer-right {
  text-align: right;
}

.admin-footer p {
  margin: 2px 0;
  font-size: 0.95rem;
}

@media only screen and (max-width: 900px) {
  body {
    padding-bottom: 150px; /* added padding to ensure footer doesn't cover content */
  }

  .admin-footer {
    background: rgba(0, 57, 122, 0.95); /* slightly transparent to show overlay */
    padding: 8px 10px;
  }

  .admin-footer-shell {
    flex-direction: column;
    text-align: center;
    gap: 6px;
  }

  .admin-footer-right,
  .admin-footer-center {
    text-align: center;
  }
  
  .admin-footer-left img {
      width: 100px;
  }
  .admin-footer p {
      font-size: 0.8rem;
  }
}
    </style>
</head>
<body>
<nav class="header animate-slide-up" id="main-header">
  <div class="logos animate-float-in">
    <img
      src="<?php echo $adminPrefix; ?>kjsieit-logo.svg"
      alt="Logo"
      class="logo"
      onclick="location.href='<?php echo $adminPrefix; ?>dashboard.php'"
      style="cursor:pointer;"
    >
  </div>
  
  <div class="hamburger-menu" id="hamburger-btn">
      <i class="fas fa-bars"></i>
  </div>

  <ul id="nav-links">
    <li>
      <a
        href="<?php echo $adminPrefix; ?>add_user.php"
        <?php if(basename($_SERVER['PHP_SELF'])=='add_user.php') echo 'class="active"';?>
      >
        <i class="fas fa-users-cog"></i> Manage Users
      </a>
    </li>

    <li>
      <a
        href="<?php echo $adminPrefix; ?>change_password.php"
        <?php if(basename($_SERVER['PHP_SELF'])=='change_password.php') echo 'class="active"';?>
      >
        <i class="fas fa-key"></i> Change Password
      </a>
    </li>

    <li>
      <a
        href="<?php echo $adminPrefix; ?>managesubj.php"
        <?php if(basename($_SERVER['PHP_SELF'])=='managesubj.php') echo 'class="active"';?>
      >
        <i class="fas fa-book"></i> Manage Subjects
      </a>
    </li>

    <li>
      <a
        href="<?php echo $adminPrefix; ?>managedept.php"
        <?php if(basename($_SERVER['PHP_SELF'])=='managedept.php') echo 'class="active"';?>
      >
        <i class="fas fa-building"></i> Manage Departments
      </a>
    </li>

    <li>
      <a
        href="<?php echo $adminPrefix; ?>managepatterns.php"
        <?php if(basename($_SERVER['PHP_SELF'])=='managepatterns.php') echo 'class="active"';?>
      >
        <i class="fas fa-project-diagram"></i> Manage Patterns
      </a>
    </li>

    <li>
      <a
        href="<?php echo $rootPrefix; ?>totalattainment.php"
        <?php if(basename($_SERVER['PHP_SELF'])=='totalattainment.php') echo 'class="active"';?>
      >
        <i class="fas fa-file-excel"></i> Total Attainment
      </a>
    </li>

    <li>
      <a href="<?php echo $rootPrefix; ?>user_dashboard.php">
        <i class="fas fa-exchange-alt"></i> Switch to User Dashboard
      </a>
    </li>

    <li>
      <a href="<?php echo $adminPrefix; ?>adminlogout.php">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </li>
  </ul>

  <div class="logos animate-float-in">
    <img class="somaiyatrust" src="<?php echo $adminPrefix; ?>somaiyatrust.svg" alt="Logo 2">
  </div>
</nav>

<footer class="admin-footer">
  <div class="admin-footer-shell">
    <div class="admin-footer-left">
      <img src="<?php echo $rootPrefix; ?>kjsieit-logowhite.svg" alt="KJSIT Logo" />
    </div>
    <div class="admin-footer-center">
      <p>Guided by:- Dr. Namrata Ansari, Dean Academics | Dr. Aarti Sahitya, Faculty COMPS</p>
      <p>Project Made by:- Chaitanya Katkar Soham Kadam Nayan Dodia Bhavesh Khadke</p>
    </div>
    <div class="admin-footer-right">
      <p>Department of EXTC and COMPS</p>
      <p>&copy; Copyright 2024 All rights reserved.</p>
    </div>
  </div>
</footer>

<script>
  document.getElementById('hamburger-btn').addEventListener('click', function() {
      var navLinks = document.getElementById('nav-links');
      navLinks.classList.toggle('show');
  });
</script>

</body>
</html> 




<?php 
session_start();// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || $_SESSION['user_role'] != 'admin') {
    // Redirect to login page if not logged in
    header('Location: adminlogin.html');
    exit;
}else {
?>

<!DOCTYPE html>
<link rel="stylesheet" href="dashboard.css">
    
<style>
    .buttons {
        background-color: #007bff;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 3px;
    cursor: pointer;
    width: 100%;
    }
    .buttons:hover{
        background-color: #0069d9;
    }
</style>
<body>
    <h1>Dashboard</H1>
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
   
    <div class="container" id="box">
        <button
        class="buttons" id="butt"
        onclick=
        "window.location.href = 'adminlogout.php';"
    >
        Logout
    </button><br>
        <button
            class="buttons"id="butt"
            onclick=
            "window.location.href = 'add_user.php';"
        >
            Manage Users
        </button><br>
        <button
            class="buttons" id="butt"
            onclick=
            "window.location.href = 'change_password.php';"
        >
            Change Password
        </button><br>
        <button
            class="buttons" id="butt"
            onclick=
            "window.location.href = 'managesubj.php';"
        >
            Manage Subjects
        </button><br>
        <button
            class="buttons" id="butt"
            onclick=
            "window.location.href = 'managedept.php';"
        >
            Manage Departments
        </button><br>
        <button
            class="buttons" id="butt"
            onclick=
            "window.location.href = 'managepatterns.php';"
        >
            Manage Patterns
        </button><br><hr>
        <button
            class="buttons" id="butt"
            onclick=
            "window.location.href = '../excelfile.php';"
        >
            Direct Attainment
        </button><br>
        <button
            class="buttons" id="butt"
            onclick=
            "window.location.href = '../indirectexcelfile.php';"
        >
            Indirect Attainment
        </button><br>
        <button
            class="buttons" id="butt"
            onclick=
            "window.location.href = '../pattnment.php';"
        >
            Total Attainment
        </button>
</div>
    </body>
    <?php
}?>
<?php 
session_start();// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || $_SESSION['user_role'] != 'admin') {
    // Redirect to login page if not logged in
    header('Location: adminlogin.html');
    exit;
}else {
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">    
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
        <button class="buttons" id="butt" onclick="window.location.href = 'adminlogout.php';">
    <i class="fas fa-sign-out-alt"></i> Logout
</button><br>

<button class="buttons" id="butt" onclick="window.location.href = '../user_dashboard.php';">
    <i class="fas fa-exchange-alt"></i> Switch to User Dashboard
</button><br>

<button class="buttons" id="butt" onclick="window.location.href = 'add_user.php';">
    <i class="fas fa-users-cog"></i> Manage Users
</button><br>

<button class="buttons" id="butt" onclick="window.location.href = 'change_password.php';">
    <i class="fas fa-key"></i> Change Password
</button><br>

<button class="buttons" id="butt" onclick="window.location.href = 'managesubj.php';">
    <i class="fas fa-book"></i> Manage Subjects
</button><br>

<button class="buttons" id="butt" onclick="window.location.href = 'managedept.php';">
    <i class="fas fa-building"></i> Manage Departments
</button><br>

<button class="buttons" id="butt" onclick="window.location.href = 'managepatterns.php';">
    <i class="fas fa-project-diagram"></i> Manage Patterns
</button><br>


<button class="buttons" id="butt" onclick="window.location.href = '../totalattainment.php';">
    <i class="fas fa-file-excel"></i> Total Attainment
</button><br>
<!-- <button class="buttons" id="butt" onclick="window.location.href = '../excelfile.php';">
    <i class="fas fa-bullseye"></i> Direct Attainment
</button><br>


<button class="buttons" id="butt" onclick="window.location.href = '../indirectexcelfile.php';">
    <i class="fas fa-file-alt"></i> Indirect Attainment
</button><br>

<button class="buttons" id="butt" onclick="window.location.href = '../pattnment.php';">
    <i class="fas fa-chart-line"></i> Total Attainment Calculator
</button> -->

</div>
    </body>
    <?php
}?>
<?php include 'header.php'; ?>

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
    <div class="container" id="box">
    <button
            class="buttons" id="butt"
            onclick=
            "window.location.href = 'login.html';"
        >
            Login
        </button><br>
        <button
            class="buttons"id="butt"
            onclick=
            "window.location.href = 'add_user.html';"
        >
            Add User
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
        </button>
</div>
    </body>
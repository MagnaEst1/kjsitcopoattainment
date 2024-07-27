
  <?php 
session_start();// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || !$_SESSION['user_role'] = 'admin') {
    // Redirect to login page if not logged in
    header('Location: adminlogin.html');
    exit;
}else {
?>
  <html>
<head>
  <link rel="stylesheet" href="adduser.css">
  <title>Add User</title>
  
  <style>
    /* Center the container */
    .container {
      font-family: "Fira Sans Condensed", sans-serif;
      width: 400px;
      margin-top:100px;
      margin-left: 550px;
      text-align: center;
      background-color: #f9f9f9;
      padding: 20px;
      border: 1px solid #ccc;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    /* Style the form elements */
    label {
      display: block;
      margin-bottom: 10px;
    }

    input[type="text"], input[type="password"] {
      width: 60%;
      height: 40px;
      margin-bottom: 20px;
      padding: 10px;
      border: 1px solid #ccc;
    }

    input[type="submit"] {
      background-color: #007bff;
      color: #fff;
      padding: 10px 20px;
      
      border-radius: 5px;
      cursor: pointer;
    }

    input[type="submit"]:hover {
      background-color: #0069d9;
    }
  </style>
</head>
<body>
  <img src="kjsieit-logo.svg" class="logo1">
    <img src="somaiyatrust.svg" class="logo2">
  <div class="container">
    <h1 id="title">Add User</h1>
    <form action="process_add_user.php" method="post">
      <label for="username">Email Address:</label>
      <input type="text" id="username" name="username" placeholder="name@somaiya.edu" value="@somaiya.edu">
      <br><br>
      <label for="password">Password:</label>
      <input type="password" id="password" name="password">
      <button type="button" id="butt" onclick="togglePassword('password')">Show Password</button>
      <br><br>
      <label for="confirm_password">Confirm Password:</label>
      <input type="password" id="confirm_password" name="confirm_password">
      <button type="button" id="butt" onclick="togglePassword('confirm_password')">Show Password</button>
      <br><br>
      <select name="role" id="role">
        <option value="user">Faculty</option>
        <option value="admin">Admin</option>
        
      </select>
      <input type="submit" id="butt" name="submit" value="Add User">
    </form>

    <script>
      function togglePassword(id) {
        var x = document.getElementById(id);
        if (x.type === "password") {
          x.type = "text";
        } else {
          x.type = "password";
        }
      }
    </script>
  </div>
</body>
</html>
<?php }?>
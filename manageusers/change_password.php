<!-- change_password.php -->
<?php 
session_start();// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || $_SESSION['user_role'] != 'admin') {
  // Redirect to login page if not logged in
  header('Location: adminlogin.html');
  exit;
}else {
  include 'header.php';
?>
<html>
<head>
  <title>Change Password</title>
  <link rel="stylesheet" href="chngpswrd.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <div class="container">
    <h1 id="title"><i class="fas fa-key"></i> Change Password</h1>
    <form action="change_password.php" method="post">
    <div class="field-block">
      <label for="search-input"><i class="fas fa-magnifying-glass"></i> Search User</label>
      <input type="text" id="search-input" placeholder="Search by username" onkeyup="searchUser(this.value)">
    </div>
   <script>
  function searchUser(searchTerm) {
    var options = document.getElementById('user_id').options;
    var selectedIndex = -1;
    
    for (var i = 0; i < options.length; i++) {
      var optionText = options[i].text.toLowerCase();
      if (optionText.indexOf(searchTerm.toLowerCase()) !== -1) {
        selectedIndex = i;
        break;
      }
    }
    
    if (selectedIndex !== -1) {
      document.getElementById('user_id').selectedIndex = selectedIndex;
    }
  }
</script>
  <div class="field-block">
  <label for="user_id"><i class="fas fa-user"></i> Select User:</label>
  <select id="user_id" name="user_id">
        <?php
        // Connect to database
        $db_host = 'localhost';
        $db_username = 'coporoot';
        $db_password = 'ouT5sHs4UbBAKG6';
        $db_name = 'coponew';

        $conn = new mysqli($db_host, $db_username, $db_password, $db_name);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: ". $conn->connect_error);
        }

        // Retrieve users from database
        $query = "SELECT id, username FROM users";
        $result = $conn->query($query);

        while ($row = $result->fetch_assoc()) {
            echo "<option value='". $row['id']. "'>". $row['username']. "</option>";
        }

        $conn->close();
      ?>
      </select>
      </div>
      <div class="field-block">
      <label for="new_password"><i class="fas fa-lock"></i> New Password:</label>
      <input type="password" id="new_password" name="new_password">
      <button type="button" id="butt" onclick="togglePassword('new_password')">Show Password</button>
      <span id="password-error" style="color: red;"></span>
      </div>
      <div class="field-block">
      <label for="confirm_password"><i class="fas fa-check-circle"></i> Confirm Password:</label>
      <input type="password" id="confirm_password" name="confirm_password">
      <button type="button" id="butt" onclick="togglePassword('confirm_password')">Show Password</button>
      </div>
      <input type="submit" id="butt" name="submit" value="Change Password">
    </form>

    <?php
    // Process form submission
    if (isset($_POST['submit'])) {
        $user_id = $_POST['user_id'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        // Check password requirements
        $password_error = '';
        if (strlen($new_password) < 7 || strlen($new_password) > 12) {
            $password_error .= '<br>Password must be between 7 and 12 characters long.<br>';
        }
        if (!preg_match('/[a-z]/', $new_password)) {
            $password_error .= 'Password must contain at least one lowercase letter.<br>';
        }
        if (!preg_match('/[A-Z]/', $new_password)) {
            $password_error .= 'Password must contain at least one uppercase letter.<br>';
        }
        if (!preg_match('/\d/', $new_password)) {
            $password_error .= 'Password must contain at least one number.<br>';
        }
        if (!preg_match('/[^A-Za-z0-9]/', $new_password)) {
            $password_error .= 'Password must contain at least one special character.<br>';
        }

        if ($password_error) {
            echo "<script>document.getElementById('password-error').innerHTML = '$password_error';</script>";
        } else {
            // Check if passwords match
            if ($new_password != $confirm_password) {
                echo "Passwords do not match";
            } else {
                // Update password in database
                $conn = new mysqli($db_host, $db_username, $db_password, $db_name);
                $query = "UPDATE users SET password = '". password_hash($new_password, PASSWORD_BCRYPT). "' WHERE id = '$user_id'";
                $result = $conn->query($query);

                if ($result) {
                    echo "Password changed successfully";
                } else {
                    echo "Error changing password: ". $conn->error;
                }

                $conn->close();
            }
        }
    }
  ?>
  </div>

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
</body>
</html>
<?php }?>
<?php 
session_start();// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || $_SESSION['user_role'] != 'admin') {
    // Redirect to login page if not logged in
    header('Location: logout.php');
    exit;
}else {
  include 'header.php';
?> 
<html>
<head>
  <script>
    function validatePassword(password) {
    var errors = [];
    if (!password.match(/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{7,12}$/)) {
      errors.push("Password must be between 7 and 12 characters, contain at least one lowercase letter, one uppercase letter, one number, and one special character.");
    }
    return errors;
  }

  function checkPassword() {
    var password = document.getElementById("password").value;
    var errors = validatePassword(password);
    if (errors.length > 0) {
      document.getElementById("password-error").innerHTML = errors.join("<br>");
    } else {
      document.getElementById("password-error").innerHTML = "";
    }
  }
  function validateConfirmPassword(confirmPassword) {
    var password = document.getElementById("password").value;
    var errors = [];
    if (confirmPassword !== password) {
      errors.push("Passwords do not match.");
    }
    return errors;
  }

  function checkConfirmPassword() {
    var confirmPassword = document.getElementById("confirm_password").value;
    var errors = validateConfirmPassword(confirmPassword);
    if (errors.length > 0) {
      document.getElementById("confirm-password-error").innerHTML = errors.join("<br>");
    } else {
      document.getElementById("confirm-password-error").innerHTML = "";
    }
  }
  function validateEmail(email) {
    var errors = [];
    if (!email.endsWith("@somaiya.edu")) {
      errors.push("Please enter a valid Somaiya email address.");
    }
    return errors;
  }

  function checkEmail() {
    var email = document.getElementById("username").value;
    var errors = validateEmail(email);
    if (errors.length > 0) {
      document.getElementById("email-error").innerHTML = errors.join("<br>");
    } else {
      document.getElementById("email-error").innerHTML = "";
    }
  }
  </script>
  <link rel="stylesheet" href="adduser.css">

  <title>Add User</title>
  
  <style>
    /* Center the container */
    .container {
      font-family: "Fira Sans Condensed", sans-serif;
      width: 400px;
      margin-top:100px;
      text-align: center;
      background-color: #f9f9f9;
      padding: 20px;
      border: 1px solid #ccc;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      display: inline-block;
      vertical-align: top;
      animation: slide-up 1s;
      background-color: #fff;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    padding: 30px;
    width: 400px;
    font-size: 20px;
    background-color: rgba(255, 255, 255, 0.2);
  border: 1px solid rgba(255, 255, 255, 0.5);
  box-shadow: 0 0 10px rgba(0, 0, 0, 1.0);
  border-radius: 10px;
  backdrop-filter: blur(10px);
    animation: slide-up 1s;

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

   
    .existing-users-container {
  font-family: "Fira Sans Condensed", sans-serif;
  width: 800px;
  margin-top:100px;
  text-align: center;
  background-color: #f9f9f9;
  padding: 20px;
  border: 1px solid #ccc;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  display: inline-block;
  vertical-align: top;
  animation: slide-up 1s;
  background-color: #fff;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    padding: 30px;
    
    font-size: 20px;
    background-color: rgba(255, 255, 255, 0.2);
  border: 1px solid rgba(255, 255, 255, 0.5);
  box-shadow: 0 0 10px rgba(0, 0, 0, 1.0);
  border-radius: 10px;
  backdrop-filter: blur(10px);
    animation: slide-up 1s;

}

  </style>
</head>
<body><div class="outer-container">
  <?php
  ?>
  
    <div class="container">
      <h1 id="title"><i class="fas fa-user-plus"></i> Add User</h1>
      <div style="margin-bottom: 10px;">
        <a id="butt" href="download_user_template.php">
          <i class="fas fa-download"></i> Download User Template
        </a>
      </div>
      <div style="text-align: center;"><form action="users.php" method="post" enctype="multipart/form-data">
    <label for="excel_file"><i class="fas fa-upload"></i> Import from Excel file:</label>
    <input type="file" id="excel_file" name="excel_file" accept=".xlsx, .xls">
    <input  id="butt" type="submit" value="Import Users">
</form></div>
      <form action="process_add_user.php" method="post">
        
      <label for="name"><i class="fas fa-user"></i> Name:</label>
<input type="text" id="name" name="name" required><br>
        <label for="username"><i class="fas fa-envelope"></i> Email Address:</label>
        <input type="text" id="username" name="username" placeholder="name@somaiya.edu" value="@somaiya.edu" onchange="checkEmail()" required>
        <span id="email-error" style="color: red;"></span>

        <br><br>
        <label for="password"><i class="fas fa-lock"></i> Password:</label>
        <input type="password" id="password" name="password" required onchange="checkPassword()" oncopy="return false" onpaste="return false" >
        
        <button type="button" id="butt" onclick="togglePassword('password')">Show Password</button>
        <span id="password-error" style="color: red;"></span>
        <br><br>
        <label for="confirm_password"><i class="fas fa-lock"></i> Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required onchange="checkConfirmPassword()" oncopy="return false" onpaste="return false" >
        <button type="button" id="butt" onclick="togglePassword('confirm_password')">Show Password</button>
        <span id="confirm-password-error" style="color: red;"></span>
        <br><br>
        <label for="role"><i class="fas fa-user-tag"></i> Add Role for User:</label>
        <select name="role" id="role" required>
          <option value="user">Faculty</option><br>
          <option value="admin">Admin</option>
         </select>

<label for="department_id"><i class="fas fa-building"></i> Department:</label>
<select name="department_id" id="department_id" required>
  <?php
  $conn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coponew");

  // Check connection
  if (!$conn) {
      die("Connection failed: " . mysqli_connect_error());
  }
  // Retrieve all departments from the database
  $sql = "SELECT * FROM departments";
  $result = mysqli_query($conn, $sql);

  // Display each department as an option
  while ($row = mysqli_fetch_assoc($result)) {
    echo "<option value=" . $row['id'] . ">" . $row['department_name'] . "</option>";
  }
  ?>
</select><br>
        <input type="submit" id="butt" name="submit" value="Add User">
      </form>
    </div>
    <div class="existing-users-container">
      <h1 id="title"><i class="fas fa-users"></i> Existing Users:</h1>
      <input type='text' id='search-input' placeholder='Search'>
<script>
    var searchInput = document.getElementById('search-input');
    searchInput.addEventListener('keyup', function() {
        var searchTerm = searchInput.value.toLowerCase();
        var tableRows = document.getElementById('department-table').rows;
        
        for (var i = 1; i < tableRows.length; i++) {
            var rowText = '';
            for (var j = 0; j < tableRows[i].cells.length; j++) {
                rowText += tableRows[i].cells[j].textContent.toLowerCase();
            }
            if (rowText.indexOf(searchTerm) === -1) {
                tableRows[i].style.display = 'none';
            } else {
                tableRows[i].style.display = 'table-row';
            }
        }
    });
</script>
      <table id="department-table">
          <tr>
          <th>Username</th>
    <th>Name</th>
    <th>Department</th>
    <th>Role</th>
    <th>Actions</th>
          </tr>
          <?php
          $conn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coponew");

          // Check connection
          if (!$conn) {
              die("Connection failed: " . mysqli_connect_error());
          }
          // Retrieve all users from the database
$sql = "SELECT u.id, u.username, u.name, d.department_name, u.role 
FROM users u 
LEFT JOIN departments d ON u.department_id = d.id";
$result = mysqli_query($conn, $sql);

// Display each user with a remove link
while ($row = mysqli_fetch_assoc($result)) {
echo "<tr>";
echo "<td>" . $row['username'] . "</td>";
echo "<td>" . $row['name'] . "</td>";
echo "<td>" . $row['department_name'] . "</td>";
echo "<td>" . ($row['role'] == 'user' ? 'Faculty' : ($row['role'] == 'admin' ? 'Admin' : $row['role'])) . "</td>";
echo "<td><a id=\"butt\" href='remove_user.php?id=" . $row['id'] . "'>Remove</a></td>";
echo "</tr>";
}
          ?>
      </table>
    </div></div>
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
<?php 
session_start();// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || $_SESSION['user_role'] != 'admin') {
    // Redirect to login page if not logged in
    header('Location: logout.php');
    exit;
}else {
  include 'header.php';

  $dbConn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coponew");
  if (!$dbConn) {
    die("Connection failed: " . mysqli_connect_error());
  }

  if (isset($_POST['update_user_details'])) {
    $userId = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
    $userName = trim($_POST['name'] ?? '');
    $departmentId = isset($_POST['department_id']) ? (int)$_POST['department_id'] : 0;
    $role = $_POST['role'] ?? '';

    if ($userId > 0 && $userName !== '' && $departmentId > 0 && ($role === 'user' || $role === 'admin')) {
      $updateSql = "UPDATE users SET name = ?, department_id = ?, role = ? WHERE id = ?";
      $updateStmt = mysqli_prepare($dbConn, $updateSql);
      if ($updateStmt) {
        mysqli_stmt_bind_param($updateStmt, "sisi", $userName, $departmentId, $role, $userId);
        if (mysqli_stmt_execute($updateStmt)) {
          $_SESSION['message'] = "User details updated successfully.";
        } else {
          $_SESSION['message'] = "Failed to update user details.";
        }
        mysqli_stmt_close($updateStmt);
      } else {
        $_SESSION['message'] = "Failed to prepare update statement.";
      }
    } else {
      $_SESSION['message'] = "Invalid user details provided.";
    }

    header('Location: add_user.php?show_users=1');
    exit;
  }

  $departments = array();
  $departmentsSql = "SELECT id, department_name FROM departments ORDER BY department_name";
  $departmentsResult = mysqli_query($dbConn, $departmentsSql);
  if ($departmentsResult) {
    while ($deptRow = mysqli_fetch_assoc($departmentsResult)) {
      $departments[] = $deptRow;
    }
  }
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
    .outer-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 18px;
    }

    /* Center the container */
    .container {
      font-family: "Fira Sans Condensed", sans-serif;
      width: min(980px, 95%);
      margin-top:40px;
      text-align: center;
      background-color: #f9f9f9;
      padding: 20px;
      border: 1px solid #ccc;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      display: block;
      vertical-align: top;
      animation: slide-up 1s;
      background-color: #fff;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    padding: 30px;
    width: min(980px, 95%);
    font-size: 20px;
    background-color: rgba(255, 255, 255, 0.2);
  border: 1px solid rgba(255, 255, 255, 0.5);
  box-shadow: 0 0 10px rgba(0, 0, 0, 1.0);
  border-radius: 10px;
  backdrop-filter: blur(10px);
    animation: slide-up 1s;

    }

    .subtext {
      margin: 0 0 16px;
      color: #333;
      font-size: 17px;
      text-align: center;
      line-height: 1.35;
      max-width: 760px;
      margin-left: auto;
      margin-right: auto;
    }

    #title {
      font-size: clamp(22px, 2.2vw, 25px);
      line-height: 1.2;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      flex-wrap: wrap;
      text-align: center;
    }

    #title i {
      font-size: 1em;
      line-height: 1;
    }

    .top-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 18px;
      padding: 12px;
      border-radius: 10px;
      border: 1px solid rgba(0, 0, 0, 0.12);
      background: rgba(255, 255, 255, 0.45);
    }

    .import-form {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
      margin: 0;
    }

    .import-form label {
      margin: 0;
      font-weight: 700;
    }

    /* Style the form elements */
    label {
      display: block;
      margin-bottom: 10px;
      text-align: left;
    }

    input[type="text"], input[type="password"] {
      width: 100%;
      height: 40px;
      margin-bottom: 20px;
      padding: 10px;
      border: 1px solid #ccc;
      box-sizing: border-box;
    }

    .user-form-grid {
      display: block;
      max-width: 700px;
      margin: 0 auto;
    }

    .field-block {
      text-align: left;
      margin-bottom: 14px;
    }

    .field-inline {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .field-inline input {
      margin-bottom: 0;
      flex: 1;
    }

    .field-inline #butt {
      min-width: 130px;
    }

    .form-submit-row {
      margin-top: 18px;
      text-align: center;
    }

    .users-toggle-row {
      width: 100%;
      text-align: left;
      margin-top: 12px;
    }

    .existing-users-toggle {
      min-width: 240px;
      height: 48px;
      padding: 0 18px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      font-size: 17px;
      font-weight: 700;
      letter-spacing: 0.2px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .existing-users-toggle .arrow {
      font-size: 18px;
      line-height: 1;
    }

   
    .existing-users-container {
  font-family: "Fira Sans Condensed", sans-serif;
  width: min(980px, 95%);
  margin-top:0;
  text-align: center;
  background-color: #f9f9f9;
  padding: 20px;
  border: 1px solid #ccc;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  display: block;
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
    overflow-x: auto;

}

#search-input {
  width: min(360px, 100%);
}

#department-table {
  width: 100%;
}

#department-table th:nth-child(2),
#department-table td:nth-child(2) {
  min-width: 200px;
}

#department-table th:nth-child(3),
#department-table td:nth-child(3),
#department-table th:nth-child(4),
#department-table td:nth-child(4) {
  width: 140px;
  min-width: 140px;
}

.edit-select {
  width: 130px;
  font-family: "Fira Sans Condensed", sans-serif;
  font-size: 14px;
  padding: 8px;
  border: 1px solid #ddd;
  border-radius: 8px;
}

.edit-input {
  width: min(250px, 100%);
  font-family: "Fira Sans Condensed", sans-serif;
  font-size: 14px;
  padding: 8px;
  border: 1px solid #ddd;
  border-radius: 8px;
  box-sizing: border-box;
}

.row-actions {
  display: flex;
  align-items: center;
  gap: 8px;
}

@media (max-width: 760px) {
  .field-inline {
    flex-direction: column;
    align-items: stretch;
  }

  .field-inline #butt {
    width: 100%;
  }
}

  </style>
</head>
<body><div class="outer-container">
  <?php
  $showUsers = isset($_GET['show_users']) && $_GET['show_users'] === '1';
  ?>

    <div class="container add-user-container">
      <h1 id="title"><i class="fas fa-user-plus"></i> Add User</h1>
      <?php if (isset($_SESSION['message'])) { ?>
        <p style="color:#a50c22; font-weight:700; margin-bottom:10px;"><?php echo htmlspecialchars($_SESSION['message']); ?></p>
      <?php unset($_SESSION['message']); } ?>
      <p class="subtext">Create a user manually, or import users from an Excel file.</p>
      <div class="top-actions">
        <button id="butt" type="button" onclick="window.location.href='download_user_template.php'">
          <i class="fas fa-download"></i> Download User Template
        </button>
        <form action="users.php" method="post" enctype="multipart/form-data" class="import-form">
          <label for="excel_file"><i class="fas fa-upload"></i> Import from Excel:</label>
          <input type="file" id="excel_file" name="excel_file" accept=".xlsx, .xls">
          <input id="butt" type="submit" value="Import Users">
        </form>
      </div>
      <form action="process_add_user.php" method="post" class="add-user-form">
        <div class="user-form-grid">
          <div class="field-block">
            <label for="name"><i class="fas fa-user"></i> Name:</label>
            <input type="text" id="name" name="name" required>
          </div>

          <div class="field-block">
            <label for="username"><i class="fas fa-envelope"></i> Email Address:</label>
            <input type="text" id="username" name="username" placeholder="name@somaiya.edu" value="@somaiya.edu" onchange="checkEmail()" required>
            <span id="email-error" style="color: red;"></span>
          </div>

          <div class="field-block">
            <label for="password"><i class="fas fa-lock"></i> Password:</label>
            <div class="field-inline">
              <input type="password" id="password" name="password" required onchange="checkPassword()" oncopy="return false" onpaste="return false">
              <button type="button" id="butt" onclick="togglePassword('password')">Show Password</button>
            </div>
            <span id="password-error" style="color: red;"></span>
          </div>

          <div class="field-block">
            <label for="confirm_password"><i class="fas fa-lock"></i> Confirm Password:</label>
            <div class="field-inline">
              <input type="password" id="confirm_password" name="confirm_password" required onchange="checkConfirmPassword()" oncopy="return false" onpaste="return false">
              <button type="button" id="butt" onclick="togglePassword('confirm_password')">Show Password</button>
            </div>
            <span id="confirm-password-error" style="color: red;"></span>
          </div>

          <div class="field-block">
            <label for="role"><i class="fas fa-user-tag"></i> Add Role for User:</label>
            <select name="role" id="role" required>
              <option value="user">Faculty</option>
              <option value="admin">Admin</option>
            </select>
          </div>

          <div class="field-block">
            <label for="department_id"><i class="fas fa-building"></i> Department:</label>
            <select name="department_id" id="department_id" required>
  <?php
  foreach ($departments as $row) {
    echo "<option value=\"" . (int)$row['id'] . "\">" . htmlspecialchars($row['department_name']) . "</option>";
  }
  ?>
</select>
          </div>
        </div>

        <div class="form-submit-row">
          <input type="submit" id="butt" name="submit" value="Add User">
        </div>
      </form>

      <div class="users-toggle-row">
      <?php if ($showUsers) { ?>
        <button id="butt" class="existing-users-toggle" type="button" onclick="window.location.href='add_user.php'"><i class="fas fa-angle-double-down arrow"></i> Hide Existing Users</button>
      <?php } else { ?>
        <button id="butt" class="existing-users-toggle" type="button" onclick="window.location.href='add_user.php?show_users=1'"><i class="fas fa-angle-double-right arrow"></i> Show Existing Users</button>
      <?php } ?>
      </div>
    </div>

    <?php if ($showUsers) { ?>
    <div class="existing-users-container">
      <h1 id="title"><i class="fas fa-users"></i> Existing Users</h1>
      <input type='text' id='search-input' placeholder='Search'>
<script>
    var searchInput = document.getElementById('search-input');
    if (searchInput) {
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
    }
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
            // Retrieve all users from the database
      $sql = "SELECT u.id, u.username, u.name, d.department_name, u.department_id, u.role 
FROM users u 
LEFT JOIN departments d ON u.department_id = d.id";
      $result = mysqli_query($dbConn, $sql);

// Display each user with a remove link
while ($row = mysqli_fetch_assoc($result)) {
        $formId = "update-user-" . (int)$row['id'];
echo "<tr>";
  echo "<td>" . htmlspecialchars((string)($row['username'] ?? '')) . "</td>";
  echo "<td><input type='text' name='name' class='edit-input' value='" . htmlspecialchars((string)($row['name'] ?? ''), ENT_QUOTES) . "' form='" . $formId . "' required></td>";
      echo "<td>";
      echo "<select name='department_id' class='edit-select' form='" . $formId . "'>";
      foreach ($departments as $department) {
        $selected = ((int)$row['department_id'] === (int)$department['id']) ? " selected" : "";
        echo "<option value='" . (int)$department['id'] . "'" . $selected . ">" . htmlspecialchars($department['department_name']) . "</option>";
      }
      echo "</select>";
      echo "</td>";
      echo "<td>";
      echo "<select name='role' class='edit-select' form='" . $formId . "'>";
      echo "<option value='user'" . ($row['role'] === 'user' ? " selected" : "") . ">Faculty</option>";
      echo "<option value='admin'" . ($row['role'] === 'admin' ? " selected" : "") . ">Admin</option>";
      echo "</select>";
      echo "</td>";
      echo "<td class='row-actions'>";
      echo "<form id='" . $formId . "' method='POST' action='add_user.php?show_users=1' style='margin:0;'>";
      echo "<input type='hidden' name='user_id' value='" . (int)$row['id'] . "'>";
      echo "<button id=\"butt\" type='submit' name='update_user_details'>Update</button>";
      echo "</form>";
      echo "<button id=\"butt\" type=\"button\" onclick=\"window.location.href='remove_user.php?id=" . (int)$row['id'] . "'\">Remove</button>";
      echo "</td>";
echo "</tr>";
}
          ?>
      </table>
    </div>
  <?php } ?>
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
<?php mysqli_close($dbConn); }?>
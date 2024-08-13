<?php
// Process form submission
if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];
    $name = $_POST['name'];
$department_id = $_POST['department_id'];
        // Check password requirements
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{7,12}$/', $password)) {
            ?>
            <html>
                <head>
                    <title>Password Requirements</title>
                    <style>
                        .popup {
                            position: fixed;
                            top: 50%;
                            left: 50%;
                            transform: translate(-50%, -50%);
                            background-color: #f2f2f2;
                            border: 1px solid #ccc;
                            padding: 20px;
                            border-radius: 10px;
                            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
                        }
                    </style>
                </head>
                <body>
                    <div class="popup">
                        <h2>Password Requirements</h2>
                        <p>Password must be between 7 and 12 characters, contain at least one lowercase letter, one uppercase letter, one number, and one special character.</p>
                    </div>
                    <script>
                        setTimeout(function() {
                            window.location.href = "add_user.php"; // redirect back to login page
                        }, 2000); // redirect after 2 seconds
                    </script>
                </body>
            </html>
            <?php
            exit; // stop script execution
                    }    

    
    if (substr($username, -12) != "@somaiya.edu") {
        ?>
        <html>
            <head>
                <title>Add User</title>
                <style>
                    .popup {
                        position: fixed;
                        top: 50%;
                        left: 50%;
                        transform: translate(-50%, -50%);
                        background-color: #f2f2f2;
                        border: 1px solid #ccc;
                        padding: 20px;
                        border-radius: 10px;
                        box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
                    }
                </style>
            </head>
            <body>
                <div class="popup">
                    <h2>Invalid Email</h2>
                    <p>Please enter a valid Somaiya email address.</p>
                </div>
                <script>
                    setTimeout(function() {
                        window.location.href = "add_user.php"; // redirect back to login page
                    }, 2000); // redirect after 2 seconds
                </script>
            </body>
        </html>
        <?php
        exit; // stop script execution
    }
    // Check if passwords match
    
    if ($password != $confirm_password) {
        ?>
        <html>
            <head>
                <title>Add User</title>
                <style>
                    .popup {
                        position: fixed;
                        top: 50%;
                        left: 50%;
                        transform: translate(-50%, -50%);
                        background-color: #f2f2f2;
                        border: 1px solid #ccc;
                        padding: 20px;
                        border-radius: 10px;
                        box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
                    }
                </style>
            </head>
            <body>
                <div class="popup">
                    <h2>Passwords do not Match</h2>
                    <p>Please enter the same password.</p>
                </div>
                <script>
                    setTimeout(function() {
                        window.location.href = "add_user.html"; // redirect back to login page
                    }, 2000); // redirect after 2 seconds
                </script>
            </body>
        </html>
        <?php
        //echo "Passwords do not match";
        exit;
    } else {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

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

        // Check if user already exists
        $query = "SELECT * FROM users WHERE username = '$username'";
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            ?>
        <html>
            <head>
                <title>Add User</title>
                <style>
                    .popup {
                        position: fixed;
                        top: 50%;
                        left: 50%;
                        transform: translate(-50%, -50%);
                        background-color: #f2f2f2;
                        border: 1px solid #ccc;
                        padding: 20px;
                        border-radius: 10px;
                        box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
                    }
                </style>
            </head>
            <body>
                <div class="popup">
                    <h2>Duplicate User</h2>
                    <p>Please enter different email address.</p>
                </div>
                <script>
                    setTimeout(function() {
                        window.location.href = "add_user.html"; // redirect back to login page
                    }, 2000); // redirect after 2 seconds
                </script>
            </body>
        </html>
        <?php
            //echo "Duplicate user";
            exit;
        } else {
            // Insert user into database
            $query = "INSERT INTO users (username, password, role, name, department_id) VALUES ('$username', '$hashed_password', '$role', '$name', '$department_id')";$result = $conn->query($query);

            if ($result) {
                ?>
        <html>
            <head>
                <title>User added successfully</title>
                <style>
                    .popup {
                        position: fixed;
                        top: 50%;
                        left: 50%;
                        transform: translate(-50%, -50%);
                        background-color: #f2f2f2;
                        border: 1px solid #ccc;
                        padding: 20px;
                        border-radius: 10px;
                        box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
                    }
                </style>
            </head>
            <body>
                <div class="popup">
                    <h2>User added successfully</h2>
                </div>
                <script>
                    setTimeout(function() {
                        window.location.href = "add_user.php"; // redirect back to login page
                    }, 2000); // redirect after 2 seconds
                </script>
            </body>
        </html>
        <?php
                //echo "User added successfully";
                exit;
            } else {
                echo "Error adding user: ". $conn->error;
                exit;
            }
        }

        //$conn->close();
    }
}
?>
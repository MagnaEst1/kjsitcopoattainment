<?php
// Get the cookie values
$common_id = $_COOKIE['common_id'];
$department_id=$_COOKIE['department_id'];
$semester_id = $_COOKIE['semester_id'];
$subject_name = $_COOKIE['subject_name'];
$username = $_COOKIE['username']; // assuming you have a session variable for username
$pattern = ''; // assuming pattern is empty for now

// Connect to database
$con = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coponew");

// Check connection
if (!$con) {
    die("Connection failed: ". mysqli_connect_error());
}

// Assuming you have a subjects_table with columns id and name
$subject_sql = "SELECT subject_id FROM subjects WHERE subject_name = '$subject_name'";
$subject_result = mysqli_query($con, $subject_sql);
$subject_row = mysqli_fetch_assoc($subject_result);
$subject_id = $subject_row['subject_id'];

// Insert the values into the ent_table
$insert_sql = "INSERT INTO entries (common_id, department_id, semester_id, subject_id, pattern, username) VALUES ('$common_id', '$department_id', '$semester_id', '$subject_id', '$pattern', '$username')";
$insert_result = mysqli_query($con, $insert_sql);

// Close database connection
mysqli_close($con);

// redirect to the next page
header('Location: atmainnew.php');
exit;
?>
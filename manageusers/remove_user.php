<?php
// Connect to the database
$conn = mysqli_connect("localhost", "coporoot", "ouT5sHs4UbBAKG6", "coponew");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get the user ID from the URL parameter
$user_id = $_GET['id'];

// Delete the user from the database
$sql = "DELETE FROM users WHERE id = '$user_id'";
if (mysqli_query($conn, $sql)) {
    echo "User removed successfully";
} else {
    echo "Error removing user: " . mysqli_error($conn);
}

// Close the database connection
mysqli_close($conn);
?>
<script>
    setTimeout(function() {
        window.location.href = "add_user.php";
    }, 2000);
</script>
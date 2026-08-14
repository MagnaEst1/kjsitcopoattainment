<?php
// Start a new session
session_start();

// Function to log out the user
function logout() {
  // Unset all session variables
  session_unset();
  
  // Destroy the session
  session_destroy();
}

// JavaScript code to detect when the user closes the tab
echo '<script>
  window.onbeforeunload = function() {
    // Make an AJAX request to log out the user
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "logout.php", true);
    xhr.send();
  };
</script>';

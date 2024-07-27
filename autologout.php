<?php
// Start a new session
session_start();

// Function to check for inactivity
function check_inactivity() {
  // Get the current timestamp
  $current_time = time();
  
  // Get the last activity timestamp from the session
  $last_activity = $_SESSION['last_activity'];
  
  // Calculate the time difference
  $time_diff = $current_time - $last_activity;
  
  // Set the auto-logout time (e.g., 30 minutes)
  $auto_logout_time = 1*60; // 30 minutes in seconds
  
  // Check if the user has been inactive for too long
  if ($time_diff >= $auto_logout_time) {
    // Log out the user
    logout();
  } else {
    // Update the last activity timestamp
    $_SESSION['last_activity'] = $current_time;
  }
}

// Function to log out the user
function logout() {
  // Unset all session variables
  session_unset();
  
  // Destroy the session
  session_destroy();
  
  // Display a popup notification
  echo '<script>alert("You have been logged out due to inactivity."); window.location.href = "login.html";</script>';
  exit;
}

// Set the last activity timestamp when the user logs in
if (!isset($_SESSION['last_activity'])) {
  $_SESSION['last_activity'] = time();
}

// Call the check_inactivity() function
check_inactivity();
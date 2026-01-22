<?php
// Start session
session_start();

// Remove all session variables
session_unset();

// Destroy the session
session_destroy();

// Redirect to login page
header("Location: pages/login.php");  // Make sure this path matches your login file
exit();
?>

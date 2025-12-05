<?php
// logout.php
session_start();

// Set logout toast message
$_SESSION['logout_toast'] = "You have been successfully logged out!";

// Destroy the session
session_destroy();

// Redirect to login page
header("Location: login.php");
exit();
?>
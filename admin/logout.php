
<?php

session_start();

// Remove all session variables
$_SESSION = [];

// Destroy the admin session
session_destroy();

// Redirect to login page
header("Location: login.php");
exit;

?>

<?php
session_start();

// Erase all session variables
$_SESSION = array();

// Destroy the session completely
session_destroy();

// Send the user back to the login page
header("Location: index.php");
exit();
?>
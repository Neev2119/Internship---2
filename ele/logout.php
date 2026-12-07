<?php
// Start session to access session variables
session_start();
// Unset all session variables (log out the user)
session_unset();
// Destroy the session data on the server
session_destroy();
// Redirect to homepage after logout
header('Location: index.php');
exit; 
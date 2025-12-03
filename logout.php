<?php
// Start the session
session_start();
// Remove all session variables
session_unset();    
// Destroy the session
session_destroy();  
// Redirect the user back to the login page (index.php)
header('Location: index.php'); 
exit();
?>
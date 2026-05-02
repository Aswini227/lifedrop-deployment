<?php
session_start();
session_unset();   // remove all session variables
session_destroy(); // destroy the session completely

// Redirect back to home page 
header("Location: index.html");
exit();
?>
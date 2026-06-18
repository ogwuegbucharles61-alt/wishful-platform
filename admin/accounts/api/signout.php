<?php
session_start();
session_unset(); 
session_destroy(); 

// Clear the "Remember Me" cookie
if (isset($_COOKIE['admin_login'])) {
    setcookie("admin_login", "", time() - 3600, "/");
}

header("Location: ../login.php?success=Logged out successfully");
exit();
?>
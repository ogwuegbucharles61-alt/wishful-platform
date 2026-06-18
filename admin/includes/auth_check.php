<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If session isn't set, try to restore it from Cookie
if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    if (isset($_COOKIE['admin_login'])) {
        // Automatically log them back in
        $_SESSION['is_logged_in'] = true;
        // Note: admin_name will be empty until the next DB fetch, 
        // but they can access the page.
    } else {
        header("Location: /wishful/admin/accounts/login.php");
        exit();
    }
}
?>
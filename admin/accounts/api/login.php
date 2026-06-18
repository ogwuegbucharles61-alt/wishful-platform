<?php
session_start();
require_once "../../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']); // Check if checkbox was ticked

    $query = "SELECT * FROM admin_accounts WHERE email = '$email'";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_name'] = $user['name'];
            $_SESSION['is_logged_in'] = true;

            if ($remember) {
                // Set cookie for 30 days (86400 seconds * 30)
                // Using "/" path so it's available across the whole domain
                setcookie("admin_login", $email, time() + (86400 * 30), "/");
            } else {
                // If they didn't check it, delete any existing cookie
                if (isset($_COOKIE['admin_login'])) {
                    setcookie("admin_login", "", time() - 3600, "/");
                }
            }

            header("Location: ../../index.php"); 
            exit();
        } else {
            header("Location: ../login.php?error=Incorrect password");
            exit();
        }
    } else {
        header("Location: ../login.php?error=Email not registered");
        exit();
    }
} else {
    header("Location: ../login.php");
    exit();
}
?>
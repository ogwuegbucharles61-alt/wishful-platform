<?php
require_once "../../config/db.php";
// Variable bridge
if (!isset($connection) && isset($conn)) { $connection = $conn; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = mysqli_real_escape_string($connection, $_POST['token']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Validation
    if ($password !== $confirm_password) {
        die("Passwords do not match. Go back and try again.");
    }

    // 2. Hash the new password (Professional standard)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 3. Update Database and CLEAR the token fields
    $query = "UPDATE admin_accounts SET 
              password = '$hashed_password', 
              reset_token = NULL, 
              token_expiry = NULL 
              WHERE reset_token = '$token'";

    if (mysqli_query($connection, $query)) {
        // Success! Send them to login
        header("Location: ../login.php?success=Password updated! Please login with your new credentials.");
    } else {
        echo "Database Error: " . mysqli_error($connection);
    }
    exit();
}
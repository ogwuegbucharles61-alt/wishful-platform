<?php
require_once "../../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($connection, $_POST['name']);
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check for duplicate email
    $check = mysqli_query($connection, "SELECT email FROM admin_accounts WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        header("Location: ../register.php?error=Email already exists");
        exit();
    }

    $query = "INSERT INTO admin_accounts (name, email, password) VALUES ('$name', '$email', '$password')";
    
    if (mysqli_query($connection, $query)) {
        header("Location: ../login.php?success=Account created! Please login.");
        exit();
    } else {
        header("Location: ../register.php?error=Registration failed");
        exit();
    }
}
?>
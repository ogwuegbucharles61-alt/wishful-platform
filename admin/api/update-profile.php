<?php
session_start();
require_once "../config/db.php"; 

if (isset($_POST['update_info']) && isset($_SESSION['admin_id'])) {
    $admin_id = $_SESSION['admin_id']; 
    $name = $_POST['full_name'];
    $email = $_POST['email'];

    // 1. Prepare the statement
    $stmt = mysqli_prepare($connection, "UPDATE admin_accounts SET name = ?, email = ? WHERE id = ?");

    // 2. Bind the parameters (s = string, i = integer)
    mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $admin_id);

    // 3. Execute
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['admin_name'] = $name;
        $_SESSION['admin_email'] = $email; 

        header("Location: ../profile.php?msg=updated");
        exit();
    } else {
        header("Location: ../profile.php?msg=error");
        exit();
    }
} else {
    header("Location: ../profile.php");
    exit();
}
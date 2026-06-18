<?php
session_start();
require_once "../config/db.php"; 

if (isset($_POST['update_password']) && isset($_SESSION['admin_id'])) {
    $admin_id = $_SESSION['admin_id'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        header("Location: ../profile.php?msg=error&reason=mismatch");
        exit();
    }

    // 1. Fetch current password using Prepared Statement
    $stmt = mysqli_prepare($connection, "SELECT password FROM admin_accounts WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $admin_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    // 2. Verify and Update
    if ($user && password_verify($current_password, $user['password'])) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // 3. Update password using Prepared Statement
        $update_stmt = mysqli_prepare($connection, "UPDATE admin_accounts SET password = ? WHERE id = ?");
        mysqli_stmt_bind_param($update_stmt, "si", $hashed_password, $admin_id);

        if (mysqli_stmt_execute($update_stmt)) {
            header("Location: ../profile.php?msg=pwd_updated");
            exit();
        } else {
            header("Location: ../profile.php?msg=error");
            exit();
        }
    } else {
        header("Location: ../profile.php?msg=error&reason=wrong_current");
        exit();
    }
} else {
    header("Location: ../profile.php");
    exit();
}
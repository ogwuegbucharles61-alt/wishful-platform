<?php 
require_once dirname(__DIR__) . "/includes/auth_check.php";
require __DIR__ . "/../config/db.php";

if(isset($_POST['id'])){
    $id = (int)$_POST['id'];
    
    // 1. Delete from the blog table
    $query1 = "DELETE FROM blog WHERE id = $id";
    $sql1 = mysqli_query($connection, $query1);
    
    // 2. Delete from the wishes table (Mirroring)
    $query2 = "DELETE FROM wishes WHERE id = $id";
    mysqli_query($connection, $query2);
    
    if(!$sql1) {
        die("Failed to delete: " . mysqli_error($connection));
    } else {
        header("Location: ../manage-blog.php?deleted=1");
        exit(); 
    }
} else {
    header("Location: ../manage-blog.php");
    exit();
}
?>
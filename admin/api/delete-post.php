<?php 
require_once dirname(__DIR__) . "/includes/auth_check.php";
require __DIR__ . "/../config/db.php";

if(isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $query = "DELETE FROM wishful WHERE id = $id";
    $sql = mysqli_query($connection, $query);

    if(!$sql) {
        die("Failed to delete post: " . mysqli_error($connection));
    } else {
        header("Location: ../manage-post.php?deleted=1");
        exit();
    }
}
?>
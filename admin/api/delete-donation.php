<?php 
require_once dirname(__DIR__) . "/includes/auth_check.php";
require __DIR__ . "/../config/db.php";

if(isset($_POST['id'])) {
    $id = (int)$_POST['id'];

    $query = "DELETE FROM donations WHERE id = $id";
    $sql = mysqli_query($connection, $query);

    if(!$sql) {
        die("Failed to delete donation: " . mysqli_error($connection));
    } else {
        header("Location: ../manage-donations.php?deleted=1");
        exit();
    }
}
?>
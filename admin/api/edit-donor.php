<?php
require_once dirname(__DIR__) . "/includes/auth_check.php";
require __DIR__ . "/../config/db.php";

if (isset($_POST['id'])) {

    $id = (int) $_POST['id'];

    $donor_title = mysqli_real_escape_string($connection, $_POST['donor_title']);
    $donor_content = mysqli_real_escape_string($connection, $_POST['donor_content']);
    
    // Check if a new image was uploaded
    if (!empty($_FILES['donor_image']['name'])) {
        // New image uploaded - update with new image
        $donor_image = mysqli_real_escape_string($connection, $_FILES['donor_image']['name']);
        $image_tmp = $_FILES['donor_image']['tmp_name'];
        move_uploaded_file($image_tmp, __DIR__ . "/../../make_a_wish/uploads/$donor_image");

        $query = "UPDATE donors SET
                  donor_image = '$donor_image',
                  donor_title = '$donor_title',
                  donor_content = '$donor_content'
                  WHERE id=$id";

    } else {
        // No new image - keep the old image (don't update donor_image column)
        $query = "UPDATE donors SET
                  donor_title = '$donor_title',
                  donor_content = '$donor_content'
                  WHERE id=$id";
    }

    $sql = mysqli_query($connection, $query);

    if (!$sql) {
        die("Update failed: " . mysqli_error($connection));
    }

    header("Location: ../manage-donor.php");
    exit;
}
?>
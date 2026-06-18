<?php
require_once dirname(__DIR__) . "/includes/auth_check.php";
require __DIR__ . "/../config/db.php";

if (isset($_POST['id'])) {

    $id = (int) $_POST['id'];

    // FIX: Changed 'title' to 'level_title' and 'content' to 'level_content'
    $level_title = mysqli_real_escape_string($connection, $_POST['level_title']);
    $level_content = mysqli_real_escape_string($connection, $_POST['level_content']);
    
    // Handle features array
    if(isset($_POST['features']) && is_array($_POST['features'])) {
        $features = $_POST['features'];
        $features = array_filter($features); // Remove empty values
        $level_features = implode("\n", $features); // Join with newlines
        $level_features = mysqli_real_escape_string($connection, $level_features);
    } else {
        $level_features = ''; // If no features, set empty
    }
    
    // FIX: Changed $_FILES['image'] to $_FILES['level_image']
    if (!empty($_FILES['level_image']['name'])) {

        // New image uploaded
        $level_image = mysqli_real_escape_string($connection, $_FILES['level_image']['name']);
        $image_tmp = $_FILES['level_image']['tmp_name'];

        move_uploaded_file($image_tmp, __DIR__ . "/../../make_a_wish/uploads/$level_image");

        $query = "UPDATE levels SET
                  level_title='$level_title',
                  level_content='$level_content',
                  level_image='$level_image',
                  level_features='$level_features'
                  WHERE id=$id";

    } else {

        // No image uploaded → DON'T UPDATE IMAGE COLUMN
        $query = "UPDATE levels SET
                  level_title='$level_title',
                  level_content='$level_content',
                  level_features='$level_features'
                  WHERE id=$id";
    }

    $sql = mysqli_query($connection, $query);

    if (!$sql) {
        die("Update failed: " . mysqli_error($connection));
    }

    header("Location: ../manage-level.php");
    exit;
}
?>
<?php
require_once dirname(__DIR__) . "/includes/auth_check.php";
require __DIR__ . "/../config/db.php";

if(isset($_POST['submit'])) {
    // Handle image upload - FIX: Changed donor_image to level_image
    $level_image = mysqli_real_escape_string($connection, $_FILES['level_image']['name']);
    $image_tmp = $_FILES['level_image']['tmp_name'];
    move_uploaded_file($image_tmp, __DIR__ . "/../../make_a_wish/uploads/$level_image");

    $level_title = mysqli_real_escape_string($connection, $_POST['level_title']);
    $level_content = mysqli_real_escape_string($connection, $_POST['level_content']);
    
    // Handle features array - FIX: Changed level_features to features
    $level_features = $_POST['features']; // Get array from form
    $level_features = array_filter($level_features); // Remove empty values
    $features_text = implode("\n", $level_features); // Join with newlines
    $features_text = mysqli_real_escape_string($connection, $features_text);

    // FIX: Use $features_text in the query, not $level_features
    $query = "INSERT INTO levels (level_image, level_title, level_content, level_features) 
              VALUES('$level_image', '$level_title', '$level_content', '$features_text')";
    $sql = mysqli_query($connection, $query);
    
    if(!$sql) {
        die("Failed to insert. SQL Error: " . mysqli_error($connection));
    }
    header("Location: ../../make_a_wish/index.php?success=1");
    exit();
} else {
    header("Location: ../../");
    exit();
}
?>
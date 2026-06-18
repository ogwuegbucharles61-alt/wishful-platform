<?php
require_once dirname(__DIR__) . "/includes/auth_check.php";
 require __DIR__ . "/../config/db.php";
 
 if(isset($_POST['submit'])) {
    $title  = mysqli_real_escape_string($connection, $_POST['title']);
    $content = mysqli_real_escape_string($connection, $_POST['content']);
    $vision_content = mysqli_real_escape_string($connection, $_POST['vision_content']);
    $history_content = mysqli_real_escape_string($connection, $_POST['history_content']);

    $image = mysqli_real_escape_string($connection, $_FILES['image']['name']);
    $image_tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_tmp, __DIR__ . "/../images/$image");

    $donor_image = mysqli_real_escape_string($connection, $_FILES['image']['name']);
    $image_tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_tmp, __DIR__ . "/../images/$image");

    $donor_title = mysqli_real_escape_string($connection, $_POST['donor_title']);
    $donor_content = mysqli_real_escape_string($connection, $_POST['donor_content']);

    $query = "INSERT INTO wishful (title, content, vision_content, history_content, image, donor_image, donor_title, donor_content) 
              VALUES('$title', '$content', '$vision_content', '$history_content', '$image', '$donor_title', '$donor_content')";
    $sql = mysqli_query($connection, $query);
    
    if(!$sql) {
      die("Failed to insert. SQL Error: ".mysqli_error($connection));
    }
    header("Location: ../../make a wish/index.php?success=1");
    exit();
 } else {
    header("Location: ../../");
    exit();
 }
?>
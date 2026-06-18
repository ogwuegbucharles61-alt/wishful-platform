<?php
require_once dirname(__DIR__) . "/includes/auth_check.php";
require __DIR__ . "/../config/db.php";

if (isset($_POST['id'])) {

    $id = (int) $_POST['id'];

    $title = mysqli_real_escape_string($connection, $_POST['title']);
    $content = mysqli_real_escape_string($connection, $_POST['content']);
    $vision_content = mysqli_real_escape_string($connection, $_POST['vision_content']);
    $history_content = mysqli_real_escape_string($connection, $_POST['history_content']);

    if (!empty($_FILES['image']['name'])) {

        // New image uploaded
        $image = basename($_FILES['image']['name']);
        $image_tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($image_tmp, "../images/$image");

        $query = "UPDATE wishful SET
                  title='$title',
                  content='$content',
                  vision_content='$vision_content',
                  history_content='$history_content',
                  image='$image'
                  WHERE id=$id";

    } else {

        // No image uploaded → KEEP OLD IMAGE
        $query = "UPDATE wishful SET
                  title='$title',
                  content='$content',
                  vision_content='$vision_content',
                  history_content='$history_content'
                  WHERE id=$id";
    }

    $sql = mysqli_query($connection, $query);

    if (!$sql) {
        die("Update failed: " . mysqli_error($connection));
    }

    header("Location: ../edit-post.php?id=$id");
    exit;
}

?>
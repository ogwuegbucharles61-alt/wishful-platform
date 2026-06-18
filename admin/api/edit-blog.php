<?php
require_once dirname(__DIR__) . "/includes/auth_check.php";
require __DIR__ . "/../config/db.php";

if(isset($_POST['id'])){
    $id = mysqli_real_escape_string($connection, $_POST['id']);
    $blog_author = mysqli_real_escape_string($connection, $_POST['blog_author']);
    $blog_title = mysqli_real_escape_string($connection, $_POST['blog_title']);
    $blog_content = mysqli_real_escape_string($connection, $_POST['blog_content']);
    $support = mysqli_real_escape_string($connection, $_POST['support']);
    $support_content = mysqli_real_escape_string($connection, $_POST['support_content']);
    $read_time = mysqli_real_escape_string($connection, $_POST['read_time']);

    // Handle Images (Keep existing if no new ones)
    $old_data_query = "SELECT author_image, blog_image FROM blog WHERE id = $id";
    $old_data_result = mysqli_query($connection, $old_data_query);
    $old_row = mysqli_fetch_assoc($old_data_result);
    $author_image = $old_row['author_image'];
    $blog_image = $old_row['blog_image'];

    if(!empty($_FILES['author_image']['tmp_name'])){
        $author_image = time() . "_" . $_FILES['author_image']['name']; 
        move_uploaded_file($_FILES['author_image']['tmp_name'], __DIR__ . "/../../make_a_wish/uploads/$author_image");
    }

    if(!empty($_FILES['blog_image']['tmp_name'])){
        $blog_image = time() . "_" . $_FILES['blog_image']['name']; 
        move_uploaded_file($_FILES['blog_image']['tmp_name'], __DIR__ . "/../../make_a_wish/uploads/$blog_image");
    }

    // 1. Update Blog Table
    $query = "UPDATE blog SET
                blog_author = '$blog_author',
                blog_title = '$blog_title',
                blog_content = '$blog_content',
                support = '$support',
                support_content = '$support_content',
                read_time = '$read_time',
                author_image = '$author_image',
                blog_image = '$blog_image'
                WHERE id = $id";

    if(mysqli_query($connection, $query)){
        // 2. Update Wishes Table (Mirroring)
        // This keeps the dashboard name/title synced with the blog edit
        $update_wish = "UPDATE wishes SET 
                        user_name = '$blog_author', 
                        wish_text = '$blog_title' 
                        WHERE id = $id";
        mysqli_query($connection, $update_wish);
        
        header("Location: ../manage-blog.php?update=success");
    } else {
        die("Failed to edit: " . mysqli_error($connection));
    }
}
?>
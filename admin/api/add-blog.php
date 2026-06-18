<?php
require_once dirname(__DIR__) . "/includes/auth_check.php";
require __DIR__ . "/../config/db.php";

if(isset($_POST['submit'])) {
    
    // Sanitize text inputs
    $blog_author = mysqli_real_escape_string($connection, $_POST['blog_author']);
    $blog_title = mysqli_real_escape_string($connection, $_POST['blog_title']);
    $blog_content = mysqli_real_escape_string($connection, $_POST['blog_content']);
    $support = mysqli_real_escape_string($connection, $_POST['support']);
    $support_content = mysqli_real_escape_string($connection, $_POST['support_content']);
    $read_time = mysqli_real_escape_string($connection, $_POST['read_time']);
    $target_amount = (float)$_POST['target_amount'];

    // Handle Author Image
    $author_image = mysqli_real_escape_string($connection, $_FILES['author_image']['name']);
    $author_tmp = $_FILES['author_image']['tmp_name'];
    $author_final_name = time() . "_" . $author_image;
    move_uploaded_file($author_tmp, __DIR__ . "/../../make_a_wish/uploads/$author_final_name");

    // Handle Blog Image
    $blog_image = mysqli_real_escape_string($connection, $_FILES['blog_image']['name']);
    $blog_tmp = $_FILES['blog_image']['tmp_name'];
    $blog_final_name = time() . "_" . $blog_image;
    move_uploaded_file($blog_tmp, __DIR__ . "/../../make_a_wish/uploads/$blog_final_name");
    
    // 1. Insert into BLOG Table
    $query = "INSERT INTO blog (blog_author, blog_title, author_image, blog_image, blog_content, support, support_content, read_time, published_at)
              VALUES ('$blog_author', '$blog_title', '$author_final_name', '$blog_final_name', '$blog_content', '$support', '$support_content', '$read_time', NOW())";

    if(mysqli_query($connection, $query)) {
        
        // 2. Get the ID of the blog we just inserted
        $new_blog_id = mysqli_insert_id($connection);

        // 3. Insert into WISHES Table (The Mirror)
        // This makes it show up on your dashboard instantly
        $wish_query = "INSERT INTO wishes (id, user_name, wish_text, amount_needed, raised_amount, status) 
                       VALUES ('$new_blog_id', '$blog_author', '$blog_title', $target_amount, 0, 'pending')";
        
        mysqli_query($connection, $wish_query);

        header("Location: ../manage-blog.php?success=1");
        exit();
    } else {
        die("failed to insert into db: " . mysqli_error($connection));
    }
} else {
    header("Location: ../../");
    exit();
}
?>
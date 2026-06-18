<?php
require_once dirname(__DIR__) . "/includes/auth_check.php";
require __DIR__ . "/../config/db.php";

if (isset($_POST['id'])) {
    $id = mysqli_real_escape_string($connection, $_POST['id']);
    
    // MATCHING THE ADD API: Get the category and the single content box
    $category = mysqli_real_escape_string($connection, $_POST['category']); 
    $section_content = mysqli_real_escape_string($connection, $_POST['section_content']); 

    $about_header = mysqli_real_escape_string($connection, $_POST['about_header']);
    $about_title = mysqli_real_escape_string($connection, $_POST['about_title']);

    // MATCHING THE ADD API: Initialize empty buckets
    $about_us = "";
    $our_vision = "";
    $our_history = "";

    // MATCHING THE ADD API: The IF pattern you like
    if ($category == 'about_us') {
        $about_us = $section_content;
    } 
    else if ($category == 'our_vision') {
        $our_vision = $section_content;
    } 
    else if ($category == 'our_history') {
        $our_history = $section_content;
    }

    // Handle Image (Same as before)
    $image_query = ""; 
    if (!empty($_FILES['about_image']['name'])) {
        $about_image = mysqli_real_escape_string($connection, $_FILES['about_image']['name']);
        $image_tmp = $_FILES['about_image']['tmp_name'];
        move_uploaded_file($image_tmp, __DIR__ . "/../../make_a_wish/uploads/$about_image");
        $image_query = ", about_image = '$about_image'";
    }

    // UPDATE QUERY
    $query = "UPDATE about SET 
                about_header = '$about_header',
                about_title = '$about_title', 
                about_us = '$about_us', 
                our_vision = '$our_vision', 
                our_history = '$our_history' 
                $image_query
              WHERE id = '$id'";

    $sql = mysqli_query($connection, $query);

    if ($sql) {
        header("Location: ../manage-about.php?success=update");
        exit();
    } else {
        die("Error: " . mysqli_error($connection));
    }
}
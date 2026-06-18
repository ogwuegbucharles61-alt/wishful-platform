<?php 
require_once dirname(__DIR__) . "/includes/auth_check.php";
require __DIR__ . "/../config/db.php";

if(isset($_POST['submit'])) {
    
    // 1. Get the category from the select dropdown
    $category = mysqli_real_escape_string($connection, $_POST['category']); 
    
    // 2. Sanitize general inputs
    $about_header = mysqli_real_escape_string($connection, $_POST['about_header']);
    $about_title = mysqli_real_escape_string($connection, $_POST['about_title']);
    $section_content = mysqli_real_escape_string($connection, $_POST['section_content']); 

    // 3. Handle Image Upload
    $about_image = mysqli_real_escape_string($connection, $_FILES['about_image']['name']);
    $image_tmp = $_FILES['about_image']['tmp_name'];
    $upload_path = __DIR__ . "/../../make_a_wish/uploads/" . $about_image;
    move_uploaded_file($image_tmp, $upload_path);

    // 4. Initialize columns as empty strings
    $about_us = "";
    $our_vision = "";
    $our_history = "";

    // 5. Assign the content to the correct column based on the selection
    switch ($category) {
        case 'about_us':
            $about_us = $section_content;
            break;
        case 'our_vision':
            $our_vision = $section_content;
            break;
        case 'our_history':
            $our_history = $section_content;
            break;
    }

    // 6. Execute the Query
    // We insert into all columns, but only the selected one will have the text
    $query = "INSERT INTO about (about_header, about_title, about_image, about_us, our_vision, our_history)
              VALUES ('$about_header','$about_title', '$about_image', '$about_us', '$our_vision', '$our_history')";

    $sql = mysqli_query($connection, $query);

    if(!$sql) {
        die("Failed to insert into database: " . mysqli_error($connection));
    }

    // Redirect to your manage page
    header("Location: ../manage-about.php?success=1");
    exit();

} else {
    header("Location: ../add-about.php");
    exit();
}
?>


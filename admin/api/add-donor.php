<?php
require_once dirname(__DIR__) . "/includes/auth_check.php";
 require __DIR__ . "/../config/db.php";
 
 if(isset($_POST['submit'])) {
    $donor_image = mysqli_real_escape_string($connection, $_FILES['donor_image']['name']);
    $image_tmp = $_FILES['donor_image']['tmp_name'];
    move_uploaded_file($image_tmp, __DIR__ . "/../../make_a_wish/uploads/$donor_image");

    $donor_title = mysqli_real_escape_string($connection, $_POST['donor_title']);
    $donor_content = mysqli_real_escape_string($connection, $_POST['donor_content']);

    $query = "INSERT INTO donors ( donor_image, donor_title, donor_content) 
              VALUES('$donor_image', '$donor_title', '$donor_content')";
    $sql = mysqli_query($connection, $query);
    
    if(!$sql) {
      die("Failed to insert. SQL Error: ".mysqli_error($connection));
    }
    header("Location: ../../make_a_wish/index.php?success=1");
    exit();
 } else {
    header("Location: ../../");
    exit();
 }
?>
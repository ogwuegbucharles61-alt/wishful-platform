<?php
require __DIR__ . "/../config/db.php";

if (isset($_POST['submit'])) {
    // Sanitize inputs
    $first_name         = mysqli_real_escape_string($connection, $_POST['first_name']);
    $last_name          = mysqli_real_escape_string($connection, $_POST['last_name']);
    $email_address      = mysqli_real_escape_string($connection, $_POST['email_address']);
    $phone_number       = mysqli_real_escape_string($connection, $_POST['phone_number']);
    $address            = mysqli_real_escape_string($connection, $_POST['address']);
    $city               = mysqli_real_escape_string($connection, $_POST['city']);
    $state              = mysqli_real_escape_string($connection, $_POST['state']);
    $country            = mysqli_real_escape_string($connection, $_POST['country']);
    $donation_preference = mysqli_real_escape_string($connection, $_POST['donation_preference'] ?? '');
    $subject            = mysqli_real_escape_string($connection, $_POST['subject']);
    $message            = mysqli_real_escape_string($connection, $_POST['message']);

    // Insert query
    $query = "
        INSERT INTO get_started 
        (first_name, last_name, email_address, phone_number, address, city, state, country, donation_preference, subject, message)
        VALUES 
        ('$first_name', '$last_name', '$email_address', '$phone_number', '$address', '$city', '$state', '$country', '$donation_preference', '$subject', '$message')
    ";

    $sql = mysqli_query($connection, $query);

    if (!$sql) {
        die("Failed to insert into db: " . mysqli_error($connection));
    }

    header("Location: ../get_started.php?success=1");
    exit;
}
?>
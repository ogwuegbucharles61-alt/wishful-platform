<?php
include "config/db.php"; 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

if (isset($_POST['EMAIL'])) {
    $email = mysqli_real_escape_string($connection, $_POST['EMAIL']);

    // 1. Check if they already exist
    $check_query = "SELECT * FROM subscribers WHERE email = '$email'";
    $check_res = mysqli_query($connection, $check_query);

    if (mysqli_num_rows($check_res) > 0) {
        echo "You are already on our list! 🙂";
        exit;
    }

    $ip_address = $_SERVER['REMOTE_ADDR'];

    // 2. Save to database
    $insert = "INSERT INTO subscribers (email, ip_address) VALUES ('$email', '$ip_address')";
    
    if (mysqli_query($connection, $insert)) {
        
        // 3. Initialize PHPMailer BEFORE the try block starts
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; 
            $mail->SMTPAuth   = true;
            $mail->Username   = 'appwishful@gmail.com'; 
            $mail->Password   = 'wqawlzzoflhupybc'; 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Fix for XAMPP/Localhost SSL issues
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            // Recipients
            $mail->setFrom('appwishful@gmail.com', 'Wishful Mission');
            $mail->addAddress($email); 

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Welcome to the Wishful Community!';
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #eee;'>
                    <h2 style='color: #680108;'>Thank You for Subscribing!</h2>
                    <p>Hi there,</p>
                    <p>You have successfully joined the Wishful newsletter.</p>
                    <br>
                    <p>Best Regards,<br><strong>The Wishful Team</strong></p>
                </div>";

            // 4. Call send inside the try block
            $mail->send();
            echo "Success! You are subscribed and a welcome email is on the way.";

        } catch (Exception $e) {
            // If mail fails, the user is still in the database
            echo "Success! You are subscribed, but we had trouble sending the email: {$mail->ErrorInfo}";
        }
    } else {
        echo "Error: Could not save to database. " . mysqli_error($connection);
    }
}
?>
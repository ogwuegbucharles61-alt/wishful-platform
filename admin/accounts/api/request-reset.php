<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// 1. PATH FIX: Going up to admin, then into the phpmailer folder you moved
require '../../phpmailer/Exception.php';
require '../../phpmailer/PHPMailer.php';
require '../../phpmailer/SMTP.php';

// 2. DB FIX: Going up 3 levels to find the config folder outside of admin
require_once "../../config/db.php";

// 3. VARIABLE BRIDGE: If your db.php uses $conn, this makes it work with $connection
if (!isset($connection) && isset($conn)) {
    $connection = $conn;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    
    $query = "SELECT * FROM admin_accounts WHERE email = '$email'";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) === 1) {
        // Generate Token
        $token = bin2hex(random_bytes(32));
        $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // Save to DB
        mysqli_query($connection, "UPDATE admin_accounts SET reset_token = '$token', token_expiry = '$expiry' WHERE email = '$email'");

        // Professional Link
        $reset_link = "http://localhost/wishful/admin/accounts/reset-password.php?token=" . $token;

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

            // Recipients
            $mail->setFrom('appwishful@gmail.com', 'Wishful Admin');
            $mail->addAddress($email); 

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Reset Your Admin Password';
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; border: 1px solid #eee; padding: 20px; border-radius: 10px;'>
                    <h2 style='color: #333; text-align: center;'>Password Reset Request</h2>
                    <p>Hello,</p>
                    <p>You are receiving this email because we received a password reset request for your admin account.</p>
                    <div style='text-align: center; margin: 30px 0;'>
                        <a href='$reset_link' style='background-color: #007bff; color: white; padding: 15px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;'>Reset My Password</a>
                    </div>
                    <p>This link will expire in 1 hour. If you did not request a password reset, no further action is required.</p>
                    <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
                    <p style='font-size: 11px; color: #999;'>If you're having trouble clicking the button, copy and paste the URL below into your web browser:</p>
                    <p style='font-size: 11px; color: #007bff;'>$reset_link</p>
                </div>";

            $mail->send();
            header("Location: ../forgot-password.php?success=Check your email! The reset link has been sent.");
        } catch (Exception $e) {
            header("Location: ../forgot-password.php?error=Mailer Error: {$mail->ErrorInfo}");
        }
        exit();

    } else {
        header("Location: ../forgot-password.php?error=No account found with that email address.");
        exit();
    }
}
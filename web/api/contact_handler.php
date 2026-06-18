<?php
// 1. Database connection
require __DIR__ . "/../config/db.php";

// 2. PHPMailer Setup
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require '../phpmailer/Exception.php';
require '../phpmailer/PHPMailer.php';
require '../phpmailer/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize
    $name = mysqli_real_escape_string($connection, $_POST['name']);
    $user_email = mysqli_real_escape_string($connection, $_POST['email']);
    $user_subject = mysqli_real_escape_string($connection, $_POST['subject']);
    $user_message = mysqli_real_escape_string($connection, $_POST['message']);

    // 3. Save to Database (Safety Backup)
    $query = "INSERT INTO contact_messages (name, email, subject, message) 
              VALUES ('$name', '$user_email', '$user_subject', '$user_message')";
    
    $save_to_db = mysqli_query($connection, $query);

    if ($save_to_db) {
        // 4. Send Email via SMTP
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
            $mail->setFrom('appwishful@gmail.com', 'Wishful Website');
            $mail->addAddress('appwishful@gmail.com'); // You receive the inquiry
            $mail->addReplyTo($user_email, $name);     // You can reply directly to the user

            // Content
            $mail->isHTML(true);
            $mail->Subject = "New Inquiry: " . $user_subject;
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; border: 1px solid #ddd; padding: 20px;'>
                    <h2 style='color: #1E5FD8;'>New Website Message</h2>
                    <p><b>Name:</b> $name</p>
                    <p><b>Email:</b> $user_email</p>
                    <p><b>Subject:</b> $user_subject</p>
                    <p><b>Message:</b><br>" . nl2br(htmlspecialchars($user_message)) . "</p>
                </div>";

            $mail->send();
            
            // IMPORTANT: Just echo the text so AJAX can catch it
            echo "Success! Your message has been sent and saved.";

        } catch (Exception $e) {
            // Database worked, but mail failed
            echo "Success! Message saved to our records, but we had an issue sending the email notification.";
        }
    } else {
        echo "Error: Could not save to database. " . mysqli_error($connection);
    }
}
?>
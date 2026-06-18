<?php
require __DIR__ . "/../config/db.php";

// Use the exact folder name from your screenshot
require __DIR__ . '/../phpmailer/Exception.php';
require __DIR__ . '/../phpmailer/PHPMailer.php';
require __DIR__ . '/../phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$reference = isset($_GET['reference']) ? $_GET['reference'] : '';
if (!$reference) { die("No reference found."); }

$url = "https://api.paystack.co/transaction/verify/" . rawurlencode($reference);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer sk_test_e69c23c9155ac140f72536d4c4de2de9ceab183f"
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

if ($result && $result['status'] && $result['data']['status'] === 'success') {
    $donation_id = $result['data']['metadata']['donation_id'];
    $donor_email = $result['data']['customer']['email'];
    $amount_paid = $result['data']['amount'] / 100;
    $currency = $result['data']['currency'];

    // 1. Update the database
    $update_query = "UPDATE donations SET status = 'success' WHERE id = '$donation_id' AND status = 'pending'";

    if (mysqli_query($connection, $update_query)) {
        
        // 2. Send the Receipt Email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; 
            $mail->SMTPAuth   = true;
            $mail->Username   = 'appwishful@gmail.com'; 
            $mail->Password   = 'wqawlzzoflhupybc'; // Use your 16-char code
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('appwishful@gmail.com', 'Wishful Donations');
            $mail->addAddress($donor_email); 

            $mail->isHTML(true);
            $mail->Subject = 'Donation Receipt - Thank You!';
            $mail->Body = "
                    <div style='font-family: sans-serif; padding: 20px; color: #333;'>
                        <h2 style='color: #28a745;'>Thank you for your generosity!</h2>
                        <p>Your donation of <b>$currency " . number_format($amount_paid, 2) . "</b> was successful.</p>
                        <p>Your support helps us continue our mission. We truly appreciate your kindness!</p>
                        <br>
                        <hr style='border: 0; border-top: 1px solid #eee;'>
                        <p style='font-size: 12px; color: #888;'>
                            <b>Receipt Details</b><br>
                            Transaction Reference: $reference<br>
                            Donation ID: $donation_id
                        </p>
                    </div>";

            $mail->send();
        } catch (Exception $e) {
            // Email failed but payment was successful, we just log it
            error_log("Email failed: " . $mail->ErrorInfo);
        }

        // 3. Show Success Modal
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        </head>
        <body>
            <script>
                Swal.fire({
                    title: 'Success!',
                    text: 'Payment received and receipt sent to your email.',
                    icon: 'success',
                    confirmButtonText: 'Home',
                    confirmButtonColor: '#007bff' // This makes the button blue
                }).then(() => { 
                    window.location.href = '../index.php'; 
                });
            </script>
        </body>
        </html>
        <?php
        exit();
    }
} else {
    die("Payment verification failed.");
}
?>
<?php
require __DIR__ . "/../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $level_id      = isset($_POST['level_id']) ? (int)$_POST['level_id'] : 0;
    $location_type = mysqli_real_escape_string($connection, $_POST['location_type']);
    $is_anonymous  = (isset($_POST['is_anonymous']) && $_POST['is_anonymous'] == '1') ? 1 : 0;
    $frequency     = mysqli_real_escape_string($connection, $_POST['frequency']);
    $amount        = mysqli_real_escape_string($connection, $_POST['amount']);
    $currency      = mysqli_real_escape_string($connection, $_POST['currency']);
    $donor_name    = mysqli_real_escape_string($connection, $_POST['donor_name']);
    $donor_email   = mysqli_real_escape_string($connection, $_POST['donor_email']);
    $status        = "pending";

    // 1. Check if a pending donation already exists for this email
    $check_query = "SELECT id FROM donations WHERE donor_email = '$donor_email' AND status = 'pending' LIMIT 1";
    $result = mysqli_query($connection, $check_query);

    if (mysqli_num_rows($result) > 0) {
        // 2. IF EXISTS: Update the existing record
        $row = mysqli_fetch_assoc($result);
        $donation_id = $row['id'];

        $query = "UPDATE donations SET 
                    level_id = $level_id, 
                    location_type = '$location_type', 
                    is_anonymous = $is_anonymous, 
                    frequency = '$frequency', 
                    amount = '$amount', 
                    currency = '$currency', 
                    donor_name = '$donor_name' 
                  WHERE id = $donation_id";
    } else {
        // 3. IF NOT EXISTS: Create a new record
        $query = "INSERT INTO donations 
                    (level_id, location_type, is_anonymous, frequency, amount, currency, donor_name, donor_email, status) 
                  VALUES 
                    ($level_id, '$location_type', $is_anonymous, '$frequency', '$amount', '$currency', '$donor_name', '$donor_email', '$status')";
    }

    $execute_query = mysqli_query($connection, $query);

    if ($execute_query) {
        // If it was an insert, get the new ID; if update, we already have $donation_id
        if (!isset($donation_id)) {
            $donation_id = mysqli_insert_id($connection);
        }

        // Redirect to Paynow
        header("Location: paynow.php?id=$donation_id");
        exit();
    } else {
        echo "<script>alert('Database Error. Please try again.'); window.history.back();</script>";
    }
}
?>
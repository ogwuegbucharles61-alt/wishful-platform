<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

require_once __DIR__ . "/../admin/config/db.php"; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $type   = mysqli_real_escape_string($connection, $_POST['type']);
    $user   = mysqli_real_escape_string($connection, $_POST['user']);
    $amount = (float)($_POST['amount'] ?? 0); 
    $msg    = mysqli_real_escape_string($connection, $_POST['message'] ?? '');
    
    // NEW: Capture the wish_id sent from your JavaScript
    $wish_id = isset($_POST['wish_id']) ? (int)$_POST['wish_id'] : 0;

    if(!empty($user) && $amount > 0) {
        // 1. Insert into Activity Log
        $sql = "INSERT INTO activity_log (type, user_name, amount, message) 
                VALUES ('$type', '$user', $amount, '$msg')";

        if (mysqli_query($connection, $sql)) {
            
            // 2. DYNAMIC LINK: If this is a donation to a specific story, update the wishes table
            if ($type === 'donation' && $wish_id > 0) {
                $update_wish = "UPDATE wishes 
                               SET raised_amount = raised_amount + $amount 
                               WHERE id = $wish_id";
                mysqli_query($connection, $update_wish);
            }

            echo "SUCCESS"; 
        } else {
            http_response_code(500);
            echo "ERROR: " . mysqli_error($connection);
        }
    } else {
        echo json_encode(["status" => "ignored", "message" => "Invalid data"]);
    }
} else {
    http_response_code(405);
    echo "Method Not Allowed";
}
?>
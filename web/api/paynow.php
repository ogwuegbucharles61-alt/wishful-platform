<?php
require __DIR__ . "/../config/db.php";

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($connection, $_GET['id']);
    $query = "SELECT * FROM donations WHERE id = '$id' LIMIT 1";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) == 0) { die("Invalid donation"); }
    $donation = mysqli_fetch_assoc($result);

    $amount = (int)($donation['amount'] * 100); 

    $url = "https://api.paystack.co/transaction/initialize";

    $fields = [
        'email' => $donation['donor_email'],
        'amount' => $amount,
        'callback_url' => "http://localhost/wishful/make_a_wish/api/callback.php", // Directs back here
        'metadata' => [
            'donation_id' => $id // We store the ID here to find it later
        ]
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer sk_test_e69c23c9155ac140f72536d4c4de2de9ceab183f",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    curl_close($ch);

    $paystack = json_decode($response, true);

    if (isset($paystack['status']) && $paystack['status']) {
        header("Location: " . $paystack['data']['authorization_url']);
        exit();
    } else {
        die("Paystack initialization failed: " . ($paystack['message'] ?? 'Unknown error'));
    }
}
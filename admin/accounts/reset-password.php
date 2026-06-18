<?php 
require_once "../config/db.php"; 
// Variable bridge
if (!isset($connection) && isset($conn)) { $connection = $conn; }

$token = $_GET['token'] ?? '';
$is_valid = false;

if ($token) {
    // Check if token exists and hasn't expired (1 hour limit)
    $query = "SELECT * FROM admin_accounts WHERE reset_token = '$token' AND token_expiry > NOW()";
    $result = mysqli_query($connection, $query);
    if (mysqli_num_rows($result) === 1) {
        $is_valid = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set New Password | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; min-height: 100vh; }
        .reset-container { max-width: 400px; width: 100%; margin: auto; }
    </style>
</head>
<body>
<div class="reset-container p-3">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h3 class="fw-bold mb-3">New Password</h3>
            
            <?php if (!$is_valid): ?>
                <div class="alert alert-danger">Invalid or expired link. Please request a new one.</div>
                <a href="forgot-password.php" class="btn btn-primary w-100">Back to Forgot Password</a>
            <?php else: ?>
                <form action="api/update-password.php" method="POST">
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Create New Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimum 8 characters" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
                    </div>

                    <button type="submit" name="submit" class="btn btn-success w-100 py-2">Update Password</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
<?php require "../config/db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; min-height: 100vh; }
        .login-container { max-width: 400px; width: 100%; margin: auto; }
        .card { border: none; border-radius: 10px; }
    </style>
</head>
<body>
<div class="login-container">
    <div class="card shadow">
        <div class="card-body p-4">
            <h2 class="text-center mb-4 fw-bold">Forgot Password</h2>
            
            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger py-2"><?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>
            
            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success py-2"><?php echo htmlspecialchars($_GET['success']); ?></div>
            <?php else: ?>
                <form action="api/request-reset.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter your registered email" required>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary w-100 py-2">Get Reset Link</button>
                </form>
            <?php endif; ?>

            <div class="text-center mt-3">
                <a href="login.php" class="small text-decoration-none">Back to Login</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
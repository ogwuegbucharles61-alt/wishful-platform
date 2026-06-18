<?php 
require "../config/db.php"; 
// Check if a remember cookie exists to pre-fill the email field
$saved_email = isset($_COOKIE['admin_login']) ? $_COOKIE['admin_login'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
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
            <h2 class="text-center mb-4 fw-bold">Login</h2>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success py-2"><?php echo htmlspecialchars($_GET['success']); ?></div>
            <?php endif; ?>

            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger py-2"><?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <form action="api/login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" 
                        placeholder="name@example.com" 
                        value="<?php echo htmlspecialchars($saved_email); ?>" 
                        autocomplete="username" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" 
                        placeholder="••••••••" 
                        autocomplete="current-password" required>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember" <?php if($saved_email) echo 'checked'; ?>>
                    <label class="form-check-label small" for="remember">Remember Me</label>
                </div>
                
                <button type="submit" name="submit" class="btn btn-primary w-100 py-2 mt-2">Sign In</button>
            </form>
            <div class="text-center mt-3">
                <a href="forgot-password.php" class="small text-decoration-none d-block mb-1">Forgot Password?</a>
                <p class="small mb-0">Need an account? <a href="register.php" class="text-decoration-none">Sign Up</a></p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
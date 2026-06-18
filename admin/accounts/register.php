<?php require "../config/db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; min-height: 100vh; }
        .register-container { max-width: 400px; width: 100%; margin: auto; }
        .card { border: none; border-radius: 10px; }
    </style>
</head>
<body>

<div class="register-container">
    <div class="card shadow">
        <div class="card-body p-4">
            <h2 class="text-center mb-4 fw-bold">Sign Up</h2>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success py-2"><?php echo htmlspecialchars($_GET['success']); ?></div>
            <?php endif; ?>

            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger py-2"><?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <form action="api/register.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                
                <button type="submit" name="submit" class="btn btn-primary w-100 py-2 mt-2">Create Admin Account</button>
            </form>

            <div class="text-center mt-3">
                <p class="small mb-0">Already have an account? <a href="login.php" class="text-decoration-none">Login</a></p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php require __DIR__ . "/includes/header.php"; ?>
<?php require __DIR__ . "/includes/navbar.php"; ?>
<?php require __DIR__ . "/includes/sidebar.php"; ?>

<div class="container-fluid pt-4 px-4">
    <?php if(isset($_GET['msg'])): ?>
        <?php if($_GET['msg'] == 'updated'): ?>
            <div class="alert bg-soft-success text-success border-0 rounded-pill px-4 mb-4 shadow-sm">
                <i class="fa fa-check-circle me-2"></i> Profile details updated successfully!
            </div>
        <?php elseif($_GET['msg'] == 'pwd_updated'): ?>
            <div class="alert bg-soft-success text-success border-0 rounded-pill px-4 mb-4 shadow-sm">
                <i class="fa fa-shield-alt me-2"></i> Password changed successfully!
            </div>
        <?php elseif($_GET['msg'] == 'error'): ?>
            <div class="alert bg-soft-danger text-danger border-0 rounded-pill px-4 mb-4 shadow-sm">
                <i class="fa fa-exclamation-circle me-2"></i> Something went wrong. Please try again.
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card border-0 shadow-sm dashboard-card">
                <div class="card-header bg-white border-0 py-4 px-4">
                    <h4 class="mb-1 fw-bold text-dark">Account Settings</h4>
                    <p class="text-muted small mb-0">Update your personal information and contact details</p>
                </div>
                <div class="card-body p-4">
                    <form action="api/update-profile.php" method="POST">
                        <div class="row">
                            <div class="col-md-12 mb-4 text-center">
                                <div class="position-relative d-inline-block">
                                    <div class="rounded-circle bg-soft-primary d-flex align-items-center justify-content-center shadow-sm" style="width: 100px; height: 100px;">
                                        <i class="fa fa-user text-primary" style="font-size: 3rem;"></i>
                                    </div>
                                    <span class="badge bg-success position-absolute bottom-0 end-0 rounded-pill border border-white border-3 px-2">Online</span>
                                </div>
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold text-dark small text-uppercase">Full Name</label>
                                <input type="text" name="full_name" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3" 
                                       value="<?php echo htmlspecialchars($_SESSION['admin_name'] ?? ''); ?>" required>
                            </div>

                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-bold text-dark small text-uppercase">Email Address</label>
                                <input type="email" name="email" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3" 
                                       value="<?php echo htmlspecialchars($_SESSION['admin_email'] ?? ''); ?>" required>
                            </div>
                        </div>

                        <button type="submit" name="update_info" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                            Save Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-4">
            <div class="card border-0 shadow-sm dashboard-card h-100">
                <div class="card-header bg-white border-0 py-4 px-4">
                    <h4 class="mb-1 fw-bold text-dark">Security</h4>
                    <p class="text-muted small mb-0">Update your password to keep your account safe</p>
                </div>
                <div class="card-body p-4">
                    <form action="api/update-password.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark small text-uppercase">Current Password</label>
                            <input type="password" name="current_password" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark small text-uppercase">New Password</label>
                            <input type="password" name="new_password" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark small text-uppercase">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3" required>
                        </div>

                        <button type="submit" name="update_password" class="btn btn-outline-primary rounded-pill px-4 fw-bold">
                            Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . "/includes/footer.php"; ?>
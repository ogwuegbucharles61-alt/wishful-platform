<div class="content">
    <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">
        <a href="index.php" class="navbar-brand d-flex d-lg-none me-4">
            <h2 class="text-primary mb-0"><i class="fa fa-hashtag"></i></h2>
        </a>
        <a href="#" class="sidebar-toggler flex-shrink-0">
            <i class="fa fa-bars"></i>
        </a>
        <div class="navbar-nav align-items-center ms-auto">
           

            <div class="nav-item dropdown">
               <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                    <div class="bg-soft-primary text-primary rounded-circle d-flex align-items-center justify-content-center me-lg-2 shadow-sm" 
                        style="width: 35px; height: 35px;">
                        <i class="fa fa-user-shield" style="font-size: 0.9rem;"></i>
                    </div>
                    <span class="d-none d-lg-inline-flex fw-bold text-dark">
                        <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end bg-white border-0 shadow-sm rounded-3 m-0">
    <div class="px-4 py-3 border-bottom">
        <p class="mb-0 fw-bold text-dark" style="font-size: 0.9rem;">
            <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin User'); ?>
        </p>
        <p class="mb-0 text-muted small">
            <?php echo htmlspecialchars($_SESSION['admin_email'] ?? 'admin@example.com'); ?>
        </p>
    </div>

    <a href="profile.php" class="dropdown-item py-2 px-4 mt-2">
        <i class="fa fa-user-circle me-2 text-primary"></i> My Profile
    </a>
    <a href="settings.php" class="dropdown-item py-2 px-4">
        <i class="fa fa-cog me-2 text-secondary"></i> Settings
    </a>
    
    <hr class="dropdown-divider opacity-25">
    
    <a href="accounts/api/signout.php" class="dropdown-item py-2 px-4 mb-2 text-danger">
        <i class="fa fa-sign-out-alt me-2"></i> Log Out
    </a>
</div>
            </div>
        </div>
    </nav>
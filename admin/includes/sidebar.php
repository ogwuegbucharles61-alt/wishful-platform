<div class="sidebar pe-4 pb-3">
    <nav class="navbar bg-light navbar-light shadow-sm" style="min-height: 100vh;">
    
        <div class="d-flex align-items-center ms-4 mb-4">
            <div class="bg-soft-primary text-primary rounded-circle d-flex align-items-center justify-content-center me-lg-2 shadow-sm" 
                        style="width: 35px; height: 35px;">
                        <i class="fa fa-user-shield" style="font-size: 0.9rem;"></i>
                    </div>
            <div class="ms-3">
                <h6 class="mb-0 fw-bold text-dark"><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></h6>
                <small class="text-muted">Super Admin</small>
            </div>
        </div>
        
        <div class="navbar-nav w-100 custom-sidebar">
            <a href="index.php" class="nav-item nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">
                <i class="bi bi-house-gear-fill me-2"></i>Dashboard
            </a>
            
            <a href="donors.php" class="nav-item nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'donors.php') ? 'active' : ''; ?>">
                <i class="fa fa-hand-holding-heart me-2"></i>Donations
            </a>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-laptop me-2"></i>Posts</a>
                <div class="dropdown-menu bg-transparent border-0 ps-4">
                    <a href="add-post.php" class="dropdown-item small">Add Post</a>
                    <a href="manage-post.php" class="dropdown-item small">Manage Post</a>
                </div>
            </div>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-people me-2"></i>Community</a>
                <div class="dropdown-menu bg-transparent border-0 ps-4">
                    <a href="add-donor.php" class="dropdown-item small">Add Member</a>
                    <a href="manage-donor.php" class="dropdown-item small">Manage Members</a>
                </div>
            </div>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-book me-2"></i>Wishful Story</a>
                <div class="dropdown-menu bg-transparent border-0 ps-4">
                    <a href="add-blog.php" class="dropdown-item small">Add Story</a>
                    <a href="manage-blog.php" class="dropdown-item small">Manage Stories</a>
                </div>
            </div>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-gear me-2"></i>Support Levels</a>
                <div class="dropdown-menu bg-transparent border-0 ps-4">
                    <a href="add-level.php" class="dropdown-item small">Add Level</a>
                    <a href="manage-level.php" class="dropdown-item small">Manage Level</a>
                </div>
            </div>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-info-circle me-2"></i>About Wishful</a>
                <div class="dropdown-menu bg-transparent border-0 ps-4">
                    <a href="add-about.php" class="dropdown-item small">Add About</a>
                    <a href="manage-about.php" class="dropdown-item small">Manage About</a>
                </div>
            </div>
        </div>
    </nav>
</div>
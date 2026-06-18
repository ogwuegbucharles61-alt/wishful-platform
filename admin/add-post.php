<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php require __DIR__ . "/includes/header.php"; ?>
<?php require __DIR__ . "/includes/navbar.php"; ?>
<?php require __DIR__ . "/includes/sidebar.php"; ?>

<div class="container-fluid pt-4 px-4">
    <div class="card border-0 shadow-sm dashboard-card">
        
        <div class="card-header bg-white border-0 py-4 px-4">
            <h4 class="mb-1 fw-bold text-dark">Add New Post</h4>
            <p class="text-muted small mb-0">Fill in the details below to create a new organization story</p>
        </div>
        
        <div class="card-body p-4">
            <form action="api/add-post.php" method="POST" enctype="multipart/form-data">
                
                <div class="row">
                    <div class="col-md-8 mb-4">
                        <label for="title" class="form-label fw-bold text-dark small text-uppercase">Title</label>
                        <input type="text" class="form-control form-control-lg border-0 bg-light rounded-3 shadow-none" 
                               id="title" name="title" placeholder="Enter post title..." required 
                               style="font-size: 0.95rem; padding: 12px 20px;">
                    </div>
                    
                    <div class="col-md-4 mb-4">
                        <label for="image" class="form-label fw-bold text-dark small text-uppercase">Featured Image</label>
                        <input type="file" name="image" id="image" class="form-control border-0 bg-light rounded-3 shadow-none" 
                               required style="padding: 10px 15px;">
                    </div>
                </div>

                <hr class="text-muted opacity-25 my-4">
              
                <div class="mb-4">
                    <label for="content" class="form-label fw-bold text-primary small text-uppercase">
                        <i class="fa fa-users me-1"></i> Who We Are Content
                    </label>
                    <textarea class="form-control border-0 bg-light rounded-3 shadow-none" 
                              id="content" name="content" rows="4" 
                              placeholder="Tell the community who you are..." required 
                              style="padding: 15px; resize: none;"></textarea>
                </div>

                <div class="mb-4">
                    <label for="vision_content" class="form-label fw-bold text-success small text-uppercase">
                        <i class="fa fa-eye me-1"></i> Our Vision Content
                    </label>
                    <textarea class="form-control border-0 bg-light rounded-3 shadow-none" 
                              id="vision_content" name="vision_content" rows="4" 
                              placeholder="Describe your organization's vision..." 
                              style="padding: 15px; resize: none;"></textarea>
                </div>

                <div class="mb-4">
                    <label for="history_content" class="form-label fw-bold text-secondary small text-uppercase">
                        <i class="fa fa-history me-1"></i> Our History Content
                    </label>
                    <textarea class="form-control border-0 bg-light rounded-3 shadow-none" 
                              id="history_content" name="history_content" rows="4" 
                              placeholder="Describe your organization's journey..." 
                              style="padding: 15px; resize: none;"></textarea>
                </div>

                <div class="mt-5 border-top pt-4 d-flex gap-2">
                    <button type="submit" name="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                        <i class="fa fa-paper-plane me-2"></i> Publish Post
                    </button>
                    <a href="manage-posts.php" class="btn btn-light rounded-pill px-4 text-muted">
                        Cancel
                    </a>
                </div>
                
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . "/includes/footer.php"; ?>
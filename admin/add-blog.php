<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php require __DIR__ . "/includes/header.php"; ?>
<?php require __DIR__ . "/includes/navbar.php"; ?>
<?php require __DIR__ . "/includes/sidebar.php"; ?>

<div class="container-fluid pt-4 px-4">
    <div class="card border-0 shadow-sm dashboard-card">
        
        <div class="card-header bg-white border-0 py-4 px-4">
            <h4 class="mb-1 fw-bold text-dark">Add New Story</h4>
            <p class="text-muted small mb-0">Create a new blog post and link it to a community support goal</p>
        </div>

        <div class="card-body p-4">
            <form action="api/add-blog.php" method="POST" enctype="multipart/form-data">
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="blog_author" class="form-label fw-bold text-dark small text-uppercase">Blog Author</label>
                        <input type="text" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3" 
                               id="blog_author" name="blog_author" placeholder="Enter author name" required>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label for="author_image" class="form-label fw-bold text-dark small text-uppercase">Author Image</label>
                        <input type="file" name="author_image" id="author_image" 
                               class="form-control border-0 bg-light rounded-3 shadow-none py-2" required>
                    </div>

                    <div class="col-md-8 mb-4">
                        <label for="blog_title" class="form-label fw-bold text-dark small text-uppercase">Blog Title</label>
                        <input type="text" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3" 
                               id="blog_title" name="blog_title" placeholder="Enter a catchy title" required>
                    </div>

                    <div class="col-md-4 mb-4">
                        <label for="read_time" class="form-label fw-bold text-dark small text-uppercase">Read Time</label>
                        <input type="text" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3" 
                               id="read_time" name="read_time" placeholder="e.g., 5 min read" required>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label for="blog_image" class="form-label fw-bold text-dark small text-uppercase">Main Blog Image</label>
                        <input type="file" name="blog_image" id="blog_image" 
                               class="form-control border-0 bg-light rounded-3 shadow-none py-2" required>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label for="blog_content" class="form-label fw-bold text-dark small text-uppercase">Blog Content</label>
                        <textarea class="form-control border-0 bg-light rounded-3 shadow-none p-3" 
                                  id="blog_content" name="blog_content" rows="6" 
                                  placeholder="Tell your story here..." required style="resize: none;"></textarea>
                    </div>
                </div>

                <div class="p-4 rounded-4 bg-soft-success border-0 mt-2 mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                            <i class="fa fa-heart small"></i>
                        </div>
                        <h5 class="text-success fw-bold mb-0">Donation / Support Details</h5>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="support" class="form-label fw-bold text-success small text-uppercase">Support Title</label>
                            <input type="text" class="form-control border-0 bg-white rounded-3 shadow-none py-2 px-3" 
                                   id="support" name="support" placeholder="e.g., Support Forest Conservation" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="target_amount" class="form-label fw-bold text-success small text-uppercase">Target Goal (₦)</label>
                            <input type="number" class="form-control border-0 bg-white rounded-3 shadow-none py-2 px-3" 
                                   id="target_amount" name="target_amount" placeholder="50000" required>
                        </div>

                        <div class="col-md-12">
                            <label for="support_content" class="form-label fw-bold text-success small text-uppercase">Support Brief</label>
                            <textarea class="form-control border-0 bg-white rounded-3 shadow-none p-3" 
                                      id="support_content" name="support_content" rows="3" 
                                      placeholder="Explain why they should donate..." required style="resize: none;"></textarea>
                        </div>
                    </div>
                </div>

                <div class="mt-5 border-top pt-4 d-flex gap-2">
                    <button type="submit" name="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                        <i class="fa fa-paper-plane me-2"></i> Submit Story
                    </button>
                    <a href="manage-blog.php" class="btn btn-light rounded-pill px-4 text-muted">
                        Back to list
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . "/includes/footer.php"; ?>
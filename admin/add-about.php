<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php require __DIR__ . "/includes/header.php"; ?>
<?php require __DIR__ . "/includes/navbar.php"; ?>
<?php require __DIR__ . "/includes/sidebar.php"; ?>

<div class="container-fluid pt-4 px-4">
    <div class="card border-0 shadow-sm dashboard-card">
        
        <div class="card-header bg-white border-0 py-4 px-4">
            <h4 class="mb-1 fw-bold text-dark">Add About Section Story</h4>
            <p class="text-muted small mb-0">Define your organization's mission, vision, or history</p>
        </div>

        <div class="card-body p-4">
            <form action="api/add-about.php" method="POST" enctype="multipart/form-data">
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="category" class="form-label fw-bold text-dark small text-uppercase">Content Category</label>
                        <select name="category" id="category" class="form-select border-0 bg-light rounded-3 shadow-none py-2 px-3" required>
                            <option disabled selected value="">Select Section</option>
                            <option value="about_us">Who We Are</option>
                            <option value="our_vision">Our Vision</option>
                            <option value="our_history">Our History</option>
                        </select>
                        <div class="form-text text-muted" style="font-size: 0.75rem;">Determines where this appears on the About page.</div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label for="about_header" class="form-label fw-bold text-dark small text-uppercase">Header Title</label>
                        <input type="text" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3" 
                               id="about_header" name="about_header" placeholder="e.g. Our Story" required>
                    </div>

                    <div class="col-md-8 mb-4">
                        <label for="about_title" class="form-label fw-bold text-dark small text-uppercase">Main Title</label>
                        <input type="text" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3" 
                               id="about_title" name="about_title" placeholder="e.g. Innovating for a Better Tomorrow" required>
                    </div>

                    <div class="col-md-4 mb-4">
                        <label for="about_image" class="form-label fw-bold text-dark small text-uppercase">Section Image</label>
                        <input type="file" name="about_image" id="about_image" 
                               class="form-control border-0 bg-light rounded-3 shadow-none py-2" required>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label for="section_content" class="form-label fw-bold text-primary small text-uppercase">
                            <i class="fa fa-pen-nib me-1"></i> Content Text
                        </label>
                        <textarea class="form-control border-0 bg-light rounded-3 shadow-none p-3" 
                                  id="section_content" name="section_content" rows="6" 
                                  placeholder="Enter the description for the selected category..." required 
                                  style="resize: none;"></textarea>
                    </div>
                </div>

                <div class="mt-5 border-top pt-4 d-flex gap-2">
                    <button type="submit" name="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                        <i class="fa fa-save me-2"></i> Save Story
                    </button>
                    <a href="manage-about.php" class="btn btn-light rounded-pill px-4 text-muted">
                        Back to List
                    </a>
                </div>
                
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . "/includes/footer.php"; ?>
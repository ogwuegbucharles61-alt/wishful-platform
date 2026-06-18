<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php require __DIR__ . "/includes/header.php"; ?>
<?php require __DIR__ . "/includes/navbar.php"; ?>
<?php require __DIR__ . "/includes/sidebar.php"; ?>

<div class="container-fluid pt-4 px-4">
    <div class="card border-0 shadow-sm dashboard-card">
        
        <div class="card-header bg-white border-0 py-4 px-4">
            <h4 class="mb-1 fw-bold text-dark">Add Donor Details</h4>
            <p class="text-muted small mb-0">Register a new donor profile or testimonial for the community</p>
        </div>

        <div class="card-body p-4">
            <form action="api/add-donor.php" method="POST" enctype="multipart/form-data">
                
                <div class="row">
                    <div class="col-md-7 mb-4">
                        <label for="donor_title" class="form-label fw-bold text-dark small text-uppercase">Donor Title / Name</label>
                        <input type="text" class="form-control form-control-lg border-0 bg-light rounded-3 shadow-none" 
                               id="donor_title" name="donor_title" placeholder="e.g. Platinum Member - John Doe" required
                               style="font-size: 0.95rem; padding: 12px 20px;">
                    </div>
                    
                    <div class="col-md-5 mb-4">
                        <label for="donor_image" class="form-label fw-bold text-dark small text-uppercase">Donor Profile Image</label>
                        <input type="file" name="donor_image" id="donor_image" 
                               class="form-control border-0 bg-light rounded-3 shadow-none" 
                               required style="padding: 10px 15px;">
                    </div>
                </div>

                <hr class="text-muted opacity-25 my-3">
              
                <div class="mb-4">
                    <label for="donor_content" class="form-label fw-bold text-primary small text-uppercase">
                        <i class="fa fa-quote-left me-1"></i> Donor Content / Testimonial
                    </label>
                    <textarea class="form-control border-0 bg-light rounded-3 shadow-none" 
                              id="donor_content" name="donor_content" rows="6" 
                              placeholder="Write the donor's story or appreciation message here..." required 
                              style="padding: 15px; resize: none;"></textarea>
                </div>

                <div class="mt-5 border-top pt-4 d-flex gap-2">
                    <button type="submit" name="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                        <i class="fa fa-save me-2"></i> Save Donor Profile
                    </button>
                    <a href="manage-donors.php" class="btn btn-light rounded-pill px-4 text-muted">
                        Back to List
                    </a>
                </div>
                
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . "/includes/footer.php"; ?>
<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php require __DIR__ . "/includes/header.php"; ?>
<?php require __DIR__ . "/includes/navbar.php"; ?>
<?php require __DIR__ . "/includes/sidebar.php"; ?>

<div class="container-fluid pt-4 px-4">
    <div class="card border-0 shadow-sm dashboard-card">
        
        <div class="card-header bg-white border-0 py-4 px-4">
            <h4 class="mb-1 fw-bold text-dark">Update Donor Details</h4>
            <p class="text-muted small mb-0">Modify donor titles, profile images, and testimonial content</p>
        </div>

        <div class="card-body p-4">
            <?php 
                if(isset($_GET['id'])) {
                    $id = mysqli_real_escape_string($connection, $_GET['id']);
                    $query = "SELECT * FROM donors WHERE id = $id";
                    $sql = mysqli_query($connection, $query);
                    $row = mysqli_fetch_assoc($sql);
                    
                    if($row) {
                ?>
                <form action="api/edit-donor.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                    <div class="row">
                        <div class="col-md-7 mb-4">
                            <label for="donor_title" class="form-label fw-bold text-dark small text-uppercase">Donor Title / Name</label>
                            <input type="text" name="donor_title" id="donor_title" 
                                   class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3"
                                   value="<?php echo htmlspecialchars($row['donor_title']); ?>" required>
                        </div>

                        <div class="col-md-5 mb-4">
                            <label class="form-label fw-bold text-dark small text-uppercase">Donor Profile Image</label>
                            <div class="d-flex align-items-center gap-3 p-2 bg-light rounded-3">
                                <?php if(!empty($row['donor_image'])): ?>
                                    <img src="../make_a_wish/uploads/<?php echo htmlspecialchars($row['donor_image']); ?>" 
                                         width="45" height="45" class="rounded shadow-sm" style="object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-white rounded d-flex align-items-center justify-content-center shadow-sm" style="width: 45px; height: 45px;">
                                        <i class="fa fa-user text-muted small"></i>
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="donor_image" class="form-control border-0 bg-white shadow-none py-1">
                            </div>
                            <div class="form-text mt-1 small">Leave blank to keep current profile picture.</div>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25 my-3">

                    <div class="mb-4">
                        <label for="donor_content" class="form-label fw-bold text-primary small text-uppercase">
                            <i class="fa fa-quote-left me-1"></i> Donor Content / Testimonial
                        </label>
                        <textarea name="donor_content" id="donor_content" 
                                  class="form-control border-0 bg-light rounded-3 shadow-none p-3" 
                                  rows="6" required style="resize: none;"><?php echo htmlspecialchars($row['donor_content']); ?></textarea>
                    </div>

                    <div class="mt-5 border-top pt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                            <i class="fa fa-save me-2"></i> Update Donor
                        </button>
                        <a href="manage-donors.php" class="btn btn-light rounded-pill px-4 text-muted">
                            Cancel
                        </a>
                    </div>
                </form>
            <?php 
                } else {
                    echo "<div class='alert bg-soft-danger text-danger border-0 rounded-pill px-4'>Donor profile not found.</div>";
                }
            } 
            ?>
        </div>
    </div>
</div>

<?php require __DIR__ . "/includes/footer.php"; ?>
<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php require __DIR__ . "/includes/header.php"; ?>
<?php require __DIR__ . "/includes/navbar.php"; ?>
<?php require __DIR__ . "/includes/sidebar.php"; ?>

<div class="container-fluid pt-4 px-4">
    <div class="card border-0 shadow-sm dashboard-card">
        
        <div class="card-header bg-white border-0 py-4 px-4">
            <h4 class="mb-1 fw-bold text-dark">Update Level</h4>
            <p class="text-muted small mb-0">Modify donation tiers and supporter perks</p>
        </div>

        <div class="card-body p-4">
            <?php 
            if(isset($_GET['id'])) {
                $id = mysqli_real_escape_string($connection, $_GET['id']);
                $query = "SELECT * FROM levels WHERE id = $id";
                $sql = mysqli_query($connection, $query);
                
                if($row = mysqli_fetch_assoc($sql)) {
                    // Get existing features
                    $existing_features = explode("\n", $row['level_features']);
                    $existing_features = array_filter(array_map('trim', $existing_features));
            ?>
            <form action="api/edit-level.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                <div class="row">
                    <div class="col-md-7 mb-4">
                        <label class="form-label fw-bold text-dark small text-uppercase">Level Title</label>
                        <input type="text" name="level_title" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3"
                               value="<?php echo htmlspecialchars($row['level_title']); ?>" required>
                    </div>

                    <div class="col-md-5 mb-4">
                        <label class="form-label fw-bold text-dark small text-uppercase">Level Image</label>
                        <div class="d-flex align-items-center gap-3 p-2 bg-light rounded-3">
                            <?php if(!empty($row['level_image'])): ?>
                                <img src="../make_a_wish/uploads/<?php echo htmlspecialchars($row['level_image']); ?>" 
                                     width="45" height="45" class="rounded shadow-sm" style="object-fit: cover;">
                            <?php endif; ?>
                            <input type="file" name="level_image" class="form-control border-0 bg-white shadow-none py-1">
                        </div>
                        <div class="form-text mt-1 small">Leave blank to keep current image.</div>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label fw-bold text-dark small text-uppercase">Level Content</label>
                        <textarea name="level_content" class="form-control border-0 bg-light rounded-3 shadow-none p-3" 
                                  rows="5" required style="resize: none;"><?php echo htmlspecialchars($row['level_content']); ?></textarea>
                    </div>
                </div>

                <div class="p-4 rounded-4 bg-soft-primary border-0 mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                <i class="fa fa-list-ul small"></i>
                            </div>
                            <h5 class="text-primary fw-bold mb-0">Level Features / Perks</h5>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm" onclick="addFeature()">
                            <i class="fa fa-plus me-1"></i> Add More
                        </button>
                    </div>
                    
                    <div id="features-container">
                        <?php 
                        if(!empty($existing_features)) {
                            foreach($existing_features as $index => $feature) {
                        ?>
                        <div class="input-group mb-2 feature-item border-0">
                            <span class="input-group-text border-0 bg-white rounded-start-3">
                                <i class="fa fa-check-circle text-success"></i>
                            </span>
                            <input type="text" class="form-control border-0 bg-white py-2 shadow-none" 
                                   name="features[]" value="<?php echo htmlspecialchars($feature); ?>" required>
                            <button type="button" class="btn btn-white border-0 text-danger rounded-end-3" 
                                    onclick="removeFeature(this)" 
                                    style="<?php echo $index === 0 ? 'display:none;' : ''; ?>">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                        <?php 
                            }
                        } else {
                        ?>
                        <div class="input-group mb-2 feature-item border-0">
                            <span class="input-group-text border-0 bg-white rounded-start-3">
                                <i class="fa fa-check-circle text-success"></i>
                            </span>
                            <input type="text" class="form-control border-0 bg-white py-2 shadow-none" 
                                   name="features[]" placeholder="e.g., $50/monthly Give 50 children help" required>
                            <button type="button" class="btn btn-white border-0 text-danger rounded-end-3" onclick="removeFeature(this)" style="display:none;">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="mt-5 border-top pt-4 d-flex gap-2">
                    <button type="submit" name="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                        <i class="fa fa-save me-2"></i> Update Changes
                    </button>
                    <a href="manage-levels.php" class="btn btn-light rounded-pill px-4 text-muted">
                        Cancel
                    </a>
                </div>
            </form>
            <?php 
                }
            } 
            ?>
        </div>
    </div>
</div>

<script src="js/features.js"></script>
<?php require __DIR__ . "/includes/footer.php"; ?>
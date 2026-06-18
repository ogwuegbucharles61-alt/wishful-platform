<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php require __DIR__ . "/includes/header.php"; ?>
<?php require __DIR__ . "/includes/navbar.php"; ?>
<?php require __DIR__ . "/includes/sidebar.php"; ?>

<div class="container-fluid pt-4 px-4">
    <div class="card border-0 shadow-sm dashboard-card">
        
        <div class="card-header bg-white border-0 py-4 px-4">
            <h4 class="mb-1 fw-bold text-dark">Add Support Levels</h4>
            <p class="text-muted small mb-0">Define donation tiers and specific perks for your supporters</p>
        </div>

        <div class="card-body p-4">
            <form action="api/add-level.php" method="POST" enctype="multipart/form-data">
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="category" class="form-label fw-bold text-dark small text-uppercase">Level Category</label>
                        <select name="category" id="category" class="form-select border-0 bg-light rounded-3 shadow-none py-2 px-3" required>
                            <option disabled selected>Select Level</option>
                            <option>Hope Giver</option>
                            <option>Wish Builder</option>
                            <option>Life Changer</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label for="level_title" class="form-label fw-bold text-dark small text-uppercase">Level Title</label>
                        <input type="text" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3" 
                               id="level_title" name="level_title" placeholder="e.g. Monthly Hope Partner" required>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label for="level_image" class="form-label fw-bold text-dark small text-uppercase">Level Image / Badge</label>
                        <input type="file" name="level_image" id="level_image" 
                               class="form-control border-0 bg-light rounded-3 shadow-none py-2" required>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label for="level_content" class="form-label fw-bold text-dark small text-uppercase">Description</label>
                        <textarea class="form-control border-0 bg-light rounded-3 shadow-none p-3" 
                                  id="level_content" name="level_content" rows="4" 
                                  placeholder="Describe what this level represents..." required style="resize: none;"></textarea>
                    </div>
                </div>

                <div class="p-4 rounded-4 bg-soft-primary border-0 mt-2 mb-4">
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
                    </div>
                </div>

                <div class="mt-5 border-top pt-4 d-flex gap-2">
                    <button type="submit" name="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                        <i class="fa fa-save me-2"></i> Submit Level
                    </button>
                    <a href="manage-levels.php" class="btn btn-light rounded-pill px-4 text-muted">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="js/features.js"></script>
<?php require __DIR__ . "/includes/footer.php"; ?>
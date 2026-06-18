<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php require __DIR__ . "/includes/header.php"; ?>
<?php require __DIR__ . "/includes/navbar.php"; ?>
<?php require __DIR__ . "/includes/sidebar.php"; ?>

<div class="container-fluid pt-4 px-4">
    <div class="card border-0 shadow-sm dashboard-card">
        
        <div class="card-header bg-white border-0 py-4 px-4">
            <h4 class="mb-1 fw-bold text-dark">Update About Section</h4>
            <p class="text-muted small mb-0">Modify your organization's core details and identity</p>
        </div>

        <div class="card-body p-4">
            <?php 
            if(isset($_GET['id'])) {
                $id = mysqli_real_escape_string($connection, $_GET['id']);
                $query = "SELECT * FROM about WHERE id = $id";
                $sql = mysqli_query($connection, $query);
                
                if($row = mysqli_fetch_assoc($sql)) {
                    $current_content = "";
                    $selected_cat = "";

                    if(!empty($row['about_us'])) { $current_content = $row['about_us']; $selected_cat = "about_us"; }
                    elseif(!empty($row['our_vision'])) { $current_content = $row['our_vision']; $selected_cat = "our_vision"; }
                    elseif(!empty($row['our_history'])) { $current_content = $row['our_history']; $selected_cat = "our_history"; }
            ?>
            <form action="api/edit-about.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                <div class="row">
                    <div class="col-md-12 mb-4">
                        <label for="category" class="form-label fw-bold text-dark small text-uppercase">Content Category</label>
                        <select name="category" id="category" class="form-select border-0 bg-light rounded-3 shadow-none py-2 px-3" required>
                            <option value="about_us" <?php echo ($selected_cat == 'about_us') ? 'selected' : ''; ?>>Who We Are</option>
                            <option value="our_vision" <?php echo ($selected_cat == 'our_vision') ? 'selected' : ''; ?>>Our Vision</option>
                            <option value="our_history" <?php echo ($selected_cat == 'our_history') ? 'selected' : ''; ?>>Our History</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold text-dark small text-uppercase">Header Title</label>
                        <input type="text" name="about_header" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3" value="<?php echo htmlspecialchars($row['about_header']); ?>" required>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold text-dark small text-uppercase">Main Title</label>
                        <input type="text" name="about_title" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3" value="<?php echo htmlspecialchars($row['about_title']); ?>" required>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label fw-bold text-dark small text-uppercase">Section Image</label>
                        <div class="d-flex align-items-center gap-4 p-3 rounded-3 bg-light border-0">
                            <?php if(!empty($row['about_image'])): ?>
                                <div class="position-relative">
                                    <img src="../make_a_wish/uploads/<?php echo htmlspecialchars($row['about_image']); ?>" 
                                         width="100" height="70" class="rounded shadow-sm" style="object-fit: cover;">
                                    <span class="badge bg-dark position-absolute top-0 start-0 m-1 opacity-75" style="font-size: 0.6rem;">Current</span>
                                </div>
                            <?php endif; ?>
                            <div class="flex-grow-1">
                                <input type="file" name="about_image" class="form-control border-0 bg-white shadow-none py-2">
                                <div class="form-text mt-1 small">Select a new image only if you wish to replace the current one.</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label fw-bold text-primary small text-uppercase">
                            <i class="fa fa-edit me-1"></i> Content Text
                        </label>
                        <textarea name="section_content" class="form-control border-0 bg-light rounded-3 shadow-none p-3" 
                                  rows="8" required style="resize: none;"><?php echo htmlspecialchars($current_content); ?></textarea>
                    </div>
                </div>

                <div class="mt-4 border-top pt-4 d-flex gap-2">
                    <button type="submit" name="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                        Update Changes
                    </button>
                    <a href="manage-about.php" class="btn btn-light rounded-pill px-4 text-muted">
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

<?php require __DIR__ . "/includes/footer.php"; ?>
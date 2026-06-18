<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php require __DIR__ . "/includes/header.php"; ?>
<?php require __DIR__ . "/includes/navbar.php"; ?>
<?php require __DIR__ . "/includes/sidebar.php"; ?>

<div class="container-fluid pt-4 px-4">
    <div class="card border-0 shadow-sm dashboard-card">
        
        <div class="card-header bg-white border-0 py-4 px-4">
            <h4 class="mb-1 fw-bold text-dark">Update Blog & Story</h4>
            <p class="text-muted small mb-0">Edit your community stories and the associated support content</p>
        </div>

        <div class="card-body p-4">
        
        <?php 
            if(isset($_GET['id'])) {
                $id = mysqli_real_escape_string($connection, $_GET['id']);
                $query = "SELECT * FROM blog WHERE id = $id";
                $sql = mysqli_query($connection, $query);
                $row = mysqli_fetch_assoc($sql);

                if($row) {
            ?>
            <form action="api/edit-blog.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold text-dark small text-uppercase">Blog Author</label>
                        <input type="text" name="blog_author" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3"
                               value="<?php echo htmlspecialchars($row['blog_author']); ?>" required>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold text-dark small text-uppercase">Author Image</label>
                        <div class="d-flex align-items-center gap-3 p-2 bg-light rounded-3">
                            <img src="../make_a_wish/uploads/<?php echo $row['author_image']; ?>" width="45" height="45" class="rounded-circle border-0 shadow-sm" style="object-fit: cover;">
                            <input type="file" name="author_image" class="form-control border-0 bg-white shadow-none py-1">
                        </div>
                    </div>

                    <div class="col-md-8 mb-4">
                        <label class="form-label fw-bold text-dark small text-uppercase">Blog Title</label>
                        <input type="text" name="blog_title" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3"
                               value="<?php echo htmlspecialchars($row['blog_title']); ?>" required>
                    </div>
                    
                    <div class="col-md-4 mb-4">
                        <label class="form-label fw-bold text-dark small text-uppercase">Read Time</label>
                        <input type="text" name="read_time" class="form-control border-0 bg-light rounded-3 shadow-none py-2 px-3"
                               value="<?php echo htmlspecialchars($row['read_time']); ?>" placeholder="e.g. 5 min read" required>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label fw-bold text-dark small text-uppercase">Main Blog Image</label>
                        <div class="d-flex align-items-center gap-4 p-3 bg-light rounded-4">
                            <img src="../make_a_wish/uploads/<?php echo $row['blog_image']; ?>" width="120" height="80" class="rounded shadow-sm" style="object-fit: cover;">
                            <div class="flex-grow-1">
                                <input type="file" name="blog_image" class="form-control border-0 bg-white shadow-none">
                                <small class="text-muted mt-1 d-block">Upload only if you want to replace current banner</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label fw-bold text-primary small text-uppercase">
                            <i class="fa fa-pen-nib me-1"></i> Blog Content
                        </label>
                        <textarea name="blog_content" class="form-control border-0 bg-light rounded-3 shadow-none p-3" 
                                  rows="8" required style="resize: none;"><?php echo htmlspecialchars($row['blog_content']); ?></textarea>
                    </div>
                </div>

                <div class="p-4 rounded-4 bg-soft-success border-0 mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                            <i class="fa fa-heart small"></i>
                        </div>
                        <h5 class="text-success fw-bold mb-0">Donation / Support Details</h5>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-success small text-uppercase">Support Title</label>
                        <input type="text" name="support" class="form-control border-0 bg-white rounded-3 shadow-none py-2 px-3" 
                               value="<?php echo htmlspecialchars($row['support']); ?>" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold text-success small text-uppercase">Support Description</label>
                        <textarea name="support_content" class="form-control border-0 bg-white rounded-3 shadow-none p-3" 
                                  rows="3" required style="resize: none;"><?php echo htmlspecialchars($row['support_content']); ?></textarea>
                    </div>
                    <div class="text-muted" style="font-size: 0.75rem;">
                        <i class="fa fa-info-circle me-1"></i> Note: Target amounts are managed via the <strong>Wishes Dashboard</strong>.
                    </div>
                </div>

                <div class="mt-4 border-top pt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                        Update Everything
                    </button>
                    <a href="manage-blog.php" class="btn btn-light rounded-pill px-4 text-muted">
                        Cancel
                    </a>
                </div>
            </form>

            <?php 
                } else {
                    echo "<div class='alert bg-soft-danger text-danger border-0 rounded-pill px-4'>Story not found in database.</div>";
                }
            } 
            ?>
        </div>
    </div>
</div>

<?php require __DIR__ . "/includes/footer.php"; ?>
<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php require __DIR__ . "/includes/header.php"; ?>
<?php require __DIR__ . "/includes/navbar.php"; ?>
<?php require __DIR__ . "/includes/sidebar.php"; ?>

<div class="container-fluid pt-4 px-4">
    <div class="card border-0 shadow-sm dashboard-card">
        
        <div class="card-header bg-white border-0 py-4 px-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h4 class="mb-1 fw-bold text-dark">All Posts</h4>
                <p class="text-muted small mb-0">Management for Wishful community posts</p>
            </div>
            <a href="add-post.php" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                <i class="fa fa-plus me-2"></i> Create New Post
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <thead class="bg-light-header">
                        <tr>
                            <th class="ps-4 py-3 text-muted fw-bold small text-uppercase">Post Title</th>
                            <th class="py-3 text-muted fw-bold small text-uppercase">Content Snippet</th>
                            <th class="py-3 text-muted fw-bold small text-uppercase text-center">Image</th>
                            <th class="pe-4 py-3 text-end text-muted fw-bold small text-uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $query = "SELECT * FROM wishful ORDER BY id DESC";
                        $sql = mysqli_query($connection, $query);

                        if($sql && mysqli_num_rows($sql) > 0) {
                            while($row = mysqli_fetch_assoc($sql)) {
                                $id = $row['id'];
                                $title = $row['title'];
                                $content = $row['content'];
                                $image = $row['image'];
                        ?>
                            <tr class="donation-row">
                                <td class="ps-4">
                                    <span class="text-dark fw-bold"><?php echo htmlspecialchars($title); ?></span>
                                </td>
                                <td>
                                    <p class="text-muted small mb-0" style="max-width: 300px;">
                                        <?php echo htmlspecialchars(substr($content, 0, 80)) . '...'; ?>
                                    </p>
                                </td>
                                <td class="text-center">
                                    <?php if(!empty($image)): ?>
                                        <img src="../admin/images/<?php echo htmlspecialchars($image); ?>" 
                                             width="50" height="50" class="rounded shadow-sm" 
                                             style="object-fit: cover; border: 2px solid #fff;" alt="Post">
                                    <?php else: ?>
                                        <div class="bg-light rounded d-inline-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="fa fa-image text-muted opacity-50"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="edit-post.php?id=<?php echo $id; ?>" 
                                           class="btn btn-sm btn-light border-0 text-warning shadow-sm">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        <form action="api/delete-post.php" method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                                            <button type="submit" class="btn btn-sm btn-light border-0 text-danger shadow-sm"
                                                    onclick="return confirm('Delete this post?')">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php 
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center py-5 text-muted'>No posts found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . "/includes/footer.php"; ?>
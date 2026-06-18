<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php require __DIR__ . "/includes/header.php"; ?>
<?php require __DIR__ . "/includes/navbar.php"; ?>
<?php require __DIR__ . "/includes/sidebar.php"; ?>

<div class="container-fluid pt-4 px-4">
    <div class="card border-0 shadow-sm dashboard-card">
        
        <div class="card-header bg-white border-0 py-4 px-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h4 class="mb-1 fw-bold text-dark header-title">Manage About Section</h4>
                <p class="text-muted small mb-0">Customize your organization's story and vision</p>
            </div>
            <a href="add-about.php" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                <i class="fa fa-plus me-2"></i> Add New Story
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <thead class="bg-light-header">
                        <tr>
                            <th class="ps-4 py-3 text-muted fw-bold small text-uppercase">Category</th>
                            <th class="py-3 text-muted fw-bold small text-uppercase">Header / Title</th>
                            <th class="py-3 text-muted fw-bold small text-uppercase">Content</th>
                            <th class="py-3 text-muted fw-bold small text-uppercase text-center">Image</th>
                            <th class="pe-4 py-3 text-end text-muted fw-bold small text-uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $query = "SELECT * FROM about ORDER BY id DESC";
                        $sql = mysqli_query($connection, $query);

                        if(mysqli_num_rows($sql) > 0) {
                            while($row = mysqli_fetch_assoc($sql)) {
                                $id = $row['id'];
                                
                                // Reset variables for each row
                                $category_label = "General";
                                $display_content = "";
                                $badge_class = "bg-soft-primary text-primary";

                                if (!empty($row['about_us'])) {
                                    $category_label = "Who We Are";
                                    $display_content = $row['about_us'];
                                    $badge_class = "bg-soft-primary text-primary";
                                } elseif (!empty($row['our_vision'])) {
                                    $category_label = "Vision";
                                    $display_content = $row['our_vision'];
                                    $badge_class = "bg-soft-success text-success";
                                } elseif (!empty($row['our_history'])) {
                                    $category_label = "History";
                                    $display_content = $row['our_history'];
                                    $badge_class = "bg-soft-secondary text-secondary";
                                }
                        ?>
                            <tr class="donation-row">
                                <td class="ps-4">
                                    <span class="badge rounded-pill <?php echo $badge_class; ?> p-2 px-3" style="font-size: 0.65rem;">
                                        <?php echo strtoupper($category_label); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <small class="text-muted" style="font-size: 0.7rem;"><?php echo htmlspecialchars($row['about_header']); ?></small>
                                        <span class="text-dark fw-bold"><?php echo htmlspecialchars($row['about_title']); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-muted small">
                                        <?php echo htmlspecialchars(substr($display_content, 0, 60)) . '...'; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if(!empty($row['about_image'])): ?>
                                        <img src="../make_a_wish/uploads/<?php echo htmlspecialchars($row['about_image']); ?>" width="45" height="45" class="rounded shadow-sm" style="object-fit: cover;" alt="Img">
                                    <?php else: ?>
                                        <i class="fa fa-image text-light"></i>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="update-about.php?id=<?php echo $id; ?>" class="btn btn-sm btn-light border-0 text-warning me-1">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="api/delete-about.php" method="POST" class="d-inline">
                                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                                        <button type="submit" class="btn btn-sm btn-light border-0 text-danger" onclick="return confirm('Delete this story?')">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php 
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center py-5 text-muted'>No entries found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . "/includes/footer.php"; ?>
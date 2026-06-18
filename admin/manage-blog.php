<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php require __DIR__ . "/includes/header.php"; ?>
<?php require __DIR__ . "/includes/navbar.php"; ?>
<?php require __DIR__ . "/includes/sidebar.php"; ?>

<div class="container-fluid pt-4 px-4">
    <?php if(isset($_GET['deleted'])): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-pill px-4" role="alert">
            <i class="fa fa-exclamation-circle me-2"></i> Story and associated Wish deleted successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm dashboard-card">
        <div class="card-header bg-white border-0 py-4 px-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h4 class="mb-1 fw-bold text-dark">Blog Management</h4>
                <p class="text-muted small mb-0">Manage community stories and funding progress</p>
            </div>
            <a href="add-blog.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="fa fa-plus me-2"></i> Add New Story
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <thead class="bg-light-header">
                        <tr>
                            <th class="ps-4 py-3 text-muted fw-bold small text-uppercase">Blog Details</th>
                            <th class="py-3 text-muted fw-bold small text-uppercase text-center">Images</th>
                            <th class="py-3 text-muted fw-bold small text-uppercase">Support Info</th>
                            <th class="py-3 text-muted fw-bold small text-uppercase">Funding Status</th>
                            <th class="pe-4 py-3 text-end text-muted fw-bold small text-uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    $query = "SELECT blog.*, wishes.raised_amount, wishes.amount_needed 
                              FROM blog 
                              LEFT JOIN wishes ON blog.id = wishes.id 
                              ORDER BY blog.id DESC";
                    $sql = mysqli_query($connection, $query);

                    while($row = mysqli_fetch_assoc($sql)):
                        $id = $row['id'];
                        $raised = $row['raised_amount'] ?? 0;
                        $needed = $row['amount_needed'] ?? 0;
                    ?>
                        <tr class="donation-row">
                            <td class="ps-4">
                                <div class="d-flex flex-column">
                                    <span class="text-dark fw-bold mb-0"><?php echo htmlspecialchars($row['blog_title']); ?></span>
                                    <small class="text-muted" style="font-size: 0.75rem;">By: <?php echo htmlspecialchars($row['blog_author']); ?></small>
                                </div>
                            </td>

                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <img src="../make_a_wish/uploads/<?php echo htmlspecialchars($row['author_image']); ?>" 
                                         width="35" height="35" class="rounded-circle border-0 shadow-sm" title="Author" style="object-fit: cover;">
                                    <img src="../make_a_wish/uploads/<?php echo htmlspecialchars($row['blog_image']); ?>" 
                                         width="50" height="35" class="rounded shadow-sm" title="Blog Image" style="object-fit: cover;">
                                </div>
                            </td>

                            <td>
                                <span class="badge rounded-pill bg-soft-primary text-primary px-3 mb-1" style="font-size: 0.65rem;">
                                    <?php echo strtoupper(htmlspecialchars($row['support'])); ?>
                                </span>
                                <p class="text-muted small mb-0" style="max-width: 180px; font-size: 0.7rem; line-height: 1.2;">
                                    <?php echo substr(htmlspecialchars($row['support_content']), 0, 45) . '...'; ?>
                                </p>
                            </td>

                            <td>
                                <?php if($raised == 0): ?>
                                    <span class="badge rounded-pill bg-soft-danger text-danger px-3" style="font-size: 0.65rem;">UNFUNDED</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-soft-success text-success px-3" style="font-size: 0.65rem;">₦<?php echo number_format($raised); ?> RAISED</span>
                                <?php endif; ?>
                                <div class="text-muted mt-1" style="font-size: 0.7rem;">Goal: ₦<?php echo number_format($needed); ?></div>
                            </td>

                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="update-blog.php?id=<?php echo $id; ?>" class="btn btn-sm btn-light border-0 text-warning">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="api/delete-blog.php" method="POST" class="d-inline">
                                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                                        <button type="submit" class="btn btn-sm btn-light border-0 text-danger" onclick="return confirm('Are you sure?')">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . "/includes/footer.php"; ?>
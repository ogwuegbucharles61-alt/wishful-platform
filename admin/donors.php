<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php require __DIR__ . "/includes/header.php"; ?>
<?php require __DIR__ . "/includes/navbar.php"; ?>
<?php require __DIR__ . "/includes/sidebar.php"; ?>

<?php 
// 1. Pagination Configuration
$results_per_page = 10; // How many rows to show?
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$start_from = ($page - 1) * $results_per_page;

// 2. Handle Search Logic
$search = isset($_GET['search']) ? mysqli_real_escape_string($connection, $_GET['search']) : '';
$search_query = $search ? " WHERE donor_name LIKE '%$search%'" : "";

// 3. Get total count for pagination links
$total_query = "SELECT COUNT(*) AS total FROM donations" . $search_query;
$total_result = mysqli_query($connection, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_pages = ceil($total_row['total'] / $results_per_page);
?>

<div class="container-fluid pt-4 px-4">
    <div class="card border-0 shadow-sm dashboard-card">
        <div class="card-header bg-white border-0 py-4 px-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h4 class="mb-1 fw-bold text-dark header-title">Donation Audit Log</h4>
                <p class="text-muted small mb-0">Showing <?php echo min($total_row['total'], $results_per_page); ?> of <?php echo $total_row['total']; ?> community contributions</p>
            </div>
            
            <form action="" method="GET" class="d-flex">
                <div class="input-group bg-light rounded-pill px-3 py-1">
                    <input type="text" name="search" class="form-control border-0 bg-transparent py-1" placeholder="Search donor name..." value="<?php echo htmlspecialchars($search); ?>">
                    <button class="btn btn-transparent border-0" type="submit">
                        <i class="fa fa-search text-muted"></i>
                    </button>
                </div>
                <?php if($search): ?>
                    <a href="donors.php" class="btn btn-sm btn-link text-danger ms-2 mt-2"><i class="fa fa-times"></i></a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <thead class="bg-light-header">
                        <tr>
                            <th class="ps-4 py-3 text-muted fw-bold small text-uppercase">Ref ID</th>
                            <th class="py-3 text-muted fw-bold small text-uppercase">Donor</th>
                            <th class="py-3 text-muted fw-bold small text-uppercase text-center">Date</th>
                            <th class="py-3 text-muted fw-bold small text-uppercase text-center">Status</th>
                            <th class="pe-4 py-3 text-end text-muted fw-bold small text-uppercase">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // 4. Paginated Query
                        $query = "SELECT * FROM donations" . $search_query . " ORDER BY created_at DESC LIMIT $start_from, $results_per_page";
                        $result = mysqli_query($connection, $query);

                        if(mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                $donor = $row['donor_name'] ?? 'Anonymous';
                                $amount = $row['amount'] ?? 0;
                                $date = date("M d, Y", strtotime($row['created_at']));
                                $ref_id = str_pad($row['id'], 5, '0', STR_PAD_LEFT);
                        ?>
                            <tr class="donation-row">
                                <td class="ps-4 text-muted small">#TXN-<?php echo $ref_id; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-icon bg-soft-primary text-primary me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 38px; height: 38px; border-radius: 10px; font-weight: bold;">
                                            <?php echo strtoupper(substr($donor, 0, 1)); ?>
                                        </div>
                                        <span class="text-dark fw-bold"><?php echo htmlspecialchars($donor); ?></span>
                                    </div>
                                </td>
                                <td class="text-center text-muted small"><?php echo $date; ?></td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-soft-success text-success p-2 px-3" style="font-size: 0.65rem;">VERIFIED</span>
                                </td>
                                <td class="text-end pe-4">
                                    <span class="fw-bold text-dark">₦<?php echo number_format($amount, 2); ?></span>
                                </td>
                            </tr>
                        <?php 
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center py-5 text-muted'>No records found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white border-0 py-4 px-4">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center mb-0">
                    <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                        <a class="page-link border-0 rounded-pill bg-light text-muted px-3 mx-1" 
                           href="?page=<?php echo $page - 1; ?><?php if($search) echo "&search=$search"; ?>">
                           <i class="fa fa-chevron-left small"></i>
                        </a>
                    </li>

                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item">
                            <a class="page-link border-0 rounded-pill mx-1 <?php echo ($page == $i) ? 'bg-primary text-white shadow-sm' : 'bg-light text-muted'; ?>" 
                               href="?page=<?php echo $i; ?><?php if($search) echo "&search=$search"; ?>">
                               <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <li class="page-item <?php if($page >= $total_pages) echo 'disabled'; ?>">
                        <a class="page-link border-0 rounded-pill bg-light text-muted px-3 mx-1" 
                           href="?page=<?php echo $page + 1; ?><?php if($search) echo "&search=$search"; ?>">
                           <i class="fa fa-chevron-right small"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<?php require __DIR__ . "/includes/footer.php"; ?>
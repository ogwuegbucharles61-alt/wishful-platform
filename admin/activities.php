<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php require __DIR__ . "/includes/header.php"; ?>
<?php require __DIR__ . "/includes/navbar.php"; ?>
<?php require __DIR__ . "/includes/sidebar.php"; ?>

<?php $all_activity_query = "SELECT * FROM activity_log ORDER BY created_at DESC";
$all_activity_result = mysqli_query($connection, $all_activity_query);
?>

<div class="container-fluid pt-4 px-4">
    <div class="bg-white text-center rounded p-4 shadow-sm">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h5 class="mb-0 fw-bold text-primary">Full Activity History</h5>
        </div>
        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-dark">
                        <th scope="col">Date</th>
                        <th scope="col">User</th>
                        <th scope="col">Type</th>
                        <th scope="col">Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($all_activity_result)): ?>
                    <tr>
                        <td><?php echo date('M d, Y H:i', strtotime($row['created_at'])); ?></td>
                        <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                        <td>
                            <span class="badge <?php echo ($row['type'] == 'donation') ? 'bg-success' : 'bg-primary'; ?>">
                                <?php echo ucfirst($row['type']); ?>
                            </span>
                        </td>
                        <td>
                            <?php 
                                if($row['type'] == 'donation') {
                                    echo "Donated ₦" . number_format($row['amount'], 2);
                                } else {
                                    echo htmlspecialchars($row['message']);
                                }
                            ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
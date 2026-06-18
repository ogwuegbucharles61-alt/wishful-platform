<?php 
// 1. Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. Load layout and database connection
include "includes/header.php"; 
include "includes/navbar.php"; 
include "includes/sidebar.php"; 

// 3. Fetch Dynamic Data

// A. Calculate Total Revenue
$rev_query = "SELECT SUM(amount) AS total_revenue FROM donations";
$rev_result = mysqli_query($connection, $rev_query);
$rev_row = mysqli_fetch_assoc($rev_result);
$total_revenue = $rev_row['total_revenue'] ?? 0;

// B. Count Total Unique Donors
$user_query = "SELECT COUNT(DISTINCT donor_name) AS total_users FROM donations"; 
$user_result = mysqli_query($connection, $user_query);
$active_users = ($user_result) ? mysqli_fetch_assoc($user_result)['total_users'] : 0;

// Date Setup
date_default_timezone_set('Africa/Lagos'); 
$current_date = date("D, M jS, Y");
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="css/dashboard-styles.css">

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4" style="min-height: 120px; border-bottom: 3px solid #ffc107;">
                <i class="fa fa-calendar-check fa-3x text-warning"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">Current Date</p>
                    <h6 class="mb-0 fw-bold text-dark"><?php echo $current_date; ?></h6>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4" style="min-height: 120px; border-bottom: 3px solid #0d6efd;">
                <i class="fa fa-chart-line fa-3x text-primary"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">Total Revenue</p>
                    <h5 class="mb-0 fw-bold text-nowrap">₦<?php echo number_format($total_revenue, 0); ?></h5>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4" style="min-height: 120px; border-bottom: 3px solid #0dcaf0;">
                <i class="fa fa-clock fa-3x text-info"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">System Time</p>
                    <h4 class="mb-0 fw-bold" id="liveClock">00:00:00</h4>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4" style="min-height: 120px; border-bottom: 3px solid #198754;">
                <i class="fa fa-hand-holding-heart fa-3x text-success"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">Total Donors</p>
                    <h4 class="mb-0 fw-bold"><?php echo number_format($active_users); ?></h4>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function updateClock() {
    const now = new Date();
    // Using 24h format to keep it clean
    const timeString = now.toLocaleTimeString('en-GB', { hour12: false });
    document.getElementById('liveClock').textContent = timeString;
}
setInterval(updateClock, 1000);
updateClock();
</script>

<div class="container-fluid pt-4 px-4">
    <div class="card border-0 shadow-sm dashboard-card">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-4 px-4">
            <div>
                <h5 class="mb-1 fw-bold text-dark header-title">Recent Donations</h5>
                <div class="d-flex align-items-center">
                    <span class="badge bg-soft-success text-success p-1 me-2 live-badge" style="background-color: #e8fadf;">
                        <i class="fas fa-circle me-1" style="font-size: 8px;"></i> LIVE
                    </span>
                    <small class="text-muted fw-medium">Real-time contribution feed</small>
                </div>
            </div>
            <a href="donors.php" class="btn btn-sm btn-outline-secondary px-3 fw-bold audit-btn">
                View Full Audit
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted fw-bold small text-uppercase" style="width: 80px;">User</th>
                            <th class="py-3 text-muted fw-bold small text-uppercase">Donor Name</th>
                            <th class="py-3 text-center text-muted fw-bold small text-uppercase">Date</th>
                            <th class="pe-4 py-3 text-end text-muted fw-bold small text-uppercase">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $donation_query = "SELECT * FROM donations ORDER BY created_at DESC LIMIT 5";
                        $donation_sql = mysqli_query($connection, $donation_query);

                        if (mysqli_num_rows($donation_sql) > 0):
                            while($don_row = mysqli_fetch_assoc($donation_sql)):
                                $donor = $don_row['donor_name'] ?? 'Anonymous'; 
                                $amount = $don_row['amount'] ?? 0;
                                $raw_date = $don_row['created_at'];
                                $date = ($raw_date) ? date("M d, H:i", strtotime($raw_date)) : "Just now";
                        ?>
                            <tr class="donation-row" style="border-bottom: 1px solid #f8f9fa;">
                                <td class="ps-4">
                                    <div class="avatar-icon bg-light text-primary d-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px;">
                                        <i class="bi bi-person-heart"></i>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="text-dark fw-bold mb-0"><?php echo htmlspecialchars($donor); ?></span>
                                        <span class="text-muted small">Successful Transaction</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="text-muted small fw-medium"><?php echo $date; ?></span>
                                </td>
                                <td class="text-end pe-4">
                                    <span class="fw-bold text-success fs-6">
                                        +₦<?php echo number_format($amount); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php 
                            endwhile;
                        else: 
                        ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">No recent activity found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
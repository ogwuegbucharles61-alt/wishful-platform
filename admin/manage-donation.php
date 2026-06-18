<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php 
// 1. Simple connection
require __DIR__ . "/../config/db.php";
include "includes/header.php"; 
?>

<div class="container py-5">
    <h2>All Donations</h2>
    <p>Here is the list of people who have donated through the website.</p>

    <table border="1" cellpadding="10" style="width:100%; border-collapse: collapse; margin-top: 20px;">
        <thead style="background-color: #f4f4f4;">
            <tr>
                <th>Date</th>
                <th>Donor Name</th>
                <th>Email</th>
                <th>Amount</th>
                <th>Frequency</th>
                <th>Location</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // 2. Simple Select Query
            $query = "SELECT * FROM donations ORDER BY id DESC";
            $result = mysqli_query($connection, $query);

            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) { 
                ?>
                <tr>
                    <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
                    
                    <td>
                        <?php echo $row['donor_name']; ?>
                        <?php if($row['is_anonymous'] == 1): ?>
                            <br><small style="color: gray;">(Anonymous)</small>
                        <?php endif; ?>
                    </td>
                    
                    <td><?php echo $row['donor_email']; ?></td>
                    
                    <td><strong><?php echo $row['currency'] . " " . number_format($row['amount'], 2); ?></strong></td>
                    
                    <td><?php echo ucfirst($row['frequency']); ?></td>
                    
                    <td><?php echo strtoupper($row['location_type']); ?></td>
                    
                    <td><?php echo $row['status']; ?></td>
                    
                    <td>
                        <form action="actions/delete-donation.php" method="POST">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                            <button type="submit" onclick="return confirm('Delete this record?')">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php 
                } 
            } else {
                echo "<tr><td colspan='8' style='text-align:center;'>No donations found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include "includes/footer.php"; ?>
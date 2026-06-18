<?php
include "config/db.php";

// 1. Fetch all levels for dropdown
$all_levels_query = "SELECT id, level_title, level_content, level_image, level_features FROM levels ORDER BY id ASC";
$all_levels_result = mysqli_query($connection, $all_levels_query);

// 2. Specific level logic
$is_specific = isset($_GET['level_id']) && !empty($_GET['level_id']) && $_GET['level_id'] != '0';
if ($is_specific) {
    $level_id = (int)$_GET['level_id'];
    $query = "SELECT * FROM levels WHERE id = $level_id";
    $result = mysqli_query($connection, $query); 
    $level = mysqli_fetch_assoc($result);
}

// Fallback logic
if (!$is_specific || !$level) {
    mysqli_data_seek($all_levels_result, 0);
    $level = mysqli_fetch_assoc($all_levels_result);
    if (!$level) {
        $level = [
            'id' => 0,
            'level_title' => 'General Donation',
            'level_content' => 'Support our mission where it is needed most.',
            'level_image' => 'default.jpg',
            'level_features' => 'Flexible giving, Immediate impact'
        ];
    }
}

$current_amount = ($is_specific) ? "25000" : "";
$is_general = !$is_specific;
mysqli_data_seek($all_levels_result, 0);

include "includes/header.php";
?>

<style>
    body.donation-body {
        background-color: #050505;
        color: #ffffff;
        font-family: 'Inter', sans-serif;
    }

    .donation-page {
        padding: 120px 0 80px;
        background: radial-gradient(circle at top right, #1a0002 0%, #050505 60%);
    }

    .page-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        padding: 0 20px;
    }

    /* Left Panel - Storytelling */
    .left-panel .hero-img-wrapper {
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid rgba(104, 1, 8, 0.3);
        margin-bottom: 30px;
        position: relative;
    }

    .wish-badge {
        background: rgba(104, 1, 8, 0.1);
        border-left: 4px solid #680108;
        padding: 20px;
        border-radius: 0 15px 15px 0;
        margin: 30px 0;
    }

    .wish-badge p {
        font-style: italic;
        font-size: 1.2rem;
        margin-bottom: 10px;
        color: #eee;
    }

    .label-crimson {
        color: #680108;
        text-transform: uppercase;
        letter-spacing: 3px;
        font-weight: 800;
        font-size: 11px;
    }

    /* Right Panel - Glassmorphism Form */
    .right-panel {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 40px;
        border-radius: 30px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.5);
    }

    /* Custom styling for the Impact Choice dropdown */
.form-select {
    cursor: pointer;
    appearance: none; /* Removes default arrow to be replaced by custom one if needed */
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='rgba(255,255,255,0.5)' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
    background-repeat: no-repeat !important;
    background-position: right 0.75rem center !important;
    background-size: 16px 12px !important;
}

/* This targets the actual dropdown list (the options) */
.form-select option {
    background-color: #1a0002; /* Match your dark crimson gradient */
    color: white;
    padding: 10px;
}

/* Target the select when it's focused or active */
.form-select:focus {
    background-color: rgba(104, 1, 8, 0.2) !important;
    color: white !important;
    outline: none;
}

/* Ensure the placeholder/selected text isn't blue */
.form-select:active, .form-select:hover {
    border-color: #680108 !important;
}

    /* Selection Buttons */
    .btn-opt, .freq-btn, .amount-btn {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
        padding: 10px 15px;
        border-radius: 8px;
        transition: 0.3s;
        font-size: 0.9rem;
    }

    .btn-opt.active, .freq-btn.active, .amount-btn.active, .amount-btn:hover {
        background: #680108;
        border-color: #680108;
        box-shadow: 0 5px 15px rgba(104, 1, 8, 0.4);
    }

    .amount-options {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-top: 15px;
    }

    .submit-btn {
        width: 100%;
        background: #680108;
        color: white;
        border: none;
        padding: 18px;
        border-radius: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        transition: 0.3s;
    }

    .submit-btn:hover {
        background: #8a020a;
        transform: translateY(-2px);
    }

    @media (max-width: 992px) {
        .page-container { grid-template-columns: 1fr; }
    }
</style>

<main class="donation-page">
    <section class="page-container">

        <aside class="left-panel">
            <div class="hero-img-wrapper">
                <img src="uploads/<?php echo htmlspecialchars($level['level_image']); ?>" 
                     alt="Donation Impact" style="width: 100%; filter: brightness(0.8);">
            </div>

            <span class="label-crimson">Foundation Mission</span>
            <h1 class="display-6 fw-bold mt-2 mb-3" style="font-family: 'Plus Jakarta Sans';">
                <?php echo htmlspecialchars($level['level_title']); ?>
            </h1>
            
            <p class="text-muted" style="line-height: 1.8; font-size: 1.05rem;">
               <?php echo nl2br(htmlspecialchars($level['level_content'])); ?>
            </p>

            <blockquote class="wish-badge">
                <p>“I wish to have a play farmyard at my school.”</p>
                <footer class="text-white"><strong>Sarah, 7</strong> • Cancer survivor</footer>
            </blockquote>

            <ul class="ps-0 mt-4">
                <?php 
                $features = preg_split('/[,;\n\r]+/', $level['level_features']); 
                foreach ($features as $feature): 
                    $feature = trim($feature);
                    if (!empty($feature)): ?>
                    <li class="d-flex align-items-center mb-3">
                        <i class="bi bi-patch-check-fill me-3" style="color: #680108;"></i>
                        <span class="fw-semibold"><?php echo htmlspecialchars($feature); ?></span>
                    </li>
                <?php endif; endforeach; ?>
            </ul>
        </aside>

        <section class="right-panel">
            <header class="mb-4 text-center">
                <h3 class="fw-bold" style="letter-spacing: -0.5px;">Gift Summary</h3>
                <p class="text-muted small">Choose how you wish to impact a life today.</p>
            </header>

            <div class="form-group mb-4">
                <label class="label-crimson d-block mb-2">Impact Choice</label>
                <select class="form-select" onchange="window.location.href='?level_id=' + this.value">
                    <option value="0" <?php echo ($is_general) ? "selected" : ""; ?>>General Donation (Flexible Support)</option>
                    <?php 
                    mysqli_data_seek($all_levels_result, 0); 
                    while($opt = mysqli_fetch_assoc($all_levels_result)) {
                        $selected = (isset($_GET['level_id']) && $_GET['level_id'] == $opt['id']) ? "selected" : "";
                        echo "<option value='{$opt['id']}' $selected>{$opt['level_title']}</option>";
                    }
                    ?>
                </select>
            </div>      

            <form id="donationForm" method="POST" action="api/donate_now.php">
                <input type="hidden" name="level_id" value="<?php echo $level['id']; ?>">
                <input type="hidden" name="location_type" id="db_location" value="us">
                <input type="hidden" name="frequency" id="db_frequency" value="once">

                <div class="donor-info mb-4">
                    <label class="label-crimson d-block mb-2">Donor Identity</label>
                    <div class="row g-2">
                        <div class="col-12 mb-2"><input type="text" name="donor_name" class="form-control" placeholder="Full Name" required></div>
                        <div class="col-12"><input type="email" name="donor_email" class="form-control" placeholder="Email Address" required></div>
                    </div>
                    <div class="mt-2">
                        <label class="small text-muted"><input type="checkbox" name="is_anonymous" value="1"> Make this an anonymous gift</label>
                    </div>
                </div>

                <label class="label-crimson d-block mb-2">Frequency</label>
                <div class="d-flex gap-2 mb-4">
                    <button type="button" class="freq-btn active flex-fill" onclick="updateFrequency('once', this)">One-Time</button>
                    <button type="button" class="freq-btn flex-fill" onclick="updateFrequency('monthly', this)">Monthly Gift</button>
                </div>

                <label class="label-crimson d-block mb-2">Select Amount (NGN)</label>
                <div class="amount-options">
                    <?php 
                        $prices = [125000, 105000, 85000, 65000, 45000, 25000];
                        foreach ($prices as $price) {
                            $activeClass = ($price == 25000 && $is_specific) ? 'active' : '';
                            echo "<button type='button' class='amount-btn $activeClass' onclick='selectAmount($price, this)'>₦" . number_format($price) . "</button>";
                        }
                    ?>
                </div>

                <div class="mt-4">
    <label class="label-crimson d-block mb-2 text-center">Donation Amount (NGN)</label>
    
    <input type="number" id="amount" name="amount" value="<?php echo $current_amount; ?>" 
           min="100" required class="form-control amount-field-small text-center fw-bold mx-auto" 
           placeholder="₦ 0.00">

    <div id="generalNotice" class="text-center mt-3" style="display: <?php echo $is_general ? 'block' : 'none'; ?>; min-height: 24px;">
        <span style="color: #680108; font-size: 0.85rem; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase;">
            <i class="bi bi-info-circle-fill me-1"></i> General Mode: Any amount is welcome
        </span>
    </div>
</div>

<button type="submit" class="submit-btn mt-3">
    <i class="bi bi-shield-lock-fill me-2"></i> Donate Securely
</button>
            </form>
        </section>
    </section>
</main>

<script src="assets/js/donation.js"></script>
<?php include "includes/footer.php"; ?>
<?php 
include "includes/header.php";
$query = "SELECT * FROM about ORDER BY id ASC"; 
$result = mysqli_query($connection, $query);
?>

<style>
    body { background-color: #050505; color: #ffffff; font-family: 'Inter', sans-serif; }
    .about-hero { padding: 100px 0 60px; background: radial-gradient(circle at top right, #1a0002 0%, #050505 50%); }
    .hero-label { color: #680108; letter-spacing: 5px; font-weight: 800; font-size: 11px; text-transform: uppercase; }

    .about-card {
        background: rgba(255, 255, 255, 0.02);
        backdrop-filter: blur(10px);
        border-radius: 25px;
        overflow: hidden;
        border: 1px solid rgba(104, 1, 8, 0.2);
        transition: all 0.5s ease;
        margin-bottom: 60px;
    }

    /* Smaller Image Wrapper */
    .img-wrapper {
        position: relative;
        overflow: hidden;
        height: 350px; /* Reduced Height */
        margin: 20px; /* Internal spacing from card edges */
        border-radius: 15px;
    }

    .img-frame {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.8s ease;
        filter: brightness(0.8);
    }

    .content-box { padding: 40px 60px; }
    .section-tag { color: #680108; text-transform: uppercase; font-weight: 800; font-size: 10px; letter-spacing: 3px; margin-bottom: 10px; display: block; }
    .main-heading { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; margin-bottom: 20px; line-height: 1.2; letter-spacing: -1px; font-size: 2rem; }
    .description-text { color: rgba(255, 255, 255, 0.7); line-height: 1.7; font-size: 0.95rem; }

    .btn-wishful {
        background: #680108; color: #fff; border: none; padding: 12px 30px; border-radius: 6px;
        font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 2px; transition: 0.3s;
    }
    /* Mobile Fix for Donate/Connect Buttons */
    @media (max-width: 991px) {
        .about-card {
            margin-bottom: 30px;
            height: auto !important; /* Forces container to expand for content */
        }
        
        .content-box {
            padding: 30px 20px;
            text-align: center; /* Centers text and buttons on mobile */
        }

        .btn-wishful {
            display: inline-block !important; /* Ensures button isn't hidden */
            visibility: visible !important;
            margin: 20px auto 0;
        }

        .img-wrapper {
            height: 250px; /* Adjusts image height so it doesn't crowd the text */
        }
    }
</style>

<div class="about-hero">
    <div class="container text-center">
        <span class="hero-label d-block mb-3">Our Legacy</span>
        <h1 class="display-5 fw-bold mb-4">Architects of Change</h1>
    </div>
</div>

<div class="container pb-5">
    <?php 
    $count = 0;
    while($row = mysqli_fetch_assoc($result)): 
        if (!empty($row['about_us'])) { $current_content = $row['about_us']; $section_label = "The Collective"; }
        elseif (!empty($row['our_vision'])) { $current_content = $row['our_vision']; $section_label = "The Future"; }
        else { $current_content = $row['our_history']; $section_label = "The Roots"; }

        $is_even = ($count % 2 == 0);
        $count++;
    ?>

    <div class="about-card">
        <div class="row g-0 align-items-center <?php echo $is_even ? '' : 'flex-row-reverse'; ?>">
            
            <div class="col-lg-4">
                <div class="img-wrapper">''
                    <img src="../make_a_wish/uploads/<?php echo htmlspecialchars($row['about_image']); ?>" class="img-frame" alt="About Wishful">
                </div>
            </div>

            <div class="col-lg-8">
                <div class="content-box">
                    <span class="section-tag"><?php echo $section_label; ?></span>
                    <h2 class="main-heading"><?php echo htmlspecialchars($row['about_title']); ?></h2>
                    <div class="description-text">
                        <?php echo nl2br(htmlspecialchars($current_content)); ?>
                    </div>
                    <a href="contact.php" class="btn btn-wishful mt-4">Connect</a>
                </div>
            </div>

        </div>
    </div>

    <?php endwhile; ?>
</div>

<?php include "includes/footer.php"; ?>
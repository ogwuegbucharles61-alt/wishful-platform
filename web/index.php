<?php 
include "config/db.php"; // Ensure your DB connection is available

// Check if a search was performed
$searchTerm = isset($_GET['query']) ? mysqli_real_escape_string($connection, $_GET['query']) : '';
$isSearch = !empty($searchTerm);
?>
<?php include "includes/header.php";?>
<?php include "includes/section.php";?>

    <section id="services" class="services-area services-eight">
    <div class="section-title-five" style="padding: 60px 0; background: transparent;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-12">
                <div class="content" style="text-align: center;">
                    <h6 style="
                        color: #680108; 
                        text-transform: uppercase; 
                        letter-spacing: 4px; 
                        font-weight: 800; 
                        font-size: 12px; 
                        margin-bottom: 15px;
                        font-family: 'Inter', sans-serif;">
                        Collective Impact
                    </h6>
                    
                    <h2 style="
                        font-family: 'Plus Jakarta Sans', sans-serif; 
                        font-weight: 800; 
                        font-size: 2.8rem; 
                        color: #ffffff; 
                        letter-spacing: -0.03em; 
                        margin-bottom: 25px;
                        line-height: 1.2;">
                        Our Distinguished Partners
                    </h2>
                    
                    <p style="
                        font-family: 'Inter', sans-serif; 
                        font-size: 1.1rem; 
                        line-height: 1.8; 
                        color: #a1a1a1; 
                        font-weight: 400; 
                        max-width: 800px; 
                        margin: 0 auto;
                        letter-spacing: 0.1px;">
                        At <span style="color: #ffffff; font-weight: 600;">Wishful</span>, we unite a global network of medical professionals, educators, and visionary philanthropists. Through a model of radical transparency and collaborative innovation, we transform individual compassion into measurable, systemic change for children worldwide.
                    </p>
                    
                    <div style="
                        width: 60px; 
                        height: 3px; 
                        background: #680108; 
                        margin: 30px auto 0; 
                        border-radius: 2px;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <div class="container">
        <div class="row">
<?php
$query_donors = "SELECT * FROM donors"; 
$sql_donors = mysqli_query($connection, $query_donors);

if(!$sql_donors) {
    die("Failed to display: " . mysqli_error($connection));
}

while($row = mysqli_fetch_assoc($sql_donors)) {
    $donor_image = $row['donor_image'];
    $donor_title = $row['donor_title'];
    $donor_content = $row['donor_content'];
?>
<div class="col-lg-4 col-md-6" style="margin-bottom: 30px;">
    <div class="single-services person-card" style="
        background: #0a0a0a; 
        border: 1px solid rgba(104, 1, 8, 0.2); 
        border-radius: 20px; 
        padding: 30px; 
        height: 100%; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.4); 
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;">

        <div style="
            position: absolute; 
            top: -20px; 
            right: -20px; 
            width: 80px; 
            height: 80px; 
            background: #680108; 
            filter: blur(50px); 
            opacity: 0.2; 
            z-index: 0;">
        </div>

        <div style="position: relative; z-index: 1;">
            <div style="margin-bottom: 20px;">
                <img src="uploads/<?php echo htmlspecialchars($donor_image); ?>" 
                     alt="<?php echo htmlspecialchars($donor_title); ?>" 
                     style="
                        width: 70px; 
                        height: 70px; 
                        border-radius: 50%; 
                        border: 2px solid #680108; 
                        padding: 3px; 
                        object-fit: cover; 
                        box-shadow: 0 4px 15px rgba(104, 1, 8, 0.3);" />
            </div>

            <div class="service-content person-info">
                <h4 style="
                    color: #ffffff; 
                    font-family: 'Plus Jakarta Sans', sans-serif; 
                    font-weight: 700; 
                    font-size: 1.25rem; 
                    margin-bottom: 12px;
                    letter-spacing: -0.02em;">
                    <?php echo htmlspecialchars($donor_title); ?>
                </h4>
                
                <p style="
                    font-family: 'Inter', sans-serif; 
                    font-size: 0.95rem; 
                    line-height: 1.6; 
                    color: #a1a1a1; 
                    font-weight: 400; 
                    font-style: italic;
                    letter-spacing: 0.1px;
                    position: relative;
                    padding-left: 15px;
                    border-left: 2px solid rgba(104, 1, 8, 0.5);"> 
                    "<?php echo htmlspecialchars($donor_content); ?>"
                </p>
            </div>

            <div style="
                margin-top: 20px; 
                font-size: 10px; 
                text-transform: uppercase; 
                letter-spacing: 1.5px; 
                color: #680108; 
                font-weight: 800;
                font-family: 'Inter', sans-serif;">
                Verified Supporter ✧
            </div>
        </div>
    </div>
</div>
<?php } ?>
        </div>
    </div>
</section>

    <section id="pricing" class="pricing-area pricing-fourteen">
        <div class="section-title-five">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="content">
                            <h6>Our Support Levels </h6>
                            <h2 class="fw-bold">Join Our Mission</h2>
                           <p style="font-family: 'Arial', sans-serif; font-size: 1.05rem; line-height: 1.7; color: #2c3e50; font-weight: 500; letter-spacing: 0.3px;"> 
                             Discover meaningful ways to support children facing critical challenges. From individual donations to corporate partnerships, we offer flexible options to match your commitment to making wishes come true.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

<div class="container">
    <div class="row">
        <?php 
        $query_levels = "SELECT * FROM levels";
        $sql_levels = mysqli_query($connection, $query_levels);
        if(!$sql_levels) {
            die("Failed to fetch from db: " . mysqli_error($connection));
        }
        while($row = mysqli_fetch_assoc($sql_levels)) {
            $level_title = $row['level_title'];
            $level_content = $row['level_content'];
            $level_image = $row['level_image'];
            $level_features = $row['level_features'];
        ?><div class="col-lg-4 col-md-6 col-12" style="margin-bottom: 30px;">
    <div class="pricing-style-fourteen" style="
        background: #0a0a0a; 
        border: 1px solid rgba(104, 1, 8, 0.4); 
        border-radius: 24px; 
        padding: 25px; 
        box-shadow: 0 15px 35px rgba(0,0,0,0.6); 
        height: 100%; 
        display: flex; 
        flex-direction: column; 
        transition: transform 0.3s ease;
        font-family: 'Inter', sans-serif;">

        <div style="display: flex; justify-content: flex-start; margin-bottom: 20px;">
            <span style="
                background-color: #680108; 
                color: white; 
                font-size: 10px; 
                font-weight: 700; 
                letter-spacing: 2px; 
                text-transform: uppercase; 
                padding: 6px 16px; 
                border-radius: 50px;">
                <?php echo htmlspecialchars($level_title); ?>
            </span>
        </div>

        <div class="table-head" style="
            position: relative; 
            min-height: 220px; 
            background-image: url('uploads/<?php echo htmlspecialchars($level_image); ?>'); 
            background-size: cover; 
            background-position: center; 
            border-radius: 18px; 
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.05);">
            
            <div style="
                position: absolute; 
                top: 0; 
                left: 0; 
                right: 0; 
                bottom: 0; 
                background: linear-gradient(to bottom, rgba(0,0,0,0) 20%, rgba(0,0,0,0.9) 100%);">
            </div>

            <div style="position: absolute; bottom: 0; left: 0; padding: 20px; z-index: 1;">
                <p style="
                    color: #ffffff; 
                    font-size: 13px; 
                    margin: 0; 
                    opacity: 0.9; 
                    line-height: 1.5; 
                    font-family: 'Inter', sans-serif;">
                    <?php echo htmlspecialchars($level_content); ?>
                </p>
            </div>
        </div>

        <div class="table-content" style="flex-grow: 1; margin-top: 15px;">
            <ul class="table-list" style="list-style: none; padding: 0; margin: 0;">
                <?php
                $features = explode("\n", $level_features);
                foreach($features as $feature) {
                    $feature = trim($feature);
                    if(!empty($feature)) {
                ?>
                <li style="display: flex; align-items: flex-start; margin-bottom: 12px;">
                    <i class="bi bi-shield-check" style="color: #680108; margin-right: 12px; font-size: 16px; margin-top: 2px;"></i>
                    <span style="
                        font-weight: 400; 
                        color: #dfdfdf; 
                        font-size: 14px; 
                        letter-spacing: 0.2px;">
                        <?php echo htmlspecialchars($feature); ?>
                    </span>
                </li>
                <?php } } ?>
            </ul>
        </div>

        <div style="margin-top: 25px;">
            <a href="donate-now.php?level_id=<?php echo $row['id']; ?>" class="mission-btn">
                Join the Mission
            </a>
        </div>
    </div>      
</div>
        <?php } ?>
    </div>
</div>
</section>

<section id="call-action" class="call-action" style="padding: 100px 0; background: transparent; position: relative; overflow: hidden;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 400px; height: 400px; background: #680108; filter: blur(150px); opacity: 0.15; z-index: 0;"></div>

    <div class="container" style="position: relative; z-index: 1;">
        <div class="row justify-content-center text-center">
            <div class="col-xxl-7 col-xl-8 col-lg-10">
                <div class="inner-content" style="
                    background: rgba(255, 255, 255, 0.03); 
                    backdrop-filter: blur(10px); 
                    padding: 60px 40px; 
                    border-radius: 30px; 
                    border: 1px solid rgba(104, 1, 8, 0.2);
                    box-shadow: 0 25px 50px rgba(0,0,0,0.3);">
                    
                    <span style="
                        display: block; 
                        text-transform: uppercase; 
                        letter-spacing: 5px; 
                        color: #680108; 
                        font-weight: 800; 
                        font-size: 11px; 
                        margin-bottom: 20px;
                        font-family: 'Inter', sans-serif;">
                        The Final Step
                    </span>

                    <h2 style="
                        font-family: 'Plus Jakarta Sans', sans-serif; 
                        font-weight: 800; 
                        font-size: clamp(2rem, 5vw, 3.2rem); 
                        line-height: 1.1; 
                        color: #ffffff; 
                        margin-bottom: 25px;
                        letter-spacing: -0.03em;">
                        Legacy is built through <br /> 
                        <span style="color: #680108; font-style: italic; font-family: 'Cormorant Garamond', serif; font-weight: 600;">Calculated Compassion.</span>
                    </h2>

                    <p style="
                        font-family: 'Inter', sans-serif; 
                        font-size: 1.1rem; 
                        line-height: 1.7; 
                        color: #a1a1a1; 
                        max-width: 600px; 
                        margin: 0 auto 40px;
                        font-weight: 400;">
                        Join an elite global network of benefactors dedicated to systemic change. Together, we bridge the gap between human potential and limited resources.
                    </p>

                    <div class="light-rounded-buttons">
                        <a href="get_started.php" class="btn-commence">
                            Commence Support <i class="bi bi-arrow-right-short ms-1"></i>
                        </a>
                    </div>
                                        
                    <div style="margin-top: 25px;">
                        <span style="color: rgba(255,255,255,0.4); font-size: 12px; font-family: 'Inter', sans-serif; letter-spacing: 1px;">
                            Trusted by 12,000+ Global Partners
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    <div id="blog" class="latest-news-area section">
    

    <section class="container my-5">
        <div class="row">
            <?php 
            // FIXED: Search logic added to the query
            if ($isSearch) {
                $blog_query = "SELECT * FROM blog WHERE blog_title LIKE '%$searchTerm%' OR blog_content LIKE '%$searchTerm%' ORDER BY id DESC";
                echo "<div class='col-12 mb-4'><h3>Results for: '".htmlspecialchars($searchTerm)."'</h3><a href='index.php#blog' class='btn btn-sm btn-outline-secondary'>Clear Search</a></div>";
            } else {
                $blog_query = "SELECT * FROM blog ORDER BY id DESC LIMIT 3";
            }

            $sql_blog = mysqli_query($connection, $blog_query);

            if(mysqli_num_rows($sql_blog) > 0) {
                while($row = mysqli_fetch_assoc($sql_blog)){
                    $id = $row['id'];
                    $blog_author = $row['blog_author'];
                    $author_image = $row['author_image'];
                    $blog_title = $row['blog_title'];
                    $blog_image = $row['blog_image'];
                    $blog_content = $row['blog_content'];
            ?>
            <div class="col-lg-4 col-md-6 col-12 mb-4">
    <div class="blog-card h-100" style="
        background: #0a0a0a; 
        border: 1px solid rgba(104, 1, 8, 0.2); 
        border-radius: 20px; 
        overflow: hidden; 
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        display: flex;
        flex-direction: column;">
        
        <div class="image-container" style="position: relative; overflow: hidden;">
            <a href="single-blog.php?id=<?php echo $id; ?>" style="display: block;">
                <img src="uploads/<?php echo htmlspecialchars(basename($blog_image)); ?>" 
                     alt="blog" 
                     style="width: 100%; height: 260px; object-fit: cover; display: block; filter: brightness(0.8) contrast(1.1); transition: 0.5s ease;"
                     onmouseover="this.style.filter='brightness(1) contrast(1.05)';"
                     onmouseout="this.style.filter='brightness(0.8) contrast(1.1)';" />
            </a>
            
            <div class="meta-details d-flex align-items-center" style="
                position: absolute; 
                bottom: 15px; 
                left: 15px; 
                background: rgba(104, 1, 8, 0.85); 
                backdrop-filter: blur(8px);
                padding: 4px 14px 4px 4px; 
                border-radius: 50px; 
                color: white;
                border: 1px solid rgba(255,255,255,0.1);">
                <img src="uploads/<?php echo htmlspecialchars(basename($author_image)); ?>" 
                     alt="Author" 
                     style="width: 28px; height: 28px; border-radius: 50%; object-fit: cover; border: 1.5px solid white;">
                <span class="ms-2" style="font-family: 'Inter', sans-serif; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">
                    <?php echo htmlspecialchars($blog_author); ?>
                </span>
            </div>
        </div>

        <div class="blog-content p-4" style="flex-grow: 1; display: flex; flex-direction: column;">
            <h3 style="
                font-family: 'Plus Jakarta Sans', sans-serif; 
                font-size: 1.25rem; 
                font-weight: 800; 
                color: #ffffff; 
                margin-bottom: 12px; 
                line-height: 1.3;
                letter-spacing: -0.02em;">
                <?php echo htmlspecialchars($blog_title); ?>
            </h3>
            
            <p style="
                font-family: 'Inter', sans-serif; 
                color: #a1a1a1; 
                font-size: 0.9rem; 
                line-height: 1.6; 
                margin-bottom: 20px;
                flex-grow: 1;">
                <?php echo substr(htmlspecialchars($blog_content), 0, 100) . '...'; ?>
            </p>
            
            <a href="single-blog.php?id=<?php echo $id; ?>" class="read-article-link">
                Read Article <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</div>
            <?php } 
            } else {
                echo "<div class='col-12 text-center'><p>No stories found matching your search.</p></div>";
            } ?>
        </div> 
    </section>
</div>

<?php include "includes/footer.php"?>
<section id="hero-area" class="header-area header-eight mt-5 pt-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-12 col-12">
                <div class="header-content pe-lg-4">
                    <div class="hero-main-box">
                        
                        <h4 class="hero-tagline" style="font-style: italic; font-family: 'Cormorant Garamond', serif; font-weight: 600;">
                            Where Wishes Find Their Way to Reality
                        </h4>
                        
                        <div class="hero-decorative-badge">
                            ✦ Every Star Holds a Wish ✦
                        </div>
                        
                        <blockquote class="hero-featured-quote">
                            "...Sometimes the smallest wish, whispered in hope, becomes the greatest reality."
                        </blockquote>

                        <div class="hero-action-buttons">
                            <a href="donate-now.php" class="btn btn-primary primary-btn rounded-pill px-5">Get Started</a>
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-12">
    <div class="header-image-container">
        <div class="header-image">
            <img src="assets/images/kids.png" alt="Kids" class="img-fluid" />
        </div>
    </div>
</div>
        </div>
    </div>
</section>

<section class="about-area about-five py-5 mt-5">
    <div class="container">
        <?php
            $query = "SELECT * FROM wishful LIMIT 1";
            $sql = mysqli_query($connection, $query);
            if(!$sql) { die("Failed to fetch from database".mysqli_error($connection)); }
            
            while($row = mysqli_fetch_assoc($sql)) {
                $title = $row['title'];
                $image = $row['image'];
                $content = $row['content']; 
                $vision_content = $row['vision_content']; 
                $history_content = $row['history_content'];
        ?><div class="row align-items-center" style="padding: 80px 0; background: transparent;">
    <div class="col-lg-6 col-12">
        <div class="about-image-wrapper" style="position: relative; padding: 20px; display: flex; justify-content: center;">
            <div style="position: absolute; width: 60%; height: 60%; background: #680108; filter: blur(100px); opacity: 0.2; z-index: 0;"></div>
            
            <div style="
                position: relative; 
                z-index: 1; 
                width: 100%; 
                max-width: 500px; 
                aspect-ratio: 1/1; 
                overflow: hidden; 
                /* Architectural Quatrefoil Shape */
                clip-path: polygon(50% 0%, 80% 10%, 100% 35%, 100% 65%, 80% 90%, 50% 100%, 20% 90%, 0% 65%, 0% 35%, 20% 10%);
                border: 1px solid rgba(104, 1, 8, 0.3);">
                
                <img src="../admin/images/<?= htmlspecialchars($image) ?>" 
                     alt="Our Story" 
                     style="width: 100%; height: 100%; object-fit: cover; filter: grayscale(20%) brightness(0.9);">
            </div>
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="about-five-content ps-lg-5">
            <h5 class="about-small-title" style="
                font-family: 'Inter', sans-serif; 
                color: #680108; 
                letter-spacing: 5px; 
                font-weight: 800; 
                font-size: 11px; 
                text-transform: uppercase; 
                margin-bottom: 15px;">
                Our Philosophy
            </h5>
            
            <h2 class="about-main-title" style="
                font-family: 'Plus Jakarta Sans', sans-serif; 
                font-weight: 800; 
                font-size: 2.5rem; 
                color: #ffffff; 
                letter-spacing: -0.03em; 
                margin-bottom: 30px; 
                line-height: 1.2;">
                <?php echo $title ?>
            </h2>
            
            <div class="about-five-tab">
                <nav>
                    <div class="nav nav-tabs modern-tabs" id="nav-tab" role="tablist" style="border: none; gap: 10px; margin-bottom: 25px;">
                        <?php 
                        $tabs = [
                            ['id' => 'who', 'label' => 'The Mission', 'active' => 'active'],
                            ['id' => 'vision', 'label' => 'The Vision', 'active' => ''],
                            ['id' => 'history', 'label' => 'The Legacy', 'active' => '']
                        ];
                        foreach($tabs as $tab): 
                        ?>
                        <button class="nav-link <?= $tab['active'] ?>" 
                                id="nav-<?= $tab['id'] ?>-tab" 
                                data-bs-toggle="tab" 
                                data-bs-target="#nav-<?= $tab['id'] ?>" 
                                type="button" 
                                role="tab" 
                                style="
                                    background: <?= $tab['active'] ? '#680108' : 'rgba(255,255,255,0.03)' ?>; 
                                    color: #ffffff; 
                                    border: 1px solid <?= $tab['active'] ? '#680108' : 'rgba(104, 1, 8, 0.2)' ?>; 
                                    border-radius: 8px; 
                                    padding: 10px 20px; 
                                    font-family: 'Inter', sans-serif; 
                                    font-weight: 700; 
                                    font-size: 12px; 
                                    text-transform: uppercase; 
                                    letter-spacing: 1px; 
                                    transition: 0.3s;">
                            <?= $tab['label'] ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </nav>

                <div class="tab-content modern-tab-body" id="nav-tabContent">
                    <div class="tab-pane fade show active" id="nav-who" role="tabpanel" style="
                        font-family: 'Inter', sans-serif; 
                        color: #a1a1a1; 
                        font-size: 1rem; 
                        line-height: 1.8; 
                        border-left: 2px solid #680108; 
                        padding-left: 25px;">
                        <?php echo nl2br(htmlspecialchars($content)); ?>
                    </div>
                    
                    <div class="tab-pane fade" id="nav-vision" role="tabpanel" style="
                        font-family: 'Inter', sans-serif; 
                        color: #a1a1a1; 
                        font-size: 1rem; 
                        line-height: 1.8; 
                        border-left: 2px solid #680108; 
                        padding-left: 25px;">
                        <?php echo nl2br(htmlspecialchars($vision_content)); ?>
                    </div>
                    
                    <div class="tab-pane fade" id="nav-history" role="tabpanel" style="
                        font-family: 'Inter', sans-serif; 
                        color: #a1a1a1; 
                        font-size: 1rem; 
                        line-height: 1.8; 
                        border-left: 2px solid #680108; 
                        padding-left: 25px;">
                        <?php echo nl2br(htmlspecialchars($history_content)); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
        <?php } ?>
    </div>
</section>
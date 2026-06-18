<?php include "includes/header.php"; ?>



<main class="py-5">
    <div class="container">
        <?php 
        if(isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            // Using prepared statements for security
            $query = "SELECT * FROM blog WHERE id = ?";
            $stmt = mysqli_prepare($connection, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if($row = mysqli_fetch_assoc($result)) {
                $blog_author = $row['blog_author'];
                $author_image = $row['author_image'];
                $blog_image = $row['blog_image'];
                $blog_title = $row['blog_title'];
                $blog_content = $row['blog_content'];
                $created_date = isset($row['created_at']) ? date('F j, Y', strtotime($row['created_at'])) : date('F j, Y');
        ?>
        
        <div class="row">
            <div class="col-lg-8 col-md-12">
                <article class="blog-post">
                    <img src="../make_a_wish/uploads/<?php echo htmlspecialchars(basename($blog_image)); ?>" 
                         alt="<?php echo htmlspecialchars($blog_title); ?>" 
                         class="post-image img-fluid">
                    
                    <div class="post-content">
                        <div class="post-meta">
                            <span><i class="bi bi-calendar3"></i> <?php echo $created_date; ?></span>
                            <span><i class="bi bi-person-circle"></i> By <?php echo htmlspecialchars($blog_author); ?></span>
                            <span><i class="bi bi-clock"></i> 5 min read</span>
                        </div>
                        
                        <h1 class="post-title"><?php echo htmlspecialchars($blog_title); ?></h1>
                        
                        <div class="post-body">
                            <?php echo nl2br(htmlspecialchars($blog_content)); ?>
                        </div>

                        <div class="author-box d-flex align-items-center p-4 mt-5 bg-light rounded shadow-sm">
                            <img src="../make_a_wish/uploads/<?php echo htmlspecialchars(basename($author_image)); ?>" 
                                 alt="Author" class="rounded-circle me-3" style="width: 60px; height: 60px; object-fit: cover;">
                            <div>
                                <h4 class="mb-0 h6"><?php echo htmlspecialchars($blog_author); ?></h4>
                                <p class="mb-0 small text-muted">Contributing writer sharing tech and life lessons.</p>
                            </div>
                        </div>

                        <div class="donate-section">
                            <div class="donate-icon mb-3" style="font-size: 2rem; color: #fff;">
                                <i class="bi bi-heart-fill"></i>
                            </div>
                            <h2 class="donate-title">Make a Difference Today</h2>
                            <p class="donate-text">Your generous donation can help make this wish come true. Every contribution brings us one step closer to creating lasting impact.</p>
                            
                            <a href="donate-now.php?room_id=<?php echo $id; ?>" class="donate-btn">
                                <i class="bi bi-gift-fill"></i> Donate Now
                            </a>
                        </div>
                        
                    </div>
                </article>
            </div>

            <aside class="col-lg-4 col-md-12 mt-5 mt-lg-0">
                <div class="sidebar">
                    <section class="similar-stories">
                        <h3 class="section-title">Similar Stories</h3>
                        
                        <div class="story-card">
                            <img src="assets/images/hearts.png" class="story-img" alt="Case">
                            <div class="story-content">
                                <a href="#" class="story-link">
                                    <h4>Community Support Goals</h4>
                                    <p>How we are helping local schools.</p>
                                </a>
                            </div>
                        </div>
                        </section>
                    
                    <section class="newsletter shadow-sm">
                        <h3 class="section-title">Stay Updated</h3>
                        <p class="small">Subscribe to receive the latest news and conservation tips.</p>
                        <form id="newsletterForm">
                            <input type="email" class="newsletter-input" placeholder="Your email address" required>
                            <button type="submit" class="newsletter-btn">Subscribe</button>
                        </form>
                    </section>
                </div>
            </aside>
        </div>

        <?php 
            } else {
                echo '<div class="alert alert-warning text-center">Blog post not found.</div>';
            }
        } else {
            echo '<div class="alert alert-danger text-center">Invalid Request.</div>';
        }
        ?>
    </div>
</main>

<?php include "includes/footer.php"; ?>
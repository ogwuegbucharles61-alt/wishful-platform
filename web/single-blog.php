<?php include "includes/header.php"; ?>
<link rel="stylesheet" href="assets/css/style.css">

<main class="py-5">
    <div class="container">
        <?php 
        // 1. SMART ID LOGIC
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
        } else {
            $latest_post_query = "SELECT id FROM blog ORDER BY id DESC LIMIT 1";
            $latest_post_result = mysqli_query($connection, $latest_post_query);
            $latest_post_row = mysqli_fetch_assoc($latest_post_result);
            $id = $latest_post_row ? (int)$latest_post_row['id'] : 0;
        }

        if ($id > 0) {
            // 2. FETCH BLOG CONTENT
            $query = "SELECT * FROM blog WHERE id = ?";
            $stmt = mysqli_prepare($connection, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if ($row = mysqli_fetch_assoc($result)) {
                $blog_author    = $row['blog_author'];
                $author_image   = $row['author_image'];
                $blog_image     = $row['blog_image'];
                $blog_title     = $row['blog_title'];
                $blog_content   = $row['blog_content'];
                $read_time      = $row['read_time']; 

                $support         = $row['support'];
                $support_content = $row['support_content'];
                
                $publish_date = isset($row['published_at']) ? date('F j, Y', strtotime($row['published_at'])) : "Date not set";
        ?>
                <div class="row">
                    <div class="col-lg-8 col-md-12">
                        <article class="blog-post">
                            <img src="uploads/<?php echo htmlspecialchars(basename($blog_image)); ?>" 
                                 alt="<?php echo htmlspecialchars($blog_title); ?>" 
                                 class="img-fluid rounded mb-4" 
                                 style="width: 100%; max-height: 500px; object-fit: cover; margin-bottom: 20px;">
                            
                            <div class="post-content">
                                <div class="post-meta mb-3 text-muted">
                                    <span class="me-3"><i class="bi bi-calendar"></i> <?php echo $publish_date; ?></span>
                                    <span class="me-3"><i class="bi bi-clock"></i> <?php echo htmlspecialchars($read_time); ?> min read</span>
                                    <span><i class="bi bi-person"></i> <?php echo htmlspecialchars($blog_author); ?></span>
                                </div>
                                
                                <h2 class="post-title mb-4"><?php echo htmlspecialchars($blog_title); ?></h2>
                                
                                <div class="post-body" style="line-height: 1.8; font-size: 1.1rem;">
                                    <?php echo nl2br(htmlspecialchars($blog_content)); ?>
                                </div>

                                <div class="donate-section p-4 border-start border-4 border-primary mt-5">
                                    <h4 class="donate-title"><?php echo htmlspecialchars($support); ?></h4>
                                    <p class="mt-3"><?php echo nl2br(htmlspecialchars($support_content)); ?></p>
                                    <a class="btn btn-primary d-none d-lg-inline-block" href="donate-now.php">
                                        <i class="bi bi-heart-fill me-2"></i> Donate Now
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>

                    <aside class="col-lg-4 col-md-12 mt-5 mt-lg-0">
                        <div class="sidebar-wrapper ps-lg-4">
                            
                            <div class="search-widget mb-5">
                                <h5 class="mb-3 border-bottom pb-2">Search Stories</h5>
                                <form action="index.php#blog" method="GET">
                                    <div class="input-group">
                                        <input type="text" name="query" class="form-control" placeholder="Search stories..." required>
                                        <button class="btn btn-primary shadow-sm" type="submit" style="background-color: #1E5FD8;">
                                            <i class="bi bi-search"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <h3 class="h5 mb-4 border-bottom pb-2">Similar Stories</h3>
                            
                            <?php 
                                $side_query = "SELECT * FROM blog WHERE id != $id ORDER BY id DESC LIMIT 4";
                                $side_sql = mysqli_query($connection, $side_query);
                                while ($side_row = mysqli_fetch_assoc($side_sql)) { 
                            ?>
                            <div class="d-flex mb-4">
                                <img src="uploads/<?php echo htmlspecialchars(basename($side_row['blog_image'])); ?>" 
                                     class="rounded me-3" 
                                     style="width: 80px; height: 80px; object-fit: cover;">
                                <div>
                                    <h6 class="mb-1">
                                        <a href="single-blog.php?id=<?php echo $side_row['id']; ?>" class="text-decoration-none text-dark fw-bold">
                                            <?php echo htmlspecialchars($side_row['blog_title']); ?>
                                        </a>
                                    </h6>
                                    <small class="text-muted">By <?php echo htmlspecialchars($side_row['blog_author']); ?></small>
                                </div>
                            </div>
                            <?php } ?>

                           <div class="newsletter-box p-4 bg-light text-dark rounded mt-5 border">
                            <h3 class="h5" style="color: black;">Stay Updated</h3>
                            <p class="small" style="color: black;">Subscribe to our newsletter today.</p>
                            <form id="newsletterForm" class="mt-3">
                                <input type="email" name="email" class="form-control mb-2" placeholder="Email address" required>
                                
                                <button type="submit" id="subBtn" class="btn btn-newsletter w-100 fw-bold">Subscribe</button>
                                
                                <div id="newsletterStatus" class="mt-2 small fw-bold" style="display:none; color: black;"></div>
                            </form>
                        </div>
                        </div>
                    </aside>
                </div> 
        <?php 
            } else {
                echo '<div class="alert alert-warning text-center mt-5">Blog post not found.</div>';
            }
        } else {
            echo '<div class="alert alert-info text-center mt-5">No blog posts available yet. Check back soon!</div>';
        }
        ?>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="assets/js/newsletter.js"></script>

<?php include "includes/footer.php"; ?>
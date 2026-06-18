<?php include "config/db.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    
    <title>Wishful | Making the World Better for people</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="assets/css/navigation.css">
</head>
<body>

<section class="navbar-area navbar-nine">
    <div class="container">
        <nav class="navbar navbar-expand-lg align-items-center">
    <a class="navbar-brand" href="./"
   style="
     font-style: italic;
     font-family: 'Cormorant Garamond', serif;
     font-weight: 600;
     font-size: 1.7rem;
     letter-spacing: 0.6px;
     color: #ffffff;
     text-decoration: none;
     display: flex;
     align-items: center;
     gap: 6px;
   ">

   <i class="bi bi-cross"
      style="
        font-size: 1.1rem;
        color: #ffcc70;
        margin-right: 4px;
      "></i>

   Wish<span style="color:#ffcc70;">ful</span>

</a>

<button class="navbar-toggler" type="button"
    data-bs-toggle="collapse"
    data-bs-target="#navbarMenu"
    aria-controls="navbarMenu"
    aria-expanded="false"
    aria-label="Toggle navigation"
    style="
        border: none;
        background: transparent;
        padding: 0;
        box-shadow: none;
        outline: none;
    ">
    <i class="bi bi-list fs-2" style="color:#ffffff;"></i>
</button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-0 me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about-us.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="single-blog.php">Wishful Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
                </ul>

                <div class="d-flex align-items-center">
                    <a class="btn btn-primary d-none d-lg-inline-block" href="donate-now.php">
                        <i class="bi bi-heart-fill me-2"></i> Donate Now
                    </a>

                </div>
            </div>

        </nav>
    </div>
</section>

<div class="sidebar-left">
    <div class="sidebar-close">
        <a class="close" href="javascript:void(0)">
            <i class="bi bi-x-circle-fill"></i>
        </a>
    </div>

    <div class="sidebar-content">
        <div class="sidebar-intro mb-5">
            <h4 class="fw-bold text-white">Wishful Purpose</h4>
            <p class="text-white-50">Helping real communities through transparent generosity.</p>
        </div>

        <div class="sidebar-menu">
            <h6 class="text-uppercase text-white-50 small fw-bold mb-3">Explore</h6>
            <ul class="list-unstyled">
                <li><a href="index.php" class="nav-link text-white py-2">Home</a></li>
                <li><a href="about-us.php" class="nav-link text-white py-2">Our Mission</a></li>
                <li><a href="donate-now.php" class="nav-link text-white py-2">Support a Cause</a></li>
                <li><a href="contact.php" class="nav-link text-white py-2">Get in Touch</a></li>
            </ul>
        </div>
    </div>
</div>

<div class="overlay-left"></div>
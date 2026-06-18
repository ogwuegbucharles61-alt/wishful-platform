<?php include "includes/header.php";?>

<style>
    /* Page Background */
    body { background-color: #050505; color: #ffffff; font-family: 'Inter', sans-serif; }

    /* Contact Section Styling */
    .contact-section {
        background: radial-gradient(circle at bottom left, #1a0002 0%, #050505 40%);
        padding-top: 120px;
        padding-bottom: 100px;
    }

    /* Glassmorphism Wrappers */
    .contact-item-wrapper, .contact-form-wrapper {
        background: rgba(255, 255, 255, 0.03) !important;
        backdrop-filter: blur(15px);
        border: 1px solid rgba(104, 1, 8, 0.2) !important;
        transition: 0.4s ease;
    }

    /* Target Labels & Titles - Crimson Red */
    .label-red {
        color: #680108 !important;
        text-transform: uppercase;
        font-weight: 800;
        letter-spacing: 2px;
        font-size: 11px;
    }

    /* The Description Write-up under the main title */
    .form-description {
        color: rgba(104, 1, 8, 0.8) !important; /* Red-tinted description */
        font-size: 0.95rem;
    }

    /* Icon Styling */
    .contact-icon {
        background-color: #680108 !important;
        color: #fff !important;
        box-shadow: 0 0 15px rgba(104, 1, 8, 0.4);
    }

    /* Form Inputs Styling */
    .form-control {
        background-color: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: white !important;
        transition: 0.3s;
    }

    .form-control:focus {
        background-color: rgba(255, 255, 255, 0.08) !important;
        border-color: #680108 !important;
        box-shadow: none !important;
    }

    /* Main Button */
    .btn-wishful-lg {
        background: #680108;
        border: none;
        color: white;
        padding: 15px 40px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        transition: 0.3s;
    }

    .btn-wishful-lg:hover {
        background: #8a020a;
        box-shadow: 0 0 25px rgba(104, 1, 8, 0.5);
    }
</style>

<section id="contact" class="contact-section">
    <div class="container">
        <div class="row">
            
            <div class="col-xl-4 col-lg-5">
                <div class="contact-item-wrapper p-5 rounded-4 shadow-lg">
                    
                    <div class="contact-item mb-5 d-flex align-items-center">
                        <div class="contact-icon rounded-circle d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; min-width: 55px;">
                            <i class="bi bi-envelope-at fs-5"></i>
                        </div>
                        <div class="contact-content ms-4">
                            <h6 class="label-red mb-1">Email Us</h6>
                            <p class="mb-0 fw-bold">appwishful@gmail.com</p>
                        </div>
                    </div>

                    <div class="contact-item mb-5 d-flex align-items-center">
                        <div class="contact-icon rounded-circle d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; min-width: 55px;">
                            <i class="bi bi-geo-alt fs-5"></i>
                        </div>
                        <div class="contact-content ms-4">
                            <h6 class="label-red mb-1">Our Address</h6>
                            <p class="mb-0 fw-bold">175 5th Ave, Lagos express, Nig</p>
                        </div>
                    </div>

                    <div class="contact-item mb-5 d-flex align-items-center">
                        <div class="contact-icon rounded-circle d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; min-width: 55px;">
                            <i class="bi bi-clock fs-5"></i>
                        </div>
                        <div class="contact-content ms-4">
                            <h6 class="label-red mb-1">Schedule</h6>
                            <p class="mb-0 fw-bold">Open 24/7 for support</p>
                        </div>
                    </div>

                    <hr class="my-5 border-white opacity-10">

                    <div class="social-wrapper">
                        <h6 class="label-red mb-4">Connect Globally</h6>
                        <div class="d-flex gap-3">
                            <a href="#" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; border-color: rgba(255,255,255,0.2);">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="#" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; border-color: rgba(255,255,255,0.2);">
                               <i class="bi bi-twitter-x"></i>
                            </a>
                            <a href="#" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; border-color: rgba(255,255,255,0.2);">
                                <i class="bi bi-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-8 col-lg-7 mt-5 mt-lg-0">
                <div class="contact-form-wrapper p-5 rounded-4 shadow-lg">
                    <h2 class="fw-bold mb-2" style="letter-spacing: -1px;">Send Us a Message</h2>
                    <p class="form-description mb-5">Your input drives our mission. Reach out, and let's create change together.</p>
                    
                    <form id="contactForm">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label label-red">Your Name</label>
                                <input type="text" name="name" class="form-control p-3 shadow-none" placeholder="Enter full name" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label label-red">Your Email</label>
                                <input type="email" name="email" class="form-control p-3 shadow-none" placeholder="email@example.com" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label label-red">Subject</label>
                            <input type="text" name="subject" class="form-control p-3 shadow-none" placeholder="Topic of discussion" required>
                        </div>

                        <div class="mb-5">
                            <label class="form-label label-red">Message</label>
                            <textarea name="message" class="form-control p-3 shadow-none" rows="5" placeholder="How can we help you?" required></textarea>
                        </div>

                        <button type="submit" id="contactBtn" class="btn btn-wishful-lg rounded-pill d-flex align-items-center gap-3">
                            <span>Initiate Contact</span>
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="assets/js/contact.js"></script>

<?php include "includes/footer.php";?>
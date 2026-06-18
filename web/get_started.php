<?php include "includes/header.php";?>

<style>
    /* WISHFUL 2026 MATURED DARK THEME */
    body {
        background-color: #050505;
        color: #ffffff;
    }

    .get-started-section {
        padding: 120px 0 80px;
        background: radial-gradient(circle at top right, #1a0002 0%, #050505 60%);
        min-height: 100vh;
    }

    /* GLASSMORPHISM CARD */
    .glass-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 30px;
        padding: 50px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
    }

    .label-crimson {
        color: #680108;
        text-transform: uppercase;
        letter-spacing: 3px;
        font-weight: 800;
        font-size: 12px;
        display: block;
        margin-bottom: 10px;
    }

    /* INPUT STYLING */
    .form-control, .form-select {
        background: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: white !important;
        padding: 15px 20px;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #680108 !important;
        background: rgba(255, 255, 255, 0.08) !important;
        box-shadow: 0 0 15px rgba(104, 1, 8, 0.2);
        outline: none;
    }

    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }

    /* CUSTOM SELECT ARROW */
    select.form-control {
        appearance: none;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='white' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: right 1rem center !important;
        background-size: 16px 12px !important;
    }

    /* SUBMIT BUTTON */
    .primarys-btn {
        background: #680108;
        color: white;
        border: none;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        transition: all 0.4s ease;
        box-shadow: 0 10px 20px rgba(104, 1, 8, 0.3);
    }

    .primary-btn:hover {
        background: #8a020a;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(104, 1, 8, 0.5);
    }

    /* CHECKBOX */
    .form-check-input {
        background-color: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .form-check-input:checked {
        background-color: #680108;
        border-color: #680108;
    }

    .form-check-label a {
        color: #680108;
        text-decoration: none;
        font-weight: 600;
    }

    .alert-success {
        background-color: #680108;
        color: white;
        border: none;
        border-radius: 12px;
    }

    @media (max-width: 768px) {
        .glass-card { padding: 30px 20px; }
    }
</style>

<div class="get-started-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> 
                        Thank you! Your information has been submitted successfully.
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="glass-card">
                    <div class="text-center mb-5">
                        <span class="label-crimson">Get Started</span>
                        <h2 class="display-5 fw-bold" style="font-family: 'Plus Jakarta Sans';">Ready to Make a Difference?</h2>
                        <p class="text-white-50 mt-3">
                            Join our mission. Fill in your details and register today.
                        </p>
                    </div>

                    <form action="api/get_started.php" method="post">
                        <div class="row g-4">

                            <div class="col-md-6">
                                <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
                            </div>

                            <div class="col-md-6">
                                <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
                            </div>

                            <div class="col-md-6">
                                <input type="email" name="email_address" class="form-control" placeholder="Email Address" required>
                            </div>

                            <div class="col-md-6">
                                <input type="text" name="phone_number" class="form-control" placeholder="Phone Number" required>
                            </div>

                            <div class="col-12">
                                <input type="text" name="address" class="form-control" placeholder="Address" required>
                            </div>

                            <div class="col-md-6">
                                <input type="text" name="city" class="form-control" placeholder="City" required>
                            </div>

                            <div class="col-md-6">
                                <input type="text" name="state" class="form-control" placeholder="State / Region" required>
                            </div>

                            <div class="col-md-6">
                                <select name="country" class="form-control" required>
                                    <option disabled selected>Select Country</option>
                                    <option value="Nigeria">Nigeria</option>
                                    <option value="United States">United States</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="Canada">Canada</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <select name="donation_preference" class="form-control">
                                    <option disabled selected value="">Donation Preference (Optional)</option>
                                    <option value="Monthly">Monthly</option>
                                    <option value="One-Time">One-Time</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <input type="text" name="subject" class="form-control" placeholder="Subject / Interest" required>
                            </div>

                            <div class="col-12">
                                <textarea name="message" class="form-control" rows="4" placeholder="How would you like to help?"></textarea>
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="terms" required>
                                    <label class="form-check-label text-white-50 small" for="terms">
                                        I agree to the <a href="terms.html">Terms & Conditions</a> and privacy policy.
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 text-center mt-4">
    <button type="submit" name="submit" class="btn primarys-btn px-5 py-3 rounded-pill">
        Register Now <i class="bi bi-arrow-right-circle-fill ms-2"></i>
    </button>
</div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php";?>
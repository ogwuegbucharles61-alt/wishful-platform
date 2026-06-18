<footer class="footer-area footer-eleven" style="background-color: #000000; padding: 80px 0 40px; border-top: 1px solid rgba(104, 1, 8, 0.3); font-family: 'Inter', sans-serif;">
    <div class="footer-top">
        <div class="container">
            <div class="inner-content">
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="footer-widget f-about">
                            <div class="logo">
                                <a href="index.php">
                                    <img src="assets/images/hearts.png" alt="Wishful" style="width: 60px; height: auto; filter: brightness(0) invert(1) drop-shadow(0 0 5px rgba(104, 1, 8, 0.5));" />
                                </a>
                            </div>
                            <p style="color: #a1a1a1; font-size: 14px; line-height: 1.8; margin-top: 25px; max-width: 300px;">
                                Orchestrating systemic change through radical transparency and the power of collective compassion.
                            </p>
                            <p style="color: #666; font-size: 12px; margin-top: 20px; text-transform: uppercase; letter-spacing: 1px;">
                                © 2026 WISHFUL FOUNDATION. <br>
                                <a href="index.php" style="color: #680108; text-decoration: none; font-weight: 700;">WISHFUL.COM</a>
                            </p>
                            <a href="donate-now.php" style="display: inline-block; margin-top: 15px; color: #ffffff; font-weight: 700; text-transform: uppercase; font-size: 11px; letter-spacing: 2px; text-decoration: none; border-bottom: 1px solid #680108; padding-bottom: 4px;">
                                Secure the Future →
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-6 col-12">
                        <div class="footer-widget f-link">
                            <h5 style="color: #ffffff; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 14px; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 25px;">Our Work</h5>
                            <ul style="list-style: none; padding: 0;">
                                <li style="margin-bottom: 12px;"><a href="about-us.php" style="color: #a1a1a1; text-decoration: none; font-size: 14px; transition: 0.3s;" onmouseover="this.style.color='#680108'" onmouseout="this.style.color='#a1a1a1'">Our Mission</a></li>
                                <li style="margin-bottom: 12px;"><a href="single-blog.php" style="color: #a1a1a1; text-decoration: none; font-size: 14px; transition: 0.3s;" onmouseover="this.style.color='#680108'" onmouseout="this.style.color='#a1a1a1'">Our Blog</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-6 col-12">
                        <div class="footer-widget f-link">
                            <h5 style="color: #ffffff; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 14px; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 25px;">Support</h5>
                            <ul style="list-style: none; padding: 0;">
                                <li style="margin-bottom: 12px;"><a href="donate-now.php" style="color: #a1a1a1; text-decoration: none; font-size: 14px; transition: 0.3s;" onmouseover="this.style.color='#680108'" onmouseout="this.style.color='#a1a1a1'">Donate</a></li>
                                <li style="margin-bottom: 12px;"><a href="contact.php" style="color: #a1a1a1; text-decoration: none; font-size: 14px; transition: 0.3s;" onmouseover="this.style.color='#680108'" onmouseout="this.style.color='#a1a1a1'">Contact</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="footer-widget newsletter">
                            <h5 style="color: #ffffff; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 14px; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 25px;">The Dispatch</h5>
                            <p style="color: #a1a1a1; font-size: 14px; margin-bottom: 20px;">
                                Join our circle of benefactors for exclusive impact reports.
                            </p>

                            <form id="newsletterForm" onsubmit="handleNewsletter(event)" action="subscribe_process.php" method="POST" style="position: relative; display: flex; background: #121212; border: 1px solid rgba(104, 1, 8, 0.3); border-radius: 8px; overflow: hidden;">
                                <input name="EMAIL" placeholder="Email address" required type="email" 
                                    style="background: transparent; border: none; padding: 12px 15px; color: #fff; width: 100%; outline: none; font-size: 14px;" />
                                
                                <button type="submit" 
                                    style="background: #680108; border: none; padding: 0 20px; color: #fff; cursor: pointer; transition: 0.3s;" 
                                    onmouseover="this.style.background='#9e020c'" 
                                    onmouseout="this.style.background='#680108'">
                                    <i class="bi bi-send-fill"></i>
                                </button>
                            </form>

                            <div id="newsletterMessage" style="margin-top:12px; font-size:14px; display:none; font-weight: 600;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<a href="#" class="scroll-top" style="position: fixed; bottom: 30px; right: 30px; width: 45px; height: 45px; background: #680108; color: #fff; display: flex; align-items: center; justify-content: center; border-radius: 50%; text-decoration: none; z-index: 1000; box-shadow: 0 5px 15px rgba(104, 1, 8, 0.4); transition: 0.3s;">
    <i class="bi bi-arrow-up-short" style="font-size: 20px;"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function handleNewsletter(event) {
    event.preventDefault();

    const form = event.target;
    const messageBox = document.getElementById("newsletterMessage");
    const formData = new FormData(form);

    messageBox.style.display = "block";
    messageBox.style.color = "#ffffff";
    messageBox.innerHTML = "Processing...";

    fetch(form.action, {
        method: form.method,
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        // If PHP echos "Success", show green, otherwise show the PHP error message
        if (data.includes("Success")) {
            messageBox.style.color = "#7CFF9B";
        } else {
            messageBox.style.color = "#ffb86c"; // Orange/Yellow for "Already Subscribed"
        }
        messageBox.innerHTML = data;
        form.reset();
    })
    .catch(() => {
        messageBox.style.color = "#ff6b6b";
        messageBox.innerHTML = "Something went wrong. Please try again.";
    });
}
</script>

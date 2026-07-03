<?php
// ============================================================
// includes/footer.php
// Reusable footer - included on every page
// ============================================================
?>

<!-- ============================================================ -->
<!-- FOOTER                                                        -->
<!-- ============================================================ -->
<footer class="site-footer">
    <div class="container">
        <div class="row gy-4">

            <!-- Column 1: About -->
            <div class="col-lg-4 col-md-6">
                <h5 class="footer-logo"><i class="bi bi-cpu-fill me-2"></i>AI<span>Solutions</span></h5>
                <p class="mt-3">We build intelligent AI-powered systems that transform how businesses operate. Smarter tools. Better results.</p>
                <div class="footer-social mt-3 d-flex gap-3">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                </div>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-heading">Quick Links</h6>
                <ul class="footer-links">
                    <li><a href="<?php echo $basePath ?? ''; ?>index.php">Home</a></li>
                    <li><a href="<?php echo $basePath ?? ''; ?>about.php">About</a></li>
                    <li><a href="<?php echo $basePath ?? ''; ?>services.php">Services</a></li>
                    <li><a href="<?php echo $basePath ?? ''; ?>events.php">Events</a></li>
                    <li><a href="<?php echo $basePath ?? ''; ?>testimonials.php">Testimonials</a></li>
                    <li><a href="<?php echo $basePath ?? ''; ?>contact.php">Contact</a></li>
                </ul>
            </div>

            <!-- Column 3: Services -->
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-heading">Our Services</h6>
                <ul class="footer-links">
                    <li><a href="#">AI Virtual Assistant</a></li>
                    <li><a href="#">AI Automation</a></li>
                    <li><a href="#">AI Prototyping</a></li>
                    <li><a href="#">Business Analytics</a></li>
                </ul>
            </div>

            <!-- Column 4: Contact Info -->
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-heading">Contact Us</h6>
                <ul class="footer-contact-list">
                    <li><i class="bi bi-geo-alt-fill"></i> Tinkune,Kathmandu</li>
                    <li><i class="bi bi-telephone-fill"></i> +977 98********0 </li>
                    <li><i class="bi bi-envelope-fill"></i>ai-solutions.com</li>
                    <li><i class="bi bi-clock-fill"></i> Mon–Fri: 9:00 AM – 6:00 PM</li>
                </ul>
            </div>

        </div>

        <!-- Footer Bottom -->
        <hr class="footer-divider">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="footer-copy mb-0">&copy; <?php echo date('Y'); ?> AI-Solutions. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <a href="<?php echo $basePath ?? ''; ?>admin/login.php" class="footer-admin-link">Admin Login</a>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="<?php echo $basePath ?? ''; ?>js/main.js"></script>

</body>
</html>

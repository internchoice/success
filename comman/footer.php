<!-- Footer Start -->
<div class="container-fluid bg-dark text-secondary px-5 py-5">
    <div class="row g-5">

        <!-- Logo + Quick Links -->
        <div class="col-lg-3 col-md-6">
            <!-- Logo Section -->
            <div class="mb-4">
                <img src="assets/img/logo.png" alt="Company Logo" style="width:150px;">
            </div>

            <h3 class="text-white mb-4">Quick Links</h3>
            <div class="d-flex flex-column justify-content-start">
                <a class="text-secondary mb-2" href="index.php"><i class="bi bi-arrow-right text-primary me-2"></i>Home</a>
                <a class="text-secondary mb-2" href="about.php"><i class="bi bi-arrow-right text-primary me-2"></i>About Us</a>
                <a class="text-secondary mb-2" href="career.php"><i class="bi bi-arrow-right text-primary me-2"></i>Career</a>
                <a class="text-secondary" href="contact.php"><i class="bi bi-arrow-right text-primary me-2"></i>Contact</a>
            </div>
        </div>

        <!-- Address Section -->
        <div class="col-lg-4 col-md-6">
            <h4 class="text-white mb-4">Get In Touch</h4>

            <p><i class="fa fa-map-marker-alt me-3"></i><strong>Sinnar Address:</strong><br>
                Near Sinnar Bus Stand, Below Hotel Yashraj, Beside Waje Petrol Pump, Sinnar - 422 103.</p>

            <p><i class="fa fa-map-marker-alt me-3"></i><strong>Nashik Address:</strong><br>
                 312, Atlanta Shoppers, Wasan Nagar, pathardi Fata, below Signus hospital, Nashik-422010</p>

            <p><i class="fa fa-phone-alt me-3"></i>+918600463218</p>
            <p><i class="fa fa-envelope me-3"></i>info@successhrsolutions.com</p>

            <div class="d-flex pt-2">
                <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-facebook-f"></i></a>
                <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-linkedin-in"></i></a>
                <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>

        <!-- Map Section -->
        <div class="col-lg-4 col-md-12">
            <h4 class="text-white mb-4">Our Location</h4>
            <h6 class="text-white mb-4">Main Branch</h6>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2966.135990797497!2d73.98859987397319!3d19.845428327370016!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bddbbfb43b42513%3A0x15d11e48e6a66796!2sSuccess%20Job%20Placement%20%26%20Multi%20Services%20Hub!5e1!3m2!1sen!2sin!4v1751857536546!5m2!1sen!2sin" 
                width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy">
            </iframe>
        </div>
    </div>
</div>

<div class="container-fluid bg-dark text-secondary text-center py-4">
    <p class="mb-0">
        &copy; <a class="border-bottom text-secondary" href="#">Success HR Job Placement</a>. All Rights Reserved.
        Designed by <a class="border-bottom text-secondary" href="http://riditech.online/">Riditech Solutions</a>
    </p>
</div>
<!-- Footer End -->

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/917057670439" class="whatsapp-float btn btn-success btn-lg rounded-circle shadow" target="_blank" style="position:fixed;bottom:20px;right:20px;z-index:1000;padding:15px;">
        <i class="fab fa-whatsapp fa-2x"></i>
    </a>

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top rounded-circle"><i class="bi bi-arrow-up"></i></a>

<!-- Auto Show Popup on Page Load -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        setTimeout(function () {
            var popup = new bootstrap.Modal(document.getElementById('popupContactForm'), {
                backdrop: 'static',
                keyboard: false
            });
            popup.show();
        }, 1000); // 1 second delay (change to 3000 for 3 sec, etc.)
    });
</script>

<!-- Counter-Up Script (Add once before closing </body>) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js"></script>
<script>
    $(document).ready(function(){
        $('.counter-up').counterUp({
            delay: 10,
            time: 2000
        });
    });
</script>
    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../lib/easing/easing.min.js"></script>
    <script src="../lib/waypoints/waypoints.min.js"></script>
    <script src="../lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
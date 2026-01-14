
<?php 
include_once(__DIR__ . "/../config/config.php");
?>

<footer class="bg-primary text-white">
    <div class="container py-4">
        <div class="row">

            <!-- About -->
            <div class="col-md-4 mb-3">
                <h5>🏥 Hospital Management System</h5>
                <p class="small">
                    A simple hospital management system to manage patients,
                    doctors, appointments, and administration efficiently.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="col-md-4 mb-3">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="<?= BASE_URL ?>" class="text-white text-decoration-none">Home</a></li>
                    <li><a href="<?= BASE_URL ?>Doctor/login.php" class="text-white text-decoration-none">Doctor</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Admin</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-md-4 mb-3">
                <h5>Contact</h5>
                <p class="small mb-1">📍 Maharashtra, India</p>
                <p class="small mb-1">📧 support@hms.com</p>
                <p class="small">📞 +91 0000000001</p>
            </div>

        </div>
    </div>

    <!-- Bottom bar -->
    <div class="text-center bg-dark py-2">
        <small>© <?php echo date("Y"); ?> Hospital Management System | All Rights Reserved</small>
    </div>
</footer>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once(__DIR__ . "/../config/config.php");

$userName = null;
$dashboardUrl = "#";

if (isset($_SESSION['doctor_name'])) {
    $userName = $_SESSION['doctor_name'];
    $dashboardUrl = BASE_URL . "doctor/dashboard.php";
} elseif (isset($_SESSION['patient_name'])) {
    $userName = $_SESSION['patient_name'];
    $dashboardUrl = BASE_URL . "patient/dashboard.php";
} elseif (isset($_SESSION['admin_name'])) {
    $userName = $_SESSION['admin_name'];
    $dashboardUrl = BASE_URL . "admin/dashboard.php";
}
?>


<nav class="navbar navbar-expand-lg sticky-top"
    style="background: linear-gradient(90deg, #1772f9, #0a58ca);">
    <div class="container-fluid">

        <a class="navbar-brand text-white fw-bold fs-2" href="<?= BASE_URL ?>">HMS</a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center fs-5">
                <!-- IF LOGGED IN -->
                <?php if ($userName): ?>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?= BASE_URL ?>about.php">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?= BASE_URL ?>contact.php">Contact</a>
                    </li>

                    <li class="nav-item dropdown ms-3">
                        <a class="nav-link dropdown-toggle text-white d-flex align-items-center"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png"
                                width="36" class="rounded-circle me-2">

                            <?= htmlspecialchars($userName) ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li>
                                <a class="dropdown-item"
                                    href="<?= $dashboardUrl ?>">
                                    Dashboard
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item text-danger"
                                    href="<?= BASE_URL ?>auth/logout.php">
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </li>


                    <!-- IF NOT LOGGED IN -->
                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?= BASE_URL ?>">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?= BASE_URL ?>about.php">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?= BASE_URL ?>contact.php">Contact</a>
                    </li>
                    <li class="nav-item ms-3">
                        <a class="nav-link text-white" href="<?= BASE_URL ?>auth/login.php">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?= BASE_URL ?>admin/login.php">
                            admin
                        </a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
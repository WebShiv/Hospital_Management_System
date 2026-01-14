<?php
session_start();

// Redirect logged-in users
if (isset($_SESSION['patient_name'])) {
    header("Location: ./Patient/dashboard.php");
    exit();
}

if (isset($_SESSION['doctor_name'])) {
    header("Location: ./Doctor/dashboard.php");
    exit();
}

if (isset($_SESSION['admin_name'])) {
    header("Location: ./admin/admin_dashboard.php");
    exit();
}
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Home</title>
  <link rel="stylesheet" href="./assets/css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="hero-section">
    <div class="hero-overlay"></div>

    <div class="hero-content">

        <?php include_once("./includes/navbar.php"); ?>

        <div class="container text-center mt-5 p-5">
            <h1>Welcome to Hospital Management System</h1>
            <p>Book appointments, manage doctors, and streamline hospital operations.</p>

            <a href="./register.php" class="btn btn-success">Get Started</a>
            <a href="auth/login.php" class="btn btn-primary">Login</a>
        </div>

        <?php include_once("./includes/footer.php"); ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

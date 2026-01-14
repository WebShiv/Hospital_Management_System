<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

header("Cache-Control: no-store, no-cache, must-revalidate");
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel</title>
    <!-- <link rel="stylesheet" href="assets/css/style.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <?php include_once("../Includes/navbar.php") ?>
    <div class="container mt-5">
        <h2 class="fw-bold">Welcome, <?php echo $_SESSION['admin_name']; ?></h2>
        <p class="text-muted">Hospital Management Dashboard</p>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card shadow p-4 text-center">
                    <h5>Manage Doctors</h5>
                    <a href="./manage_doctors.php" class="btn btn-outline-primary mt-2">View</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow p-4 text-center">
                    <h5>Manage Patients</h5>
                    <a href="./manage_patients.php" class="btn btn-outline-success mt-2">View</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow p-4 text-center">
                    <h5>Appointments</h5>
                    <a href="./patient_appointment.php" class="btn btn-outline-warning mt-2">View</a>
                </div>
            </div>
        </div>

        <a href="logout.php" class="btn btn-danger mt-4">Logout</a>
    </div>

    <?php include_once("../includes/footer.php") ?>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>

</html>
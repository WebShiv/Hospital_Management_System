<?php
session_start();

if (!isset($_SESSION['doctor_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/db.php");

$doctor_id = $_SESSION['doctor_id'];
$doctor_name = $_SESSION['doctor_name'];


$appointments = mysqli_query($conn, "SELECT * FROM appointments WHERE doctor_id = $doctor_id ORDER BY appointment_date DESC");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Doctor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include("../includes/navbar.php"); ?>

<div class="container mt-5">
    <h2 class="fw-bold text-center mb-4">Welcome Dr. <?= $doctor_name ?></h2>
    <p class="text-center text-muted">Your control panel</p>

    <div class="row g-4 mt-4">

        
        <div class="col-md-6">
            <div class="card shadow p-4 text-center h-100">
                <h5 class="fw-bold">Appointments</h5>
                <p class="text-muted">View your scheduled appointments</p>
                <a href="./view_appointment.php" class="btn btn-primary">View Appointments</a>
            </div>
        </div>

       
        <div class="col-md-6">
            <div class="card shadow p-4 text-center h-100">
                <h5 class="fw-bold">Patients</h5>
                <p class="text-muted">View patients assigned to you</p>
                <a href="./patient_assign.php" class="btn btn-success">View Patients</a>
            </div>
        </div>

    </div>

    <div class="text-center mt-4">
        <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
</body>
</html>

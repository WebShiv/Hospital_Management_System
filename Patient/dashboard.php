<?php
session_start();


if (!isset($_SESSION['patient_name'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Patient Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-light">

    <?php include_once("../includes/navbar.php"); ?>

    <div class="container mt-5 pt-5">


        <div class="alert alert-success text-center">
            <h4>Welcome, <?php echo $_SESSION['patient_name']; ?> </h4>
        </div>


        <div class="row mt-4">

            <div class="col-md-4 mb-3">
                <div class="card shadow text-center">
                    <div class="card-body">
                        <h5 class="card-title">Book Appointment</h5>
                        <p class="card-text">Schedule an appointment with a doctor</p>
                        <a href="appointment.php" class="btn btn-primary">Book</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow text-center">
                    <div class="card-body">
                        <h5 class="card-title">My Appointments</h5>
                        <p class="card-text">View your appointment history</p>
                        <a href="" class="btn btn-success">View</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow text-center">
                    <div class="card-body">
                        <h5 class="card-title">Logout</h5>
                        <p class="card-text">Logout from your account</p>
                        <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <?php include_once("../includes/footer.php"); ?>

</body>

</html>
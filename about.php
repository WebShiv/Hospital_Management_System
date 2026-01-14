<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">


</head>
<body>

    <?php include("./includes/navbar.php"); ?>

<div class="container-fluid bg-success text-white py-5 mt-1">
    <div class="container text-center">
        <h1 class="fw-bold display-5">About Our Hospital Management System</h1>
        <p class="mt-3 fs-5">
            Smart • Secure • Simple Healthcare Management
        </p>
    </div>
</div>

<div class="container my-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-3">Who We Are</h2>
            <p class="text-muted fs-5">
                Our Hospital Management System (HMS) is designed to simplify hospital operations,
                improve patient care, and provide a seamless experience for doctors, patients,
                and administrators.
            </p>
            <p class="text-muted">
                The system automates appointment booking, patient records, doctor schedules,
                and administrative tasks — all in one secure platform.
            </p>
        </div>
        <div class="col-md-6 text-center">
            <img src="https://cdn-icons-png.flaticon.com/512/2966/2966482.png"
                 class="img-fluid" style="max-width:350px;">
        </div>
    </div>
</div>

<div class="container-fluid bg-light py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Why Choose Our HMS?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow border-0 text-center p-4 h-100">
                    <img src="https://cdn-icons-png.flaticon.com/512/2920/2920277.png"
                         class="mx-auto mb-3" width="80">
                    <h5 class="fw-bold">Easy Appointments</h5>
                    <p class="text-muted">
                        Patients can book and manage appointments with doctors easily.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow border-0 text-center p-4 h-100">
                    <img src="https://cdn-icons-png.flaticon.com/512/4320/4320337.png"
                         class="mx-auto mb-3" width="80">
                    <h5 class="fw-bold">Doctor Dashboard</h5>
                    <p class="text-muted">
                        Doctors can manage schedules, view patients, and provide prescriptions.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow border-0 text-center p-4 h-100">
                    <img src="https://cdn-icons-png.flaticon.com/512/942/942748.png"
                         class="mx-auto mb-3" width="80">
                    <h5 class="fw-bold">Secure System</h5>
                    <p class="text-muted">
                        Patient and doctor data is protected with secure authentication.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row text-center">
        <h2 class="fw-bold mb-4">Our Mission</h2>
        <p class="fs-5 text-muted col-md-10 mx-auto">
            Our mission is to improve healthcare management through technology by
            reducing paperwork, minimizing errors, and enhancing communication
            between patients, doctors, and hospital staff.
        </p>
    </div>
</div>

<?php include("./includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script> 

</body>
</html>
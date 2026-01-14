<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];
$doctor_name = $_SESSION['doctor_name'];


$patients = mysqli_query(
    $conn,
    "SELECT DISTINCT p.patient_id, p.name, p.email
     FROM appointments a
     JOIN patients p ON a.patient_id = p.patient_id
     WHERE a.doctor_id = '$doctor_id'"
);

if (!$patients) {
    die(mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Doctor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <?php include("../includes/navbar.php"); ?>

    <div class="container mt-4">

        <h2 class="text-center mb-3">Welcome Dr. <?= $doctor_name ?></h2>

        <div class="row">

            <div class="col-md-12">
                <div class="card shadow p-4">
                    <h4 class="mb-3">Patients Assigned to You</h4>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Patient ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Total Appointments</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php if (mysqli_num_rows($patients) > 0) { ?>
                                <?php $i = 1; while ($row = mysqli_fetch_assoc($patients)) { ?>

                                    <?php

                                    $countQuery = mysqli_query(
                                        $conn,
                                        "SELECT COUNT(*) AS total
                             FROM appointments
                             WHERE patient_id='{$row['patient_id']}'
                             AND doctor_id='$doctor_id'"
                                    );
                                    $count = mysqli_fetch_assoc($countQuery);
                                    ?>

                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= $row['name'] ?></td>
                                        <td><?= $row['email'] ?></td>
                                        <td><?= $count['total'] ?></td>
                                    </tr>

                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="4" class="text-center">No patients assigned</td>
                                </tr>
                            <?php } ?>

                        </tbody>
                    </table>

                </div>
            </div>

        </div>

    </div>

    <?php include("../includes/footer.php"); ?>
</body>

</html>
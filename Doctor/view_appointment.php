<?php
session_start();
include("../config/db.php");

// Protect doctor page
if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];
$msg = "";

// Update prescription
if (isset($_POST['update'])) {
    $appointment_id = $_POST['appointment_id'];
    $prescription = mysqli_real_escape_string($conn, $_POST['prescription']);

    mysqli_query($conn,
        "UPDATE appointments 
         SET prescription='$prescription', status='Completed by Doctor' 
         WHERE id='$appointment_id' AND doctor_id='$doctor_id'"
    );

    $msg = "Prescription updated successfully";
}
if(isset($_POST))

// Fetch doctor appointments
$appointments = mysqli_query($conn,
    "SELECT a.*, p.name AS patient_name
     FROM appointments a
     JOIN patients p ON a.patient_id = p.patient_id
     WHERE a.doctor_id = '$doctor_id'"
);

if (!$appointments) {
    die(mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctor Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include("../includes/navbar.php"); ?>

<div class="container mt-4">

    <h2 class="text-center mb-3">My Appointments</h2>

    <?php if($msg){ ?>
        <div class="alert alert-success"><?= $msg ?></div>
    <?php } ?>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Date</th>
            <th>Time</th>
            <th>Disease</th>
            <th>Prescription</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($appointments)){ ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['patient_name'] ?></td>
            <td><?= $row['appointment_date'] ?></td>
            <td><?= $row['appointment_time'] ?></td>
            <td><?= $row['disease'] ?></td>
            <td><?= $row['prescription'] ?: '-' ?></td>
            <td><?= $row['status'] ?></td>

            <td>
                <?php if($row['status'] == 'Pending'){ ?>
                    <form method="POST">
                        <input type="hidden" name="appointment_id" value="<?= $row['id'] ?>">
                        <input type="text" name="prescription" class="form-control mb-2"
                               placeholder="Enter prescription" required>
                        <button name="update" class="btn btn-success btn-sm">
                            Complete
                        </button>
                    </form>
                <?php } else { echo "Completed"; } ?>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

<?php include("../includes/footer.php"); ?>
</body>
</html>

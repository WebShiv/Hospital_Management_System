<?php
session_start();
include("../config/db.php");


if (!isset($_SESSION['patient_name'])) {
    header("Location: login.php");
    exit();
}

$patient_id = $_SESSION['patient_id'];
$msg = "";


$doctors = mysqli_query($conn, "SELECT id, name, specialization FROM doctors");


if (isset($_POST['book'])) {
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['appointment_date'];
    $time = $_POST['appointment_time'];
    $disease = mysqli_real_escape_string($conn, $_POST['disease']);

    $query = "INSERT INTO appointments 
              (patient_id, doctor_id, appointment_date, appointment_time, disease, admin_id)
              VALUES ('$patient_id', '$doctor_id', '$date', '$time', '$disease', 1)";

    if (mysqli_query($conn, $query)) {
        $msg = "Appointment booked successfully!";
    } else {
        $msg = "Something went wrong!";
    }
}


$appointments = mysqli_query(
    $conn,
    "SELECT a.*, d.name AS doctor_name 
     FROM appointments a
     JOIN doctors d ON a.doctor_id = d.id
     WHERE a.patient_id = '$patient_id'
     ORDER BY a.id DESC"
);
?>


<!DOCTYPE html>
<html>

<head>
    <title>Patient Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <?php include("../includes/navbar.php"); ?>

    <div class="container mt-4">

        <h2 class="text-center mb-3">Book Appointment</h2>

        <?php if ($msg) { ?>
            <div class="alert alert-info"><?= $msg ?></div>
        <?php } ?>

        <form method="POST" class="card p-4 shadow mb-4">
            <div class="row">

                <div class="col-md-3">
                    <select name="doctor_id" class="form-control" required>
                        <option value="">Select Doctor</option>
                        <?php while ($doc = mysqli_fetch_assoc($doctors)) { ?>
                            <option value="<?= $doc['id'] ?>">
                                <?= $doc['name'] ?> (<?= $doc['specialization'] ?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <input type="date" name="appointment_date" class="form-control" required>
                </div>

                <div class="col-md-2">
                    <input type="time" name="appointment_time" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <input type="text" name="disease" class="form-control" placeholder="Disease / Symptoms" required>
                </div>

                <div class="col-md-12 text-center mt-3">
                    <button name="book" class="btn btn-primary">Book Appointment</button>
                </div>

            </div>
        </form>


        <h4>My Appointments</h4>

        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Doctor</th>
                <th>Date</th>
                <th>Time</th>
                <th>Disease</th>
                <th>Status</th>
                <th>Action</th>
                <th>Edit appointment</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($appointments)) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['doctor_name'] ?></td>
                    <td><?= $row['appointment_date'] ?></td>
                    <td><?= $row['appointment_time'] ?></td>
                    <td><?= $row['disease'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td>
                        <?php if ($row['status'] == 'Pending') { ?>
                            <a href="./cancel_appointment.php?id=<?= $row['id'] ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Cancel appointment?')">
                                Cancel
                            </a>
                        <?php } else {
                            echo "-";
                        } ?>
                    </td>
                    <td>
                        <?php if ($row['status'] == 'Pending') { ?>
                            <a href="edit_appointment.php?id=<?php echo $row['id']; ?>"
                                class="btn btn-sm btn-warning">
                                Edit
                            </a>
                        <?php } else { ?>
                            <span class="badge bg-success">Locked</span>
                        <?php } ?>

                    </td>
                </tr>
            <?php } ?>
        </table>

    </div>

    <?php include("../includes/footer.php"); ?>
</body>

</html>
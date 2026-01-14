<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['patient_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: appointments.php");
    exit();
}

$appointment_id = $_GET['id'];
$patient_id = $_SESSION['patient_id'];

/* Fetch appointment */
$appointmentQuery = "
    SELECT * FROM appointments 
    WHERE id = '$appointment_id' AND patient_id = '$patient_id'
";
$appointmentResult = mysqli_query($conn, $appointmentQuery);
$appointment = mysqli_fetch_assoc($appointmentResult);

/* Fetch doctors */
$doctorQuery = "SELECT id, name, specialization FROM doctors";
$doctors = mysqli_query($conn, $doctorQuery);



if (isset($_POST['update'])) {

    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['appointment_date'];
    $time = $_POST['appointment_time'];
    $disease = $_POST['disease'];

    $updateQuery = "
        UPDATE appointments 
        SET 
            doctor_id='$doctor_id',
            appointment_date='$date',
            appointment_time='$time',
            disease='$disease'
        WHERE id='$appointment_id' AND patient_id='$patient_id'
    ";

    if (mysqli_query($conn, $updateQuery)) {
        header("Location: ./appointment.php");
        exit();
    } else {
        echo "Update Failed!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Appointment</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <div class="container mt-5">
        <div class="card p-4 shadow">
            <h4 class="mb-3">Edit Appointment</h4>

            <form method="POST">

                <!-- Doctor Select -->
                <div class="mb-3">
                    <label>Select Doctor</label>
                    <select name="doctor_id" class="form-control" required>
                        <option value="">-- Select Doctor --</option>
                        <?php while ($doc = mysqli_fetch_assoc($doctors)) { ?>
                            <option value="<?= $doc['id'] ?>"
                                <?= ($doc['id'] == $appointment['doctor_id']) ? 'selected' : '' ?>>
                                <?= $doc['name'] ?> (<?= $doc['specialization'] ?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Date -->
                <div class="mb-3">
                    <label>Appointment Date</label>
                    <input type="date" name="appointment_date"
                        value="<?= $appointment['appointment_date'] ?>"
                        class="form-control" required>
                </div>

                <!-- Time -->
                <div class="mb-3">
                    <label>Appointment Time</label>
                    <input type="time" name="appointment_time"
                        value="<?= $appointment['appointment_time'] ?>"
                        class="form-control" required>
                </div>

                <!-- Disease -->
                <div class="mb-3">
                    <label>Disease</label>
                    <input type="text" name="disease"
                        value="<?= $appointment['disease'] ?>"
                        class="form-control" required>
                </div>

                <!-- Button -->
                <button name="update" class="btn btn-primary w-100">
                    Update Appointment
                </button>

            </form>
        </div>
    </div>

</body>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>  </body>
</html>
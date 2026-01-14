<?php
include_once(__DIR__ . "/../config/config.php");
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include("../config/db.php");


$limit = 5;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $limit;


$admin_id = $_SESSION['admin_id'];
$msg = "";

if (isset($_POST['update'])) {
    $appointment_id = $_POST['appointment_id'];
    $prescription = mysqli_real_escape_string($conn, $_POST['prescription']);

    mysqli_query(
        $conn,
        "UPDATE appointments 
         SET prescription='$prescription', status='Admin completed' 
         WHERE id='$appointment_id'"
    );

    $msg = "Prescription updated successfully";
}


$countQuery = "SELECT COUNT(*) AS total FROM appointments";
$countResult = mysqli_query($conn, $countQuery);
$totalRow = mysqli_fetch_assoc($countResult);
$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit);


$query = "
SELECT 
    a.id,
    a.appointment_date,
    a.appointment_time,
    a.disease,
    a.status,
    p.name AS patient_name,
    d.name AS doctor_name
FROM appointments a
JOIN patients p ON a.patient_id = p.patient_id
JOIN doctors d ON a.doctor_id = d.id
ORDER BY a.id DESC
LIMIT $limit OFFSET $offset
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die(mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include("../includes/navbar.php"); ?>

<div class="container mt-4">

    <h2 class="text-center mb-4">Patient Appointments</h2>

    <?php if ($msg) { ?>
        <div class="alert alert-success text-center">
            <?= $msg ?>
        </div>
    <?php } ?>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Date</th>
                <th>Time</th>
                <th>Disease</th>
                <th>Status</th>
                <th>Delete</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $i = $offset + 1;
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= $row['patient_name']; ?></td>
                    <td><?= $row['doctor_name']; ?></td>
                    <td><?= $row['appointment_date']; ?></td>
                    <td><?= $row['appointment_time']; ?></td>
                    <td><?= $row['disease']; ?></td>
                    <td>
                        <span class="badge bg-info">
                            <?= $row['status']; ?>
                        </span>
                    </td>
                    <td>
                        <a href="./delete_patient_appointment.php?id=<?= $row['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this appointment?')">
                           Delete
                        </a>
                    </td>
                    <td>
                        <?php if ($row['status'] == 'Pending') { ?>
                            <form method="POST">
                                <input type="hidden" name="appointment_id" value="<?= $row['id'] ?>">
                                <input type="text"
                                       name="prescription"
                                       class="form-control mb-2"
                                       placeholder="Enter prescription"
                                       required>
                                <button name="update" class="btn btn-success btn-sm">
                                    Complete
                                </button>
                            </form>

                            <a href="<?= BASE_URL ?>admin/appointment_cancel.php?id=<?= $row['id'] ?>"
                               class="btn btn-warning btn-sm mt-1">
                               Cancel
                            </a>
                        <?php } else { ?>
                            <span class="text-success fw-bold">Completed</span>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>


    <nav>
        <ul class="pagination justify-content-center">

            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
            </li>

            <?php for ($p = 1; $p <= $totalPages; $p++) { ?>
                <li class="page-item <?= ($page == $p) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $p ?>">
                        <?= $p ?>
                    </a>
                </li>
            <?php } ?>

            <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
            </li>

        </ul>
    </nav>

</div>

<?php include("../includes/footer.php"); ?>

</body>
</html>

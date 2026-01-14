<?php
session_start();
include("../config/db.php");


if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}


$limit = 5;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $limit;


$countQuery = "SELECT COUNT(*) AS total FROM patients";
$countResult = mysqli_query($conn, $countQuery);
$totalRow = mysqli_fetch_assoc($countResult);
$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit);


$patients = mysqli_query(
    $conn,
    "SELECT * FROM patients 
     ORDER BY patient_id DESC 
     LIMIT $limit OFFSET $offset"
);

if (!$patients) {
    die(mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Patients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include("../includes/navbar.php"); ?>

<div class="container mt-4">

    <h2 class="text-center mb-4">Manage Patients</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Patient ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

        <?php if (mysqli_num_rows($patients) > 0) { ?>
            <?php 
            $i = $offset + 1;
            while ($row = mysqli_fetch_assoc($patients)) { 
            ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= $row['patient_id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td>
                        <a href="./delete_patients.php?id=<?= $row['patient_id']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this patient?')">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="5" class="text-center">No patients found</td>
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

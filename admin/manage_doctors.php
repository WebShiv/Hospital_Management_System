<?php
session_start();
include("../config/db.php");


if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}


if (isset($_POST['add_doctor'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); 

    $check = mysqli_query($conn, "SELECT * FROM doctors WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Doctor with this email already exists!";
    } else {
        mysqli_query(
            $conn,
            "INSERT INTO doctors (name, email, specialization, password)
             VALUES ('$name','$email','$specialization','$password')"
        );
        $success = "Doctor added successfully!";
    }
}


if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM doctors WHERE id=$id");
    header("Location: manage_doctors.php");
    exit();
}


$limit = 5; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $limit;


$countQuery = "SELECT COUNT(*) AS total FROM doctors";
$countResult = mysqli_query($conn, $countQuery);
$totalRow = mysqli_fetch_assoc($countResult);
$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit);


$doctors = mysqli_query(
    $conn,
    "SELECT * FROM doctors 
     ORDER BY id DESC 
     LIMIT $limit OFFSET $offset"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Doctors</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include("../includes/navbar.php"); ?>

<div class="container mt-5">
    <h2 class="text-center fw-bold mb-4">Manage Doctors</h2>

    
    <?php if(isset($success)) { ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php } ?>
    <?php if(isset($error)) { ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php } ?>

   
    <div class="card shadow p-4 mb-4">
        <h5 class="fw-bold">Add New Doctor</h5>
        <form method="POST" class="row g-3 mt-2">
            <div class="col-md-3">
                <input type="text" name="name" class="form-control" placeholder="Doctor Name" required>
            </div>
            <div class="col-md-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="specialization" class="form-control" placeholder="Specialization" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="col-md-1">
                <button type="submit" name="add_doctor" class="btn btn-success w-100">Add</button>
            </div>
        </form>
    </div>

   
    <div class="card shadow p-4">
        <h5 class="fw-bold">All Doctors</h5>

        <table class="table table-bordered mt-3">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Specialization</th>
                    <th>Password</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

            <?php
            if (mysqli_num_rows($doctors) > 0) {
                $i = $offset + 1;
                while ($doc = mysqli_fetch_assoc($doctors)) {
            ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= $doc['name'] ?></td>
                    <td><?= $doc['email'] ?></td>
                    <td><?= $doc['specialization'] ?></td>
                    <td><?= $doc['password'] ?></td>
                    <td>
                        <a href="manage_doctors.php?delete_id=<?= $doc['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure?')">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php
                }
            } else {
            ?>
                <tr>
                    <td colspan="6" class="text-center">No doctors found</td>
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
                        <a class="page-link" href="?page=<?= $p ?>"><?= $p ?></a>
                    </li>
                <?php } ?>

                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
                </li>

            </ul>
        </nav>

    </div>
</div>

<?php include("../includes/footer.php"); ?>
</body>
</html>

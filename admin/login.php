<?php
session_start();
include("../config/db.php");

$error = "";

if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

if (isset($_SESSION['doctor_id'])) {
    header("Location: ../Doctor/dashboard.php");
    exit();
} elseif (isset($_SESSION['patient_name'])) {
    header("Location: ../Patient/dashboard.php");
    exit();
}

if (isset($_POST['login'])) {

    $admin_id = mysqli_real_escape_string($conn, $_POST['admin_id']);
    $password = $_POST['password'];

    $query = "SELECT * FROM admins WHERE admin_id='$admin_id'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {

        $admin = mysqli_fetch_assoc($result);

          if ($password === $admin['password']) {
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];

            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid password";
        }

    } else {
        $error = "Invalid Admin ID";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin login</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <?php include_once("../Includes/navbar.php") ?>

   <div class="container d-flex justify-content-center align-items-center" style="min-height:85vh;">
    <div class="card shadow p-4" style="width:420px;">
        <h3 class="text-center fw-bold">Admin Login</h3>
        <p class="text-center text-muted">Authorized access only</p>

        <?php if ($error) { ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="admin_id"
                   class="form-control p-3 mb-3"
                   placeholder="Admin ID (e.g. Admin@123)"
                   required>

            <input type="password" name="password"
                   class="form-control p-3 mb-3"
                   placeholder="Password"
                   required>

            <button class="btn btn-dark w-100 p-3" name="login">
                Login
            </button>
        </form>
    </div>
</div>

    <?php include_once("../includes/footer.php") ?>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>

</html>
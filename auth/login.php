<?php
session_start();

if (isset($_SESSION['doctor_id'])) {
    header("Location: ../Doctor/dashboard.php");
    exit();
} elseif (isset($_SESSION['patient_name'])) {
    header("Location: ../Patient/dashboard.php");
    exit();
}elseif(isset($_SESSION['admin_name'])){
     header("Location: ../admin/admin_dashboard.php");
    exit();
}

include("../config/db.php");

if (isset($_POST['login'])) {

    $role = $_POST['role'];
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if ($role === 'patient') {

        $query = "SELECT * FROM patients WHERE email='$email'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);

            if (password_verify($password, $row['password'])) {
                $_SESSION['patient_name'] = $row['name'];
                $_SESSION['patient_id'] = $row['patient_id'];
                $_SESSION['role'] = 'patient';

                header("Location: ../Patient/dashboard.php");
                exit();
            } else {
                $error = "Invalid patient password";
            }
        } else {
           echo "<script>
    alert('Patient Does Not Found');
</script>";
        }
    }
     else if ($role === 'doctor') {

        $query = "SELECT * FROM doctors WHERE email='$email'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);

            if ($password == $row['password']) {
                $_SESSION['doctor_id'] = $row['id'];
                $_SESSION['doctor_name'] = $row['name'];
                $_SESSION['role'] = 'doctor';

                header("Location: ../Doctor/dashboard.php");
                exit();
            } else {
                $error = "Invalid doctor password";
            }
        } else {
            
            echo "<script>
    alert('Doctor Does Not Found');
</script>";
        }
    }
}
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-light">

    <?php include_once("../includes/navbar.php") ?>



    <div class="container mt-5">
        <div class="col-md-4 mx-auto">
            <div class="card p-4 shadow">
                <h4 class="text-center mb-3">Login</h4>

                <form method="POST">
                    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

                    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

                    <select name="role" class="form-control mb-3" required>
                        <option value="">Select Role</option>
                        <option value="patient">Patient</option>
                        <option value="doctor">Doctor</option>
                    </select>

                    <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
                </form>
                   <div class="text-center mt-3">
                <small>
                    Don't have account?
                    <a href="../register.php" class="fw-bold text-success">Register</a>
                </small>
            </div>
            </div>
        </div>
      
    </div>

    <?php include_once("../includes/footer.php") ?>

</body>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>

</html>
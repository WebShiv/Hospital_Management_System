<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>

<?php include_once("./includes/navbar.php"); ?>

<?php

if(isset($_SESSION['patient_name'])){
    header("Location: ./Patient/patient_dashboard.php");
    exit();
}

if(isset($_SESSION['admin_id'])){
    header("Location: ./admin/admin_dashboard.php");
    exit();
}

if(isset($_SESSION['doctor_id'])){
    header("Location: ./Doctor/dashboard.php");
}

include("./config/db.php");

$success = false;

if (isset($_POST['register'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO patients (name, email, password)
              VALUES ('$name', '$email', '$password')";

    if (mysqli_query($conn, $query)) {
        $success = true;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<?php if($success) { ?>
      <div class="alert alert-success text-center">
        Registration successful! Redirecting to login...
    </div>
    <script> 
        setTimeout(() => {
            window.location.href = "./auth/login.php";
        }, 2000);
    </script>
    
<?php } ?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 69vh;">
    <div class="card shadow p-4" style="width: 420px;">
        <div class="text-center mb-3">
            <img src="https://i.pinimg.com/1200x/80/71/d8/8071d84fe433c525b9f479cc5e48d846.jpg" width="80" class="mb-2">
            <h3 class="fw-bold">Patient Registration</h3>
            <p class="text-muted">Create your patient account</p>
        </div>

        <form method="POST">
            <div class="mb-3">
                <input type="text" name="name" class="form-control p-3" placeholder="Full Name" required>
            </div>

            <div class="mb-3">
                <input type="email" name="email" class="form-control p-3" placeholder="Email Address" required>
            </div>

            <div class="mb-3">
                <input type="password" name="password" class="form-control p-3" placeholder="Password" required>
            </div>

            <button class="btn btn-success w-100 p-3" name="register">
                Register
            </button>

            <div class="text-center mt-3">
                <small>
                    Already have an account?
                    <a href="./auth/login.php" class="fw-bold text-success">Login</a>
                </small>
            </div>
        </form>
    </div>
</div>
<?php include_once("./includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>  </body>
</html>

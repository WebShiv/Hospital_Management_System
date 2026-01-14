<?php
session_start();
include_once("./includes/navbar.php");

include_once("./config/db.php");

$success = false;

if (isset($_POST['send'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $query = "INSERT INTO contacts (name, email, message)
              VALUES ('$name', '$email', '$message')";

    if (mysqli_query($conn, $query)) {
        $success = true;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Contact Us | HMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Main CSS -->
    <link rel="stylesheet" href="./assets/css/style.css">
</head>

<body>

    <!-- CONTACT HERO -->
    <section class="contact-hero text-center text-white">
        <div class="overlay"></div>
        <div class="content">
            <h1 class="fw-bold">Contact Us</h1>
            <p class="lead">We’re here to help you 24×7</p>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section class="container my-5">
        <div class="row g-4">

            <!-- Contact Info -->
            <div class="col-md-5">
                <div class="card shadow p-4 h-100">
                    <h4 class="mb-3">Get in Touch</h4>

                    <p><strong>📍 Address:</strong><br>Maharashtra, India</p>
                    <p><strong>📧 Email:</strong><br>support@hms.com</p>
                    <p><strong>📞 Phone:</strong><br>+91 0000000001</p>

                    <hr>

                    <p class="text-muted small">
                        Feel free to reach out for appointments, technical issues,
                        or hospital-related queries.
                    </p>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-md-7">
                <div class="card shadow p-4">
                    <h4 class="mb-3">Send Us a Message</h4>

                    <form method="POST">
                        <?php if ($success): ?>
                            <div class="alert alert-success text-center">
                                Message sent successfully!
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <input type="text" name="name" class="form-control"
                                placeholder="Your Name" required>
                        </div>

                        <div class="mb-3">
                            <input type="email" name="email" class="form-control"
                                placeholder="Your Email" required>
                        </div>

                        <div class="mb-3">
                            <textarea name="message" class="form-control" rows="5"
                                placeholder="Your Message" required></textarea>
                        </div>

                        <button class="btn btn-primary w-100" name="send">
                            Send Message
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </section>

    <?php include_once("./includes/footer.php"); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
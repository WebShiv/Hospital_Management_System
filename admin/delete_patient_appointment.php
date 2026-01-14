<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);

// Delete patient
mysqli_query($conn, "DELETE FROM appointments WHERE id ='$id'");

header("Location: patient_appointment.php");
exit();

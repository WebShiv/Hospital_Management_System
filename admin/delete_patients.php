<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);

// Delete patient
mysqli_query($conn, "DELETE FROM patients WHERE patient_id='$id'");

header("Location: manage_patients.php");
exit();

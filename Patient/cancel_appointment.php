<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$patient_id = $_SESSION['patient_id'];

mysqli_query($conn, 
    "UPDATE appointments 
     SET status='Cancelled by Own' 
     WHERE id='$id' AND patient_id='$patient_id'"
);

header("Location: appointment.php");
exit();

<?php
session_start();
include("../config/db.php");

$id = intval($_GET['id']);
$admin_id = $_SESSION['admin_id'];

mysqli_query($conn, 
    "UPDATE appointments 
     SET status='Cancelled by admin' 
     WHERE id ='$id' AND admin_id='$admin_id'"
);

header("Location: ./patient_appointment.php");
exit();
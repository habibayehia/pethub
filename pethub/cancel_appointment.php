<?php
session_start();
include 'db_connect.php';
requireLogin();

$appointment_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

mysqli_query($conn, "UPDATE appointments SET status = 'cancelled' WHERE id = $appointment_id AND user_id = $user_id");

header("Location: my_appointments.php?cancelled=1");
exit();
?>
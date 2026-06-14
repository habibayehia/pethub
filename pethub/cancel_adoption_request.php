<?php
session_start();
include 'db_connect.php';
requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

if($id) {
    mysqli_query($conn, "UPDATE adoption_requests SET status = 'cancelled' WHERE id = $id AND user_id = $user_id AND status = 'pending'");
}

header("Location: my_adoption_requests.php?cancelled=1");
exit();
?>
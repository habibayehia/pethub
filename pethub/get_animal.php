<?php
session_start();
include 'db_connect.php';
header('Content-Type: application/json');

$animal_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT * FROM animals WHERE id = $animal_id";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0) {
    $animal = mysqli_fetch_assoc($result);
    echo json_encode(['success' => true, 'animal' => $animal]);
} else {
    echo json_encode(['success' => false, 'message' => 'الحيوان غير موجود']);
}
?>
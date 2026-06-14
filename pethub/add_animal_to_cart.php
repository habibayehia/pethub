<?php
session_start();
include 'db_connect.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'برجاء تسجيل الدخول أولاً']);
    exit();
}

$user_id = $_SESSION['user_id'];
$animal_id = (int)$_POST['animal_id'];
$price = (float)$_POST['price'];

$check = mysqli_query($conn, "SELECT * FROM animals WHERE id = $animal_id AND price > 0 AND status = 'available'");
if(mysqli_num_rows($check) == 0) {
    echo json_encode(['success' => false, 'message' => 'الحيوان غير متاح']);
    exit();
}

$animal = mysqli_fetch_assoc($check);
$animal_name = $animal['name'];

$check_cart = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $animal_id");

if(mysqli_num_rows($check_cart) > 0) {
    mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id = $user_id AND product_id = $animal_id");
} else {
    mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity, price, name) VALUES ($user_id, $animal_id, 1, $price, '$animal_name')");
}

echo json_encode(['success' => true, 'message' => 'تمت الإضافة بنجاح']);
?>
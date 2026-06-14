<?php
session_start();
include 'db_connect.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'برجاء تسجيل الدخول']);
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = (int)$_POST['product_id'];
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

$check = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id");
if(mysqli_num_rows($check) == 0) {
    echo json_encode(['success' => false, 'message' => 'المنتج غير موجود']);
    exit();
}

$check_cart = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id");

if(mysqli_num_rows($check_cart) > 0) {
    mysqli_query($conn, "UPDATE cart SET quantity = quantity + $quantity WHERE user_id = $user_id AND product_id = $product_id");
} else {
    mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)");
}

echo json_encode(['success' => true, 'message' => 'تمت الإضافة بنجاح']);
?>
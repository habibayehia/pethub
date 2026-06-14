<?php
session_start();
include 'db_connect.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'برجاء تسجيل الدخول']);
    exit();
}

$buyer_id = $_SESSION['user_id'];
$seller_id = (int)$_POST['seller_id'];
$item_id = (int)$_POST['item_id'];
$type = $_POST['type']; // 'product' or 'animal'

// منع المستخدم من بدء محادثة مع نفسه
if($buyer_id == $seller_id) {
    echo json_encode(['success' => false, 'message' => 'لا يمكنك بدء محادثة مع نفسك']);
    exit();
}

// البحث عن محادثة موجودة مسبقاً
if($type == 'product') {
    $check_sql = "SELECT id FROM conversations WHERE product_id = $item_id AND buyer_id = $buyer_id AND seller_id = $seller_id";
} else {
    $check_sql = "SELECT id FROM conversations WHERE animal_id = $item_id AND buyer_id = $buyer_id AND seller_id = $seller_id";
}
$check = mysqli_query($conn, $check_sql);

if(mysqli_num_rows($check) > 0) {
    $conv = mysqli_fetch_assoc($check);
    echo json_encode(['success' => true, 'conversation_id' => $conv['id']]);
    exit();
}

// إنشاء محادثة جديدة
if($type == 'product') {
    $insert_sql = "INSERT INTO conversations (product_id, buyer_id, seller_id) VALUES ($item_id, $buyer_id, $seller_id)";
} else {
    $insert_sql = "INSERT INTO conversations (animal_id, buyer_id, seller_id) VALUES ($item_id, $buyer_id, $seller_id)";
}

if(mysqli_query($conn, $insert_sql)) {
    $conv_id = mysqli_insert_id($conn);
    echo json_encode(['success' => true, 'conversation_id' => $conv_id]);
} else {
    echo json_encode(['success' => false, 'message' => 'حدث خطأ في إنشاء المحادثة']);
}
?>
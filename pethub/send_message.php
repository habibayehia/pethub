<?php
session_start();
include 'db_connect.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'برجاء تسجيل الدخول']);
    exit();
}

$user_id = $_SESSION['user_id'];
$conversation_id = (int)$_POST['conversation_id'];
$message = mysqli_real_escape_string($conn, $_POST['message']);

// التحقق من أن المستخدم طرف في المحادثة
$check = mysqli_query($conn, "SELECT id FROM conversations WHERE id = $conversation_id AND (buyer_id = $user_id OR seller_id = $user_id)");
if(mysqli_num_rows($check) == 0) {
    echo json_encode(['success' => false, 'message' => 'غير مصرح']);
    exit();
}

if(empty(trim($message))) {
    echo json_encode(['success' => false, 'message' => 'الرسالة فارغة']);
    exit();
}

mysqli_query($conn, "INSERT INTO messages (conversation_id, sender_id, message) VALUES ($conversation_id, $user_id, '$message')");
echo json_encode(['success' => true]);
?>
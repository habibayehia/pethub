<?php
session_start();
include 'db_connect.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'برجاء تسجيل الدخول أولاً']);
    exit();
}

$user_id = $_SESSION['user_id'];
$animal_id = isset($_POST['animal_id']) ? (int)$_POST['animal_id'] : 0;

if(!$animal_id) {
    echo json_encode(['success' => false, 'message' => 'بيانات غير صالحة']);
    exit();
}

// التحقق من وجود الحيوان وأنه متاح للتبني
$check = mysqli_query($conn, "SELECT id, name, price, status FROM animals WHERE id = $animal_id");
if(mysqli_num_rows($check) == 0) {
    echo json_encode(['success' => false, 'message' => 'الحيوان غير موجود']);
    exit();
}

$animal = mysqli_fetch_assoc($check);

if($animal['price'] != 0) {
    echo json_encode(['success' => false, 'message' => 'هذا الحيوان ليس للتبني المجاني']);
    exit();
}

if($animal['status'] != 'available') {
    echo json_encode(['success' => false, 'message' => 'الحيوان غير متاح للتبني حالياً']);
    exit();
}

// التحقق من وجود طلب سابق لنفس الحيوان من نفس المستخدم
$check_request = mysqli_query($conn, "SELECT id, status FROM adoption_requests WHERE animal_id = $animal_id AND user_id = $user_id");
if(mysqli_num_rows($check_request) > 0) {
    $existing = mysqli_fetch_assoc($check_request);
    if($existing['status'] == 'pending') {
        echo json_encode(['success' => false, 'message' => 'لديك طلب تبني معلق لهذا الحيوان بالفعل']);
        exit();
    } elseif($existing['status'] == 'approved') {
        echo json_encode(['success' => false, 'message' => 'تمت الموافقة على طلبك لهذا الحيوان بالفعل']);
        exit();
    }
}

// إدراج طلب التبني في قاعدة البيانات
$insert = mysqli_query($conn, "INSERT INTO adoption_requests (animal_id, user_id, status, request_date) VALUES ($animal_id, $user_id, 'pending', NOW())");

if($insert) {
    echo json_encode(['success' => true, 'redirect' => "adoption_terms.php?animal_id=$animal_id"]);
} else {
    echo json_encode(['success' => false, 'message' => 'حدث خطأ في قاعدة البيانات: ' . mysqli_error($conn)]);
}
?>
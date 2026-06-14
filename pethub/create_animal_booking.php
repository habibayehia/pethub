<?php
session_start();
include 'db_connect.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'برجاء تسجيل الدخول']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$user_id = $_SESSION['user_id'];
$animal_id = isset($data['animal_id']) ? (int)$data['animal_id'] : 0;
$start_date = isset($data['start_date']) ? mysqli_real_escape_string($conn, $data['start_date']) : '';
$end_date = isset($data['end_date']) ? mysqli_real_escape_string($conn, $data['end_date']) : '';
$booking_type = isset($data['booking_type']) ? mysqli_real_escape_string($conn, $data['booking_type']) : 'boarding';
$notes = isset($data['notes']) ? mysqli_real_escape_string($conn, $data['notes']) : '';

if(!$animal_id || !$start_date || !$end_date) {
    echo json_encode(['success' => false, 'message' => 'جميع الحقول مطلوبة']);
    exit();
}

// التحقق من وجود الحيوان
$check = mysqli_query($conn, "SELECT id, name FROM animals WHERE id = $animal_id");
if(mysqli_num_rows($check) == 0) {
    echo json_encode(['success' => false, 'message' => 'الحيوان غير موجود']);
    exit();
}

// التحقق من صحة التواريخ
if(strtotime($start_date) < strtotime(date('Y-m-d'))) {
    echo json_encode(['success' => false, 'message' => 'تاريخ البداية لا يمكن أن يكون في الماضي']);
    exit();
}

if(strtotime($end_date) < strtotime($start_date)) {
    echo json_encode(['success' => false, 'message' => 'تاريخ النهاية يجب أن يكون بعد تاريخ البداية']);
    exit();
}

// تضمين created_at في الإدراج
$sql = "INSERT INTO animal_bookings (animal_id, user_id, start_date, end_date, booking_type, notes, status, created_at) 
        VALUES ($animal_id, $user_id, '$start_date', '$end_date', '$booking_type', '$notes', 'pending', NOW())";

if(mysqli_query($conn, $sql)) {
    echo json_encode(['success' => true, 'message' => 'تم حجز الرعاية بنجاح']);
} else {
    echo json_encode(['success' => false, 'message' => 'حدث خطأ: ' . mysqli_error($conn)]);
}
?>
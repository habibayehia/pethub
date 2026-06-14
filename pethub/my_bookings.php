<?php
session_start();
include 'db_connect.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// جلب جميع حجوزات الرعاية الخاصة بالمستخدم
// استخدام IFNULL للتعامل مع عمود created_at إذا كان غير موجود
$sql = "SELECT b.*, 
        a.name as animal_name, 
        a.breed, 
        a.animal_type, 
        a.age, 
        a.gender,
        IFNULL(b.created_at, '2024-01-01') as booking_date
        FROM animal_bookings b 
        JOIN animals a ON b.animal_id = a.id 
        WHERE b.user_id = $user_id 
        ORDER BY b.id DESC";
$result = mysqli_query($conn, $sql);

if(!$result) {
    die("خطأ في الاستعلام: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حجوزات الرعاية - PetHub مصر</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        background: #f5f5f5;
        font-family: 'Tahoma', sans-serif;
    }

    .booking-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: 0.3s;
    }

    .booking-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .status-pending {
        background: #ff9800;
        color: white;
        padding: 5px 12px;
        border-radius: 40px;
        display: inline-block;
        font-size: 0.8rem;
    }

    .status-confirmed {
        background: #0d47a1;
        color: white;
        padding: 5px 12px;
        border-radius: 40px;
        display: inline-block;
        font-size: 0.8rem;
    }

    .status-completed {
        background: #1565c0;
        color: white;
        padding: 5px 12px;
        border-radius: 40px;
        display: inline-block;
        font-size: 0.8rem;
    }

    .status-cancelled {
        background: #757575;
        color: white;
        padding: 5px 12px;
        border-radius: 40px;
        display: inline-block;
        font-size: 0.8rem;
    }

    .btn-back {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 8px 25px;
        text-decoration: none;
        display: inline-block;
        margin-bottom: 20px;
    }

    .btn-back:hover {
        background: #1565c0;
        color: white;
    }

    footer {
        background: #0d47a1;
        color: white;
        text-align: center;
        padding: 20px;
        margin-top: 50px;
    }

    .info-icon {
        color: #0d47a1;
        width: 25px;
        display: inline-block;
    }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="container my-4">
        <a href="javascript:history.back()" class="btn-back"><i class="fas fa-arrow-right"></i> رجوع</a>
        <h2 class="mb-4"><i class="fas fa-calendar-check"></i> حجوزات الرعاية</h2>

        <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($booking = mysqli_fetch_assoc($result)): ?>
        <div class="booking-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
                <h5><i class="fas fa-paw" style="color:#0d47a1;"></i>
                    <?php echo htmlspecialchars($booking['animal_name']); ?></h5>
                <span class="status-<?php echo $booking['status']; ?>"><?php echo $booking['status']; ?></span>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <p><i class="fas fa-tag info-icon"></i> <strong>السلالة:</strong>
                        <?php echo htmlspecialchars($booking['breed']); ?></p>
                    <p><i class="fas fa-calendar info-icon"></i> <strong>العمر:</strong>
                        <?php echo floor($booking['age']/12); ?> سنة</p>
                    <p><i class="fas fa-<?php echo $booking['gender']=='male'?'mars':'venus'; ?> info-icon"></i>
                        <strong>الجنس:</strong> <?php echo $booking['gender']=='male'?'ذكر':'أنثى'; ?>
                    </p>
                </div>
                <div class="col-md-6">
                    <p><i class="fas fa-calendar-alt info-icon"></i> <strong>من تاريخ:</strong>
                        <?php echo $booking['start_date']; ?></p>
                    <p><i class="fas fa-calendar-alt info-icon"></i> <strong>إلى تاريخ:</strong>
                        <?php echo $booking['end_date']; ?></p>
                    <p><i class="fas fa-clock info-icon"></i> <strong>نوع الحجز:</strong>
                        <?php 
                        $types = [
                            'boarding' => '🏨 إقامة داخلية (فندق حيوانات)',
                            'temporary_care' => '🏠 رعاية مؤقتة',
                            'foster' => '❤️ حضن منزلي',
                            'training' => '🎓 جلسات تدريب'
                        ];
                        echo $types[$booking['booking_type']] ?? $booking['booking_type'];
                        ?>
                    </p>
                </div>
            </div>
            <?php if(!empty($booking['notes'])): ?>
            <p><i class="fas fa-sticky-note info-icon"></i> <strong>ملاحظات:</strong>
                <?php echo nl2br(htmlspecialchars($booking['notes'])); ?></p>
            <?php endif; ?>
            <p class="small text-muted mt-2"><i class="fas fa-clock"></i> تم الحجز:
                <?php echo $booking['booking_date']; ?></p>
        </div>
        <?php endwhile; ?>
        <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle fa-2x mb-2 d-block"></i>
            لا توجد حجوزات رعاية حتى الآن.<br>
            <a href="adoption.php" class="btn btn-paw btn-sm mt-2"
                style="background:#0d47a1;color:white;border-radius:50px;padding:8px 20px;text-decoration:none;display:inline-block;">
                🔍 تصفح حيوانات للتبني
            </a>
        </div>
        <?php endif; ?>
    </div>
    <footer>
        <p><i class="fas fa-paw"></i> PetHub مصر - نحمي الحيوانات ونجد لها بيوتاً</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
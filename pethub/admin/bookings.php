<?php
session_start();
include '../db_connect.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// تحديث حالة حجز الرعاية
if(isset($_POST['update_status'])) {
    $booking_id = (int)$_POST['booking_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    mysqli_query($conn, "UPDATE animal_bookings SET status = '$status' WHERE id = $booking_id");
    
    showSuccess("✅ تم تحديث حالة الحجز");
    header("refresh:2;url=bookings.php");
    exit();
}

// جلب جميع حجوزات الرعاية
$sql = "SELECT b.*, 
        a.name as animal_name, 
        a.breed, 
        a.animal_type,
        u.name as user_name, 
        u.phone as user_phone, 
        u.email as user_email,
        IFNULL(b.created_at, b.id) as booking_date
        FROM animal_bookings b 
        JOIN animals a ON b.animal_id = a.id 
        JOIN users u ON b.user_id = u.id 
        ORDER BY b.id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إدارة حجوزات الرعاية - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        background: #f5f5f5;
        font-family: 'Tahoma', sans-serif;
    }

    .sidebar {
        background: linear-gradient(135deg, #0d47a1, #1565c0);
        min-height: 100vh;
        color: white;
    }

    .sidebar a {
        color: #e0e0e0;
        text-decoration: none;
        display: block;
        padding: 12px 20px;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: #1e88e5;
        color: white;
    }

    .booking-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .status-pending {
        background: #ff9800;
        color: white;
        padding: 5px 12px;
        border-radius: 40px;
        display: inline-block;
    }

    .status-confirmed {
        background: #0d47a1;
        color: white;
        padding: 5px 12px;
        border-radius: 40px;
        display: inline-block;
    }

    .status-completed {
        background: #1565c0;
        color: white;
        padding: 5px 12px;
        border-radius: 40px;
        display: inline-block;
    }

    .status-cancelled {
        background: #757575;
        color: white;
        padding: 5px 12px;
        border-radius: 40px;
        display: inline-block;
    }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar p-0">
                <div class="text-center py-4"><i class="fas fa-paw fa-2x"></i>
                    <h5>PetHub Admin</h5>
                </div>
                <hr><a href="index.php"><i class="fas fa-tachometer-alt"></i> الرئيسية</a>
                <a href="products.php"><i class="fas fa-box"></i> المنتجات</a>
                <a href="animals.php"><i class="fas fa-paw"></i> الحيوانات</a>
                <a href="clinics.php"><i class="fas fa-stethoscope"></i> العيادات</a>
                <a href="orders.php"><i class="fas fa-shopping-cart"></i> الطلبات</a>
                <a href="adoption_requests.php"><i class="fas fa-heart"></i> طلبات التبني</a>
                <a href="bookings.php" class="active"><i class="fas fa-calendar-check"></i> حجوزات الرعاية</a>
                <hr><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> خروج</a>
            </div>
            <div class="col-md-10 p-4">
                <h2 class="mb-4"><i class="fas fa-calendar-check"></i> إدارة حجوزات الرعاية</h2>

                <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($b = mysqli_fetch_assoc($result)): ?>
                <div class="booking-card">
                    <div class="row">
                        <div class="col-md-6">
                            <h5><i class="fas fa-paw" style="color:#0d47a1;"></i>
                                <?php echo htmlspecialchars($b['animal_name']); ?></h5>
                            <p><strong>السلالة:</strong> <?php echo htmlspecialchars($b['breed']); ?></p>
                            <p><strong>النوع:</strong> <?php echo htmlspecialchars($b['animal_type']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-user"></i> المستخدم:</strong>
                                <?php echo htmlspecialchars($b['user_name']); ?></p>
                            <p><strong><i class="fas fa-phone"></i> الهاتف:</strong>
                                <?php echo htmlspecialchars($b['user_phone']); ?></p>
                            <p><strong><i class="fas fa-envelope"></i> الإيميل:</strong>
                                <?php echo htmlspecialchars($b['user_email']); ?></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-calendar"></i> من تاريخ:</strong>
                                <?php echo $b['start_date']; ?></p>
                            <p><strong><i class="fas fa-calendar"></i> إلى تاريخ:</strong> <?php echo $b['end_date']; ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-clock"></i> نوع الحجز:</strong>
                                <?php 
                                $types = ['boarding'=>'🏨 إقامة داخلية', 'temporary_care'=>'🏠 رعاية مؤقتة', 'foster'=>'❤️ حضن منزلي', 'training'=>'🎓 تدريب'];
                                echo $types[$b['booking_type']] ?? $b['booking_type'];
                                ?>
                            </p>
                            <p><strong><i class="fas fa-tag"></i> الحالة:</strong> <span
                                    class="status-<?php echo $b['status']; ?>"><?php echo $b['status']; ?></span></p>
                        </div>
                    </div>
                    <?php if(!empty($b['notes'])): ?>
                    <p><strong><i class="fas fa-sticky-note"></i> ملاحظات:</strong>
                        <?php echo nl2br(htmlspecialchars($b['notes'])); ?></p>
                    <?php endif; ?>

                    <form method="POST" class="mt-3 d-flex gap-2 align-items-center">
                        <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                        <select name="status" class="form-select w-auto">
                            <option value="pending" <?php echo $b['status']=='pending'?'selected':''; ?>>قيد الانتظار
                            </option>
                            <option value="confirmed" <?php echo $b['status']=='confirmed'?'selected':''; ?>>تأكيد
                            </option>
                            <option value="completed" <?php echo $b['status']=='completed'?'selected':''; ?>>مكتمل
                            </option>
                            <option value="cancelled" <?php echo $b['status']=='cancelled'?'selected':''; ?>>ملغي
                            </option>
                        </select>
                        <button type="submit" name="update_status" class="btn btn-primary">تحديث الحالة</button>
                    </form>
                </div>
                <?php endwhile; ?>
                <?php else: ?>
                <div class="alert alert-info text-center">لا توجد حجوزات رعاية حالياً</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
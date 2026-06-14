<?php
session_start();
include 'db_connect.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$sql = "SELECT a.*, c.name as clinic_name, c.address, c.phone 
        FROM appointments a 
        JOIN clinics c ON a.clinic_id = c.id 
        WHERE a.user_id = $user_id 
        ORDER BY a.date DESC, a.time DESC";
$result = mysqli_query($conn, $sql);

if(isset($_GET['cancelled'])) {
    showSuccess("✅ تم إلغاء الحجز بنجاح");
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>حجوزات العيادات - PetHub مصر</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        background: #f5f5f5;
        font-family: 'Tahoma';
    }

    .appointment-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: 0.3s;
    }

    .appointment-card:hover {
        transform: translateY(-3px);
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

    .status-cancelled {
        background: #757575;
        color: white;
        padding: 5px 12px;
        border-radius: 40px;
        display: inline-block;
        font-size: 0.8rem;
    }

    .btn-cancel {
        background: #d32f2f;
        color: white;
        border-radius: 40px;
        padding: 5px 15px;
        border: none;
        font-size: 0.8rem;
    }

    .btn-cancel:hover {
        background: #b71c1c;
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
    }

    footer {
        background: #0d47a1;
        color: white;
        text-align: center;
        padding: 20px;
        margin-top: 50px;
    }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="container my-4"><a href="javascript:history.back()" class="btn-back"><i class="fas fa-arrow-right"></i>
            رجوع</a>
        <h2 class="mb-4"><i class="fas fa-calendar-check"></i> حجوزات العيادات</h2>
        <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($a = mysqli_fetch_assoc($result)): ?>
        <div class="appointment-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h5><i class="fas fa-stethoscope" style="color:#0d47a1;"></i> <?php echo $a['clinic_name']; ?></h5>
                <span class="status-<?php echo $a['status']; ?>"><?php echo $a['status']; ?></span>
            </div>
            <p class="mt-2"><i class="fas fa-map-marker-alt"></i> <?php echo $a['address']; ?></p>
            <p><i class="fas fa-phone"></i> <?php echo $a['phone']; ?></p>
            <p><i class="fas fa-calendar"></i> التاريخ: <strong><?php echo $a['date']; ?></strong> | الوقت:
                <strong><?php echo $a['time']; ?></strong>
            </p>
            <p class="small text-muted"><i class="fas fa-clock"></i> تم الحجز: <?php echo $a['created_at']; ?></p>
            <?php if($a['status'] == 'pending'): ?>
            <a href="cancel_appointment.php?id=<?php echo $a['id']; ?>" class="btn-cancel btn"
                onclick="return confirm('هل أنت متأكد من إلغاء هذا الحجز؟')">
                <i class="fas fa-times"></i> إلغاء الحجز
            </a>
            <?php endif; ?>
        </div>
        <?php endwhile; ?>
        <?php else: ?>
        <div class="alert alert-info text-center">لا توجد حجوزات حتى الآن. <a href="clinics.php">احجز موعد الآن</a>
        </div>
        <?php endif; ?>
    </div>
    <footer>
        <p>© 2026 PetHub مصر - نعتني بصحة حيوانك</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
session_start();
include 'db_connect.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// معالجة إلغاء الطلب إذا تم الضغط على زر الإلغاء
if(isset($_GET['cancel_id'])) {
    $cancel_id = (int)$_GET['cancel_id'];
    $check = mysqli_query($conn, "SELECT id FROM adoption_requests WHERE id = $cancel_id AND user_id = $user_id AND status = 'pending'");
    if(mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "UPDATE adoption_requests SET status = 'cancelled' WHERE id = $cancel_id");
        echo "<div class='alert alert-success text-center' style='position:fixed;top:20%;left:50%;transform:translateX(-50%);z-index:9999;background:#2e7d32;color:white;padding:15px 30px;border-radius:50px;'>✅ تم إلغاء طلب التبني بنجاح</div>";
        echo "<script>setTimeout(()=>{ window.location.href='my_adoption_requests.php'; }, 1500);</script>";
        exit();
    }
}

// جلب طلبات التبني الخاصة بالمستخدم
$sql = "SELECT ar.*, a.name as animal_name, a.breed, a.age 
        FROM adoption_requests ar 
        JOIN animals a ON ar.animal_id = a.id 
        WHERE ar.user_id = $user_id 
        ORDER BY ar.request_date DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلبات التبني - PetHub مصر</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        background: #f5f5f5;
        font-family: 'Tahoma', sans-serif;
    }

    .request-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: 0.3s;
    }

    .request-card:hover {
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

    .status-approved {
        background: #0d47a1;
        color: white;
        padding: 5px 12px;
        border-radius: 40px;
        display: inline-block;
        font-size: 0.8rem;
    }

    .status-rejected {
        background: #d32f2f;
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
        padding: 6px 20px;
        border: none;
        font-size: 0.8rem;
        transition: 0.3s;
    }

    .btn-cancel:hover {
        background: #b71c1c;
        transform: scale(1.02);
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
        <h2 class="mb-4"><i class="fas fa-heart"></i> طلبات التبني</h2>

        <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($req = mysqli_fetch_assoc($result)): ?>
        <div class="request-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
                <h5><i class="fas fa-paw" style="color:#0d47a1;"></i>
                    <?php echo htmlspecialchars($req['animal_name']); ?></h5>
                <span class="status-<?php echo $req['status']; ?>"><?php echo $req['status']; ?></span>
            </div>
            <p><i class="fas fa-tag info-icon"></i> <strong>السلالة:</strong>
                <?php echo htmlspecialchars($req['breed']); ?></p>
            <p><i class="fas fa-calendar info-icon"></i> <strong>العمر:</strong> <?php echo floor($req['age']/12); ?>
                سنة</p>
            <p><i class="fas fa-calendar-alt info-icon"></i> <strong>تاريخ الطلب:</strong>
                <?php echo $req['request_date']; ?></p>

            <!-- زر إلغاء الطلب (يظهر فقط للطلبات المعلقة) -->
            <?php if($req['status'] == 'pending'): ?>
            <div class="mt-3">
                <a href="?cancel_id=<?php echo $req['id']; ?>" class="btn-cancel btn"
                    onclick="return confirm('⚠️ هل أنت متأكد من إلغاء طلب التبني؟\n\nلا يمكنك التراجع عن هذا الإجراء.')">
                    <i class="fas fa-times-circle"></i> إلغاء الطلب
                </a>
                <small class="text-muted me-2">⚠️ بعد الإلغاء لا يمكن استرجاع الطلب</small>
            </div>
            <?php elseif($req['status'] == 'approved'): ?>
            <div class="alert alert-success mt-2">
                <i class="fas fa-check-circle"></i> 🎉 تمت الموافقة على طلبك! سيتم التواصل معك قريباً.
            </div>
            <?php elseif($req['status'] == 'rejected'): ?>
            <div class="alert alert-danger mt-2">
                <i class="fas fa-times-circle"></i> 😢 للأسف تم رفض طلب التبني.
            </div>
            <?php elseif($req['status'] == 'cancelled'): ?>
            <div class="alert alert-secondary mt-2">
                <i class="fas fa-info-circle"></i> 📌 تم إلغاء هذا الطلب بواسطتك.
            </div>
            <?php endif; ?>
        </div>
        <?php endwhile; ?>
        <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle fa-2x mb-2 d-block"></i>
            لا توجد طلبات تبني حتى الآن.<br>
            <a href="adoption.php" class="btn btn-paw btn-sm mt-2"
                style="background:#0d47a1;color:white;border-radius:50px;padding:8px 20px;text-decoration:none;display:inline-block;">
                🔍 تصفح حيوانات للتبني
            </a>
        </div>
        <?php endif; ?>
    </div>
    <footer>
        <p><i class="fas fa-paw"></i> PetHub مصر - التبني مسؤولية وحب</p>
        <p class="small">© 2026 جميع الحقوق محفوظة</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
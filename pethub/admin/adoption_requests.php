<?php
session_start();
include '../db_connect.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// ==============================================
// معالجة قبول أو رفض الطلب (هذا هو الجزء المهم)
// ==============================================
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['request_id'])) {
    $request_id = (int)$_POST['request_id'];
    $new_status = mysqli_real_escape_string($conn, $_POST['new_status']);
    
    // التحقق من أن الحالة المدخلة صالحة
    $allowed_status = ['pending', 'approved', 'rejected'];
    if(in_array($new_status, $allowed_status)) {
        $update_query = "UPDATE adoption_requests SET status = '$new_status' WHERE id = $request_id";
        
        if(mysqli_query($conn, $update_query)) {
            $message = ($new_status == 'approved') ? "✅ تم قبول طلب التبني بنجاح" : (($new_status == 'rejected') ? "❌ تم رفض طلب التبني" : "⏳ تم إعادة الطلب للانتظار");
            echo "<div class='alert alert-success text-center' style='position:fixed;top:20%;left:50%;transform:translateX(-50%);z-index:9999;background:#0d47a1;color:white;padding:15px 30px;border-radius:50px;'>$message</div>";
            echo "<script>setTimeout(()=>{ window.location.href='adoption_requests.php'; }, 1500);</script>";
            exit();
        } else {
            echo "<div class='alert alert-danger text-center' style='position:fixed;top:20%;left:50%;transform:translateX(-50%);z-index:9999;'>خطأ في قاعدة البيانات: " . mysqli_error($conn) . "</div>";
        }
    }
}

// جلب جميع طلبات التبني
$sql = "SELECT ar.*, 
        a.name as animal_name, 
        a.breed, 
        a.animal_type, 
        a.age,
        u.name as user_name, 
        u.phone as user_phone, 
        u.email as user_email 
        FROM adoption_requests ar 
        JOIN animals a ON ar.animal_id = a.id 
        JOIN users u ON ar.user_id = u.id 
        ORDER BY ar.request_date DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة طلبات التبني - Admin</title>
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
        position: sticky;
        top: 0;
    }

    .sidebar a {
        color: #e0e0e0;
        text-decoration: none;
        display: block;
        padding: 12px 20px;
        transition: 0.3s;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: #1e88e5;
        color: white;
        padding-right: 25px;
    }

    .sidebar i {
        margin-left: 10px;
        width: 25px;
    }

    .request-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: 0.3s;
    }

    .request-card:hover {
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

    .btn-approve {
        background: #0d47a1;
        color: white;
        border-radius: 40px;
        padding: 5px 20px;
        border: none;
        margin: 2px;
    }

    .btn-reject {
        background: #d32f2f;
        color: white;
        border-radius: 40px;
        padding: 5px 20px;
        border: none;
        margin: 2px;
    }

    .btn-pending {
        background: #ff9800;
        color: white;
        border-radius: 40px;
        padding: 5px 20px;
        border: none;
        margin: 2px;
    }

    .btn-approve:hover {
        background: #1976d2;
    }

    .btn-reject:hover {
        background: #b71c1c;
    }

    .btn-pending:hover {
        background: #e68900;
    }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <div class="text-center py-4">
                    <i class="fas fa-paw fa-3x"></i>
                    <h5 class="mt-2">PetHub Admin</h5>
                    <small><?php echo $_SESSION['user_name']; ?></small>
                </div>
                <hr class="bg-white">
                <a href="index.php"><i class="fas fa-tachometer-alt"></i> الرئيسية</a>
                <a href="products.php"><i class="fas fa-box"></i> المنتجات</a>
                <a href="animals.php"><i class="fas fa-paw"></i> الحيوانات</a>
                <a href="clinics.php"><i class="fas fa-stethoscope"></i> العيادات</a>
                <a href="orders.php"><i class="fas fa-shopping-cart"></i> الطلبات</a>
                <a href="adoption_requests.php" class="active"><i class="fas fa-heart"></i> طلبات التبني</a>
                <hr class="bg-white">
                <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> تسجيل خروج</a>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-heart"></i> إدارة طلبات التبني</h2>
                    <span class="badge bg-primary">مرحباً <?php echo $_SESSION['user_name']; ?></span>
                </div>

                <?php if(!isset($_POST['request_id'])): ?>
                <!-- عرض الطلبات فقط إذا لم يتم معالجة طلب -->
                <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($req = mysqli_fetch_assoc($result)): ?>
                <div class="request-card">
                    <div class="row">
                        <div class="col-md-6">
                            <h5><i class="fas fa-paw" style="color:#0d47a1;"></i> طلب #<?php echo $req['id']; ?> -
                                <?php echo htmlspecialchars($req['animal_name']); ?></h5>
                            <p><strong>السلالة:</strong> <?php echo htmlspecialchars($req['breed']); ?></p>
                            <p><strong>النوع:</strong> <?php echo htmlspecialchars($req['animal_type']); ?></p>
                            <p><strong>العمر:</strong> <?php echo floor($req['age']/12); ?> سنة</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-user"></i> مقدم الطلب:</strong>
                                <?php echo htmlspecialchars($req['user_name']); ?></p>
                            <p><strong><i class="fas fa-phone"></i> الهاتف:</strong>
                                <?php echo htmlspecialchars($req['user_phone']); ?></p>
                            <p><strong><i class="fas fa-envelope"></i> الإيميل:</strong>
                                <?php echo htmlspecialchars($req['user_email']); ?></p>
                            <p><strong><i class="fas fa-calendar"></i> تاريخ الطلب:</strong>
                                <?php echo $req['request_date']; ?></p>
                            <p><strong>الحالة الحالية:</strong> <span
                                    class="status-<?php echo $req['status']; ?>"><?php echo $req['status']; ?></span>
                            </p>
                        </div>
                    </div>

                    <hr>

                    <!-- نموذج منفصل لكل طلب -->
                    <form method="POST" class="d-flex gap-2 flex-wrap">
                        <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">

                        <?php if($req['status'] == 'pending'): ?>
                        <button type="submit" name="new_status" value="approved" class="btn-approve btn"
                            onclick="return confirm('هل أنت متأكد من قبول هذا الطلب؟')">
                            <i class="fas fa-check-circle"></i> قبول الطلب
                        </button>
                        <button type="submit" name="new_status" value="rejected" class="btn-reject btn"
                            onclick="return confirm('هل أنت متأكد من رفض هذا الطلب؟')">
                            <i class="fas fa-times-circle"></i> رفض الطلب
                        </button>
                        <?php elseif($req['status'] == 'approved'): ?>
                        <button type="submit" name="new_status" value="pending" class="btn-pending btn">
                            <i class="fas fa-undo"></i> إعادة للانتظار
                        </button>
                        <div class="alert alert-success mt-2 mb-0">✅ تمت الموافقة على هذا الطلب</div>
                        <?php elseif($req['status'] == 'rejected'): ?>
                        <button type="submit" name="new_status" value="pending" class="btn-pending btn">
                            <i class="fas fa-undo"></i> إعادة للانتظار
                        </button>
                        <div class="alert alert-danger mt-2 mb-0">❌ تم رفض هذا الطلب</div>
                        <?php endif; ?>
                    </form>
                </div>
                <?php endwhile; ?>
                <?php else: ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-2x mb-2 d-block"></i>
                    لا توجد طلبات تبني حالياً
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
session_start();
include '../db_connect.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// تحديث حالة الطلب
if(isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE orders SET status = '$status' WHERE id = $order_id");
    header("Location: orders.php");
    exit();
}

$orders = mysqli_query($conn, "SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إدارة الطلبات - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        background: #f5f5f5;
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

    .status-badge {
        padding: 5px 12px;
        border-radius: 40px;
        font-size: 0.8rem;
        display: inline-block;
    }

    .status-pending {
        background: #ff9800;
        color: white;
    }

    .status-confirmed {
        background: #2196f3;
        color: white;
    }

    .status-shipped {
        background: #9c27b0;
        color: white;
    }

    .status-delivered {
        background: #0d47a1;
        color: white;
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
                <hr><a href="index.php">الرئيسية</a><a href="products.php">المنتجات</a><a
                    href="animals.php">الحيوانات</a><a href="clinics.php">العيادات</a><a href="orders.php"
                    class="active">الطلبات</a><a href="adoption_requests.php">طلبات التبني</a>
                <hr><a href="../logout.php">خروج</a>
            </div>
            <div class="col-md-10 p-4">
                <h2><i class="fas fa-shopping-cart"></i> إدارة الطلبات</h2>
                <div class="table-responsive mt-3">
                    <table class="table table-bordered bg-white">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th>#</th>
                                <th>العميل</th>
                                <th>الإجمالي</th>
                                <th>العنوان</th>
                                <th>الحالة</th>
                                <th>التاريخ</th>
                                <th>تغيير الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($o=mysqli_fetch_assoc($orders)){ echo"<tr><td>{$o['id']}</td><td>{$o['user_name']}</td><td>".number_format($o['total_price'],2)." ج.م</td><td>{$o['delivery_address']}</td><td><span class='status-badge status-{$o['status']}'>{$o['status']}</span></td><td>{$o['order_date']}</td><td><form method='POST' class='d-flex gap-2'><input type='hidden' name='order_id' value='{$o['id']}'><select name='status' class='form-select form-select-sm'><option value='pending'".($o['status']=='pending'?' selected':'').">قيد المعالجة</option><option value='confirmed'".($o['status']=='confirmed'?' selected':'').">مؤكد</option><option value='shipped'".($o['status']=='shipped'?' selected':'').">تم الشحن</option><option value='delivered'".($o['status']=='delivered'?' selected':'').">تم التوصيل</option><option value='cancelled'".($o['status']=='cancelled'?' selected':'').">ملغي</option></select><button type='submit' name='update_status' class='btn btn-sm btn-primary'>تحديث</button></form></td></tr>"; } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
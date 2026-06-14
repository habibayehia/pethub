<?php
session_start();
include '../db_connect.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// إحصائيات عامة
$stats = [];

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
$stats['users'] = mysqli_fetch_assoc($result)['count'];

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM clinics");
$stats['clinics'] = mysqli_fetch_assoc($result)['count'];

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM products");
$stats['products'] = mysqli_fetch_assoc($result)['count'];

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM animals");
$stats['animals'] = mysqli_fetch_assoc($result)['count'];

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders");
$stats['orders'] = mysqli_fetch_assoc($result)['count'];

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM appointments");
$stats['appointments'] = mysqli_fetch_assoc($result)['count'];

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM adoption_requests");
$stats['adoption_requests'] = mysqli_fetch_assoc($result)['count'];

$result = mysqli_query($conn, "SELECT SUM(total_price) as total FROM orders WHERE status = 'delivered'");
$stats['sales'] = mysqli_fetch_assoc($result)['total'] ?? 0;

// آخر 5 طلبات
$recent_orders = mysqli_query($conn, "SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - Admin PetHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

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

    .sidebar a:hover {
        background: #1e88e5;
        color: white;
        padding-right: 25px;
    }

    .sidebar a.active {
        background: #1e88e5;
        color: white;
    }

    .sidebar i {
        margin-left: 10px;
        width: 25px;
    }

    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: bold;
        color: #0d47a1;
    }

    .stat-title {
        color: #666;
        margin-top: 10px;
    }

    .table-custom {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .btn-logout {
        background: #d32f2f;
        color: white;
        border: none;
        border-radius: 50px;
        padding: 8px 20px;
        margin-top: 20px;
        width: 90%;
        margin-right: 5%;
    }

    .btn-logout:hover {
        background: #b71c1c;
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
                <a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> الرئيسية</a>
                <a href="products.php"><i class="fas fa-box"></i> المنتجات</a>
                <a href="animals.php"><i class="fas fa-paw"></i> الحيوانات</a>
                <a href="clinics.php"><i class="fas fa-stethoscope"></i> العيادات</a>
                <a href="orders.php"><i class="fas fa-shopping-cart"></i> الطلبات</a>
                <a href="adoption_requests.php"><i class="fas fa-heart"></i> طلبات التبني</a>
                <hr class="bg-white">
                <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> تسجيل خروج</a>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-tachometer-alt"></i> لوحة التحكم</h2>
                    <span class="badge bg-primary">مرحباً <?php echo $_SESSION['user_name']; ?></span>
                </div>

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $stats['users']; ?></div>
                            <div class="stat-title"><i class="fas fa-users"></i> المستخدمين</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $stats['clinics']; ?></div>
                            <div class="stat-title"><i class="fas fa-stethoscope"></i> العيادات</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $stats['products']; ?></div>
                            <div class="stat-title"><i class="fas fa-box"></i> المنتجات</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $stats['animals']; ?></div>
                            <div class="stat-title"><i class="fas fa-paw"></i> الحيوانات</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $stats['orders']; ?></div>
                            <div class="stat-title"><i class="fas fa-shopping-cart"></i> الطلبات</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $stats['appointments']; ?></div>
                            <div class="stat-title"><i class="fas fa-calendar"></i> المواعيد</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $stats['adoption_requests']; ?></div>
                            <div class="stat-title"><i class="fas fa-heart"></i> طلبات التبني</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo number_format($stats['sales'], 2); ?> ج.م</div>
                            <div class="stat-title"><i class="fas fa-chart-line"></i> إجمالي المبيعات</div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <h4 class="mb-3"><i class="fas fa-clock"></i> آخر الطلبات</h4>
                <div class="table-custom">
                    <table class="table table-bordered mb-0">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th>#</th>
                                <th>العميل</th>
                                <th>الإجمالي</th>
                                <th>الحالة</th>
                                <th>التاريخ</th>
                                <th></th>
                        </thead>
                        <tbody>
                            <?php while($order = mysqli_fetch_assoc($recent_orders)): ?>
                            <tr>
                                <td><?php echo $order['id']; ?></td>
                                <td><?php echo $order['user_name']; ?></td>
                                <td><?php echo number_format($order['total_price'], 2); ?> ج.م</td>
                                <td><span
                                        class="badge bg-<?php echo $order['status']=='pending'?'warning':($order['status']=='delivered'?'success':'secondary'); ?>"><?php echo $order['status']; ?></span>
                                </td>
                                <td><?php echo $order['order_date']; ?></td>
                                <td><a href="orders.php" class="btn btn-sm btn-primary">عرض</a></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
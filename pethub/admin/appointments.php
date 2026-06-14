<?php
session_start();
include '../db_connect.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// تحديث حالة الموعد
if(isset($_POST['update_status'])) {
    $app_id = (int)$_POST['appointment_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE appointments SET status = '$status' WHERE id = $app_id");
    header("Location: appointments.php");
    exit();
}

$appointments = mysqli_query($conn, "SELECT a.*, c.name as clinic_name, u.name as user_name 
                                      FROM appointments a 
                                      JOIN clinics c ON a.clinic_id = c.id 
                                      JOIN users u ON a.user_id = u.id 
                                      ORDER BY a.date DESC, a.time DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إدارة المواعيد - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        font-family: 'Tahoma', sans-serif;
        background: #f0f2f5;
    }

    .sidebar {
        background: linear-gradient(135deg, #1976d2, #0d47a1);
        min-height: 100vh;
        color: white;
    }

    .sidebar a {
        color: white;
        text-decoration: none;
        display: block;
        padding: 12px 20px;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: #0d47a1;
    }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar p-0">
                <div class="text-center py-4"><i class="fas fa-paw fa-3x"></i>
                    <h5>PetHub Admin</h5>
                </div>
                <hr>
                <a href="index.php"><i class="fas fa-tachometer-alt"></i> الرئيسية</a>
                <a href="products.php"><i class="fas fa-box"></i> المنتجات</a>
                <a href="animals.php"><i class="fas fa-paw"></i> الحيوانات</a>
                <a href="clinics.php"><i class="fas fa-stethoscope"></i> العيادات</a>
                <a href="orders.php"><i class="fas fa-shopping-cart"></i> الطلبات</a>
                <a href="appointments.php" class="active"><i class="fas fa-calendar"></i> المواعيد</a>
                <a href="bookings.php"><i class="fas fa-calendar-check"></i> حجوزات الرعاية</a>
                <a href="users.php"><i class="fas fa-users"></i> المستخدمين</a>
                <hr>
                <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> تسجيل خروج</a>
            </div>
            <div class="col-md-10 p-4">
                <h2><i class="fas fa-calendar"></i> إدارة مواعيد العيادات</h2>

                <table class="table table-bordered bg-white">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>العيادة</th>
                            <th>العميل</th>
                            <th>التاريخ</th>
                            <th>الوقت</th>
                            <th>الحالة</th>
                            <th>تغيير الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($app = mysqli_fetch_assoc($appointments)): ?>
                        <tr>
                            <td><?php echo $app['id']; ?></td>
                            <td><?php echo $app['clinic_name']; ?></td>
                            <td><?php echo $app['user_name']; ?></td>
                            <td><?php echo $app['date']; ?></td>
                            <td><?php echo $app['time']; ?></td>
                            <td>
                                <span
                                    class="badge bg-<?php echo $app['status']=='pending'?'warning':($app['status']=='confirmed'?'success':'danger'); ?>">
                                    <?php echo $app['status']; ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="appointment_id" value="<?php echo $app['id']; ?>">
                                    <select name="status" class="form-select form-select-sm w-auto">
                                        <option value="pending" <?php echo $app['status']=='pending'?'selected':''; ?>>
                                            قيد الانتظار</option>
                                        <option value="confirmed"
                                            <?php echo $app['status']=='confirmed'?'selected':''; ?>>تم التأكيد</option>
                                        <option value="cancelled"
                                            <?php echo $app['status']=='cancelled'?'selected':''; ?>>ملغي</option>
                                    </select>
                                    <button type="submit" name="update_status"
                                        class="btn btn-sm btn-primary">تحديث</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>
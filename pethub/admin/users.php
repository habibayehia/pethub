<?php
session_start();
include '../db_connect.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// حذف مستخدم
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    header("Location: users.php");
    exit();
}

// تغيير نوع المستخدم
if(isset($_POST['update_type'])) {
    $user_id = (int)$_POST['user_id'];
    $user_type = mysqli_real_escape_string($conn, $_POST['user_type']);
    mysqli_query($conn, "UPDATE users SET user_type = '$user_type' WHERE id = $user_id");
    header("Location: users.php");
    exit();
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين - Admin</title>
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
                <a href="appointments.php"><i class="fas fa-calendar"></i> المواعيد</a>
                <a href="bookings.php"><i class="fas fa-calendar-check"></i> حجوزات الرعاية</a>
                <a href="users.php" class="active"><i class="fas fa-users"></i> المستخدمين</a>
                <hr>
                <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> تسجيل خروج</a>
            </div>
            <div class="col-md-10 p-4">
                <h2><i class="fas fa-users"></i> إدارة المستخدمين</h2>

                <table class="table table-bordered bg-white">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>الاسم</th>
                            <th>الإيميل</th>
                            <th>الهاتف</th>
                            <th>النوع</th>
                            <th>تاريخ التسجيل</th>
                            <th>تغيير النوع</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($u = mysqli_fetch_assoc($users)): ?>
                        <tr>
                            <td><?php echo $u['id']; ?></td>
                            <td><?php echo $u['name']; ?></td>
                            <td><?php echo $u['email']; ?></td>
                            <td><?php echo $u['phone']; ?></td>
                            <td><?php echo $u['user_type']; ?></td>
                            <td><?php echo $u['created_at']; ?></td>
                            <td>
                                <form method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                    <select name="user_type" class="form-select form-select-sm w-auto">
                                        <option value="customer"
                                            <?php echo $u['user_type']=='customer'?'selected':''; ?>>عميل</option>
                                        <option value="clinic" <?php echo $u['user_type']=='clinic'?'selected':''; ?>>
                                            عيادة</option>
                                        <option value="admin" <?php echo $u['user_type']=='admin'?'selected':''; ?>>مدير
                                        </option>
                                    </select>
                                    <button type="submit" name="update_type"
                                        class="btn btn-sm btn-primary">تحديث</button>
                                </form>
                            </td>
                            <td>
                                <?php if($u['id'] != $_SESSION['user_id']): ?>
                                <a href="?delete=<?php echo $u['id']; ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('حذف المستخدم؟')">حذف</a>
                                <?php endif; ?>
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
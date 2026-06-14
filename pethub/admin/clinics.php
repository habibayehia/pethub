<?php
session_start();
include '../db_connect.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// إضافة عيادة
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_clinic'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $rating = (float)$_POST['rating'];
    
    mysqli_query($conn, "INSERT INTO clinics (user_id, name, address, phone, description, rating) VALUES (1, '$name', '$address', '$phone', '$description', $rating)");
    header("Location: clinics.php");
    exit();
}

// حذف عيادة
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM clinics WHERE id = $id");
    header("Location: clinics.php");
    exit();
}

$clinics = mysqli_query($conn, "SELECT * FROM clinics ORDER BY rating DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إدارة العيادات - Admin</title>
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
                    href="animals.php">الحيوانات</a><a href="clinics.php" class="active">العيادات</a><a
                    href="orders.php">الطلبات</a><a href="adoption_requests.php">طلبات التبني</a>
                <hr><a href="../logout.php">خروج</a>
            </div>
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between">
                    <h2><i class="fas fa-stethoscope"></i> إدارة العيادات</h2><button class="btn btn-primary"
                        data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus"></i> إضافة
                        عيادة</button>
                </div>
                <div class="table-responsive mt-3">
                    <table class="table table-bordered bg-white">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th>ID</th>
                                <th>اسم العيادة</th>
                                <th>العنوان</th>
                                <th>الهاتف</th>
                                <th>التقييم</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($c=mysqli_fetch_assoc($clinics)){ echo"<tr><td>{$c['id']}</td><td>{$c['name']}</td><td>{$c['address']}</td><td>{$c['phone']}</td><td>{$c['rating']} <i class='fas fa-star' style='color:#ffc107;'></i></td><td><a href='?delete={$c['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"حذف العيادة؟\")'><i class='fas fa-trash'></i> حذف</a></td></tr>"; } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5>إضافة عيادة جديدة</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body"><input type="text" name="name" class="form-control mb-2"
                            placeholder="اسم العيادة" required><input type="text" name="address"
                            class="form-control mb-2" placeholder="العنوان" required><input type="tel" name="phone"
                            class="form-control mb-2" placeholder="رقم الهاتف" required><textarea name="description"
                            class="form-control mb-2" rows="3" placeholder="وصف العيادة"></textarea><select
                            name="rating" class="form-control">
                            <option value="5">★★★★★ (5)</option>
                            <option value="4">★★★★☆ (4)</option>
                            <option value="3">★★★☆☆ (3)</option>
                        </select></div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">إلغاء</button><button type="submit" name="add_clinic"
                            class="btn btn-primary">حفظ</button></div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
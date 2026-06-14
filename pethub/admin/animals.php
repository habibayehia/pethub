<?php
session_start();
include '../db_connect.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// إضافة حيوان
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_animal'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $animal_type = mysqli_real_escape_string($conn, $_POST['animal_type']);
    $breed = mysqli_real_escape_string($conn, $_POST['breed']);
    $age = (int)$_POST['age'];
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $price = (float)$_POST['price'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $is_vaccinated = isset($_POST['is_vaccinated']) ? 1 : 0;
    
    mysqli_query($conn, "INSERT INTO animals (seller_id, name, animal_type, breed, age, gender, price, description, is_vaccinated, status) VALUES (1, '$name', '$animal_type', '$breed', $age, '$gender', $price, '$description', $is_vaccinated, 'available')");
    header("Location: animals.php");
    exit();
}

// حذف حيوان
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM animals WHERE id = $id");
    header("Location: animals.php");
    exit();
}

$animals = mysqli_query($conn, "SELECT * FROM animals ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إدارة الحيوانات - Admin</title>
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
                <hr><a href="index.php">الرئيسية</a><a href="products.php">المنتجات</a><a href="animals.php"
                    class="active">الحيوانات</a><a href="clinics.php">العيادات</a><a href="orders.php">الطلبات</a><a
                    href="adoption_requests.php">طلبات التبني</a>
                <hr><a href="../logout.php">خروج</a>
            </div>
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between">
                    <h2><i class="fas fa-paw"></i> إدارة الحيوانات</h2><button class="btn btn-primary"
                        data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus"></i> إضافة
                        حيوان</button>
                </div>
                <div class="table-responsive mt-3">
                    <table class="table table-bordered bg-white">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th>ID</th>
                                <th>الاسم</th>
                                <th>النوع</th>
                                <th>السعر</th>
                                <th>الحالة</th>
                                <th>مطعم</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($a=mysqli_fetch_assoc($animals)){ echo"<tr><td>{$a['id']}</td><td>{$a['name']}</td><td>{$a['animal_type']}</td><td>".($a['price']==0?'مجاني':number_format($a['price'],2).' ج.م')."</td><td>{$a['status']}</td><td>".($a['is_vaccinated']?'نعم':'لا')."</td><td><a href='?delete={$a['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"حذف الحيوان؟\")'><i class='fas fa-trash'></i> حذف</a></td></tr>"; } ?>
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
                    <h5>إضافة حيوان جديد</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body"><input type="text" name="name" class="form-control mb-2"
                            placeholder="اسم الحيوان" required><select name="animal_type" class="form-control mb-2">
                            <option value="cat">قطة</option>
                            <option value="dog">كلب</option>
                        </select><input type="text" name="breed" class="form-control mb-2" placeholder="السلالة"
                            required><input type="number" name="age" class="form-control mb-2"
                            placeholder="العمر (بالشهور)" required><select name="gender" class="form-control mb-2">
                            <option value="male">ذكر</option>
                            <option value="female">أنثى</option>
                        </select><input type="number" name="price" class="form-control mb-2"
                            placeholder="السعر (0 للتبني المجاني)" step="0.01"><textarea name="description"
                            class="form-control mb-2" rows="3" placeholder="وصف الحيوان"></textarea><label><input
                                type="checkbox" name="is_vaccinated"> مطعم</label></div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">إلغاء</button><button type="submit" name="add_animal"
                            class="btn btn-primary">حفظ</button></div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
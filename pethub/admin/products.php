<?php
session_start();
include '../db_connect.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// إضافة منتج
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $animal_type = mysqli_real_escape_string($conn, $_POST['animal_type']);
    
    mysqli_query($conn, "INSERT INTO products (vendor_id, name, category, price, stock, description, animal_type) VALUES (1, '$name', '$category', $price, $stock, '$description', '$animal_type')");
    header("Location: products.php");
    exit();
}

// حذف منتج
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    header("Location: products.php");
    exit();
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إدارة المنتجات - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        background: #f5f5f5;
        font-family: 'Tahoma';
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

    .sidebar i {
        margin-left: 10px;
    }

    .table-custom {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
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
                <hr><a href="index.php"><i class="fas fa-tachometer-alt"></i> الرئيسية</a><a href="products.php"
                    class="active"><i class="fas fa-box"></i> المنتجات</a><a href="animals.php"><i
                        class="fas fa-paw"></i> الحيوانات</a><a href="clinics.php"><i class="fas fa-stethoscope"></i>
                    العيادات</a><a href="orders.php"><i class="fas fa-shopping-cart"></i> الطلبات</a><a
                    href="adoption_requests.php"><i class="fas fa-heart"></i> طلبات التبني</a>
                <hr><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> خروج</a>
            </div>
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between">
                    <h2><i class="fas fa-box"></i> إدارة المنتجات</h2><button class="btn btn-primary"
                        data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus"></i> إضافة
                        منتج</button>
                </div>
                <div class="table-custom mt-3">
                    <table class="table table-bordered mb-0">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th>ID</th>
                                <th>الاسم</th>
                                <th>التصنيف</th>
                                <th>السعر</th>
                                <th>المخزون</th>
                                <th>نوع الحيوان</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($p=mysqli_fetch_assoc($products)){ echo"<tr><td>{$p['id']}</td><td>{$p['name']}</td><td>{$p['category']}</td><td>".number_format($p['price'],2)." ج.م</td><td>{$p['stock']}</td><td>{$p['animal_type']}</td><td><a href='?delete={$p['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"حذف المنتج؟\")'><i class='fas fa-trash'></i> حذف</a></td></tr>"; } ?>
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
                    <h5>إضافة منتج جديد</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body"><input type="text" name="name" class="form-control mb-2"
                            placeholder="اسم المنتج" required><select name="category" class="form-control mb-2">
                            <option value="dry_food">دراي فود</option>
                            <option value="wet_food">فود رطب</option>
                            <option value="accessories">اكسسوارات</option>
                            <option value="medicines">أدوية</option>
                            <option value="toys">ألعاب</option>
                        </select><input type="number" name="price" class="form-control mb-2" placeholder="السعر"
                            step="0.01" required><input type="number" name="stock" class="form-control mb-2"
                            placeholder="المخزون" required><select name="animal_type" class="form-control mb-2">
                            <option value="cat">قطط</option>
                            <option value="dog">كلاب</option>
                        </select><textarea name="description" class="form-control" rows="3"
                            placeholder="وصف المنتج"></textarea></div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">إلغاء</button><button type="submit" name="add_product"
                            class="btn btn-primary">حفظ</button></div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
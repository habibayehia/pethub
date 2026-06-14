<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// إضافة حيوان
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_animal'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $animal_type = $_POST['animal_type'];
    $breed = mysqli_real_escape_string($conn, $_POST['breed']);
    $age = (int)$_POST['age'];
    $gender = $_POST['gender'];
    $price = (float)$_POST['price'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $is_vaccinated = isset($_POST['is_vaccinated']) ? 1 : 0;
    
    $sql = "INSERT INTO animals (seller_id, name, animal_type, breed, age, gender, price, description, is_vaccinated, status) 
            VALUES (1, '$name', '$animal_type', '$breed', $age, '$gender', $price, '$description', $is_vaccinated, 'available')";
    mysqli_query($conn, $sql);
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
        background: #faf5ff;
        font-family: 'Tahoma', sans-serif;
    }

    .sidebar {
        background: linear-gradient(135deg, #0d47a1, #1976d2);
        min-height: 100vh;
        color: white;
    }

    .sidebar a {
        color: white;
        text-decoration: none;
        display: block;
        padding: 12px 20px;
        transition: 0.3s;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: #1976d2;
    }

    .btn-purple {
        background: #0d47a1;
        color: white;
        border: none;
    }

    .btn-purple:hover {
        background: #1976d2;
        color: white;
    }

    footer {
        background: #0d47a1;
        color: white;
        text-align: center;
        padding: 15px;
        margin-top: 30px;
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
                <a href="animals.php" class="active"><i class="fas fa-paw"></i> الحيوانات</a>
                <a href="clinics.php"><i class="fas fa-stethoscope"></i> العيادات</a>
                <a href="orders.php"><i class="fas fa-shopping-cart"></i> الطلبات</a>
                <hr>
                <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> تسجيل خروج</a>
            </div>
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 style="color: #0d47a1;"><i class="fas fa-paw"></i> إدارة الحيوانات</h2>
                    <button class="btn btn-purple" data-bs-toggle="modal" data-bs-target="#addAnimalModal"><i
                            class="fas fa-plus"></i> إضافة حيوان</button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered bg-white">
                        <thead class="table-purple" style="background: #0d47a1; color: white;">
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
                            <?php while($a = mysqli_fetch_assoc($animals)): ?>
                            <tr>
                                <td><?php echo $a['id']; ?></td>
                                <td><?php echo $a['name']; ?></td>
                                <td><?php echo $a['animal_type']; ?></td>
                                <td><?php echo $a['price'] == 0 ? 'مجاني' : number_format($a['price'], 2).' ج.م'; ?>
                                </td>
                                <td><?php echo $a['status']; ?></td>
                                <td><?php echo $a['is_vaccinated'] ? 'نعم' : 'لا'; ?></td>
                                <td><a href="?delete=<?php echo $a['id']; ?>" class="btn btn-sm btn-danger"
                                        onclick="return confirm('حذف الحيوان؟')">حذف</a></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addAnimalModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="background: #0d47a1; color: white;">
                    <h5>إضافة حيوان جديد</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="text" name="name" class="form-control mb-2" placeholder="اسم الحيوان" required>
                        <select name="animal_type" class="form-control mb-2" required>
                            <option value="cat">قطة</option>
                            <option value="dog">كلب</option>
                            <option value="bird">طائر</option>
                            <option value="rabbit">أرنب</option>
                        </select>
                        <input type="text" name="breed" class="form-control mb-2" placeholder="السلالة" required>
                        <input type="number" name="age" class="form-control mb-2" placeholder="العمر (بالشهور)"
                            required>
                        <select name="gender" class="form-control mb-2">
                            <option value="male">ذكر</option>
                            <option value="female">أنثى</option>
                        </select>
                        <input type="number" name="price" class="form-control mb-2"
                            placeholder="السعر (0 للتبني المجاني)" step="0.01">
                        <textarea name="description" class="form-control mb-2" placeholder="وصف الحيوان"
                            rows="3"></textarea>
                        <label><input type="checkbox" name="is_vaccinated"> مطعم</label>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" name="add_animal" class="btn"
                            style="background: #0d47a1; color: white;">إضافة</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
session_start();
include 'db_connect.php';
requireLogin();

$keyword = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$type = isset($_GET['type']) ? $_GET['type'] : 'all';

$products = [];
$animals = [];
$clinics = [];

if($type == 'all' || $type == 'products') {
    $sql = "SELECT * FROM products WHERE name LIKE '%$keyword%' OR description LIKE '%$keyword%'";
    $products = mysqli_query($conn, $sql);
}
if($type == 'all' || $type == 'animals') {
    $sql = "SELECT * FROM animals WHERE name LIKE '%$keyword%' OR description LIKE '%$keyword%' OR breed LIKE '%$keyword%'";
    $animals = mysqli_query($conn, $sql);
}
if($type == 'all' || $type == 'clinics') {
    $sql = "SELECT * FROM clinics WHERE name LIKE '%$keyword%' OR address LIKE '%$keyword%'";
    $clinics = mysqli_query($conn, $sql);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نتائج البحث - PetHub مصر</title>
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

    .result-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: 0.3s;
    }

    .result-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .search-box {
        max-width: 600px;
        margin: 0 auto 40px;
    }

    .search-box input {
        border-radius: 50px;
        padding: 12px 20px;
        border: 1px solid #ddd;
    }

    .search-box button {
        border-radius: 50px;
        padding: 12px 25px;
    }

    .btn-paw {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 5px 15px;
        border: none;
        transition: 0.3s;
    }

    .btn-paw:hover {
        background: #1976d2;
        transform: scale(1.02);
    }

    .btn-paw::before {
        content: '🐾';
        margin-left: 6px;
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

    h4 {
        color: #0d47a1;
    }

    .result-count {
        background: #e3f2fd;
        border-radius: 20px;
        padding: 10px 20px;
        margin-bottom: 20px;
    }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="container my-4">
        <a href="javascript:history.back()" class="btn-back"><i class="fas fa-arrow-right"></i> رجوع</a>

        <div class="search-box">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="q" class="form-control form-control-lg"
                    placeholder="🔍 ابحث عن منتج، حيوان، عيادة..." value="<?php echo htmlspecialchars($keyword); ?>"
                    required>
                <select name="type" class="form-select w-auto">
                    <option value="all" <?php echo $type=='all'?'selected':''; ?>>الكل</option>
                    <option value="products" <?php echo $type=='products'?'selected':''; ?>>🛍️ منتجات</option>
                    <option value="animals" <?php echo $type=='animals'?'selected':''; ?>>🐾 حيوانات</option>
                    <option value="clinics" <?php echo $type=='clinics'?'selected':''; ?>>🏥 عيادات</option>
                </select>
                <button type="submit" class="btn btn-primary" style="border-radius:50px;"><i class="fas fa-search"></i>
                    بحث</button>
            </form>
        </div>

        <?php if($keyword != ''): ?>
        <div class="result-count text-center">
            <i class="fas fa-search"></i> نتائج البحث عن: <strong>"<?php echo htmlspecialchars($keyword); ?>"</strong>
        </div>

        <!-- المنتجات -->
        <?php if(($type == 'all' || $type == 'products') && mysqli_num_rows($products) > 0): ?>
        <h4 class="mt-4"><i class="fas fa-box"></i> منتجات</h4>
        <?php while($p = mysqli_fetch_assoc($products)): ?>
        <div class="result-card d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <strong><?php echo htmlspecialchars($p['name']); ?></strong><br>
                <small class="text-muted"><?php echo htmlspecialchars($p['category']); ?> |
                    <?php echo number_format($p['price'],2); ?> ج.م</small>
            </div>
            <a href="product_details.php?id=<?php echo $p['id']; ?>" class="btn-paw btn btn-sm mt-2 mt-sm-0">تفاصيل</a>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>

        <!-- الحيوانات -->
        <?php if(($type == 'all' || $type == 'animals') && mysqli_num_rows($animals) > 0): ?>
        <h4 class="mt-4"><i class="fas fa-paw"></i> حيوانات</h4>
        <?php while($a = mysqli_fetch_assoc($animals)): 
                $link = $a['price'] == 0 ? 'animal_details.php' : 'animal_purchase.php';
                $price_text = $a['price'] == 0 ? '🎁 مجاناً للتبني' : '💰 '.number_format($a['price'],2).' ج.م';
            ?>
        <div class="result-card d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <strong><?php echo htmlspecialchars($a['name']); ?></strong><br>
                <small class="text-muted"><?php echo htmlspecialchars($a['breed']); ?> |
                    <?php echo $price_text; ?></small>
            </div>
            <a href="<?php echo $link; ?>?id=<?php echo $a['id']; ?>" class="btn-paw btn btn-sm mt-2 mt-sm-0">تفاصيل</a>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>

        <!-- العيادات -->
        <?php if(($type == 'all' || $type == 'clinics') && mysqli_num_rows($clinics) > 0): ?>
        <h4 class="mt-4"><i class="fas fa-stethoscope"></i> عيادات بيطرية</h4>
        <?php while($c = mysqli_fetch_assoc($clinics)): ?>
        <div class="result-card d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <strong><?php echo htmlspecialchars($c['name']); ?></strong><br>
                <small class="text-muted"><i class="fas fa-map-marker-alt"></i>
                    <?php echo htmlspecialchars($c['address']); ?></small>
            </div>
            <a href="clinics.php" class="btn-paw btn btn-sm mt-2 mt-sm-0">عرض</a>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>

        <!-- لا توجد نتائج -->
        <?php if(mysqli_num_rows($products) == 0 && mysqli_num_rows($animals) == 0 && mysqli_num_rows($clinics) == 0): ?>
        <div class="alert alert-warning text-center mt-4">
            <i class="fas fa-search fa-2x mb-2 d-block"></i>
            😢 لا توجد نتائج مطابقة لبحثك "<?php echo htmlspecialchars($keyword); ?>"
            <br><small>جرب كلمات أخرى أو ابحث عن شيء مختلف</small>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
    <footer>
        <p><i class="fas fa-paw"></i> PetHub مصر - البحث المتقدم</p>
        <p class="small">© 2026 جميع الحقوق محفوظة</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
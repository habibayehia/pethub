<?php
session_start();
include 'db_connect.php';
requireLogin(); // تأكيد تسجيل الدخول قبل عرض الصفحة
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetHub مصر - الرئيسية</title>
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

    .hero {
        background: linear-gradient(135deg, #0a2472, #0d47a1);
        color: white;
        padding: 100px 0;
        text-align: center;
    }

    .hero h1 {
        font-size: 3rem;
        margin-bottom: 20px;
    }

    .hero h1 i {
        color: #ff9800;
    }

    .search-box {
        max-width: 600px;
        margin: 30px auto 0;
    }

    .search-box input {
        border-radius: 50px;
        padding: 15px 25px;
        border: none;
        font-size: 1.1rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
    }

    .search-box button {
        border-radius: 50px;
        padding: 15px 30px;
    }

    /* زر البحث الرئيسي */
    .btn-paw {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 12px 30px;
        border: none;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-paw::before {
        content: '🐾';
        margin-left: 10px;
    }

    .btn-paw:hover {
        transform: scale(1.05);
        background: #1976d2;
    }

    /* أزرار الخدمات الصغيرة */
    .service-btn {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 8px 25px;
        border: none;
        font-weight: bold;
        transition: 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .service-btn::before {
        content: '🐾';
        margin-left: 8px;
    }

    .service-btn:hover {
        transform: scale(1.05);
        background: #1976d2;
        color: white;
    }

    /* زر التبني المميز */
    .btn-adopt {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 8px 25px;
        border: none;
        font-weight: bold;
        transition: 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-adopt::before {
        content: '🐾';
        margin-left: 8px;
    }

    .btn-adopt:hover {
        transform: scale(1.05);
        background: #1976d2;
        color: white;
    }

    .service-card {
        background: white;
        border-radius: 25px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        height: 100%;
        transition: 0.3s;
    }

    .service-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .service-icon {
        font-size: 50px;
        color: #0d47a1;
        margin-bottom: 20px;
    }

    footer {
        background: #0a2472;
        color: white;
        text-align: center;
        padding: 25px;
        margin-top: 60px;
    }

    footer p {
        color: white;
    }

    h2 {
        color: #0d47a1;
    }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="hero">
        <div class="container">
            <h1><i class="fas fa-paw"></i> مرحباً <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
            <p class="lead">كل ما يخص حيوانك الأليف في مكان واحد</p>
            <div class="search-box">
                <form action="search.php" method="GET" class="d-flex gap-2">
                    <input type="text" name="q" class="form-control" placeholder="🔍 ابحث عن منتج، حيوان، عيادة..."
                        required>
                    <button type="submit" class="btn-paw btn">بحث</button>
                </form>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <h2 class="text-center mb-5"><i class="fas fa-paw"></i> خدماتنا</h2>
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-box"></i></div>
                    <h5>منتجات</h5>
                    <p>أكل صحي، إكسسوارات، ألعاب</p>
                    <a href="products.php" class="service-btn btn btn-sm">تسوق</a>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-heart"></i></div>
                    <h5>تبني مجاناً</h5>
                    <p>أنقذ حياة حيوان</p>
                    <a href="adoption.php" class="btn-adopt btn btn-sm">تبنى</a>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-tag"></i></div>
                    <h5>حيوانات للبيع</h5>
                    <p>أفضل السلالات</p>
                    <a href="pets_for_sale.php" class="service-btn btn btn-sm">اشتري</a>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-stethoscope"></i></div>
                    <h5>عيادات بيطرية</h5>
                    <p>أفضل الأطباء في مصر</p>
                    <a href="clinics.php" class="service-btn btn btn-sm">احجز</a>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <p><i class="fas fa-paw"></i> PetHub مصر - نحمي الحيوانات ونجد لها بيوتاً دافئة</p>
            <p class="small">© 2026 جميع الحقوق محفوظة</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
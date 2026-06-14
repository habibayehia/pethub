<?php
session_start();
include 'db_connect.php';
requireLogin();

$sql = "SELECT p.*, u.name as seller_name FROM products p JOIN users u ON p.vendor_id = u.id ORDER BY p.created_at DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>المنتجات - PetHub مصر</title>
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
        background: linear-gradient(135deg, #0d47a1, #1565c0);
        color: white;
        padding: 50px 0;
        text-align: center;
        margin-bottom: 40px;
    }

    .product-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        height: 100%;
        transition: 0.3s;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .product-price {
        color: #0d47a1;
        font-size: 1.3rem;
        font-weight: bold;
    }

    .category-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #0d47a1;
        color: white;
        border-radius: 40px;
        padding: 4px 12px;
        font-size: 0.7rem;
    }

    .btn-paw {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 8px 12px;
        width: 100%;
        border: none;
        margin-top: 5px;
        transition: 0.3s;
    }

    .btn-paw:hover {
        background: #1976d2;
        transform: scale(1.02);
    }

    .btn-paw::before {
        content: '🐾';
        margin-left: 8px;
    }

    .btn-details {
        background: #1565c0;
    }

    .btn-details:hover {
        background: #0d47a1;
    }

    footer {
        background: #0d47a1;
        color: white;
        text-align: center;
        padding: 20px;
        margin-top: 50px;
    }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="hero">
        <div class="container">
            <h1><i class="fas fa-box"></i> منتجات الحيوانات الأليفة</h1>
            <p class="lead">أكل صحي - إكسسوارات - ألعاب - أدوية</p>
        </div>
    </div>
    <div class="container my-4">
        <div class="row">
            <?php while($p = mysqli_fetch_assoc($result)): 
    $cat_names = ['dry_food'=>'🍖 دراي فود', 'wet_food'=>'🥫 فود رطب', 'accessories'=>'🎀 اكسسوارات', 'medicines'=>'💊 أدوية', 'toys'=>'🧸 ألعاب'];
?>
            <div class="col-md-3 mb-4">
                <div class="product-card"><span
                        class="category-badge"><?php echo $cat_names[$p['category']] ?? $p['category']; ?></span>
                    <div class="text-center"><i class="fas fa-bone fa-4x" style="color:#0d47a1;"></i></div>
                    <h5 class="text-center"><?php echo $p['name']; ?></h5>
                    <p class="small text-muted text-center"><?php echo mb_substr($p['description'],0,60); ?>...</p>
                    <div class="product-price text-center"><?php echo number_format($p['price'],2); ?> ج.م</div>
                    <div class="small text-muted text-center mb-2"><i class="fas fa-box"></i> المخزون:
                        <?php echo $p['stock']; ?> | <i class="fas fa-paw"></i>
                        <?php echo $p['animal_type']=='cat'?'قطط':'كلاب'; ?></div>
                    <button onclick="addToCart(<?php echo $p['id']; ?>)" class="btn-paw btn">أضف للسلة</button>
                    <button onclick="location.href='product_details.php?id=<?php echo $p['id']; ?>'"
                        class="btn-paw btn btn-details mt-2">تفاصيل</button>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <footer>
        <p>© 2026 PetHub مصر - منتجات آمنة لحيوانك</p>
    </footer>
    <script>
    function addToCart(id) {
        fetch('add_to_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'product_id=' + id + '&quantity=1'
        }).then(r => r.json()).then(d => {
            if (d.success) alert('✅ تمت الإضافة');
            else alert('❌ ' + d.message);
        });
    }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
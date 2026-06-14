<?php
session_start();
include 'db_connect.php';
requireLogin();
$id = (int)$_GET['id'];
$sql = "SELECT p.*, u.id as seller_id, u.name as seller_name FROM products p JOIN users u ON p.vendor_id = u.id WHERE p.id = $id";
$result = mysqli_query($conn, $sql);
if(mysqli_num_rows($result)==0){ header("Location: products.php"); exit(); }
$p = mysqli_fetch_assoc($result);
$cat_names = ['dry_food'=>'دراي فود', 'wet_food'=>'فود رطب', 'accessories'=>'اكسسوارات', 'medicines'=>'أدوية', 'toys'=>'ألعاب'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title><?php echo $p['name']; ?> - PetHub مصر</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        background: #f5f5f5;
        font-family: 'Tahoma';
    }

    .card {
        background: white;
        border-radius: 25px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    }

    .product-price {
        color: #0d47a1;
        font-size: 2rem;
        font-weight: bold;
    }

    .btn-paw {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 12px;
        width: 100%;
        border: none;
        margin-top: 10px;
    }

    .btn-paw::before {
        content: '🐾';
        margin-left: 10px;
    }

    .btn-chat {
        background: #1565c0;
        color: white;
        border-radius: 50px;
        padding: 12px;
        width: 100%;
        border: none;
        margin-bottom: 10px;
    }

    .btn-chat::before {
        content: '💬';
        margin-left: 10px;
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
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="container my-4"><a href="javascript:history.back()" class="btn-back"><i class="fas fa-arrow-right"></i>
            رجوع</a>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="text-center"><i class="fas fa-bone fa-5x" style="color:#0d47a1;"></i></div>
                    <h2 class="text-center"><?php echo $p['name']; ?></h2>
                    <div class="product-price text-center"><?php echo number_format($p['price'],2); ?> ج.م</div>
                    <hr>
                    <p><i class="fas fa-tag"></i> <strong>التصنيف:</strong>
                        <?php echo $cat_names[$p['category']] ?? $p['category']; ?></p>
                    <p><i class="fas fa-paw"></i> <strong>مناسب لـ:</strong>
                        <?php echo $p['animal_type']=='cat'?'قطط':'كلاب'; ?></p>
                    <p><i class="fas fa-box"></i> <strong>المخزون:</strong> <?php echo $p['stock']; ?> قطعة</p>
                    <hr>
                    <h5>📝 وصف المنتج</h5>
                    <p><?php echo nl2br($p['description']); ?></p>
                    <hr>
                    <h5><i class="fas fa-store"></i> البائع</h5>
                    <p><?php echo $p['seller_name']; ?></p>
                    <button onclick="startChat(<?php echo $p['seller_id']; ?>,<?php echo $p['id']; ?>,'product')"
                        class="btn-chat btn">تواصل مع البائع</button>
                    <button onclick="addToCart(<?php echo $p['id']; ?>)" class="btn-paw btn">أضف إلى السلة</button>
                </div>
            </div>
        </div>
    </div>
    <script>
    function addToCart(id) {
        fetch('add_to_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'product_id=' + id + '&quantity=1'
        }).then(r => r.json()).then(d => {
            if (d.success) {
                alert('✅ تمت الإضافة');
            } else {
                alert('❌ ' + d.message);
            }
        });
    }

    function startChat(sid, iid, type) {
        fetch('create_conversation.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'seller_id=' + sid + '&item_id=' + iid + '&type=' + type
        }).then(r => r.json()).then(d => {
            if (d.success) window.location.href = 'chat.php?id=' + d.conversation_id;
        });
    }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
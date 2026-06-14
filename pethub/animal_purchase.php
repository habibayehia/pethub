<?php
session_start();
include 'db_connect.php';
requireLogin();

$id = (int)$_GET['id'];
$sql = "SELECT a.*, u.id as seller_id, u.name as seller_name, u.phone as seller_phone 
        FROM animals a 
        JOIN users u ON a.seller_id = u.id 
        WHERE a.id = $id AND a.price > 0";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0) {
    header("Location: pets_for_sale.php");
    exit();
}

$a = mysqli_fetch_assoc($result);
$seller_id = $a['seller_id'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>شراء <?php echo $a['name']; ?> - PetHub مصر</title>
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
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .price-tag {
        color: #ff9800;
        font-size: 1.8rem;
        font-weight: bold;
    }

    .btn-buy {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 12px;
        width: 100%;
        border: none;
        margin-top: 10px;
        transition: 0.3s;
    }

    .btn-buy:hover {
        background: #1976d2;
        transform: scale(1.02);
    }

    .btn-buy::before {
        content: '🐾';
        margin-left: 10px;
    }

    .btn-chat {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 12px;
        width: 100%;
        border: none;
        margin-bottom: 10px;
        transition: 0.3s;
    }

    .btn-chat:hover {
        background: #0d47a1;
        transform: scale(1.02);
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

    .info-icon {
        color: #0d47a1;
        width: 25px;
        display: inline-block;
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
                    <div class="text-center"><i class="fas fa-paw fa-5x" style="color:#0d47a1;"></i></div>
                    <h2 class="text-center"><?php echo $a['name']; ?></h2>
                    <div class="text-center mb-3"><span class="price-tag">💰 <?php echo number_format($a['price'],2); ?>
                            ج.م</span></div>
                    <hr>
                    <p><i class="fas fa-tag info-icon"></i> <strong>السلالة:</strong> <?php echo $a['breed']; ?></p>
                    <p><i class="fas fa-calendar info-icon"></i> <strong>العمر:</strong>
                        <?php echo floor($a['age']/12); ?> سنة و <?php echo $a['age']%12; ?> شهر</p>
                    <p><i class="fas fa-<?php echo $a['gender']=='male'?'mars':'venus'; ?> info-icon"></i>
                        <strong>الجنس:</strong> <?php echo $a['gender']=='male'?'ذكر':'أنثى'; ?>
                    </p>
                    <p><i class="fas fa-syringe info-icon"></i> <strong>مطعم:</strong>
                        <?php echo isset($a['is_vaccinated']) ? ($a['is_vaccinated'] ? 'نعم ✅' : 'لا ❌') : 'غير محدد'; ?>
                    </p>
                    <p><i class="fas fa-heart info-icon"></i> <strong>معقم:</strong>
                        <?php echo isset($a['is_neutered']) ? ($a['is_neutered'] ? 'نعم ✅' : 'لا ❌') : 'غير محدد'; ?>
                    </p>
                    <hr>
                    <h5><i class="fas fa-align-left info-icon"></i> وصف الحيوان</h5>
                    <p><?php echo nl2br($a['description']); ?></p>
                    <hr>
                    <h5><i class="fas fa-user info-icon"></i> معلومات البائع</h5>
                    <p><i class="fas fa-user"></i> <?php echo $a['seller_name']; ?></p>
                    <p><i class="fas fa-phone"></i> <?php echo $a['seller_phone']; ?></p>

                    <div class="mt-4">
                        <button onclick="startChat(<?php echo $seller_id; ?>, <?php echo $id; ?>, 'animal')"
                            class="btn-chat btn">تواصل مع البائع</button>
                        <button onclick="buyNow(<?php echo $a['id']; ?>)" class="btn-buy btn">شراء الآن</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
    function startChat(sellerId, itemId, type) {
        <?php if(!isset($_SESSION['user_id'])): ?>
        alert('برجاء تسجيل الدخول أولاً');
        window.location.href = 'login.php';
        return;
        <?php endif; ?>
        fetch('create_conversation.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'seller_id=' + sellerId + '&item_id=' + itemId + '&type=' + type
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'chat.php?id=' + data.conversation_id;
                } else {
                    alert('حدث خطأ، حاول مرة أخرى');
                }
            });
    }

    function buyNow(animalId) {
        if (confirm('هل أنت متأكد من رغبتك في شراء هذا الحيوان؟')) {
            // إضافة الحيوان إلى السلة كمنتج مؤقت
            fetch('add_animal_to_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'animal_id=' + animalId + '&price=<?php echo $a['price']; ?>'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ تم إضافة الحيوان إلى السلة');
                        window.location.href = 'cart.php';
                    } else {
                        alert('❌ ' + data.message);
                    }
                });
        }
    }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
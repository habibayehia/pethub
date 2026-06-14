<?php
session_start();
include 'db_connect.php';
requireLogin();

$sql = "SELECT a.*, u.id as seller_id, u.name as seller_name 
        FROM animals a 
        JOIN users u ON a.seller_id = u.id 
        WHERE a.price > 0 AND a.status = 'available' 
        ORDER BY a.created_at DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>حيوانات للبيع - PetHub مصر</title>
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

    .animal-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        height: 100%;
        transition: 0.3s;
    }

    .animal-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .price-badge {
        background: #ff9800;
        color: white;
        padding: 5px 15px;
        border-radius: 40px;
        display: inline-block;
        font-size: 0.9rem;
    }

    .btn-paw {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 10px;
        width: 100%;
        border: none;
        margin-top: 10px;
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

    .btn-chat {
        background: #1565c0;
        color: white;
        border-radius: 50px;
        padding: 10px;
        width: 100%;
        border: none;
        margin-top: 5px;
        transition: 0.3s;
    }

    .btn-chat:hover {
        background: #0d47a1;
        transform: scale(1.02);
    }

    .btn-chat::before {
        content: '💬';
        margin-left: 8px;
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
            <h1><i class="fas fa-tag"></i> حيوانات للبيع</h1>
            <p class="lead">أفضل السلالات من مربين موثوقين</p>
        </div>
    </div>
    <div class="container my-4">
        <div class="row">
            <?php while($a = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-4 mb-4">
                <div class="animal-card">
                    <div class="text-center"><i class="fas fa-paw fa-4x" style="color:#0d47a1;"></i></div>
                    <h4 class="text-center"><?php echo $a['name']; ?></h4>
                    <div class="text-center mb-2"><span class="price-badge">💰
                            <?php echo number_format($a['price'],2); ?> ج.م</span></div>
                    <p><i class="fas fa-tag"></i> <strong><?php echo $a['breed']; ?></strong></p>
                    <p><i class="fas fa-calendar"></i> <strong><?php echo floor($a['age']/12); ?> سنة و
                            <?php echo $a['age']%12; ?> شهر</strong></p>
                    <p class="small text-muted"><?php echo mb_substr($a['description'],0,80); ?>...</p>
                    <?php if($a['is_vaccinated']): ?><span class="badge bg-success"><i class="fas fa-syringe"></i>
                        مطعم</span><?php endif; ?>
                    <a href="animal_purchase.php?id=<?php echo $a['id']; ?>" class="btn-paw btn">شراء الآن</a>
                    <button onclick="startChat(<?php echo $a['seller_id']; ?>,<?php echo $a['id']; ?>,'animal')"
                        class="btn-chat btn">تواصل مع البائع</button>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <footer>
        <p>© 2026 PetHub مصر - شراء وبيع الحيوانات الأليفة</p>
    </footer>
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
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
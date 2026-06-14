<?php
session_start();
include 'db_connect.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلباتي - PetHub مصر</title>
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

    .order-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: 0.3s;
    }

    .order-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .status-pending {
        background: #ff9800;
        color: white;
        padding: 5px 12px;
        border-radius: 40px;
        display: inline-block;
        font-size: 0.8rem;
    }

    .status-confirmed {
        background: #2196f3;
        color: white;
        padding: 5px 12px;
        border-radius: 40px;
        display: inline-block;
        font-size: 0.8rem;
    }

    .status-shipped {
        background: #9c27b0;
        color: white;
        padding: 5px 12px;
        border-radius: 40px;
        display: inline-block;
        font-size: 0.8rem;
    }

    .status-delivered {
        background: #0d47a1;
        color: white;
        padding: 5px 12px;
        border-radius: 40px;
        display: inline-block;
        font-size: 0.8rem;
    }

    .status-cancelled {
        background: #757575;
        color: white;
        padding: 5px 12px;
        border-radius: 40px;
        display: inline-block;
        font-size: 0.8rem;
    }

    .btn-back {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 8px 25px;
        text-decoration: none;
        display: inline-block;
        margin-bottom: 20px;
        transition: 0.3s;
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
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="container my-4">
        <a href="javascript:history.back()" class="btn-back"><i class="fas fa-arrow-right"></i> رجوع</a>
        <h2 class="mb-4"><i class="fas fa-box"></i> طلباتي</h2>

        <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success">✅ تم إنشاء الطلب بنجاح! سيتم التواصل معك قريباً.</div>
        <?php endif; ?>

        <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($order = mysqli_fetch_assoc($result)): ?>
        <div class="order-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h5><i class="fas fa-receipt" style="color:#0d47a1;"></i> طلب #<?php echo $order['id']; ?></h5>
                <span class="status-<?php echo $order['status']; ?>"><?php echo $order['status']; ?></span>
            </div>
            <p class="mt-2"><i class="fas fa-calendar"></i> <strong>تاريخ الطلب:</strong>
                <?php echo $order['order_date']; ?></p>
            <p><i class="fas fa-map-marker-alt"></i> <strong>عنوان التوصيل:</strong>
                <?php echo $order['delivery_address']; ?></p>
            <p><i class="fas fa-phone"></i> <strong>رقم الهاتف:</strong> <?php echo $order['phone']; ?></p>
            <p><i class="fas fa-money-bill"></i> <strong>الإجمالي:</strong>
                <?php echo number_format($order['total_price'], 2); ?> ج.م</p>
            <p><i class="fas fa-credit-card"></i> <strong>طريقة الدفع:</strong>
                <?php echo $order['payment_method'] == 'cash' ? '💵 كاش عند الاستلام' : '🏦 تحويل بنكي'; ?>
            </p>
        </div>
        <?php endwhile; ?>
        <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle"></i> لا توجد طلبات حتى الآن.
            <a href="products.php" style="color:#0d47a1;">تسوق الآن</a>
        </div>
        <?php endif; ?>
    </div>
    <footer>
        <p><i class="fas fa-paw"></i> PetHub مصر - شكراً لثقتك</p>
        <p class="small">© 2026 جميع الحقوق محفوظة</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
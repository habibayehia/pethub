<?php
session_start();
include 'db_connect.php';

$payment_method = $_SESSION['last_payment_method'] ?? 'cash';
$order_id = $_SESSION['last_order_id'] ?? 0;
$grand_total = $_SESSION['last_grand_total'] ?? 0;

unset($_SESSION['last_payment_method'], $_SESSION['last_order_id'], $_SESSION['last_grand_total']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>تم استلام طلبك - PetHub مصر</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        background: #f5f5f5;
        font-family: 'Tahoma';
    }

    .success-card {
        background: white;
        border-radius: 30px;
        padding: 50px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-top: 50px;
    }

    .btn-home {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 12px 30px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-home::before {
        content: '🐾';
        margin-left: 10px;
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="success-card">
            <div style="font-size:80px;">🐾🎉</div>
            <h2 style="color:#0d47a1;">✅ تم استلام طلبك!</h2>
            <p class="lead">رقم الطلب: #<?php echo $order_id; ?></p>
            <p>الإجمالي: <strong><?php echo number_format($grand_total,2); ?> ج.م</strong></p>
            <?php if($payment_method == 'bank_transfer'): ?>
            <div class="alert alert-info mt-3"><strong>🏦 تعليمات التحويل البنكي:</strong><br>بنك مصر - PetHub<br>رقم
                الحساب: 1234 5678 9012 3456<br>أرسل الإيصال على واتساب: <strong>01234567890</strong></div>
            <?php else: ?>
            <div class="alert alert-success mt-3">🚚 سيتم توصيل طلبك خلال 2-5 أيام - الدفع عند الاستلام</div>
            <?php endif; ?>
            <a href="index.php" class="btn-home btn mt-3">العودة للرئيسية</a>
            <a href="my_orders.php" class="btn btn-outline-secondary mt-3 mx-2">طلباتي</a>
        </div>
    </div>
</body>

</html>
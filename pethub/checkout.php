<?php
session_start();
include 'db_connect.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$cart_result = mysqli_query($conn, "SELECT c.*, p.name, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id");

if(mysqli_num_rows($cart_result) == 0) {
    header("Location: cart.php");
    exit();
}

$total = 0;
$items = [];
while($item = mysqli_fetch_assoc($cart_result)) {
    $total += $item['price'] * $item['quantity'];
    $items[] = $item;
}

$delivery_fee = 50;
$grand_total = $total + $delivery_fee;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    
    mysqli_query($conn, "INSERT INTO orders (user_id, total_price, delivery_address, phone, payment_method, status) VALUES ($user_id, $grand_total, '$address', '$phone', '$payment_method', 'pending')");
    $order_id = mysqli_insert_id($conn);
    
    mysqli_data_seek($cart_result, 0);
    while($item = mysqli_fetch_assoc($cart_result)) {
        mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($order_id, {$item['product_id']}, {$item['quantity']}, {$item['price']})");
    }
    
    mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");
    
    $_SESSION['last_payment_method'] = $payment_method;
    $_SESSION['last_order_id'] = $order_id;
    $_SESSION['last_grand_total'] = $grand_total;
    
    showSuccess("✅ تم استلام طلبك بنجاح!");
    header("refresh:2;url=checkout_success.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إتمام الشراء - PetHub مصر</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        background: #f5f5f5;
        font-family: 'Tahoma';
    }

    .checkout-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .btn-checkout {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 12px;
        width: 100%;
        border: none;
    }

    .btn-checkout::before {
        content: '🐾';
        margin-left: 10px;
    }

    .btn-back {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 8px 25px;
        text-decoration: none;
    }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="container my-4">
        <div class="row">
            <div class="col-md-7">
                <div class="checkout-card">
                    <h4><i class="fas fa-address-card"></i> بيانات التوصيل</h4>
                    <hr>
                    <form method="POST" id="checkoutForm"><textarea name="address" class="form-control mb-3" rows="3"
                            placeholder="العنوان الكامل" required></textarea><input type="tel" name="phone"
                            class="form-control mb-3" placeholder="رقم الهاتف" required>
                        <h5>💳 طريقة الدفع</h5>
                        <div class="mb-2"><label><input type="radio" name="payment_method" value="cash" checked> كاش عند
                                الاستلام</label></div>
                        <div class="mb-3"><label><input type="radio" name="payment_method" value="bank_transfer"> تحويل
                                بنكي</label></div>
                    </form>
                </div>
            </div>
            <div class="col-md-5">
                <div class="checkout-card">
                    <h5>🧾 ملخص الطلب</h5>
                    <hr>
                    <?php foreach($items as $item){ echo'<div class="d-flex justify-content-between"><span>'.$item['name'].' × '.$item['quantity'].'</span><span>'.number_format($item['price']*$item['quantity'],2).' ج.م</span></div>'; } ?>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>المجموع</span><span><?php echo number_format($total,2); ?> ج.م</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>التوصيل</span><span><?php echo number_format($delivery_fee,2); ?> ج.م</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold">
                        <span>الإجمالي</span><span><?php echo number_format($grand_total,2); ?> ج.م</span>
                    </div>
                    <div class="mt-4"><button onclick="document.getElementById('checkoutForm').submit()"
                            class="btn-checkout">تأكيد الطلب</button></div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
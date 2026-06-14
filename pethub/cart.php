<?php
session_start();
include 'db_connect.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$sql = "SELECT c.*, p.name, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id";
$result = mysqli_query($conn, $sql);

$total = 0;
$items = [];
while($r = mysqli_fetch_assoc($result)) {
    $total += $r['price'] * $r['quantity'];
    $items[] = $r;
}

if(isset($_GET['remove'])) {
    $remove_id = (int)$_GET['remove'];
    mysqli_query($conn, "DELETE FROM cart WHERE id = $remove_id AND user_id = $user_id");
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>سلة التسوق - PetHub مصر</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        background: #f5f5f5;
        font-family: 'Tahoma';
    }

    .cart-table {
        background: white;
        border-radius: 20px;
        overflow: hidden;
    }

    .btn-checkout {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 12px 30px;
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
        display: inline-block;
        margin-bottom: 20px;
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
    <div class="container my-4"><a href="javascript:history.back()" class="btn-back"><i class="fas fa-arrow-right"></i>
            رجوع</a>
        <h2 class="mb-4">🛒 سلة التسوق</h2>
        <?php if(empty($items)){ echo'<div class="alert alert-info text-center">سلتك فارغة <a href="products.php">تسوق الآن</a></div>'; }else{ ?>
        <table class="table cart-table table-bordered">
            <thead class="bg-dark text-white">
                <tr>
                    <th>المنتج</th>
                    <th>السعر</th>
                    <th>الكمية</th>
                    <th>الإجمالي</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $i){ echo"<tr><td>{$i['name']}</td><td>".number_format($i['price'],2)." ج.م</td><td>{$i['quantity']}</td><td>".number_format($i['price']*$i['quantity'],2)." ج.م</td><td><a href='?remove={$i['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"حذف؟\")'>حذف</a></td></tr>"; } ?>
                <tr class="table-success">
                    <td colspan="3"><strong>الإجمالي</strong></td>
                    <td colspan="2"><strong><?php echo number_format($total,2); ?> ج.م</strong></td>
                </tr>
            </tbody>
        </table>
        <div class="text-center mt-4"><a href="checkout.php" class="btn-checkout btn">إتمام الشراء</a></div><?php } ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
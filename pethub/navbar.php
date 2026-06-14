<nav class="navbar navbar-expand-lg navbar-dark"
    style="background: linear-gradient(135deg, #0d47a1, #1565c0); padding: 12px 0; box-shadow: 0 2px 15px rgba(0,0,0,0.1);">
    <div class="container">
        <a class="navbar-brand" href="index.php" style="font-size: 1.6rem; font-weight: bold;">
            <i class="fas fa-paw" style="color: #ff9800;"></i> PetHub مصر
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home"
                            style="color: #ff9800;"></i> الرئيسية</a></li>
                <li class="nav-item"><a class="nav-link" href="products.php"><i class="fas fa-box"
                            style="color: #ff9800;"></i> منتجات</a></li>
                <li class="nav-item"><a class="nav-link" href="adoption.php"><i class="fas fa-heart"
                            style="color: #ff9800;"></i> تبني</a></li>
                <li class="nav-item"><a class="nav-link" href="pets_for_sale.php"><i class="fas fa-tag"
                            style="color: #ff9800;"></i> للبيع</a></li>
                <li class="nav-item"><a class="nav-link" href="clinics.php"><i class="fas fa-stethoscope"
                            style="color: #ff9800;"></i> عيادات</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php"><i class="fas fa-shopping-cart"
                            style="color: #ff9800;"></i> السلة</a></li>
                <li class="nav-item"><a class="nav-link" href="chat.php"><i class="fas fa-comments"
                            style="color: #ff9800;"></i> المحادثات</a></li>

                <?php if(isset($_SESSION['user_id'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle" style="color: #ff9800;"></i> <?php echo $_SESSION['user_name']; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" style="background: #0d47a1;">
                        <li><a class="dropdown-item text-white" href="my_orders.php"><i class="fas fa-box"></i>
                                طلباتي</a></li>
                        <li><a class="dropdown-item text-white" href="my_bookings.php"><i
                                    class="fas fa-calendar-check"></i> حجوزات الرعاية</a></li>
                        <li><a class="dropdown-item text-white" href="my_appointments.php"><i
                                    class="fas fa-calendar"></i> حجوزات العيادات</a></li>
                        <li><a class="dropdown-item text-white" href="my_adoption_requests.php"><i
                                    class="fas fa-heart"></i> طلبات التبني</a></li>
                        <?php if(isAdmin()): ?>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-white" href="admin/index.php"><i class="fas fa-cog"></i> لوحة
                                التحكم</a></li>
                        <?php endif; ?>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i>
                                تسجيل خروج</a></li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="login.php"><i class="fas fa-sign-in-alt"
                            style="color: #ff9800;"></i> دخول</a></li>
                <li class="nav-item"><a class="nav-link" href="register.php"><i class="fas fa-user-plus"
                            style="color: #ff9800;"></i> تسجيل</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<style>
.nav-link {
    color: white !important;
    border-radius: 40px;
    padding: 8px 20px !important;
    transition: 0.3s;
}

.nav-link:hover {
    background: #1e88e5 !important;
    transform: scale(1.02);
}

.dropdown-item:hover {
    background: #1565c0 !important;
}

/* جميع الأيقونات في النافبار */
.nav-link i,
.navbar-brand i {
    margin-left: 8px;
}
</style>

<?php if(function_exists('addResponsive')) addResponsive(); ?>

<script>
// تحديث عدد السلة في النافبار
function updateCartCount() {
    <?php if(isset($_SESSION['user_id'])): ?>
    fetch('get_cart_count.php')
        .then(response => response.json())
        .then(data => {
            let badge = document.getElementById('cartCount');
            if (badge) badge.innerText = data.count || 0;
        })
        .catch(err => console.log(err));
    <?php endif; ?>
}
</script>
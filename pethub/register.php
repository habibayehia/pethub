<?php
session_start();
include 'db_connect.php';

if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
    
    if(mysqli_num_rows($check) > 0) {
        $error = "❌ البريد الإلكتروني مسجل بالفعل";
    } else {
        $query = "INSERT INTO users (name, email, phone, password, user_type) VALUES ('$name', '$email', '$phone', '$password', 'customer')";
        
        if(mysqli_query($conn, $query)) {
            showSuccess("✅ تم إنشاء الحساب بنجاح! يمكنك تسجيل الدخول الآن.");
            echo "<script>setTimeout(()=>{ window.location.href='login.php'; }, 2000);</script>";
            exit();
        } else {
            $error = "❌ حدث خطأ، حاول مرة أخرى";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - PetHub مصر</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(135deg, #0d47a1, #1565c0);
        font-family: 'Tahoma', sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .register-card {
        background: white;
        border-radius: 30px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        width: 100%;
        max-width: 500px;
        border: none;
    }

    .register-card h2 {
        color: #0d47a1;
        margin-bottom: 10px;
    }

    .input-group {
        margin-bottom: 20px;
        position: relative;
    }

    .input-group i {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #0d47a1;
        z-index: 10;
    }

    input {
        width: 100%;
        padding: 12px 45px 12px 15px;
        border: none;
        border-bottom: 2px solid #ddd;
        font-size: 16px;
        transition: 0.3s;
        outline: none;
        background: transparent;
    }

    input:focus {
        border-bottom-color: #0d47a1;
    }

    .btn-register {
        background: linear-gradient(135deg, #0d47a1, #1976d2);
        color: white;
        border: none;
        border-radius: 50px;
        padding: 12px;
        width: 100%;
        font-size: 18px;
        font-weight: bold;
        transition: 0.3s;
        margin-top: 10px;
    }

    .btn-register::before {
        content: '🐾';
        margin-left: 10px;
    }

    .btn-register:hover {
        transform: scale(1.02);
        background: #1976d2;
    }

    .login-link {
        text-align: center;
        margin-top: 20px;
    }

    .login-link a {
        color: #0d47a1;
        text-decoration: none;
        font-weight: bold;
    }

    .login-link a:hover {
        text-decoration: underline;
    }

    .paw-icon {
        text-align: center;
        margin-bottom: 20px;
    }

    .paw-icon i {
        font-size: 60px;
        color: #0d47a1;
    }

    .alert {
        border-radius: 50px;
        text-align: center;
    }
    </style>
</head>

<body>
    <div class="register-card">
        <div class="paw-icon">
            <i class="fas fa-paw"></i>
        </div>
        <h2 class="text-center">إنشاء حساب</h2>
        <p class="text-center text-muted mb-4">انضم إلى عائلة PetHub</p>

        <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="name" placeholder="الاسم الكامل" required>
            </div>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            </div>
            <div class="input-group">
                <i class="fas fa-phone"></i>
                <input type="tel" name="phone" placeholder="رقم الهاتف" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="كلمة المرور" required>
            </div>
            <button type="submit" class="btn-register">إنشاء حساب</button>
        </form>

        <div class="login-link">
            لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a>
        </div>
    </div>
</body>

</html>
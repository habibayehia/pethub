<?php
session_start();
include 'db_connect.php';

if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    
    if(mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if(password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_type'] = $user['user_type'];
            
            showSuccess("🎉 مرحباً بك {$user['name']}!");
            echo "<script>setTimeout(()=>{ window.location.href='index.php'; }, 2000);</script>";
            exit();
        } else {
            $error = "❌ كلمة المرور غير صحيحة";
        }
    } else {
        $error = "❌ البريد الإلكتروني غير مسجل";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - PetHub مصر</title>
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

    .login-card {
        background: white;
        border-radius: 30px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        width: 100%;
        max-width: 450px;
        border: none;
    }

    .login-card h2 {
        color: #0d47a1;
        margin-bottom: 10px;
    }

    .input-group {
        margin-bottom: 25px;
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

    .btn-login {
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

    .btn-login::before {
        content: '🐾';
        margin-left: 10px;
    }

    .btn-login:hover {
        transform: scale(1.02);
        background: #1976d2;
    }

    .register-link {
        text-align: center;
        margin-top: 20px;
    }

    .register-link a {
        color: #0d47a1;
        text-decoration: none;
        font-weight: bold;
    }

    .register-link a:hover {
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
    <div class="login-card">
        <div class="paw-icon">
            <i class="fas fa-paw"></i>
        </div>
        <h2 class="text-center">مرحباً بك</h2>
        <p class="text-center text-muted mb-4">تسجيل الدخول إلى حسابك</p>

        <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="كلمة المرور" required>
            </div>
            <button type="submit" class="btn-login">دخول</button>
        </form>

        <div class="register-link">
            ليس لديك حساب؟ <a href="register.php">سجل الآن</a>
        </div>
    </div>
</body>

</html>
<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'pethub';

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");

// دالة البوب أب الحيواني
function showAnimalPopup($message, $type = 'success') {
    $icons = [
        'success' => '🐾✅',
        'error' => '💔❌',
        'warning' => '⚠️🐕',
        'info' => '🐱ℹ️'
    ];
    
    $colors = [
        'success' => '#0d47a1',
        'error' => '#d32f2f',
        'warning' => '#ff9800',
        'info' => '#0d47a1'
    ];
    
    $titles = [
        'success' => 'تم بنجاح!',
        'error' => 'حدث خطأ',
        'warning' => 'تنبيه',
        'info' => 'معلومة'
    ];
    
    $icon = $icons[$type] ?? '🐾';
    $color = $colors[$type] ?? '#0d47a1';
    $title = $titles[$type] ?? 'تنبيه';
    
    echo "
    <div id='animalPopup' style='position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:white;border-radius:40px;padding:35px 50px;box-shadow:0 25px 50px rgba(0,0,0,0.3);z-index:9999;text-align:center;border-top:6px solid $color;'>
        <div style='font-size:70px;'>$icon</div>
        <h3 style='color:$color;margin:15px 0;'>$title</h3>
        <p style='font-size:18px;margin:10px 0;'>$message</p>
        <button onclick='document.getElementById(\"animalPopup\").remove()' style='background:$color;color:white;border:none;border-radius:50px;padding:10px 30px;margin-top:15px;cursor:pointer;'>حسناً 🐾</button>
    </div>
    <script>setTimeout(()=>{let p=document.getElementById('animalPopup');if(p)p.remove();},4000);</script>";
}

function showSuccess($msg) { showAnimalPopup($msg, 'success'); }
function showError($msg) { showAnimalPopup($msg, 'error'); }
function showWarning($msg) { showAnimalPopup($msg, 'warning'); }
function showInfo($msg) { showAnimalPopup($msg, 'info'); }

function isLoggedIn() { return isset($_SESSION['user_id']); }
function isAdmin() { return isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin'; }
function requireLogin() { if(!isLoggedIn()) { header("Location: login.php"); exit(); } }
function addResponsive() {
    echo '<link rel="stylesheet" href="responsive.css">';
}
?>
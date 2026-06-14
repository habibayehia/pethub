<?php
session_start();
include 'db_connect.php';

// عرض رسالة وداع قبل تسجيل الخروج
showSuccess("👋 تم تسجيل الخروج بنجاح، نراكم قريباً!");

// مسح جميع بيانات الجلسة
session_unset();
session_destroy();

// التوجيه إلى صفحة تسجيل الدخول بعد 2 ثانية
echo "<script>setTimeout(()=>{ window.location.href='login.php'; }, 2000);</script>";
exit();
?>
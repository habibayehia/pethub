<?php
session_start();
include 'db_connect.php';
requireLogin();

$clinic_id = (int)$_GET['clinic_id'];
$clinic = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM clinics WHERE id = $clinic_id"));

if(!$clinic) {
    header("Location: clinics.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $time = mysqli_real_escape_string($conn, $_POST['time']);
    $user_id = $_SESSION['user_id'];
    
    $check = mysqli_query($conn, "SELECT id FROM appointments WHERE clinic_id = $clinic_id AND date = '$date' AND time = '$time' AND status != 'cancelled'");
    if(mysqli_num_rows($check) > 0) {
        $error = "هذا الموعد محجوز بالفعل، يرجى اختيار وقت آخر";
    } else {
        mysqli_query($conn, "INSERT INTO appointments (clinic_id, user_id, date, time, status) VALUES ($clinic_id, $user_id, '$date', '$time', 'pending')");
        showSuccess("✅ تم حجز الموعد بنجاح!");
        header("refresh:2;url=my_appointments.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>حجز موعد - PetHub مصر</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        background: #f5f5f5;
        font-family: 'Tahoma';
    }

    .booking-card {
        background: white;
        border-radius: 25px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .btn-book {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 12px;
        width: 100%;
        border: none;
        margin-top: 10px;
        transition: 0.3s;
    }

    .btn-book:hover {
        background: #1976d2;
        transform: scale(1.02);
    }

    .btn-book::before {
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
    <div class="container my-4"><a href="javascript:history.back()" class="btn-back"><i class="fas fa-arrow-right"></i>
            رجوع</a>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="booking-card">
                    <h4 class="text-center"><i class="fas fa-stethoscope"></i> حجز موعد في
                        <?php echo $clinic['name']; ?></h4>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo $clinic['address']; ?></p>
                    <p><i class="fas fa-phone"></i> <?php echo $clinic['phone']; ?></p>
                    <hr>
                    <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-3"><label class="form-label">📅 التاريخ</label><input type="date" name="date"
                                class="form-control" min="<?php echo date('Y-m-d'); ?>" required></div>
                        <div class="mb-3"><label class="form-label">⏰ الوقت</label>
                            <select name="time" class="form-control" required>
                                <option value="10:00">10:00 صباحاً</option>
                                <option value="11:00">11:00 صباحاً</option>
                                <option value="12:00">12:00 ظهراً</option>
                                <option value="13:00">1:00 مساءً</option>
                                <option value="14:00">2:00 مساءً</option>
                                <option value="15:00">3:00 مساءً</option>
                                <option value="16:00">4:00 مساءً</option>
                                <option value="17:00">5:00 مساءً</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-book btn">تأكيد الحجز</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
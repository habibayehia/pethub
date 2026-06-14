<?php
session_start();
include 'db_connect.php';
requireLogin();

$sql = "SELECT * FROM clinics ORDER BY rating DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>العيادات البيطرية - PetHub مصر</title>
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

    .hero {
        background: linear-gradient(135deg, #0d47a1, #1565c0);
        color: white;
        padding: 50px 0;
        text-align: center;
        margin-bottom: 40px;
    }

    .clinic-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        height: 100%;
        transition: 0.3s;
    }

    .clinic-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .stars {
        color: #ffc107;
    }

    .btn-paw {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 10px;
        width: 100%;
        border: none;
        margin-top: 10px;
        transition: 0.3s;
    }

    .btn-paw:hover {
        background: #1976d2;
        transform: scale(1.02);
    }

    .btn-paw::before {
        content: '🐾';
        margin-left: 8px;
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
    <div class="hero">
        <div class="container">
            <h1><i class="fas fa-stethoscope"></i> العيادات البيطرية</h1>
            <p class="lead">أفضل الأطباء والمستشفيات البيطرية في مصر</p>
        </div>
    </div>
    <div class="container my-4">
        <div class="row">
            <?php while($c = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-4 mb-4">
                <div class="clinic-card">
                    <div class="text-center"><i class="fas fa-hospital-user fa-4x" style="color:#0d47a1;"></i></div>
                    <h5 class="text-center"><?php echo $c['name']; ?></h5>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo $c['address']; ?></p>
                    <p><i class="fas fa-phone"></i> <?php echo $c['phone']; ?></p>
                    <div class="stars">
                        <?php for($i=1;$i<=5;$i++): ?>
                        <?php if($i <= round($c['rating'])): ?>
                        <i class="fas fa-star"></i>
                        <?php else: ?>
                        <i class="far fa-star"></i>
                        <?php endif; ?>
                        <?php endfor; ?>
                        (<?php echo $c['rating']; ?>/5)
                    </div>
                    <p class="small text-muted mt-2"><?php echo mb_substr($c['description'],0,100); ?>...</p>
                    <a href="book_appointment.php?clinic_id=<?php echo $c['id']; ?>" class="btn-paw btn">احجز موعد</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <footer>
        <p>© 2026 PetHub مصر - نعتني بصحة حيوانك الأليف</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
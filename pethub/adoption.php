<?php
session_start();
include 'db_connect.php';
requireLogin();

$sql = "SELECT * FROM animals WHERE price = 0 AND status = 'available' ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>تبني حيوانات - PetHub مصر</title>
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

    .animal-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        height: 100%;
        transition: 0.3s;
    }

    .animal-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .free-badge {
        background: #ff9800;
        color: white;
        padding: 5px 15px;
        border-radius: 40px;
        display: inline-block;
        font-size: 0.8rem;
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
            <h1><i class="fas fa-heart"></i> تبني حيوان مجاناً</h1>
            <p class="lead">أنقذ حياة حيوان اليوم</p>
        </div>
    </div>
    <div class="container my-4">
        <div class="row">
            <?php while($a = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-4 mb-4">
                <div class="animal-card">
                    <div class="text-center"><i class="fas fa-paw fa-4x" style="color:#0d47a1;"></i></div>
                    <h4 class="text-center"><?php echo $a['name']; ?></h4>
                    <div class="text-center mb-2"><span class="free-badge"><i class="fas fa-gift"></i> مجاناً
                            للتبني</span></div>
                    <p><i class="fas fa-tag"></i> <strong><?php echo $a['breed']; ?></strong></p>
                    <p><i class="fas fa-calendar"></i> <strong><?php echo floor($a['age']/12); ?> سنة</strong></p>
                    <a href="animal_details.php?id=<?php echo $a['id']; ?>" class="btn-paw btn">أريد تبنيه</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <footer>
        <p>© 2026 PetHub مصر - تبني حيوان يعني إنقاذ حياة</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
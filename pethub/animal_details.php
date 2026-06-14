<?php
session_start();
include 'db_connect.php';
requireLogin();

$id = (int)$_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM animals WHERE id = $id AND price = 0");
if(mysqli_num_rows($result) == 0) { header("Location: adoption.php"); exit(); }
$a = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>تبني <?php echo $a['name']; ?> - PetHub مصر</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        background: #f5f5f5;
        font-family: 'Tahoma';
    }

    .card {
        background: white;
        border-radius: 25px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    }

    .btn-paw {
        background: #0d47a1;
        color: white;
        border-radius: 50px;
        padding: 12px;
        width: 100%;
        border: none;
        margin-top: 10px;
    }

    .btn-paw::before {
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
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="text-center"><i class="fas fa-paw fa-5x" style="color:#0d47a1;"></i></div>
                    <h2 class="text-center"><?php echo $a['name']; ?></h2>
                    <div class="text-center mb-3"><span class="badge bg-success fs-6">🐾 مجاناً للتبني</span></div>
                    <hr>
                    <p><i class="fas fa-tag"></i> <strong>السلالة:</strong> <?php echo $a['breed']; ?></p>
                    <p><i class="fas fa-calendar"></i> <strong>العمر:</strong> <?php echo floor($a['age']/12); ?> سنة و
                        <?php echo $a['age']%12; ?> شهر</p>
                    <p><i class="fas fa-<?php echo $a['gender']=='male'?'mars':'venus'; ?>"></i> <strong>الجنس:</strong>
                        <?php echo $a['gender']=='male'?'ذكر':'أنثى'; ?></p>
                    <p><i class="fas fa-syringe"></i> <strong>مطعم:</strong>
                        <?php echo $a['is_vaccinated']?'نعم ✅':'لا ❌'; ?></p>
                    <hr>
                    <h5>📝 وصف الحيوان</h5>
                    <p><?php echo nl2br($a['description']); ?></p>

                    <!-- زر التبني المباشر (بدون اختبار) -->
                    <button onclick="requestAdoptionDirect(<?php echo $a['id']; ?>)" class="btn-paw btn">أريد تبنيه
                        مجاناً 🐾</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    function requestAdoptionDirect(animalId) {
        <?php if(!isset($_SESSION['user_id'])){ ?>
        alert('برجاء تسجيل الدخول أولاً');
        window.location.href = 'login.php';
        <?php } else { ?>
        if (confirm('هل أنت متأكد من رغبتك في تبني هذا الحيوان؟')) {
            fetch('request_adoption_direct.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'animal_id=' + animalId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        window.location.href = 'my_adoption_requests.php';
                    } else {
                        alert(data.message);
                    }
                });
        }
        <?php } ?>
    }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php 
include 'config.php'; 

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM events WHERE id = $id");
    $event = mysqli_fetch_assoc($result);
    
    if (!$event) {
        die("الفعالية غير موجودة في قاعدة البيانات");
    }
} else {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?php echo $event['title']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, sans-serif; }
        .details-card { background: white; border-radius: 20px; overflow: hidden; margin-top: 50px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .event-img { width: 100%; max-height: 450px; object-fit: cover; }
        .content-area { padding: 40px; }
        .back-btn { margin-top: 20px; text-decoration: none; display: inline-block; }
    </style>
</head>
<body>

    <div class="container mb-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <a href="index.php" class="back-btn text-muted">← العودة للرئيسية</a>
                
                <div class="details-card">
                    <img src="img/<?php echo $event['image']; ?>" class="event-img" alt="Event">
                    <div class="content-area">
                        <span class="badge bg-primary mb-3"><?php echo $event['category']; ?></span>
                        <h1 class="fw-bold mb-4"><?php echo $event['title']; ?></h1>
                        
                        <div class="row mb-4">
                            <div class="col-sm-6">
                                <strong>📅 التاريخ:</strong> <?php echo $event['event_date']; ?>
                            </div>
                            <div class="col-sm-6">
                                <strong>📍 المكان:</strong> <?php echo $event['location']; ?>
                            </div>
                        </div>
                        
                        <hr>
                        <h5 class="fw-bold mb-3">تفاصيل الفعالية:</h5>
                        <p style="font-size: 1.1rem; line-height: 1.8; color: #444;">
                            <?php echo nl2br($event['description']); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
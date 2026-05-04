<?php 
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فعاليات الجامعة - SVU Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --accent-color: #764ba2;
        }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .hero-section {
            background: var(--primary-gradient);
            color: white;
            padding: 80px 0;
            border-radius: 0 0 50px 50px;
            margin-bottom: 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .filter-card {
            border: none;
            border-radius: 15px;
            margin-top: -60px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .event-card {
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
            overflow: hidden;
            background: #fff;
        }
        .event-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        .event-image-container {
            width: 100%;
            height: 200px;
            background: #eee;
            position: relative;
        }
        .event-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .category-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.9);
            color: var(--accent-color);
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.8rem;
        }
        .btn-filter {
            background: var(--primary-gradient);
            color: white;
            border: none;
        }
    </style>
</head>
<body>

    <div class="hero-section text-center">
        <h1 class="display-4 fw-bold">فعاليات الجامعة</h1>
        <p class="lead">اكتشف وتفاعل مع نشاطاتنا المتنوعة</p>
    </div>

    <div class="container">
        <div class="card filter-card p-4 mb-5">
            <form method="GET" class="row g-3 justify-content-center">
                <div class="col-md-4">
                    <select name="category" class="form-select form-select-lg">
                        <option value="">جميع الأصناف</option>
                        <option value="ثقافي">ثقافي</option>
                        <option value="تقني">تقني</option>
                        <option value="ترفيهي">ترفيهي</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-filter btn-lg w-100">فلترة</button>
                </div>
            </form>
        </div>

        <div class="row">
            <?php
            $category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';
            $sql = "SELECT * FROM events";
            if ($category != '') {
                $sql .= " WHERE category = '$category'";
            }
            $sql .= " ORDER BY event_date DESC";
            
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                $imagePath = "img/" . $row['image'];
            ?>
            <div class="col-md-4 mb-4">
                <div class="card event-card h-100 shadow-sm">
                    <div class="event-image-container">
                        <img src="<?php echo $imagePath; ?>" alt="Event">
                        <span class="category-badge shadow-sm"><?php echo $row['category']; ?></span></div>
                    <div class="card-body p-4">
                        <div class="text-muted small mb-2">
                            <span>📅 <?php echo $row['event_date']; ?></span>
                            <span class="ms-3">📍 <?php echo $row['location']; ?></span>
                        </div>
                        <h5 class="card-title fw-bold mb-3"><?php echo $row['title']; ?></h5>
                        <p class="card-text text-secondary"><?php echo $row['description']; ?></p>
                    </div>
                    <div class="card-footer bg-white border-0 p-4 pt-0">
                        <hr>
                        <a href="event_details.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary w-100">عرض التفاصيل</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>

</body>
</html>
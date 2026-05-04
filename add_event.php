<?php include '../config.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة فعالية جديدة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container bg-white p-4 shadow-sm rounded">
        <h2>إضافة فعالية جديدة</h2>
        <form method="POST" action="">
            <div class="mb-3">
                <label>عنوان الفعالية:</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>الوصف:</label>
                <textarea name="description" class="form-control"></textarea>
            </div>
            <div class="mb-3">
                <label>الصنف (Category):</label>
                <input type="text" name="category" class="form-control">
            </div>
            <div class="mb-3">
                <label>المكان:</label>
                <input type="text" name="location" class="form-control">
            </div>
            <div class="mb-3">
                <label>التاريخ:</label>
                <input type="date" name="event_date" class="form-control">
            </div>
            <button type="submit" name="submit" class="btn btn-primary">حفظ الفعالية</button>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $title = $_POST['title'];
            $desc = $_POST['description'];
            $cat = $_POST['category'];
            $loc = $_POST['location'];
            $date = $_POST['event_date'];

            $sql = "INSERT INTO events (title, description, category, location, event_date) 
                    VALUES ('$title', '$desc', '$cat', '$loc', '$date')";

            if (mysqli_query($conn, $sql)) {
                echo "<div class='alert alert-success mt-3'>تمت إضافة الفعالية بنجاح!</div>";
            } else {
                echo "خطأ: " . mysqli_error($conn);
            }
        }
        ?>
    </div>
</body>
</html>
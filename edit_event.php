<?php
include '../config.php';
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM events WHERE id = $id");
$event = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $loc = $_POST['location'];
    
    $sql = "UPDATE events SET title='$title', description='$desc', location='$loc' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php");
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container p-5">
    <h3>تعديل الفعالية</h3>
    <form method="POST">
        <input type="text" name="title" class="form-control mb-2" value="<?php echo $event['title']; ?>">
        <textarea name="description" class="form-control mb-2"><?php echo $event['description']; ?></textarea>
        <input type="text" name="location" class="form-control mb-2" value="<?php echo $event['location']; ?>">
        <button type="submit" class="btn btn-warning">تحديث</button>
        <a href="dashboard.php" class="btn btn-secondary">إلغاء</a>
    </form>
</body>
</html>
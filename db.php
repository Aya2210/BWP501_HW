<?php
// إعدادات الاتصال بقاعدة البيانات
$conn = mysqli_connect("localhost", "root", "", "city_events");

if (!$conn) {
    die("فشل الاتصال: " . mysqli_connect_error());
}

// لضمان ظهور اللغة العربية بشكل صحيح
mysqli_set_charset($conn, "utf8");
?>


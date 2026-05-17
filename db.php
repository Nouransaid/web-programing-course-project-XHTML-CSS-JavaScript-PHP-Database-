<?php
// ملف الربط بقاعدة البيانات (مطلوب للدرجات)
$conn = mysqli_connect("localhost", "root", "", "learnhub_db");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
?>
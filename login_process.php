<?php
include 'db.php';
session_start();

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; // يفضل مستقبلاً استخدام password_hash

    // البحث عن المستخدم في الداتابيز
    $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // تخزين بيانات المستخدم في الجلسة
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        
        // التحويل للصفحة الرئيسية
        header("Location: index.php");
    } else {
        // رسالة خطأ إذا كانت البيانات غلط
        echo "<script>alert('Invalid Email or Password!'); window.location='login.php';</script>";
    }
}
?>
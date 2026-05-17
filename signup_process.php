<?php
include 'db.php';
session_start();

if (isset($_POST['signup'])) {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // 1. Server-side Validation using Regex
    $namePattern = "/^[a-zA-Z\s]+$/";
    $passPattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{8,}$/";

    if (!preg_match($namePattern, $name)) {
        die("<script>alert('Invalid Name! Only letters allowed.'); window.history.back();</script>");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("<script>alert('Invalid Email format!'); window.history.back();</script>");
    }

    if (!preg_match($passPattern, $password)) {
        die("<script>alert('Password is too weak!'); window.history.back();</script>");
    }

    // 2. التأكد من عدم تكرار الإيميل
    $checkEmail = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $checkEmail);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Email already exists!'); window.location='signup.php';</script>";
    } else {
        // 3. إضافة المستخدم
        $query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Registration Successful!'); window.location='login.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
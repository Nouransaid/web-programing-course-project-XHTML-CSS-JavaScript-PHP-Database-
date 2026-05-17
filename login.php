<?php 
include 'db.php'; 
session_start(); 

// إذا كان المستخدم مسجل دخول بالفعل، يرجعه للصفحة الرئيسية
if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - LearnHub</title>
    <link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">
    <style>
        body {
            background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(106, 27, 154, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .login-box h2 {
            color: #4a148c;
            margin-bottom: 30px;
            font-size: 28px;
        }
        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #666;
            font-weight: 600;
        }
        .input-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #eee;
            border-radius: 10px;
            outline: none;
            transition: 0.3s;
        }
        .input-group input:focus {
            border-color: #8e24aa;
        }
        .login-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #6a1b9a 0%, #ab47bc 100%);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(106, 27, 154, 0.3);
            transition: 0.3s;
        }
        .login-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(106, 27, 154, 0.4);
        }
        .back-home {
            display: block;
            margin-top: 20px;
            color: #8e24aa;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <div id="logo" style="float:none; margin-bottom:10px;"><strong>LearnHub</strong></div>
    <h2>Welcome Back</h2>
    
    <form action="login_process.php" method="POST">
        <div class="input-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>
        
        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>
        
        <button type="submit" name="login" class="login-submit">Login to Account</button>
    </form>
    
    <a href="index.php" class="back-home">← Back to Home</a>
</div>

</body>
</html>
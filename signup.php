<?php include 'db.php'; session_start(); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Sign Up - LearnHub</title>
    <link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>" />
    <style type="text/css">
        body { background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%); display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; font-family: 'Segoe UI', sans-serif; }
        .signup-box { background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 15px 35px rgba(106, 27, 154, 0.1); width: 100%; max-width: 450px; text-align: center; }
        .input-group { margin-bottom: 15px; text-align: left; }
        .input-group label { display: block; margin-bottom: 5px; color: #666; font-weight: 600; }
        .input-group input { width: 100%; padding: 12px; border: 2px solid #eee; border-radius: 10px; outline: none; transition: 0.3s; }
        .input-group input:focus { border-color: #8e24aa; }
        .signup-btn { width: 100%; padding: 14px; background: linear-gradient(135deg, #6a1b9a 0%, #ab47bc 100%); border: none; border-radius: 10px; color: white; font-size: 16px; font-weight: 700; cursor: pointer; margin-top: 10px; }
        .error-msg { color: red; font-size: 12px; margin-top: 5px; display: none; }
    </style>
</head>
<body>

<div class="signup-box">
    <h2>Create Account</h2>
    <form id="signupForm" action="signup_process.php" method="POST" onsubmit="return validateForm()">
        <div class="input-group">
            <label>Full Name</label>
            <input type="text" id="full_name" name="full_name" placeholder="Enter your name" required />
            <div id="nameError" class="error-msg">Only letters allowed.</div>
        </div>
        <div class="input-group">
            <label>Email Address</label>
            <input type="email" id="email" name="email" placeholder="example@mail.com" required />
            <div id="emailError" class="error-msg">Invalid email format.</div>
        </div>
        <div class="input-group">
            <label>Password</label>
            <input type="password" id="password" name="password" placeholder="At least 8 chars, 1 uppercase, 1 number" required />
            <div id="passError" class="error-msg">Must be 8+ chars with 1 uppercase & 1 number.</div>
        </div>
        <button type="submit" name="signup" class="signup-btn">Sign Up</button>
    </form>
    <a href="login.php" style="display:block; margin-top:20px; color:#6a1b9a;">Already have an account? Login</a>
</div>

<script type="text/javascript">
function validateForm() {
    let isValid = true;
    const name = document.getElementById('full_name').value;
    const email = document.getElementById('email').value;
    const pass = document.getElementById('password').value;

    // 1. Regex للاسم (حروف ومسافات فقط)
    const nameRegex = /^[a-zA-Z\s]+$/;
    if (!nameRegex.test(name)) {
        document.getElementById('nameError').style.display = 'block';
        isValid = false;
    } else { document.getElementById('nameError').style.display = 'none'; }

    // 2. Regex للإيميل
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        document.getElementById('emailError').style.display = 'block';
        isValid = false;
    } else { document.getElementById('emailError').style.display = 'none'; }

    // 3. Regex للباسورد (قوية)
    const passRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{8,}$/;
    if (!passRegex.test(pass)) {
        document.getElementById('passError').style.display = 'block';
        isValid = false;
    } else { document.getElementById('passError').style.display = 'none'; }

    return isValid;
}
</script>

</body>
</html>
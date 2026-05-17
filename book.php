<?php 
include 'db.php'; 
session_start(); 

// 1. حماية الصفحة: التأكد من تسجيل الدخول
if(!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first to book a session!'); window.location='login.php';</script>";
    exit();
}

// 2. جلب بيانات المدرس
if(isset($_GET['id'])) {
    $mentor_id = (int)$_GET['id'];
    // جلب كل البيانات المتاحة للمدرس
    $result = mysqli_query($conn, "SELECT * FROM mentors WHERE id = $mentor_id");
    $mentor = mysqli_fetch_assoc($result);
    
    if(!$mentor) { 
        header("Location: index.php"); 
        exit(); 
    }
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Session - <?php echo htmlspecialchars($mentor['name']); ?></title>
    <link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; }
        
        .booking-card {
            max-width: 550px; margin: 50px auto; background: white;
            padding: 40px; border-radius: 30px; 
            box-shadow: 0 15px 35px rgba(106, 27, 154, 0.1);
            text-align: center; border: 1px solid #eef2f3;
        }

        .mentor-header img {
            width: 120px; height: 120px; border-radius: 50%; object-fit: cover;
            border: 4px solid #f3e5f5; margin-bottom: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .mentor-header h2 { color: #2d3436; font-size: 26px; margin-bottom: 5px; }
        .mentor-header .spec-tag { 
            display: inline-block; background: #f3e5f5; color: #6a1b9a; 
            padding: 5px 15px; border-radius: 20px; font-weight: 600; font-size: 14px; margin-bottom: 20px;
        }

        /* تنسيق الوصف (Bio Section) */
        .bio-section {
            background: #fdfbff; border-radius: 15px; padding: 20px;
            margin-bottom: 30px; text-align: left; border-left: 5px solid #ab47bc;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.02);
        }
        .bio-section h4 { margin-top: 0; color: #4a148c; font-size: 16px; margin-bottom: 8px; }
        .bio-section p { font-size: 14px; color: #636e72; line-height: 1.6; margin: 0; }

        .form-group { margin-bottom: 25px; text-align: left; }
        .form-group label { display: block; margin-bottom: 10px; font-weight: 700; color: #2d3436; font-size: 15px; }
        
        .slot-selector {
            width: 100%; padding: 14px; border: 2px solid #dfe6e9;
            border-radius: 12px; background-color: #fff;
            color: #2d3436; font-size: 15px; outline: none; transition: 0.3s; cursor: pointer;
        }
        .slot-selector:focus { border-color: #6a1b9a; box-shadow: 0 0 0 3px rgba(106, 27, 154, 0.1); }

        .confirm-btn {
            width: 100%; padding: 18px; background: linear-gradient(135deg, #6a1b9a 0%, #8e24aa 100%);
            color: white; border: none; border-radius: 15px; font-weight: 700;
            font-size: 17px; cursor: pointer; transition: 0.3s;
            box-shadow: 0 10px 20px rgba(106, 27, 154, 0.2);
        }
        .confirm-btn:hover { transform: translateY(-3px); box-shadow: 0 15px 25px rgba(106, 27, 154, 0.3); }
        
        .cancel-link { display: inline-block; margin-top: 25px; color: #b2bec3; text-decoration: none; font-size: 14px; transition: 0.2s; }
        .cancel-link:hover { color: #d63031; }
    </style>
</head>
<body>

<div class="booking-card">
    <div class="mentor-header">
        <img src="images/<?php echo $mentor['image_url']; ?>.jpeg" alt="Mentor">
        <h2><?php echo htmlspecialchars($mentor['name']); ?></h2>
        <span class="spec-tag"><?php echo htmlspecialchars($mentor['specialization']); ?></span>
    </div>

    <div class="bio-section">
        <h4>About the Mentor</h4>
        <p>
            <?php 
                // التحقق من وجود النص في عمود bio
                if (!empty($mentor['bio'])) {
                    echo nl2br(htmlspecialchars($mentor['bio']));
                } else {
                    echo "<em>This mentor is an expert in their field and ready to help you achieve your goals!</em>"; 
                }
            ?>
        </p>
    </div>

    <form action="booking_process.php" method="POST">
        <input type="hidden" name="mentor_id" value="<?php echo $mentor['id']; ?>">

        <div class="form-group">
            <label>Choose your preferred time:</label>
            <select name="slot_id" class="slot-selector" required>
                <option value="">-- Click to select a slot --</option>
                <?php
                // جلب المواعيد المتاحة فقط
                $slots_query = "SELECT * FROM mentor_slots WHERE mentor_id = $mentor_id AND is_booked = 0 ORDER BY available_date, available_time";
                $slots_result = mysqli_query($conn, $slots_query);

                if(mysqli_num_rows($slots_result) > 0) {
                    while($slot = mysqli_fetch_assoc($slots_result)) {
                        $formatted_date = date("l, F j", strtotime($slot['available_date']));
                        $formatted_time = date("h:i A", strtotime($slot['available_time']));
                        echo "<option value='".$slot['id']."'>$formatted_date @ $formatted_time</option>";
                    }
                } else {
                    echo "<option value='' disabled>No slots available right now</option>";
                }
                ?>
            </select>
        </div>

        <button type="submit" name="confirm_booking" class="confirm-btn">Confirm Session</button>
    </form>
    
    <a href="index.php" class="cancel-link">← Cancel and go back</a>
</div>

</body>
</html>
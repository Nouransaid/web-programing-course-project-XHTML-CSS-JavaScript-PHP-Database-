<?php 
include 'db.php'; 
session_start(); 

// حماية الصفحة: لازم يكون مسجل دخول عشان يشوف حجوزاته
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$current_user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Dashboard - LearnHub</title>
    <link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">
    <style>
        .dashboard-container { width: 85%; margin: 50px auto; }
        .booking-table {
            width: 100%; border-collapse: collapse; background: white;
            border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .booking-table th { background: #6a1b9a; color: white; padding: 15px; text-align: left; }
        .booking-table td { padding: 15px; border-bottom: 1px solid #eee; }
        .status-badge {
            background: #e8f5e9; color: #2e7d32; padding: 5px 12px;
            border-radius: 20px; font-size: 12px; font-weight: bold;
        }
        .mentor-thumb { width: 40px; height: 40px; border-radius: 50%; vertical-align: middle; margin-right: 10px; }
    </style>
</head>
<body>

    <div id="header">
        <div class="container">
            <div id="logo"><strong>LearnHub</strong> Dashboard</div>
            <div id="nav">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#mentors">Book More</a></li>
                </ul>
            </div>
            <div class="clear"></div>
        </div>
    </div>

    <div class="dashboard-container">
        <h2 style="margin-bottom: 30px; color: #333;">My Booked Sessions</h2>

        <table class="booking-table">
            <thead>
                <tr>
                    <th>Mentor Name</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // استعلام لربط جدول الحجوزات بجدول المدرسين عشان نجيب اسم المدرس وصورته
                $sql = "SELECT bookings.*, mentors.name as mentor_name, mentors.image_url 
                        FROM bookings 
                        JOIN mentors ON bookings.mentor_id = mentors.id 
                        WHERE bookings.user_id = $current_user_id 
                        ORDER BY bookings.booking_date DESC";
                
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>";
                        echo "<img src='images/" . $row['image_url'] . ".jpeg' class='mentor-thumb'>";
                        echo $row['mentor_name'];
                        echo "td>";
                        echo "<td>" . $row['booking_date'] . "</td>";
                        echo "<td>" . $row['booking_time'] . "</td>";
                        echo "<td><span class='status-badge'>" . $row['status'] . "</span></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center; padding: 30px;'>No bookings found. <a href='index.php'>Book your first session now!</a></td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>
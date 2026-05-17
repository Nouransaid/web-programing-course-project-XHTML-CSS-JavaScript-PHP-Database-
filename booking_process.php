<?php
include 'db.php';
session_start();

if (isset($_POST['confirm_booking'])) {
    // 1. التأكد من أن المستخدم مسجل دخول
    if (!isset($_SESSION['user_id'])) {
        die("Unauthorized access.");
    }

    $u_id = $_SESSION['user_id'];
    $u_name = $_SESSION['user_name'];
    $slot_id = mysqli_real_escape_string($conn, $_POST['slot_id']);
    $m_id = mysqli_real_escape_string($conn, $_POST['mentor_id']);

    // 2. جلب بيانات الموعد المختار (التاريخ والوقت) من جدول mentor_slots
    $slot_query = "SELECT * FROM mentor_slots WHERE id = '$slot_id' AND is_booked = 0";
    $slot_result = mysqli_query($conn, $slot_query);

    if (mysqli_num_rows($slot_result) > 0) {
        $slot_data = mysqli_fetch_assoc($slot_result);
        $b_date = $slot_data['available_date'];
        $b_time = $slot_data['available_time'];

        // 3. إدخال الحجز في جدول bookings
        $sql_booking = "INSERT INTO bookings (user_id, mentor_id, booking_date, booking_time, status) 
                        VALUES ('$u_id', '$m_id', '$b_date', '$b_time', 'Confirmed')";

        if (mysqli_query($conn, $sql_booking)) {
            
            // 4. تحديث الموعد في جدول المواعيد ليصبح غير متاح (محجوز)
            mysqli_query($conn, "UPDATE mentor_slots SET is_booked = 1 WHERE id = '$slot_id'");

            // 5. إرسال إشعار للمنتور في جدول notifications
            $notification_msg = "New booking: Student $u_name has booked a session on $b_date at $b_time.";
            $sql_notify = "INSERT INTO notifications (mentor_id, message) VALUES ('$m_id', '$notification_msg')";
            mysqli_query($conn, $sql_notify);

            echo "<script>alert('Booking Successful! The mentor has been notified.'); window.location='admin.php';</script>";
        } else {
            echo "Error during booking: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Sorry, this slot is no longer available.'); window.location='index.php';</script>";
    }
}
?>
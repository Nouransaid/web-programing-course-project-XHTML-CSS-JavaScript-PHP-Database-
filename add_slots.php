<?php 
include 'db.php'; 
session_start(); 

// في المواقع الحقيقية نتأكد هنا أن الداخل هو "منطور"
if(isset($_POST['add_slot'])) {
    $m_id = $_POST['mentor_id']; // ID المنتور
    $date = $_POST['date'];
    $time = $_POST['time'];

    $query = "INSERT INTO mentor_slots (mentor_id, available_date, available_time) VALUES ('$m_id', '$date', '$time')";
    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Slot added successfully!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Availability - Mentor</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        .slot-form { max-width: 400px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; }
        button { width: 100%; padding: 10px; background: #6a1b9a; color: white; border: none; border-radius: 8px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="slot-form">
        <h2>Add Available Time</h2>
        <form method="POST">
            <label>Mentor ID:</label>
            <input type="number" name="mentor_id" placeholder="Enter your ID (e.g., 1)" required>
            
            <label>Date:</label>
            <input type="date" name="date" required>
            
            <label>Time:</label>
            <input type="time" name="time" required>
            
            <button type="submit" name="add_slot">Add This Slot</button>
        </form>
        <br>
        <a href="index.php">Back to Site</a>
    </div>
</body>
</html>
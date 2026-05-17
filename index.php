<?php 
include 'db.php'; 
session_start(); 
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>LearnHub - Mentorship Platform</title>
    <link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>" />
    
    <style type="text/css">
        .profile-img {
            width: 120px; height: 120px;
            margin: 0 auto 15px;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid #f3e5f5;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .profile-img img {
            width: 100%; height: 100%; object-fit: cover;
            display: block;
        }
        #hero-img img {
            width: 100%; max-width: 450px;
            height: auto;
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2));
            display: block;
        }
        .user-greet {
            margin-right: 15px;
            color: #6a1b9a;
            font-weight: bold;
        }
        /* ستايل لشبكة المدرسين لضمان الـ Layout */
        .mentors-grid {
            display: block;
            width: 100%;
        }
    </style>
</head>
<body>

    <div id="header">
        <div class="container">
            <div id="logo"><strong>LearnHub</strong></div>
            <div id="nav">
                <ul>
                    <li><a href="index.php">Mentors</a></li>
                    <li><a href="admin.php">Dashboard</a></li>
                </ul>
            </div>
            
            <div id="auth-buttons" style="float:right; padding-top:10px;">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="user-greet">Welcome, <?php echo $_SESSION['user_name']; ?></span>
                    <a href="logout.php" class="login" style="color:red;">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="login" style="margin-right:15px; text-decoration:none;">Login</a>
                    <a href="signup.php" class="signup">Sign Up</a>
                <?php endif; ?>
            </div>
            <div class="clear"></div> 
        </div>
    </div>

    <div id="hero">
        <div class="container">
            <div id="hero-text">
                <h1>Learn From The <br /><span>Best Mentors</span></h1>
                <p>Connect with expert instructors and master new skills. Your journey to success starts here.</p>
                <div class="hero-btns">
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <a href="signup.php" class="btn-primary" style="text-decoration:none;">Get Started Now</a>
                    <?php else: ?>
                        <a href="#mentors" class="btn-primary" style="text-decoration:none;">Browse Mentors</a>
                    <?php endif; ?>
                </div>
            </div>
            <div id="hero-img">
                <img src="images/hero-mentor.png.jpeg" alt="Hero Mentor" />
            </div>
            <div class="clear"></div>
        </div>
    </div>

    <div class="mentors-section" id="mentors">
        <div class="container">
            <h2 style="text-align:center; margin: 40px 0; color:#333; font-size:32px;">Meet Our Top Mentors</h2>
            
            <div class="mentor-grid">
                <?php
                $result = mysqli_query($conn, "SELECT * FROM mentors");
                if ($result) {
                    while($row = mysqli_fetch_assoc($result)) {
                        $image_name = trim($row['image_url']); 
                        $final_image = "images/" . $image_name . ".jpeg"; 
                        
                        echo '<div class="mentor-card">';
                            echo '<div class="profile-img">';
                                echo '<img src="' . $final_image . '" alt="mentor" onerror="this.src=\'images/m1.jpg.jpeg\'" />';
                            echo '</div>';
                            echo '<h3>' . $row['name'] . '</h3>';
                            echo '<p class="spec">' . $row['specialization'] . '</p>';
                            echo '<div class="rating-box">';
                                echo '<span class="stars">⭐⭐⭐⭐⭐</span>';
                                echo '<span class="rate-num">' . $row['rating'] . '</span>';
                            echo '</div>';
                            echo '<a href="book.php?id='.$row['id'].'" class="book-btn">Book Now</a>';
                        echo '</div>';
                    }
                }
                ?>
                <div class="clear"></div>
            </div>
            
            <div id="ajax-container" style="text-align:center; padding: 20px;"></div>

        </div>
    </div>

    <div id="footer" style="text-align:center; padding: 40px; border-top: 1px solid #eee; margin-top:50px; color:#888;">
        <p>&copy; 2025 LearnHub Mentorship Platform. Built for success.</p>
    </div>

    <script type="text/javascript" src="script.js"></script>

</body>
</html>
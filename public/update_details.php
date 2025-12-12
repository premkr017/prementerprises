<?php
include 'config.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prem Enterprises Pvt Ltd - Software & Freelancing Solutions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav>
                <div class="logo">Prem <span>Enterprises </span>Pvt Ltd</div>
                <div class="nav-links">
                   <a href="Logout.php">Logout</a>
                   <a href="Dashboard.php">Dashboard</a>
                </div>
                <div class="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>
  <!-- Update Details Section -->
   <!-- Hero Section -->
    <section class="hero" id="home">
        <section class="update-details" id="update">
            <div class="container">
                <h2>Update Your Details</h2>
               
                <form> <p>Keep your profile information up to date for better services.</p>
                <!-- <a href="update_details.php" class="cta-button">Update Details</a> -->
                <h3>Update Your Details</h3>
            <lebel>Username:</label>
            <input type="text" name="username" placeholder="Enter your username" required>
            <lebel>Name:</label>
            <input type="text" name="name" placeholder="Enter your name" required>
            <lebel>Email:</label>
            <input type="email" name="email" placeholder="Enter your email" required>
            <leber>Mobile:</label>
            <input type="text" name="mobile" placeholder="Enter your mobile number" required>
            <h4>Add Your Information</h4>
            <lebel>Father Name</label>
            <input type="text" name="father_name" placeholder="Enter your father name" required>
            <lebel>Mother Name:</label>
            <input type="text" name="mother_name" placeholder="Enter your mother name" required>
            <lebel>Date of Birth:</label>
            <input type="date" name="dob" placeholder="Enter your date of birth" required>
            <lebel>Gender:</label>
            <input type="text" name="gender" placeholder="Enter your gender" required>
            <lebel>Religion:</label>
            <input type="text" name="religion" placeholder="Enter your religion" required>
            <lebel>Category:</label>
            <input type="text" name="category" placeholder="Enter your category" required>
            <lebel>Aadhar Number:</label>
            <input type="text" name="aadhar_number" placeholder="Enter your aadhar number" required>
            <lebel>Address:</label>
            <input type="text" name="address" placeholder="Enter your address" required>
            <lebel>Post Office</label>
            <input type="text" name="post_office" placeholder="Enter your post office" required>
            <lebel>Police Station:</label>
            <input type="text" name="police_station" placeholder="Enter your police station" required>
            <lebel>Pincode:</label>
            <input type="text" name="pincode" placeholder="Enter your pincode" required>
            <lebel>City:</label>
            <input type="text" name="city" placeholder="Enter your city" required>
            <lebel>District:</label>
            <input type="text" name="district" placeholder="Enter your district" required>
            <lebel>State:</label>
            <input type="text" name="state" placeholder="Enter your state" required>
            <button type="submit" name="update">Update Details</button>
            </form>
            </div>
    
        <!-- <div class="container">
            <h1>Prem Enterprises Pvt Ltd <br> Innovative Software & Freelancing Solutions</h1>
            <h1>Innovative Software & Freelancing Solutions</h1>
            <p>Prem Enterprises Pvt Ltd provides cutting-edge software development, freelancing services, and computer solutions with special benefits for students.</p>
            <a href="#contact" class="cta-button">Get Started</a>
        </div> -->
        
      
        </section>

        
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Prem Enterprises Pvt Ltd</h3>
                    <p>Providing innovative software and freelancing solutions with special benefits for students.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/share/1DEmz5r4LS/"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://x.com/Rolex01Mr?t=V-QGkx65zVIVrQHgSH6J7w&s=09"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.linkedin.com/in/ritik-kumar-542814286/"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://www.instagram.com/im___professor?igsh=MWo5eWRqcHhqc2wyOQ=="><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#benefits">Student Benefits</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Services</h3>
                    <ul class="footer-links">
                        <li><a href="#">Software Development</a></li>
                        <li><a href="#">Freelancing Services</a></li>
                        <li><a href="#">Computer Formatting</a></li>
                        <li><a href="#">IT Consulting</a></li>
                        <li><a href="#">Student Programs</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Newsletter</h3>
                    <p>Subscribe to our newsletter for updates and offers.</p>
                    <form>
                        <input type="email" placeholder="Your Email" style="width: 100%; padding: 10px; margin-top: 10px; border-radius: 5px; border: none;">
                        <button type="submit" style="margin-top: 10px; padding: 8px 15px; background-color: var(--secondary); border: none; border-radius: 5px; color: white; cursor: pointer;">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 Prem Enterprises Pvt Ltd. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

<script src="script.js"></script>
</body>
</html>
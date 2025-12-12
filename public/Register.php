<?php
include('config.php');

if(isset($_POST["submit"])) {
    $username = $_POST['username'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];

    $password = md5($_POST['password']);

    // print_r($_POST["submit"]);
    // exit;

    $insertquery = "insert into prementerprises_register (username, name,  email, password, mobile) values('$username', '$name',  '$email', '$password','$mobile')";

    

    $res = mysqli_query($conn, $insertquery);

    if ($res) {
        ?>
        <script>alert('Registration successful! You can now log in.');
        </script>
        <?php
    } else {
        ?>
        <script>
        alert('Error: "Registration Unsuccessful! "');
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Update Services</title>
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
                    <a href="index.php">Home</a>
                    <!-- <a href="Services.php">Services</a>
                    <a href="About.php">About</a>
                    <a href="Student Benefits.php">Student Benefits</a>
                    <a href="Online_Update.php">Online Update</a>
                    <a href="Contact.php">Contact</a> -->
                    <a href="Register.php">Register</a>
                    <a href="Login.php">Login</a>
                </div>
                <div class="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>
<main>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <h1>Prem Enterprises Pvt Ltd <br> Innovative Software & Freelancing Solutions</h1>
            <!-- <h1>Innovative Software & Freelancing Solutions</h1> -->
            <p>Prem Enterprises Pvt Ltd provides cutting-edge software development, freelancing services, and computer solutions with special benefits for students.</p>
            <a href="#contact" class="cta-button">Get Started</a>
        </div>
        <div class="register-form">
            <form method="post">
                <h2>Registration Form</h2>

                <label for="username">Username:</label>
                <input type="text" name="username" placeholder="Enter Username"required>
                
                <label for="name">Name</label>
                <input type="text"  name="name" placeholder="Enter Your Name" required>

                <label for="mobile">Mobile</label>
                <input type="text" name="mobile" placeholder="Enter Your Mobile" required>

                <label for="email">Email:</label>
                <input type="email" name="email" placeholder="Enter Your Email" required>

                <label for="password">Password:</label>
                <input type="password" name="password" placeholder="Enter Your Password" required>

                <button type="submit" name="submit">Register</button>
            </form>
        </div>
    </section>

</main>
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Prem Enterprises Pvt Ltd</h3>
                    <p>Providing innovative software and freelancing solutions with special benefits for students.</p>
                    <div class="social-links">
                        <!-- <a href="https://www.facebook.com/share/1DEmz5r4LS/"><i class="fab fa-facebook-f"></i></a> -->
                        <!-- <a href="https://x.com/Rolex01Mr?t=V-QGkx65zVIVrQHgSH6J7w&s=09"><i class="fab fa-twitter"></i></a> -->
                        <!-- <a href="https://www.linkedin.com/in/ritik-kumar-542814286/"><i class="fab fa-linkedin-in"></i></a> -->
                        <!-- <a href="https://www.instagram.com/im___professor?igsh=MWo5eWRqcHhqc2wyOQ=="><i class="fab fa-instagram"></i></a> -->
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#benefits">Student Benefits</a></li>
                        <li><a href="#online-update">Online Update</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Services</h3>
                    <ul class="footer-links">
                        <li><a href="#">Software Development</a></li>
                        <li><a href="#">Freelancing Services</a></li>
                        <li><a href="#">Computer Formatting</a></li>
                        <li><a href="#">Online Update</a></li>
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

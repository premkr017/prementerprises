<?php
// Correct way to define database configuration variables
// Note: Do not use $_SERVER as a variable name; it's a superglobal array.
// Instead, use a proper variable name like $server.

$server = "localhost";  // Database host
$username = "root";     // Database username
$password = "";         // Database password
$database = "prementerprises";  // Database name

// Establish connection using mysqli_connect
$conn = mysqli_connect($server, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: You can add more configuration here if needed
// For example, setting timezone or other PHP settings

/*
Samjhaaiye: Agar aapko ye error mil raha hai:
"Fatal error: Uncaught mysqli_sql_exception: No connection could be made because the target machine actively refused it"

To iska matlab hai ki MySQL server chal raha nahi hai. Aapko XAMPP control panel mein jaakar MySQL ko start karna hoga.

Steps:
1. XAMPP control panel kholiye.
2. MySQL module ke paas "Start" button dabaiye.
3. Agar database "prementerprises" exist nahi karta, to phpMyAdmin mein jaakar create kariye.

Ye error tab aata hai jab MySQL server off hota hai, ya port 3306 block hota hai.
*/

// Example: Kaise Dashboard mein "Update Details" button add kar sakte hain

// 1. Dashboard.php mein ek naya section add karo (jaise humne kiya hai):
/*
<section class="update-details" id="update">
    <div class="container">
        <h2>Update Your Details</h2>
        <p>Keep your profile information up to date for better services.</p>
        <a href="update_details.php" class="cta-button">Update Details</a>
    </div>
</section>
*/

// 2. update_details.php file create karo jisme form ho details update karne ke liye:
/*
<?php
session_start();
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit();
}

include 'config.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    // Add more fields as needed

    $sql = "UPDATE users SET name='$name', email='$email' WHERE id='$user_id'";
    if (mysqli_query($conn, $sql)) {
        echo "Details updated successfully!";
    } else {
        echo "Error updating details: " . mysqli_error($conn);
    }
}

// Fetch current user details
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Update Your Details</h2>
        <form method="POST" action="">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?php echo $user['name']; ?>" required><br><br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo $user['email']; ?>" required><br><br>

            <!-- Add more fields here -->

            <button type="submit" class="cta-button">Update</button>
        </form>
        <a href="Dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
*/

// 3. CSS add karo style.css mein agar jaruri ho:
/*
.update-details {
    padding: 50px 0;
    background-color: #f9f9f9;
    text-align: center;
}

.update-details h2 {
    margin-bottom: 20px;
}

.update-details p {
    margin-bottom: 30px;
}
*/

// Yeh example hai ki kaise "Update Details" button add kar sakte hain dashboard mein.
?>

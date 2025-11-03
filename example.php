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
?>

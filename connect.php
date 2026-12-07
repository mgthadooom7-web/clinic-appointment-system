<?php
$host = "localhost";  // Change if using a different host
$user = "root";       // Default user in XAMPP/MAMP
$password = "";       // Default is empty in XAMPP
$conn = mysqli_connect($host, $user, $password);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

<?php
session_start();
require 'c.php'; // Ensure this file connects to the database

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $email=$_SESSION['email'];
    $query="SELECT full_name,  password FROM users WHERE email = $email";
    
    if ($stmt = mysqli_prepare($con, $query)) {
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $full_name, $email, $password);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
    }
} else {
    // If no user is logged in
    $full_name = "N/A";
    $email = "N/A";
    $password = "N/A";
}
?>
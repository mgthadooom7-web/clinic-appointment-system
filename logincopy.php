<?php
session_start();
include('c.php'); // Database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prevent SQL Injection
    $email = mysqli_real_escape_string($conn, $email);
    $password = mysqli_real_escape_string($conn, $password);

    // Check if email already exists
    $check_sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $check_result = mysqli_query($conn, $check_sql);
    $user = mysqli_fetch_assoc($check_result);

    if ($user) {
        // If user exists, log in
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        header("Location: home1.php");
        exit();
    } else {
        // If user does not exist, insert new user and log in
        $insert_sql = "INSERT INTO users (email, password) VALUES ('$email', '$password')";
        if (mysqli_query($conn, $insert_sql)) {
            $_SESSION['user_id'] = mysqli_insert_id($conn);
            $_SESSION['email'] = $email;
            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('Error creating account!'); window.location.href='index.php';</script>";
        }
    }
}
?>

<?php
session_start();
include('c.php'); // Database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Prevent SQL Injection using prepared statements
    $query = "SELECT id, password FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        // User exists, verify password
        mysqli_stmt_bind_result($stmt, $user_id, $hashed_password);
        mysqli_stmt_fetch($stmt);

        if (password_verify($password, $hashed_password)) {
            // Password correct -> Login success
            $_SESSION['user_id'] = $user_id;
            $_SESSION['email'] = $email;
            echo "<script> window.location.href='home1.php';</script>";
        } else {
            // Wrong password
            echo "<script>alert('Invalid email or password!'); window.location.href='form.php';</script>";
        }
    } else {
        // User not found
        echo "<script>alert('User not found! Please register first.'); window.location.href='userlogin.php';</script>";
    }

    mysqli_stmt_close($stmt);
}
?>

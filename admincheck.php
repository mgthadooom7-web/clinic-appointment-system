<?php
session_start();
include('c.php'); // Database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Prevent SQL Injection using prepared statements
    $query = "SELECT aid, Name, email, password FROM admin WHERE name = ? AND email = ?";
    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {
        // Bind parameters
        mysqli_stmt_bind_param($stmt, "ss", $name, $email);
        
        // Execute query
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            // User exists, fetch the result
            mysqli_stmt_bind_result($stmt, $aid, $fetched_name, $fetched_email, $hashed_password);
            mysqli_stmt_fetch($stmt);

            // Verify password (Compare hashed password)
            if (password_verify($password, $hashed_password)) {
                // Login success - Store session data
                $_SESSION['aid'] = $aid;
                $_SESSION['name'] = $fetched_name;
                $_SESSION['email'] = $fetched_email;

                // Redirect to home page
                echo "<script> window.location.href='m4.php';</script>";
                exit();
            } else {
                // Incorrect password
                echo "<script>alert('Invalid email or password!'); window.location.href='adminlogin.php';</script>";
                exit();
            }
        } else {
            // User not found
            echo "<script>alert('User not found! Please register first.'); window.location.href='userlogin.php';</script>";
            exit();
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Database query failed!'); window.location.href='adminlogin.php';</script>";
        exit();
    }

    mysqli_close($conn);
}
?>

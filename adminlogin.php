<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    // Regular expressions
    $email_pattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
    $password_pattern = "/^.{6,}$/"; // At least 6 characters

    $errors = [];

    // Validate email
    if (!preg_match($email_pattern, $email)) {
        $errors[] = "Invalid email format. Must contain '@'.";
    }

    // Validate password
    if (!preg_match($password_pattern, $password)) {
        $errors[] = "Password must be at least 6 characters long.";
    }

    // Check password confirmation
    
    if (empty($errors)) {
        // Store Data in Session
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        $_SESSION['password'] = password_hash($password, PASSWORD_DEFAULT); // Hash Password

        // Redirect to Profile Page
        header("Location: m4.php");
        exit();
    } else {
        $_SESSION['errors'] = $errors;
        header("Location: adminlogin.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | ClinicCare</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="clinic-theme.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons/css/boxicons.min.css">
    <script defer src="app.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
<header>
    <div class="container">
        <div class="logo">💙 ClinicCare</div>
        <nav>
            <ul>
                <li><a href="home1.php">Home</a></li>
                <li><a href="user22.php">Services</a></li>
                <li><a href="Doctorhome1.php">Doctors</a></li>
                <li><a href="index1.php">Appointment</a></li>
                <li><a href="contant1.php">Contact</a></li>
            </ul>
        </nav>
        <a href="form.php" class="btn login-btn"><i class='bx bx-log-in'></i> Login</a>
    </div>
</header>
    <div class="signup-wrapper">
        <div class="signup-container">
            <form class="signup-form" action="admincheck.php" method="post" id="signupForm">
                <h2>Admin sign in</h2>
                <p class="subtitle">Use your administrator account to manage the clinic.</p>
           
                <div class="input-group">
                    <input type="text" id="fullname" name="name" placeholder="Name" required>
                    <span class="icon">&#128100;</span>
                </div>
                <div class="input-group">
                    <input type="email" id="email" name="email" placeholder="Email Address" required>
                    <span class="icon">&#9993;</span>
                </div>
                <div class="input-group">
                    <input type="password" id="password" name="password" placeholder="Password" required>
                    <span class="icon">&#128274;</span>
                    <button class="password-toggle" type="button" aria-label="Show password" data-password-toggle="password"><i class='bx bx-hide'></i></button>
                </div>
                
                <button type="submit">Sign in</button>
                <p class="error-message" id="errorMessage"></p>
                <p class="login-link">Patient account? <a href="form.php">Sign in here</a></p>
            </form>
        </div>
    </div>
</body>




</html>

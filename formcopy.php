<!-- 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Login</title>
    <link rel="stylesheet" href="form.css">
    <script defer src="form.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-container">
            <form class="login-form" id="loginForm" action="logincheck.php" method="POST">
                <h2>Welcome Back</h2>
                <p class="subtitle">Login to book your appointment</p>
                 <div class="input-group">
                    <input type="email" id="email" placeholder="Email Address" required>
                    <span class="icon">&#9993;</span>
                </div>
                <div class="input-group">
                    <input type="password" id="password" placeholder="Password" required>
                    <span class="icon">&#128274;</span>
                </div>
                <div class="remember-forgot">
                    <label><input type="checkbox"> Remember Me</label>
                    <a href="#">Forgot Password?</a>
                </div>
                <button type="submit">Login</button>
                <p class="error-message" id="errorMessage"></p>
                <p class="register-link">Don't have an account? <a href="userlogin.php">Sign Up</a></p>
            </form>
            
        </div>
    </div>
</body>

</html> -->



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Login</title>
    <link rel="stylesheet" href="form.css">
    <!-- <script defer src="form.js"></script> -->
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
                <li><a href="hom.php">Home</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="doctor.php">Doctors</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
        <a href="userlogin.php" class="btn login-btn">Login</a>
    </div>
</header>
    <div class="login-wrapper">
        <div class="login-container">
            <form class="login-form" id="loginForm" action="logincheck.php" method="POST">
                <h2>Welcome Back</h2>
                <p class="subtitle">Login to book your appointment</p>
                 <div class="input-group">
                    <input type="email" name="email" id="email" placeholder="Email Address" required>
                    <span class="icon">&#9993;</span>
                </div>
                <div class="input-group">
                    <input type="password" name="password" id="password" placeholder="Password" required>
                    <span class="icon">&#128274;</span>
                </div>
                <div class="remember-forgot">
                    <label><input type="checkbox"> Remember Me</label>
                    <a href="#">Forgot Password?</a>
                </div>
                <button type="submit">Login</button>
                <p class="error-message" id="errorMessage"></p>
                <p class="register-link">Don't have an account? <a href="userlogin.php">Sign Up</a></p>
            </form>
        </div>
    </div>
</body>
</html>


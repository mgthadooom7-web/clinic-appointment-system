<?php
session_start();
require 'c.php';

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$full_name = "N/A";
$email = isset($_SESSION['email']) ? $_SESSION['email'] : "N/A";

$query = "SELECT full_name FROM users WHERE email = ?";
if ($email !== "N/A") {
    if ($stmt = mysqli_prepare($conn, $query)) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $full_name);
        if (!mysqli_stmt_fetch($stmt)) {
            $full_name = "User not found";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page</title>
    <link rel="stylesheet" href="pro.css">
    <script src="pro.js" defer></script>
</head>
<body>
<header>
    <div class="container">
        <div class="logo">💙 ClinicCare</div>
        <nav>
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="doctors.php">Doctors</a></li>
                <li><a href="appointment.php">Appointment</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
        <a href="profile.php" class="btn">Profile</a>
    </div>
</header>

<div class="profile-container">
    <div class="profile-card">
        <div class="profile-header">
            <h2>My Profile</h2>
        </div>
        <div class="profile-pic">
            <img id="profile-img" src="img/default-avatar.png" alt="Profile Picture">
            <input type="file" id="file-input" accept="image/*">
        </div>
        <div class="profile-info">
            <label>Full Name:</label>
            <input type="text" id="name" value="<?php echo htmlspecialchars($full_name); ?>" disabled>

            <label>Email:</label>
            <input type="email" id="email" value="<?php echo htmlspecialchars($email); ?>" disabled>

            <label>Password:</label>
            <input type="password" id="password" value="********" disabled>

            <button id="edit-btn">Edit</button>
            <button id="save-btn" class="hidden">Save</button>
            <button id="logout-btn">Logout</button>
        </div>
    </div>
</div>
</body>
</html>

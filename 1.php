<?php
// Start session
session_start();

// Include database connection file
require 'c.php';

// Default values for variables
$full_name = "N/A";
$password = "N/A";
$email = isset($_SESSION['email']) ? $_SESSION['email'] : "N/A";

// Prepare SQL query using prepared statements to avoid SQL injection
$query = "SELECT full_name, password FROM users WHERE email = ?";

// Check if the email is set (for security purposes)
if ($email !== "N/A") {
    if ($stmt = mysqli_prepare($conn, $query)) {
        // Bind the email parameter
        mysqli_stmt_bind_param($stmt, "s", $email);

        // Execute the query
        mysqli_stmt_execute($stmt);

        // Bind the result to variables
        mysqli_stmt_bind_result($stmt, $full_name, $password);

        // Fetch the result
        if (mysqli_stmt_fetch($stmt)) {
            // Successfully fetched the data
        } else {
            // Handle case when no user is found
            $full_name = "User not found";
            $password = "N/A";
        }

        // Close the statement
        mysqli_stmt_close($stmt);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile</title>
    <link rel="stylesheet" href="profile.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel="stylesheet">

    <style>
        /* General Body Styling */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fafafa;
            margin: 0;
            padding: 0;
        }

        /* Header Styling */
        header {
            background-color: #2c3e50;
            padding: 20px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            z-index: 10;
        }

        header .logo img {
            width: 120px;
        }

        header ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 20px;
        }

        header ul li a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 18px;
        }

        header button {
            background-color: yellow;
            color: #333;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: 600;
            cursor: pointer;
            font-size: 16px;
        }

        /* Main Profile Container */
        .profile-container {
            margin-top: 120px;
            max-width: 900px;
            margin: 50px auto;
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* Profile Header Section */
        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
        }

        .profile-image img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 5px solid #ddd;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        /* Hover effect on profile image */
        .profile-image img:hover {
            transform: scale(1.1);
        }

        .profile-info h1 {
            font-size: 30px;
            margin: 0 0 10px;
        }

        .profile-info p {
            font-size: 18px;
            color: #777;
            margin: 0 0 20px;
        }

        /* Edit Profile Button */
        .edit-profile-btn {
            background-color: #4caf50;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 20px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        /* Hover effect on edit button */
        .edit-profile-btn:hover {
            background-color: #45a049;
        }

        /* Profile Details Section */
        .profile-details h2 {
            font-size: 26px;
            margin-bottom: 20px;
            color: #333;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #ddd;
        }

        .detail-item .detail-title {
            font-weight: 600;
            color: #333;
            font-size: 18px;
        }

        .detail-item .detail-value {
            color: #555;
            font-size: 18px;
        }

        /* Logout Link */
        .logs a {
            color: #e74c3c;
            text-decoration: none;
            font-weight: 600;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                align-items: flex-start;
            }

            .profile-header {
                flex-direction: column;
                align-items: center;
            }

            .profile-image {
                margin-bottom: 20px;
            }

            .profile-info h1 {
                font-size: 24px;
            }
        }

    </style>
</head>
<body>

    <!-- Header Section -->
    <header>
        <div class="logo">
            <img src="logo.png" alt="Logo">
        </div>
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="#">Dashboard</a></li>
            <li><a href="#">Settings</a></li>
            <button><a href="LoginPage.html">Logout</a></button>
        </ul>
    </header>

    <!-- Profile Container Section -->
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-image">
                <!-- Change the photo here -->
                <img src="your-new-photo.jpg" alt="Admin Avatar">
            </div>
            <div class="profile-info">
                <h1>Profile</h1>
                <p>Welcome, <?php echo htmlspecialchars($full_name); ?></p>
                <button class="edit-profile-btn"><i class="bx bx-edit"></i> Edit Profile</button>
            </div>
        </div>
        
        <!-- Profile Details -->
        <div class="profile-details">
            <h2>Profile Details</h2>
            <div class="detail-item">
                <span class="detail-title">Full Name:</span>
                <span class="detail-value"><?php echo htmlspecialchars($full_name); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-title">Email:</span>
                <span class="detail-value"><?php echo htmlspecialchars($email); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-title">Password:</span>
                <span class="detail-value"> <?php echo htmlspecialchars($password); ?></span>
            </div>
            <div class="detail-item logs">
                <span><a href="form.php">Logout</a></span>
            </div>
        </div>
    </div>

</body>
</html>

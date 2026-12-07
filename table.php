<?php
require "connect.php"; // Connect to MySQL

// Create the database if it doesn't exist
$db_name = "project";
$db_create_query = "CREATE DATABASE IF NOT EXISTS $db_name";
if (mysqli_query($conn, $db_create_query)) {
    echo "Database '$db_name' created successfully (or already exists).<br>";
} else {
    die("Error creating database: " . mysqli_error($conn));
}

// Select the database
if (!mysqli_select_db($conn, $db_name)) {
    die("Database selection failed: " . mysqli_error($conn));
}

// Create the `patients` table if it doesn't exist
$table_query = "CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    contact VARCHAR(15) NOT NULL,
    doctor_name VARCHAR(100) NOT NULL,
    appointment_date DATE NOT NULL,
    medical_history TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $table_query)) {
    echo "Table 'patients' created successfully (or already exists).";
} else {
    die("Error creating table: " . mysqli_error($conn));
}

// Close connection
mysqli_close($conn);
?>

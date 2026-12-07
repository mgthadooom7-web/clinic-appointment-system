<?php
$con = mysqli_connect("localhost", "root", "", "project");

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Corrected SQL query with column names
$qry = "INSERT INTO users (full_name, email, password, role) VALUES ('admin', 'admin@gmail.com', 'admin123', 'admin')";

// Execute query
$create = mysqli_query($con, $qry);

if ($create) {
    echo "User inserted successfully.";
} else {
    echo "Error: " . mysqli_error($con);
}

// Close the connection
mysqli_close($con);
?>

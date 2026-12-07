<?php
$host = "localhost";
$user = "root";  // Change if needed
$password = "";  // Change if needed
$dbname = "project";

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the 'id' from the URL (assuming it's a string like 'C_0001')
$id = isset($_GET['id']) ? $_GET['id'] : '';
if ($id === '') {
    die("Invalid Doctor ID.");
}

// Prepare the delete statement
$stmt = $conn->prepare("DELETE FROM doctor WHERE `COL 1` = ? AND `COL 1` <> 'id'");
$stmt->bind_param("s", $id); // "s" stands for string

// Execute the query
if ($stmt->execute()) {
    // Redirect to admin page if successful
    header("Location: adminpage.php");
    exit();
} else {
    // Error handling
    echo "Error: " . $stmt->error;
}

// Close the connection
$stmt->close();
$conn->close();
?>

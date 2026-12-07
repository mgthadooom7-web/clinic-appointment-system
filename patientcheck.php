<?php
// Database connection
$host = "localhost"; // Change this if your database is hosted elsewhere
$user = "root"; // Default user in XAMPP/MAMP
$password = ""; // Default password (empty in XAMPP)
$database = "project";

// Connect to MySQL database
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form1.php');
    exit();
}

// Retrieve and validate form data.
$name = trim($_POST['name'] ?? '');
$age = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT);
$gender = trim($_POST['gender'] ?? '');
$contact = trim($_POST['contact'] ?? '');
$doctorName = trim($_POST['doctorName'] ?? '');
$appointmentDate = trim($_POST['appointmentDate'] ?? '');
$medicalHistory = trim($_POST['medicalHistory'] ?? '');

if ($name === '' || $age === false || $age < 1 || $gender === '' || $contact === '' || $doctorName === '' || $appointmentDate === '') {
    echo "<script>alert('Please complete all required fields with a valid age.'); window.history.back();</script>";
    exit();
}

// The imported patients table uses COL 1 to COL 9 instead of its original headings.
// Generate the next numeric patient ID because COL 1 is not auto-incrementing.
$idResult = $conn->query("SELECT COALESCE(MAX(CAST(`COL 1` AS UNSIGNED)), 0) + 1 AS next_id FROM patients WHERE `COL 1` REGEXP '^[0-9]+$'");
$nextId = (string) $idResult->fetch_assoc()['next_id'];

$sql = "INSERT INTO patients (`COL 1`, `COL 2`, `COL 3`, `COL 4`, `COL 5`, `COL 6`, `COL 7`, `COL 8`, `COL 9`)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssisssss", $nextId, $name, $age, $gender, $contact, $doctorName, $appointmentDate, $medicalHistory);

// Execute and check for success
if ($stmt->execute()) {
    echo "<script>
            alert('Patient registered successfully!');
            window.location.href = 'index1.php'; // Redirect back to form
          </script>";
} else {
    echo "<script>
            alert('Error: Unable to register patient.');
            window.history.back(); // Go back to the form
          </script>";
}

// Close connection
$stmt->close();
$conn->close();
?>

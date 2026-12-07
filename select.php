<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$doctor = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM doctor WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $doctor = $result->fetch_assoc();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }
        button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            background-color: #007bff;
            color: white;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Patient Form</h2>
    <form id="appointmentForm" action="form.html" method="POST">
        <input type="hidden" name="doctor_id" value="<?= htmlspecialchars($doctor['id'] ?? '') ?>">

        <label for="doctor_name">Doctor Name:</label>
        <input type="text" id="doctor_name" name="doctor_name" value="<?= htmlspecialchars($doctor['doctor_name'] ?? '') ?>" readonly>

        <label for="degree">Degree:</label>
        <input type="text" id="degree" name="degree" value="<?= htmlspecialchars($doctor['degree'] ?? '') ?>" readonly>

        <label for="department">Department:</label>
        <input type="text" id="department" name="department" value="<?= htmlspecialchars($doctor['department'] ?? '') ?>" readonly>

        <label for="duty_time">Duty Time:</label>
        <input type="text" id="duty_time" name="duty_time" value="<?= htmlspecialchars($doctor['duty_time'] ?? '') ?>" readonly>

        <label for="patient_name">Your Name:</label>
        <input type="text" id="patient_name" name="patient_name" required>

        <label for="appointment_date">Appointment Date:</label>
        <input type="date" id="appointment_date" name="appointment_date" required>

        <button type="submit">Register</button>
    </form>
</div>

</body>
</html>

<?php
$host = "localhost";
$user = "root";  // Change if needed
$password = "root";  // Change if needed
$dbname = "doctors_db";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM doctors");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $department = $_POST['department'];
    $duty_time = $_POST['duty_time'];
    $gender = $_POST['gender'];
    $profile_picture = $_POST['profile_picture']; // Assume this is handled for file uploads

    $stmt = $conn->prepare("INSERT INTO doctors (name, department, duty_time, gender, profile_picture) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $department, $duty_time, $gender, $profile_picture);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Doctor</title>
</head>
<body>
<style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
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
        #message {
            text-align: center;
            margin-top: 10px;
            font-weight: bold;
            color: green;
        }
    </style>
</head>
<body>
    <div class="container">
    <title>Add New Doctor</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 400px; }
        label { display: block; margin: 10px 0 5px; }
        input[type="text"], select { width: 100%; padding: 8px; margin-bottom: 10px; }
        input[type="submit"] { background-color: blue; color: white; border: none; padding: 10px; cursor: pointer; }
        input[type="submit"]:hover { background-color: darkblue; }
    </style>
</head>
<body>

<h2>Add New Doctor</h2>
<form action="DoctorForm.php" method="POST">
<label for="name">Doctor id:</label>
<input type="text" name="id" required>

    <label for="name">Name:</label>
    <input type="text" name="name" required>

    <label for="name">Degree:</label>
    <input type="text" name="degree" required>

    <label for="department">Department:</label>
    <input type="text" name="department" required>
*
    <label for="duty_time">Duty Time:</label>
    <input type="text" name="duty_time" required>

    <label for="gender">Gender:</label>
    <select name="gender" required>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select>

    <label for="profile_picture">Profile Picture URL:</label>
    <input type="file" name="profile_picture">

    <input type="submit" value="Add Doctor">
        </form>
        <div id="message"></div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const form = document.getElementById("DoctorForm");
            const messageBox = document.getElementById("message");

            form.addEventListener("submit", function (e) {
                e.preventDefault(); // Prevent form reload

                const formData = new FormData(form);

                fetch("submit_DoctorForm.php", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.text())
                .then(data => {
                    messageBox.style.color = "green";
                    messageBox.innerHTML = "Doctor Information Submitted Successfully!";
                    form.reset();
                })
                .catch(error => {
                    messageBox.style.color = "red";
                    messageBox.textContent = "Error submitting form.";
                });
            });
        });
    </script>
    </body>
    </html>

    
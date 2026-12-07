<?php
$host = "localhost";
$user = "root";  // Change if needed
$password = "";  // Change if needed
$dbname = "project";

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch doctor data from the database based on the id
$doctor_id = isset($_GET['id']) ? $_GET['id'] : ''; // Get the doctor ID from URL
if (empty($doctor_id)) {
    die("Invalid Doctor ID.");
}

// The imported doctor table uses COL 1 to COL 7. Alias fields for this form.
$doctorSelect = "SELECT `COL 1` AS id, `COL 2` AS doctor_name,
                        `COL 4` AS degree, `COL 3` AS department,
                        `COL 6` AS duty_time, `COL 5` AS gender,
                        `COL 7` AS profile_picture
                 FROM doctor WHERE `COL 1` = ?";
$stmt = $conn->prepare($doctorSelect);
$stmt->bind_param("s", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();
$doctor = $result->fetch_assoc();
$stmt->close();

// If no doctor is found, exit
if (!$doctor) {
    die("Doctor not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $name = trim($_POST['name']);
    $degree = trim($_POST['degree']);
    $department = trim($_POST['department']);
    $duty_time = trim($_POST['duty_time']);
    $gender = $_POST['gender'];

    // Keep the old profile picture by default
    $profile_picture = $doctor['profile_picture'];

    // Handle new profile picture upload
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png'];
        $file_type = mime_content_type($_FILES['profile_picture']['tmp_name']);
        $file_ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
        $safe_filename = uniqid() . '.' . $file_ext;

        if (in_array($file_type, $allowed_types)) {
            if ($_FILES['profile_picture']['size'] > 2 * 1024 * 1024) {
                die("File too large. Max 2MB allowed.");
            }

            $target_dir = "uploads/";
            $target_file = $target_dir . $safe_filename;
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file)) {
                $profile_picture = $target_file;
            } else {
                echo "Error uploading your file.";
            }
        } else {
            echo "Invalid file type. Only JPG, PNG are allowed.";
        }
    }
    $doctor_id = isset($_GET['id']) ? $_GET['id'] : ''; // Get the doctor ID from URL
    if (empty($doctor_id)) {
        die("Invalid Doctor ID.");
    }
    
    // Update the doctor record in the database
    $stmt = $conn->prepare("UPDATE doctor SET `COL 2`=?, `COL 4`=?, `COL 3`=?, `COL 6`=?, `COL 5`=?, `COL 7`=? WHERE `COL 1`=?");
    $stmt->bind_param("sssssss", $name, $degree, $department, $duty_time, $gender, $profile_picture, $doctor_id);

    if ($stmt->execute()) {
        header("Location: adminpage.php?id=$doctor_id&success=1");
        exit();
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Doctor</title>

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f2f8ff;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 400px; /* Smaller container */
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
            border: 1px solid #e0e0e0;
        }

        h2 {
            font-size: 24px; /* Smaller header */
            color: #4C9D8C;
            margin-bottom: 20px;
            text-align: center;
        }

        label {
            font-size: 14px; /* Smaller label font size */
            color: #4C9D8C;
            margin-bottom: 6px;
            display: block;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 8px; /* Smaller padding */
            margin: 6px 0; /* Less margin */
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px; /* Smaller font size */
        }

        input[type="file"] {
            padding: 4px;
        }

        button {
            background-color: #4C9D8C;
            color: white;
            font-size: 14px; /* Smaller button text */
            padding: 10px; /* Smaller button padding */
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #3b7b64;
        }

        .image-preview {
            margin-top: 10px;
            text-align: center;
        }

        .image-preview img {
            border-radius: 8px;
            width: 100px; /* Smaller image size */
            height: 100px;
            object-fit: cover;
            margin-top: 10px;
        }

        .form-group {
            margin-bottom: 12px; /* Smaller margin */
        }

        .form-group input, .form-group select {
            padding: 8px; /* Smaller padding */
            font-size: 14px;
        }

    </style>
    <link rel="stylesheet" href="clinic-theme.css">
</head>
<body>

<div class="container">
    <h2>Edit Doctor</h2>
    <form action="edit.php?id=<?php echo $doctor['id']; ?>" method="POST" enctype="multipart/form-data">
        <div class="image-preview">
            <img id="profile-img" src="<?php echo !empty($doctor['profile_picture']) ? $doctor['profile_picture'] : 'default-placeholder.png'; ?>" alt="Profile Picture">
        </div>
        
        <div class="form-group">
            <label for="profile_picture">Profile Picture:</label>
            <input type="file" name="profile_picture" id="profile_picture" accept="image/*" onchange="previewImage(event)">
        </div>

        <div class="form-group">
            <label for="doctor_id">Doctor ID:</label>
            <input type="text" name="id" id="doctor_id" value="<?php echo htmlspecialchars($doctor['id']); ?>" required readonly>
        </div>

        <div class="form-group">
            <label for="doctor_name">Name:</label>
            <input type="text" name="name" id="doctor_name" value="<?php echo htmlspecialchars($doctor['doctor_name']); ?>" required>
        </div>

        <div class="form-group">
            <label for="doctor_degree">Degree:</label>
            <input type="text" name="degree" id="doctor_degree" value="<?php echo htmlspecialchars($doctor['degree'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label for="department">Department:</label>
            <input type="text" name="department" id="department" value="<?php echo htmlspecialchars($doctor['department']); ?>" required>
        </div>

        <div class="form-group">
            <label for="duty_time">Duty Time:</label>
            <input type="text" name="duty_time" id="duty_time" value="<?php echo htmlspecialchars($doctor['duty_time']); ?>" required>
        </div>

        <div class="form-group">
            <label for="gender">Gender:</label>
            <select name="gender" id="gender" required>
                <option value="Male" <?php if ($doctor['gender'] === 'Male') echo 'selected'; ?>>Male</option>
                <option value="Female" <?php if ($doctor['gender'] === 'Female') echo 'selected'; ?>>Female</option>
            </select>
        </div>

        <button type="submit">Update Doctor</button>
    </form>
</div>

<script>
    // Preview the image when a new file is selected
    function previewImage(event) {
        const img = document.getElementById("profile-img");
        img.src = URL.createObjectURL(event.target.files[0]);
    }
</script>

</body>
</html>

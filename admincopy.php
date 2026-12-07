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

// Fetch available departments for the filter dropdown
$department_query = "SELECT DISTINCT department FROM doctor";
$department_result = $conn->query($department_query);

// Get the selected department from the URL (if any)
$selected_department = isset($_GET['department']) ? $_GET['department'] : '';

// Modify the doctor query to filter by department
$doctor_query = "SELECT id, doctor_name, degree, department, duty_time, gender, profile_picture FROM doctor";
if (!empty($selected_department)) {
    $doctor_query .= " WHERE department = ?";
}

$stmt = $conn->prepare($doctor_query);
if (!empty($selected_department)) {
    $stmt->bind_param("s", $selected_department); // Bind the selected department
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css">
    <title>Doctor Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>

* {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
    .sidebar {
        width: 200px; /* Smaller width */
        background: linear-gradient(to right, #e3f2fd, #bbdefb);
        color: white;
        padding: 15px;
        height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        box-shadow: 3px 0 8px rgba(0, 0, 0, 0.2);
        position: fixed;
        left: 0;
       top: 0;
    }

    .profile {
        text-align: center;
        width: 100%;
        padding-bottom: 15px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .profile img {
        width: 80px; /* Smaller profile picture */
        border-radius: 50%;
        margin-bottom: 8px;
        border: 2px solid white;
        transition: 0.3s;
    }

    .profile img:hover {
        transform: scale(1.1);
        box-shadow: 0px 6px 15px rgba(255, 255, 255, 0.3);
    }

    .profile p {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 2px;
        color: #f8f9fa;
    }

    .profile span {
        font-size: 12px;
        color: #d1d1d1;
    }

    ul {
        width: 100%;
        padding: 0;
        list-style: none;
        margin-top: 10px;
    }

    ul li {
        padding: 10px;
        cursor: pointer;
        font-size: 17px;
        font-weight: bold;
        transition: 0.3s;
        border-radius: 4px;
        display: flex;
        align-items: center;
        color: black;
    }

    ul li i {
        font-size: 22px;
        margin-right: 8px;
        color: blue;
    }

    ul li:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    .logout {
        width: 100%;
        padding: 10px;
        background: linear-gradient(135deg, #ff9a9e, #fad0c4);
        color: white;
        border: none;
        cursor: pointer;
        border-radius: 4px;
        font-size: 14px;
        font-weight: bold;
        transition: 0.3s;
        margin-top: auto; /* Adjusted to be right after Patients */
    }

    .logout:hover {
        background: linear-gradient(135deg, #ff758c, #ff7eb3);
    }


        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f2f4f7;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1300px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-right:30px;
        }
        h1 {
            text-align: center;
            color: #333;
            font-weight: 700;
            margin-bottom: 20px;
        }
        button {
            padding: 12px 20px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
            
        }
        button:hover {
            background-color: #0056b3;
        
        }
        form {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            margin-left:800px;
        }
        select, button[type="submit"] {
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-right: 10px;
        }
        select {
            width: 40%;
        }
        button[type="submit"] {
            background-color: #28a745;
            color: white;
        }
        button[type="submit"]:hover {
            background-color: #218838;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 18px;
            text-align: left;
            border-bottom: 1px solid #f1f1f1;
        }
        th {
            background-color: #007BFF;
            color: #fff;
            font-weight: 600;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        td img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
        }
        .btn {
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            display: inline-block;
            cursor: pointer;
        }
        .edit {
            background-color: #007BFF;
            color: white;
            transition: background-color 0.3s;
        }
        .edit:hover {
            background-color: #0056b3;
        }
        .remove {
            background-color: #dc3545;
            color: white;
            transition: background-color 0.3s;
        }
        .remove:hover {
            background-color: #c82333;
        }
        .no-data {
            text-align: center;
            padding: 20px;
            color: #888;
        }
    </style>
</head>
<body>

<div class="sidebar">
        <div class="profile">
            <img src="profile.png" alt="Admin Profile">
            <p>Administrator</p>
            <span>admin@xyz.com</span>
        </div>
        <ul>
            <li><i class='bx bx-home'></i> Dashboard</li>
            <li><i class='bx bx-user'></i> Doctors</li>
            <li><i class='bx bx-calendar'></i> Schedule</li>
            <li><i class='bx bx-notepad'></i> Appointment</li>
            <li><i class='bx bx-group'></i> Patients</li>
        </ul>
        
        <button class="logout">Log out</button>
    </div> 

<!-- Doctors Table -->
<div class="container">
    <h1>All Doctors</h1>
    <button onclick="location.href='DoctorForm.php'">Add New Doctor</button>

    <form method="GET" action="adminpage.php">
        <select name="department" id="department">
            <option value="">All Departments</option>
            <?php while ($department = $department_result->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($department['department']) ?>" <?php if ($department['department'] == $selected_department) echo 'selected'; ?>>
                    <?= htmlspecialchars($department['department']) ?>
                </option>
            <?php endwhile; ?>
        </select>
        <button type="submit">Filter</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Profile Picture</th>
                <th>ID</th>
                <th>Doctor Name</th>
                <th>Degree</th>
                <th>Department</th>
                <th>Duty Time</th>
                <th>Gender</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><img src="<?= htmlspecialchars($row['profile_picture']) ?>" alt="Profile Picture"></td>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                    <td><?= htmlspecialchars($row['degree']) ?></td>
                    <td><?= htmlspecialchars($row['department']) ?></td>
                    <td><?= htmlspecialchars($row['duty_time']) ?></td>
                    <td><?= htmlspecialchars($row['gender']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= urlencode($row['id']) ?>" class="btn edit">Edit</a>
                        <a href="delete.php?id=<?= urlencode($row['id']) ?>" class="btn remove" onclick="return confirm('Are you sure?');">Remove</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" class="no-data">No doctors found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>

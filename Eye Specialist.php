<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "project";

// Create a new MySQL connection
$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Fetch distinct departments for filtering
$department_query = "SELECT DISTINCT department FROM doctor";
$department_result = $conn->query($department_query);

// Get selected department from GET request
$selected_department = isset($_GET['department']) ? $_GET['department'] : '';

// Prepare SQL query to fetch doctors
$doctor_query = "SELECT * FROM doctor";
if (!empty($selected_department)) {
    $doctor_query .= " WHERE department = ?";
}

// Prepare and execute query
$stmt = $conn->prepare($doctor_query);
if (!empty($selected_department)) {
    $stmt->bind_param("s", $selected_department);
}
$sql = "SELECT doctor_name, degree, department, duty_time, gender, profile_picture FROM doctor WHERE id = ?";

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Clinic Appointment System - Book your doctor appointments easily.">
    <title>Clinic Appointment System</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #e3f2fd, #bbdefb);
            color: #333;
        }

        /* Navigation Bar */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            background: linear-gradient(to right, #e3f2fd, #bbdefb);
            color: #333;
            backdrop-filter: blur(10px);
            padding: 15px 0;
            z-index: 1000;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
        }

        /* Navigation */
        nav ul {
            display: flex;
            list-style: none;
            padding: 0;
        }

        nav ul li {
            margin: 0 15px;
        }

        nav ul li a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        nav ul li a:hover {
            color: #ff9800;
        }

            .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
            margin-left:100px;
        }

        .btn:hover {
            background: #ff9800;
        }

        
        
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            text-align: center;
        }
        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
         
        }
        .card {
            background: #fff;
            width: calc(33.333% - 20px); /* 3 cards per row */
            max-width: 300px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            text-align: left;
            padding: 15px;
            
        }
        .card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }
        .info {
            padding: 10px;
        }
        .info strong {
            font-size: 18px;
        }
        .form-container {
            display: flex;
            gap: 10px;
            align-items: center;
        }
    .button {
      color: white;
      font-size: 14px;
      padding: 10px;
      width: 100px;
      border-radius: 5px;
      background-color: #007bff;
      border: none;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .button:hover {
      background-color: #0056b3;
    }

    .dept{
        margin-top:150px;
        margin-right:1200px;
        padding: 8px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
    }
.submit{
    padding: 8px 16px;
            background: green;
            color: white;
            border: none;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s; 
           
       
}
    </style>
</head>
<body>

   <!-- Department Filter Form -->
   <div class="form-container">
   <form method="GET" action="Doctorhome.php" style="margin: 20px 0;">
    <select name="department" id="department" class="dept" onchange="this.form.submit()">
        <option value="">All Departments</option>
        <?php while ($department = $department_result->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($department['department']) ?>" 
                <?php if ($department['department'] == $selected_department) echo 'selected'; ?>>
                <?= htmlspecialchars($department['department']) ?>
            </option>
        <?php endwhile; ?>
    </select>
</form>

       </div>
     
    <header>
        <div class="container">
            <div class="logo"><i class="fa fa-plus-square" style="font-size:24px"></i> ClinicCare</div>
            <nav>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#doctors">Doctors</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
            <a href="login.html" class="btn login-btn">Login</a>
        </div>
    </header> 

    

       
            
                    
                   

<div class="container">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card">
            <img src="<?= htmlspecialchars($row['profile_picture']) ?>" alt="Doctor">
            <div class="info">
                <strong>Name:</strong> <?= htmlspecialchars($row['doctor_name']) ?><br>
                <p><strong>Degree:</strong> <?= isset($row['degree']) ? htmlspecialchars($row['degree']) : '' ?></p>
                <strong>Department:</strong> <?= htmlspecialchars($row['department']) ?><br>
                <strong>Duty Time:</strong> <?= htmlspecialchars($row['duty_time']) ?><br>
                <strong>Gender:</strong> <?= htmlspecialchars($row['gender']) ?><br>
                <a href="#" class="btn">Select</a>
            </div>
        </div>
    <?php endwhile; ?>
</div>

                
            

<?php
$stmt->close();
$conn->close();
?>
</body>
</html>

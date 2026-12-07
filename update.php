<?php
// Database connection
$host = "localhost"; // Replace with your host
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$database = "project"; // Replace with your database name

$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data for the service to update
if (isset($_GET['id'])) {
    $service_id = (string) $_GET['id'];
    $sql = "SELECT `COL 1` AS image, `COL 2` AS Eng_title,
                   `COL 3` AS Myanmar_title, `COL 4` AS Description,
                   `COL 5` AS id
            FROM services3 WHERE `COL 5` = ? AND `COL 1` <> 'image'";
    $selectStmt = $conn->prepare($sql);
    $selectStmt->bind_param("s", $service_id);
    $selectStmt->execute();
    $result = $selectStmt->get_result();

    if ($result->num_rows > 0) {
        $service = $result->fetch_assoc();
    } else {
        echo "Service not found.";
        exit();
    }
} else {
    echo "Invalid service ID.";
    exit();
}

// Handle form submission to update the service
if (isset($_POST['submit'])) {
    $eng_title = $_POST['eng_title'];
    $myanmar_title = $_POST['myanmar_title'];
    $description = $_POST['description'];

    // Handle image upload
    $image = $service['image']; // Keep the old image if no new one is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_path = 'uploads/' . $image_name;
        move_uploaded_file($image_tmp, $image_path);
        $image = $image_path;
    }

    // Update the service in the database
    $update_sql = "UPDATE services3 SET `COL 2` = ?, `COL 3` = ?,
                    `COL 4` = ?, `COL 1` = ?
                    WHERE `COL 5` = ? AND `COL 1` <> 'image'";
    $updateStmt = $conn->prepare($update_sql);
    $updateStmt->bind_param("sssss", $eng_title, $myanmar_title, $description, $image, $service_id);

    if ($updateStmt->execute()) {
        echo "<script>
                alert('Service updated successfully');
                window.location.href = 'Services3.php?id=" . $service_id . "';
              </script>";
    } else {
        echo "<script>alert('Error updating service: " . $conn->error . "');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Service</title>
    <style>
        /* Same styles as in the original page */
        body {
            font-family: Arial, sans-serif;
            background-color: #fff;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-top: 40px;
        }
        .form-container {
            width: 60%;
            margin: 20px auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background-color: #f9f9f9;
        }
        label {
            display: block;
            margin: 10px 0 5px;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 5px 0 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .submit-btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .submit-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h1>Update Service</h1>
    <form action="update.php?id=<?php echo $service['id']; ?>" method="POST" enctype="multipart/form-data">
        <label for="eng_title">English Title:</label>
        <input type="text" id="eng_title" name="eng_title" value="<?php echo $service['Eng_title']; ?>" required>

        <label for="myanmar_title">Myanmar Title:</label>
        <input type="text" id="myanmar_title" name="myanmar_title" value="<?php echo $service['Myanmar_title']; ?>" required>

        <label for="description">Description:</label>
        <textarea id="description" name="description" rows="5" required><?php echo $service['Description']; ?></textarea>

        <label for="image">Image (Leave blank to keep the current image):</label>
        <input type="file" id="image" name="image">

        <input type="submit" name="submit" value="Update Service" class="submit-btn">
    </form>
</div>

</body>
</html>

<?php
$conn->close();
?>

<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// The imported patients table uses generic column names (COL 1 to COL 9).
// Alias them to the field names displayed on this page and exclude its heading row.
$sql = "SELECT `COL 1` AS id, `COL 2` AS name, `COL 3` AS age,
               `COL 4` AS gender, `COL 5` AS contact,
               `COL 6` AS doctor_name, `COL 7` AS appointment_date,
               `COL 8` AS medical_history, `COL 9` AS created_at
        FROM patients
        WHERE `COL 1` <> 'id'";

$params = [];
$types = "";

// Check if search term is provided
if (isset($_POST['search']) && !empty($_POST['search'])) {
    $searchTerm = "%" . $_POST['search'] . "%";

    if (is_numeric($_POST['search'])) {
        $sql .= " AND `COL 1` = ?";
        $params = [$_POST['search']];
        $types = "s";
    } else {
        $sql .= " AND (`COL 2` LIKE ? OR `COL 6` LIKE ? OR `COL 7` LIKE ?)";
        $params = [$searchTerm, $searchTerm, $searchTerm];
        $types = "sss";
    }
}

// Prepare and execute the query
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

// Handle delete request if any
if (isset($_POST['delete_id'])) {
    $deleteId = $_POST['delete_id'];

    $deleteQuery = "DELETE FROM patients WHERE `COL 1` = ?";
    $deleteStmt = $conn->prepare($deleteQuery);
    $deleteStmt->bind_param("s", $deleteId);

    if ($deleteStmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }

    $deleteStmt->close();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Patient Records | ClinicCare</title>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
     <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap');
        :root{--ink:#123448;--muted:#69808d;--teal:#0d8b88;--teal-dark:#06716f;--mist:#f2f8f7;--line:#dce9e7}*{box-sizing:border-box}body{margin:0;background:var(--mist);color:var(--ink);font-family:'DM Sans',sans-serif}header{height:76px;position:sticky;top:0;z-index:10;display:flex;align-items:center;background:rgba(255,255,255,.94);border-bottom:1px solid rgba(18,52,72,.08);backdrop-filter:blur(14px)}.nav-wrap{width:min(1340px,100%);margin:auto;padding:0 32px;display:flex;align-items:center;justify-content:space-between;gap:26px}.logo{display:flex;align-items:center;gap:10px;font:800 20px 'Manrope',sans-serif}.logo i{width:34px;height:34px;display:grid;place-items:center;background:var(--teal);color:#fff;border-radius:11px;font-size:20px}nav ul{display:flex;gap:28px;padding:0;margin:0;list-style:none}nav a{color:#55707c;text-decoration:none;font-size:14px;font-weight:700}nav a:hover,nav a.active{color:var(--teal)}.profile{display:inline-flex;align-items:center;gap:7px;padding:10px 15px;border-radius:10px;background:#e7f5f3;color:var(--teal-dark);font-size:14px;font-weight:700;text-decoration:none}.contact-section{width:min(1180px,100%);margin:auto;padding:65px 32px;display:grid;grid-template-columns:1.05fr .95fr;gap:50px;align-items:center}.eyebrow{margin:0 0 10px;color:var(--teal);font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase}.intro h1{margin:0;font:800 clamp(31px,4vw,48px)/1.12 'Manrope',sans-serif;letter-spacing:-.05em}.intro>p:not(.eyebrow){margin:18px 0 28px;color:var(--muted);font-size:16px;line-height:1.7}.clinic-image{width:100%;height:255px;object-fit:cover;border-radius:20px;box-shadow:0 18px 36px rgba(23,68,79,.13)}.image-caption{display:flex;align-items:center;gap:8px;margin:12px 4px 0;color:var(--muted);font-size:13px;font-weight:600}.image-caption i{color:var(--teal);font-size:17px}.contact-list{display:grid;gap:14px}.info-box{display:flex;align-items:center;gap:15px;padding:18px;background:#fff;border:1px solid var(--line);border-radius:15px;box-shadow:0 7px 18px rgba(23,68,79,.045);cursor:pointer;transition:.2s}.info-box:hover{transform:translateX(5px);border-color:#a9d5d0}.info-box>i{width:42px;height:42px;display:grid;place-items:center;flex:0 0 auto;border-radius:12px;background:#e7f5f3;color:var(--teal);font-size:21px}.info-box h3{margin:0 0 3px;font:800 15px 'Manrope',sans-serif}.info-box p{margin:0;color:var(--muted);font-size:13px;line-height:1.4}.hint{margin:14px 2px 0;color:var(--muted);font-size:12px}@media(max-width:850px){nav{display:none}.contact-section{grid-template-columns:1fr;padding:40px 20px;gap:32px}.nav-wrap{padding:0 20px}}@media(max-width:500px){header{height:65px}.nav-wrap{padding:0 18px}.logo{font-size:17px}.profile{padding:9px 11px;font-size:12px}.clinic-image{height:200px}}
    </style>
    <link rel="stylesheet" href="clinic-theme.css">
</head>
<body>
<header><div class="nav-wrap"><div class="logo"><i class='bx bxs-plus-circle'></i> ClinicCare</div><nav><ul><li><a href="home1.php">Home</a></li><li><a href="user22.php">Services</a></li><li><a href="Doctorhome1.php">Doctors</a></li><li><a href="index1.php">Appointment</a></li><li><a class="active" href="contant1.php">Contact</a></li></ul></nav><a href="profile.php" class="profile"><i class='bx bx-user-circle'></i> Profile</a></div></header>
    

    <style>

        /* ==============================
           GLOBAL
        ============================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            font-size: 62.5%;
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f9fc;
            color: #334155;
            min-height: 100vh;
        }


        /* ==============================
           HEADER
        ============================== */

        /* header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 76px;

            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);

            z-index: 1000;

            box-shadow:
                0 3px 15px rgba(0, 0, 0, 0.08);
        } */
/* 
        .container {
            width: 100%;
            max-width: 1250px;

            height: 76px;

            margin: auto;

            padding: 0 25px;

            display: flex;
            align-items: center;
            justify-content: space-between;
        }


        /* ==============================
           LOGO
        ============================== */

        .logo {
            font-size: 2.2rem;
            font-weight: bold;

            color: #007bff;

            white-space: nowrap;
        }


        /* ==============================
           NAVIGATION
        ============================== */

        nav ul {
            display: flex;
            align-items: center;

            list-style: none;

            gap: 64px;
        }

        nav ul li {
            margin: 0;
        }

        nav ul li a {
            font-size: 18px;

            text-decoration: none;

            color: #3b82c4;

            font-weight: 700;

            transition: 0.3s ease;
        }

        nav ul li a:hover {
            color: #ff9800;
        } */


        /* ==============================
           PROFILE BUTTON
        ============================== */

        .btn {
            display: inline-flex;

            align-items: center;
            justify-content: center;

            background: #007bff;

            color: white;

            padding: 11px 20px;

            text-decoration: none;

            font-size: 1.4rem;

            border-radius: 8px;

            font-weight: bold;

            transition: 0.3s ease;

            white-space: nowrap;
        }

        .btn:hover {
            background: #ff9800;
            transform: translateY(-1px);
        }


        /* ==============================
           MAIN CONTENT
        ============================== */

        .containers {

            width: 100%;

            max-width: 1400px;

            margin: 0 auto;

            padding: 115px 25px 50px;

            font-size: 1.5rem;
        }


        /* ==============================
           PAGE TITLE
        ============================== */

        h2 {

            text-align: center;

            font-size: 3rem;

            color: #0876d1;

            background: white;

            padding: 22px 20px;

            margin-bottom: 25px;

            border-radius: 12px;

            box-shadow:
                0 3px 15px rgba(0, 0, 0, 0.06);
        }


        /* ==============================
           APPOINTMENT BUTTON
        ============================== */

        .button {

            display: inline-flex;

            align-items: center;
            justify-content: center;

            padding: 12px 22px;

            font-size: 1.5rem;

            background: #0099cc;

            color: white;

            text-decoration: none;

            border-radius: 7px;

            margin-bottom: 20px;

            font-weight: bold;

            transition: 0.3s ease;

            box-shadow:
                0 4px 10px rgba(0, 153, 204, 0.18);
        }

        .button:hover {

            background: #ff9800;

            transform: translateY(-2px);
        }


        /* ==============================
           TABLE WRAPPER
        ============================== */

        .table-wrapper {

            width: 100%;

            overflow-x: auto;

            background: white;

            border-radius: 12px;

            box-shadow:
                0 5px 20px rgba(0, 0, 0, 0.08);
        }


        /* ==============================
           TABLE
        ============================== */

        table {

            width: 100%;

            min-width: 1050px;

            border-collapse: collapse;

            background: white;
        }


        /* ==============================
           TABLE HEADER
        ============================== */

        th {

            padding: 16px 14px;

            text-align: left;

            background: #0876d1;

            color: white;

            font-size: 1.45rem;

            font-weight: bold;

            white-space: nowrap;
        }


        /* ==============================
           TABLE DATA
        ============================== */

        td {

            padding: 15px 14px;

            text-align: left;

            border-bottom: 1px solid #e5e7eb;

            color: #475569;

            font-size: 1.4rem;

            vertical-align: middle;
        }


        /* ==============================
           TABLE ROW
        ============================== */

        tbody tr:nth-child(even) {

            background: #f8fbff;
        }

        tr:hover {

            background: #eef8ff;
        }


        /* ==============================
           NO RECORD
        ============================== */

        .no-records {

            text-align: center;

            padding: 30px;

            color: #888;

            font-size: 1.5rem;
        }


        /* ==============================
           RESPONSIVE
        ============================== */

        @media (max-width: 1100px) {

            nav ul {
                gap: 15px;
            }

            nav ul li a {
                font-size: 1.4rem;
            }

            .container {
                padding: 0 18px;
            }
        }


        @media (max-width: 850px) {

            header {
                height: auto;
            }

            .container {

                height: auto;

                min-height: 76px;

                flex-wrap: wrap;

                justify-content: center;

                gap: 10px;

                padding: 12px 15px;
            }

            .logo {
                width: 100%;
                text-align: center;
            }

            nav ul {

                flex-wrap: wrap;

                justify-content: center;

                gap: 12px;
            }

            .btn {
                font-size: 1.3rem;
                padding: 9px 15px;
            }

            .containers {

                padding-top: 170px;

                padding-left: 15px;

                padding-right: 15px;
            }

            h2 {
                font-size: 2.4rem;
            }
        }


        @media (max-width: 550px) {

            .containers {
                padding-top: 185px;
            }

            h2 {
                font-size: 2rem;
                padding: 18px 10px;
            }

            .button {
                width: 100%;
            }

            table {
                min-width: 950px;
            }
        }

    </style>
    <link rel="stylesheet" href="clinic-theme.css">
</head>

<body>


<!-- ==============================
     HEADER
============================== -->




<!-- ==============================
     MAIN
============================== -->

<div class="containers">

    <h2>
        Patient Records
    </h2>


    <a href="form1.php" class="button">
        + Book Appointment
    </a>


    <!-- Search form logic remains unchanged -->

    <!--
    <form method="POST" action="">
        <input
            type="text"
            name="search"
            placeholder="Search ID, Name, Doctor, or Date"
            value="<?php echo isset($_POST['search']) ? htmlspecialchars($_POST['search']) : ''; ?>"
        >

        <button type="submit">
            Search
        </button>
    </form>
    -->


    <!-- ==============================
         TABLE
    ============================== -->

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Name</th>

                    <th>Age</th>

                    <th>Gender</th>

                    <th>Contact</th>

                    <th>Doctor</th>

                    <th>Appointment Date</th>

                    <th>Medical History</th>

                </tr>

            </thead>


            <tbody>

                <?php

                if ($result->num_rows > 0) {

                    $counter = 1;

                    while ($row = $result->fetch_assoc()) {

                        echo "<tr>

                            <td>{$counter}</td>

                            <td>" .
                            htmlspecialchars($row['name']) .
                            "</td>

                            <td>" .
                            htmlspecialchars($row['age']) .
                            "</td>

                            <td>" .
                            htmlspecialchars($row['gender']) .
                            "</td>

                            <td>" .
                            htmlspecialchars($row['contact']) .
                            "</td>

                            <td>" .
                            htmlspecialchars($row['doctor_name']) .
                            "</td>

                            <td>" .
                            htmlspecialchars($row['appointment_date']) .
                            "</td>

                            <td>" .
                            htmlspecialchars($row['medical_history']) .
                            "</td>

                        </tr>";

                        $counter++;
                    }

                } else {

                    echo "
                    <tr>

                        <td
                            colspan='8'
                            class='no-records'
                        >
                            No records found
                        </td>

                    </tr>";
                }

                ?>

            </tbody>

        </table>

    </div>

</div>


<script>

    function appointment() {

        window.location = "form1.php";

    }

</script>


</body>
</html>

<?php

$stmt->close();

$conn->close();

?>

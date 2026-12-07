<?php
require "c.php";

/* =========================================
   ADD NEW DOCTOR
========================================= */

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_doctor'])) {

    $doctor_name = $_POST['doctor_name'];
    $doctor_email = $_POST['doctor_email'];

    $insertQuery = "INSERT INTO doctor (name, email)
                    VALUES ('$doctor_name', '$doctor_email')";

    if (mysqli_query($conn, $insertQuery)) {
        echo "<script>
                alert('New doctor added successfully!');
              </script>";
    } else {
        echo "<script>
                alert('Error: " . mysqli_error($conn) . "');
              </script>";
    }
}


/* =========================================
   DOCTOR COUNT
========================================= */

$doctorquery = "SELECT COUNT(*) AS total
                FROM doctor
                WHERE `COL 1` <> 'id'";

$result = mysqli_query($conn, $doctorquery);

$doctorData = $result
    ? mysqli_fetch_assoc($result)
    : ['total' => 0];

$doctor = $doctorData['total'] ?? 0;


/* =========================================
   PATIENT COUNT
========================================= */

$pquery = "SELECT COUNT(*) AS total
           FROM patients
           WHERE `COL 1` <> 'id'";

$result = mysqli_query($conn, $pquery);

$patientData = $result
    ? mysqli_fetch_assoc($result)
    : ['total' => 0];

$patients = $patientData['total'] ?? 0;


/* =========================================
   USER COUNT
========================================= */

$pquery = "SELECT COUNT(*) AS total
           FROM users
           WHERE `COL 1` <> 'id'";

$result = mysqli_query($conn, $pquery);

$userData = $result
    ? mysqli_fetch_assoc($result)
    : ['total' => 0];

$user = $userData['total'] ?? 0;


/* =========================================
   SERVICE COUNT
========================================= */

$squery = "SELECT COUNT(*) AS total
           FROM services3
           WHERE `COL 1` <> 'image'";

$result = mysqli_query($conn, $squery);

$serviceData = $result
    ? mysqli_fetch_assoc($result)
    : ['total' => 0];

$service = $serviceData['total'] ?? 0;


/* =========================================
   LATEST PATIENT RECORDS
========================================= */

$patientRecordsQuery = "
    SELECT
        `COL 1` AS id,
        `COL 2` AS name,
        `COL 3` AS age,
        `COL 4` AS gender,
        `COL 6` AS doctor_name,
        `COL 7` AS appointment_date
    FROM patients
    WHERE `COL 1` <> 'id'
    ORDER BY `COL 7` DESC
    LIMIT 5
";

$patientRecords = mysqli_query($conn, $patientRecordsQuery);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>ClinicCare Admin Dashboard</title>

    <!-- Boxicons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css">


<style>

/* =========================================
   GLOBAL
========================================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    min-height: 100vh;

    background: #f5f5f5;

    color: #222;

    font-family:
        "Poppins",
        "Segoe UI",
        Arial,
        sans-serif;
}


/* =========================================
   SIDEBAR
========================================= */

.sidebar {

    position: fixed;

    left: 0;
    top: 0;

    width: 245px;
    height: 100vh;

    display: flex;

    flex-direction: column;

    padding: 25px 16px;

    background: #ffffff;

    color: #222;

    border-right: 1px solid #dedede;

    box-shadow:
        2px 0 15px rgba(0, 0, 0, 0.04);

    z-index: 1000;
}


/* =========================================
   BRAND
========================================= */

.brand {

    display: flex;

    align-items: center;

    gap: 11px;

    padding:
        0 10px 24px;

    color: #111;

    font-size: 21px;

    font-weight: 700;

    border-bottom:
        1px solid #dedede;
}

.brand i {

    width: 38px;
    height: 38px;

    display: grid;

    place-items: center;

    border-radius: 10px;

    background: #eeeeee;

    color: #222;

    font-size: 22px;
}


/* =========================================
   PROFILE
========================================= */

.sidebar .profile {

    display: flex;

    align-items: center;

    gap: 12px;

    padding:
        24px 10px;

    text-align: left;

    border-bottom:
        1px solid #dedede;
}

.sidebar .profile img {

    width: 52px;
    height: 52px;

    flex-shrink: 0;

    object-fit: cover;

    margin: 0;

    border-radius: 50%;

    border: 1px solid #cccccc;
}

.profile-info {

    min-width: 0;
}

.sidebar .profile p {

    margin:
        0 0 4px;

    color: #222;

    font-size: 14px;

    font-weight: 700;
}

.sidebar .profile span {

    display: block;

    color: #777;

    font-size: 11px;

    white-space: nowrap;
}


/* =========================================
   NAVIGATION
========================================= */

.sidebar-menu {

    width: 100%;

    padding: 0;

    margin:
        25px 0 0;

    list-style: none;
}

.sidebar-menu li {

    width: 100%;

    margin-bottom: 6px;

    border-radius: 9px;

    transition:
        0.2s ease;
}

.sidebar-menu li a {

    width: 100%;

    display: flex;

    align-items: center;

    gap: 13px;

    padding:
        13px 14px;

    color: #666;

    text-decoration: none;

    font-size: 14px;

    font-weight: 500;

    border-radius: 9px;

    transition:
        0.2s ease;
}

.sidebar-menu li a i {

    width: 22px;

    margin: 0;

    color: #666;

    font-size: 20px;

    transition:
        0.2s ease;
}


/* =========================================
   NAV HOVER
========================================= */

.sidebar-menu li:hover {

    background: #eeeeee;

    transform:
        translateX(2px);
}

.sidebar-menu li:hover a {

    color: #111;
}

.sidebar-menu li:hover a i {

    color: #111;
}


/* =========================================
   ACTIVE NAV
========================================= */

.sidebar-menu li.active {

    background: #e7e7e7;

    box-shadow:
        inset 3px 0 0 #222;
}

.sidebar-menu li.active a {

    color: #111;

    font-weight: 700;
}

.sidebar-menu li.active a i {

    color: #111;
}


/* =========================================
   LOGOUT
========================================= */

.sidebar .logout {

    width: 100%;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 9px;

    margin-top: auto;

    padding: 12px;

    border-radius: 9px;

    background: #222;

    color: #fff;

    text-decoration: none;

    font-size: 14px;

    font-weight: 600;

    transition:
        0.2s ease;
}

.sidebar .logout i {

    font-size: 18px;
}

.sidebar .logout:hover {

    background: #000;

    transform:
        translateY(-2px);
}


/* =========================================
   MAIN CONTENT
========================================= */

.main-content {

    margin-left: 245px;

    padding: 42px;

    min-height: 100vh;

    background: #f5f5f5;
}


/* =========================================
   HEADER
========================================= */

header {

    width: 100%;

    background: transparent;
}

.welcome {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;
}

.welcome h1 {

    margin: 0;

    color: #111;

    font-size: 30px;

    font-weight: 700;

    letter-spacing: -0.5px;
}

.welcome p {

    margin-top: 8px;

    color: #777;

    font-size: 14px;
}


/* =========================================
   DATE
========================================= */

.date {

    padding:
        10px 14px;

    border:
        1px solid #d5d5d5;

    border-radius: 8px;

    background: #ffffff;

    color: #333;

    font-size: 13px;

    font-weight: 600;

    white-space: nowrap;
}


/* =========================================
   DASHBOARD STATUS
========================================= */

.status {

    display: grid;

    grid-template-columns:
        repeat(
            4,
            minmax(0, 1fr)
        );

    gap: 18px;

    margin-top: 30px;
}


/* =========================================
   CARDS
========================================= */

.card {

    min-width: 0;

    padding: 22px;

    background: #ffffff;

    color: #222;

    border:
        1px solid #dedede;

    border-radius: 12px;

    box-shadow:
        0 5px 18px
        rgba(0, 0, 0, 0.04);

    font-size: 14px;

    font-weight: 500;

    transition:
        0.2s ease;
}

.card:hover {

    transform:
        translateY(-3px);

    box-shadow:
        0 10px 25px
        rgba(0, 0, 0, 0.08);
}


/* =========================================
   METRIC
========================================= */

.metric {

    display: flex;

    align-items:
        flex-start;

    justify-content:
        space-between;
}

.metric-number {

    display: block;

    margin-bottom: 5px;

    color: #111;

    font-size: 30px;

    font-weight: 700;
}


/* =========================================
   CARD ICON
========================================= */

.metric-icon {

    display: grid;

    place-items: center;

    width: 42px;
    height: 42px;

    border-radius: 10px;

    background: #eeeeee;

    color: #333;

    font-size: 21px;
}


/* =========================================
   RECORDS PANEL
========================================= */

.records-panel {

    margin-top: 30px;

    overflow: hidden;

    background: #ffffff;

    border:
        1px solid #dedede;

    border-radius: 13px;

    box-shadow:
        0 5px 18px
        rgba(0, 0, 0, 0.04);
}


/* =========================================
   RECORD HEADER
========================================= */

.records-head {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 16px;

    padding:
        20px 22px;

    border-bottom:
        1px solid #dedede;
}

.records-head h2 {

    margin: 0;

    color: #222;

    font-size: 18px;

    font-weight: 700;
}

.records-head p {

    margin-top: 4px;

    color: #777;

    font-size: 13px;
}


/* =========================================
   VIEW ALL
========================================= */

.view-all {

    padding:
        8px 11px;

    border-radius: 7px;

    background: #eeeeee;

    color: #222;

    text-decoration: none;

    font-size: 13px;

    font-weight: 600;

    transition:
        0.2s ease;

    white-space: nowrap;
}

.view-all:hover {

    background: #dddddd;
}


/* =========================================
   TABLE WRAPPER
========================================= */

.table-wrap {

    overflow-x: auto;
}


/* =========================================
   TABLE
========================================= */

.records-table {

    width: 100%;

    min-width: 700px;

    border-collapse:
        collapse;
}

.records-table th,
.records-table td {

    padding:
        14px 18px;

    text-align: left;

    border-bottom:
        1px solid #e8e8e8;

    font-size: 14px;
}

.records-table th {

    color: #666;

    background: #fafafa;

    font-size: 12px;

    text-transform:
        uppercase;

    letter-spacing:
        0.3px;

    font-weight: 700;
}

.records-table tr:last-child td {

    border-bottom: 0;
}

.records-table tr:hover td {

    background: #fafafa;
}

.patient-name {

    color: #222;

    font-weight: 700;
}

.appointment-date {

    color: #333;

    font-weight: 600;
}

.no-records {

    padding: 35px;

    color: #777;

    text-align: center;
}


/* =========================================
   RESPONSIVE - TABLET
========================================= */

@media (max-width: 1100px) {

    .status {

        grid-template-columns:
            repeat(
                2,
                minmax(0, 1fr)
            );
    }
}


/* =========================================
   RESPONSIVE - MOBILE
========================================= */

@media (max-width: 900px) {

    .sidebar {

        position: relative;

        width: 100%;

        height: auto;

        padding: 18px;
    }

    .sidebar .profile {

        display: none;
    }

    .sidebar-menu {

        display: flex;

        gap: 6px;

        margin:
            18px 0;

        overflow-x: auto;
    }

    .sidebar-menu li {

        flex:
            0 0 auto;

        margin: 0;
    }

    .sidebar-menu li a {

        white-space: nowrap;

        padding:
            11px 13px;
    }

    .sidebar .logout {

        width: auto;

        align-self:
            flex-end;

        padding:
            10px 16px;
    }

    .main-content {

        margin-left: 0;

        padding:
            25px 16px;
    }
}


/* =========================================
   RESPONSIVE - SMALL PHONE
========================================= */

@media (max-width: 520px) {

    .welcome {

        align-items:
            flex-start;

        flex-direction:
            column;
    }

    .welcome h1 {

        font-size: 25px;
    }

    .status {

        grid-template-columns:
            1fr;
    }

    .records-head {

        align-items:
            flex-start;

        flex-direction:
            column;
    }

    .date {

        align-self:
            flex-start;
    }
}

</style>

</head>


<body>


<!-- =========================================
     SIDEBAR
========================================= -->

<div class="sidebar">


    <!-- BRAND -->

    <div class="brand">

        <i class='bx bxs-plus-square'></i>

        <span>ClinicCare</span>

    </div>


    <!-- PROFILE -->

    <div class="profile">

        <img
            src="<?=

                is_file('admin_profile_photo.txt')
                &&
                trim(
                    (string)
                    file_get_contents(
                        'admin_profile_photo.txt'
                    )
                ) !== ''

                ?

                htmlspecialchars(
                    trim(
                        (string)
                        file_get_contents(
                            'admin_profile_photo.txt'
                        )
                    ),
                    ENT_QUOTES,
                    'UTF-8'
                )

                :

                'img/p.avif'

            ?>"
            alt="Admin Profile"
        >

        <div class="profile-info">

            <p>Administrator</p>

            <span>admin@gmail.com</span>

        </div>

    </div>


    <!-- NAVIGATION -->

    <ul class="sidebar-menu">


        <!-- DASHBOARD -->

        <li class="active">

            <a href="m4.php">

                <i class='bx bx-home'></i>

                <span>Dashboard</span>

            </a>

        </li>


        <!-- DOCTORS -->

        <li>

            <a href="adminpage.php">

                <i class='bx bxs-user-detail'></i>

                <span>Doctors</span>

            </a>

        </li>


        <!-- SERVICES -->

        <li>

            <a href="Services3.php">

                <i class='bx bx-first-aid'></i>

                <span>Services</span>

            </a>

        </li>


        <!-- PATIENTS -->

        <li>

            <a href="pselect.php">

                <i class='bx bx-group'></i>

                <span>Patients</span>

            </a>

        </li>


        <!-- ADMIN PROFILE -->

        <li>

            <a href="adminprofile.php">

                <i class='bx bx-cog'></i>

                <span>Admin Profile</span>

            </a>

        </li>

    </ul>


    <!-- LOGOUT -->

    <a href="form.php" class="logout">

        <i class='bx bx-log-out'></i>

        <span>Log out</span>

    </a>

</div>



<!-- =========================================
     MAIN CONTENT
========================================= -->

<div class="main-content">


    <!-- HEADER -->

    <header>

        <div class="welcome">

            <div>

                <h1>
                    Clinic overview
                </h1>

                <p>
                    Welcome back. Here is the clinic
                    activity for today.
                </p>

            </div>


            <!-- DATE -->

            <div class="date"></div>

        </div>

    </header>



    <!-- =====================================
         DASHBOARD CARDS
    ====================================== -->

    <div class="status">


        <!-- DOCTORS -->

        <div class="card">

            <div class="metric">

                <div>

                    <span class="metric-number">
                        <?php echo $doctor; ?>
                    </span>

                    Doctors

                </div>
<i class='bx bx-heart metric-icon'></i>

            </div>

        </div>


        <!-- PATIENTS -->

        <div class="card">

            <div class="metric">

                <div>

                    <span class="metric-number">
                        <?php echo $patients; ?>
                    </span>

                    Patients

                </div>

                <i class='bx bx-group metric-icon'></i>

            </div>

        </div>


        <!-- USERS -->

        <div class="card">

            <div class="metric">

                <div>

                    <span class="metric-number">
                        <?php echo $user; ?>
                    </span>

                    Users

                </div>

                <i class='bx bx-user metric-icon'></i>

            </div>

        </div>


        <!-- SERVICES -->

        <div class="card">

            <div class="metric">

                <div>

                    <span class="metric-number">
                        <?php echo $service; ?>
                    </span>

                    Services

                </div>

                <i class='bx bx-calendar-check metric-icon'></i>

            </div>

        </div>


    </div>



    <!-- =====================================
         RECENT PATIENT RECORDS
    ====================================== -->

    <section class="records-panel">


        <!-- RECORD HEADER -->

        <div class="records-head">

            <div>

                <h2>
                    Recent patient records
                </h2>

                <p>
                    The latest five appointments
                    in your clinic.
                </p>

            </div>


            <a
                href="pselect.php"
                class="view-all"
            >
                View all patients
            </a>

        </div>


        <!-- TABLE -->

        <div class="table-wrap">

            <table class="records-table">


                <thead>

                    <tr>

                        <th>
                            Patient
                        </th>

                        <th>
                            Age
                        </th>

                        <th>
                            Gender
                        </th>

                        <th>
                            Doctor
                        </th>

                        <th>
                            Appointment date
                        </th>

                    </tr>

                </thead>


                <tbody>


                <?php

                if (
                    $patientRecords
                    &&
                    mysqli_num_rows($patientRecords) > 0
                ):

                ?>


                    <?php

                    while (
                        $record =
                        mysqli_fetch_assoc(
                            $patientRecords
                        )
                    ):

                    ?>

                    <tr>


                        <!-- PATIENT -->

                        <td class="patient-name">

                            <?=

                            htmlspecialchars(
                                $record['name'],
                                ENT_QUOTES,
                                'UTF-8'
                            )

                            ?>

                        </td>


                        <!-- AGE -->

                        <td>

                            <?=

                            htmlspecialchars(
                                $record['age'],
                                ENT_QUOTES,
                                'UTF-8'
                            )

                            ?>

                        </td>


                        <!-- GENDER -->

                        <td>

                            <?=

                            htmlspecialchars(
                                $record['gender'],
                                ENT_QUOTES,
                                'UTF-8'
                            )

                            ?>

                        </td>


                        <!-- DOCTOR -->

                        <td>

                            <?=

                            htmlspecialchars(
                                $record['doctor_name'],
                                ENT_QUOTES,
                                'UTF-8'
                            )

                            ?>

                        </td>


                        <!-- APPOINTMENT DATE -->

                        <td class="appointment-date">

                            <?=

                            htmlspecialchars(
                                $record['appointment_date'],
                                ENT_QUOTES,
                                'UTF-8'
                            )

                            ?>

                        </td>


                    </tr>


                    <?php endwhile; ?>


                <?php else: ?>


                    <tr>

                        <td
                            colspan="5"
                            class="no-records"
                        >

                            No patient records found.

                        </td>

                    </tr>


                <?php endif; ?>


                </tbody>

            </table>

        </div>

    </section>


</div>



<!-- =========================================
     DATE SCRIPT
========================================= -->

<script>

function updateDate() {

    const today = new Date();

    const year =
        today.getFullYear();

    const month =
        String(
            today.getMonth() + 1
        ).padStart(2, "0");

    const day =
        String(
            today.getDate()
        ).padStart(2, "0");

    const formattedDate =
        year + "-" +
        month + "-" +
        day;

    document.querySelector(".date")
        .textContent = formattedDate;
}

updateDate();

</script>


</body>

</html>
<?php
// =====================================================
// DATABASE CONNECTION
// =====================================================

$host = "localhost";
$username = "root";
$password = "";
$database = "project";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");


// =====================================================
// DELETE PATIENT
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {

    $delete_id = trim($_POST['delete_id']);

    $delete_sql = "
        DELETE FROM patients
        WHERE `COL 1` = ?
    ";

    $delete_stmt = $conn->prepare($delete_sql);

    if (!$delete_stmt) {
        die("Delete query failed: " . $conn->error);
    }

    $delete_stmt->bind_param("s", $delete_id);

    if ($delete_stmt->execute()) {
        $delete_stmt->close();

        header("Location: pselect.php?message=deleted");
        exit;
    }

    $delete_stmt->close();

    header("Location: pselect.php?message=delete_failed");
    exit;
}


// =====================================================
// UPDATE PATIENT
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_patient'])) {

    $patient_id = trim($_POST['patient_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $doctor_name = trim($_POST['doctor_name'] ?? '');
    $appointment_date = trim($_POST['appointment_date'] ?? '');
    $medical_history = trim($_POST['medical_history'] ?? '');

    if ($patient_id === '' || $name === '') {
        header("Location: pselect.php?message=update_failed");
        exit;
    }

    $update_sql = "
        UPDATE patients
        SET
            `COL 2` = ?,
            `COL 3` = ?,
            `COL 4` = ?,
            `COL 5` = ?,
            `COL 6` = ?,
            `COL 7` = ?,
            `COL 8` = ?
        WHERE `COL 1` = ?
    ";

    $update_stmt = $conn->prepare($update_sql);

    if (!$update_stmt) {
        die("Update query failed: " . $conn->error);
    }

    $update_stmt->bind_param(
        "ssssssss",
        $name,
        $age,
        $gender,
        $contact,
        $doctor_name,
        $appointment_date,
        $medical_history,
        $patient_id
    );

    if ($update_stmt->execute()) {
        $update_stmt->close();

        header("Location: pselect.php?message=updated");
        exit;
    }

    $update_stmt->close();

    header("Location: pselect.php?message=update_failed");
    exit;
}


// =====================================================
// SEARCH
// =====================================================

$search = '';

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}


// =====================================================
// GET PATIENTS
// =====================================================

$sql = "
    SELECT
        `COL 1` AS id,
        `COL 2` AS name,
        `COL 3` AS age,
        `COL 4` AS gender,
        `COL 5` AS contact,
        `COL 6` AS doctor_name,
        `COL 7` AS appointment_date,
        `COL 8` AS medical_history
    FROM patients
    WHERE `COL 1` <> 'id'
";


// =====================================================
// SEARCH FILTER
// =====================================================

if ($search !== '') {

    $sql .= "
        AND (
            `COL 1` LIKE ?
            OR `COL 2` LIKE ?
            OR `COL 6` LIKE ?
            OR `COL 7` LIKE ?
        )
    ";
}

$sql .= "
    ORDER BY CAST(`COL 1` AS UNSIGNED) ASC
";


// =====================================================
// PREPARE PATIENT QUERY
// =====================================================

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Patient query failed: " . $conn->error);
}

if ($search !== '') {

    $searchTerm = "%" . $search . "%";

    $stmt->bind_param(
        "ssss",
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm
    );
}

$stmt->execute();

$result = $stmt->get_result();


// =====================================================
// ADMIN PROFILE PHOTO
// =====================================================

$adminPhoto = "img/p.avif";

if (is_file("admin_profile_photo.txt")) {

    $photoContent = trim(
        (string) file_get_contents("admin_profile_photo.txt")
    );

    if ($photoContent !== '') {
        $adminPhoto = $photoContent;
    }
}

$adminPhoto = htmlspecialchars(
    $adminPhoto,
    ENT_QUOTES,
    'UTF-8'
);

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>ClinicCare - Patient Records</title>


    <!-- Boxicons -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css"
    >


    <!-- Google Font -->

    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap"
        rel="stylesheet"
    >


<style>

/* =====================================================
   RESET
===================================================== */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}


/* =====================================================
   ROOT
===================================================== */

:root {

    --sidebar-width: 244px;

    --text: #222;

    --muted: #777;

    --border: #e5e5e5;

    --background: #f7f7f7;

    --white: #ffffff;

}


/* =====================================================
   BODY
===================================================== */

body {

    min-height: 100vh;

    background: var(--background);

    color: var(--text);

    font-family:
        "Roboto",
        "Segoe UI",
        Arial,
        sans-serif;

}


/* =====================================================
   SIDEBAR
===================================================== */

.sidebar {

    position: fixed;

    left: 0;

    top: 0;

    width: var(--sidebar-width);

    height: 100vh;

    padding: 25px 16px;

    display: flex;

    flex-direction: column;

    background: #ffffff;

    color: #222;

    border-right: 1px solid var(--border);

    box-shadow:
        2px 0 12px rgba(0,0,0,.05);

    z-index: 1000;

}


/* =====================================================
   BRAND
===================================================== */

.brand {

    display: flex;

    align-items: center;

    gap: 11px;

    padding:
        0
        10px
        24px;

    color: #111;

    font-size: 21px;

    font-weight: 700;

    border-bottom:
        1px solid
        var(--border);

}


.brand i {

    width: 38px;

    height: 38px;

    display: grid;

    place-items: center;

    border-radius: 10px;

    background: #f1f1f1;

    color: #222;

    font-size: 22px;

}


/* =====================================================
   PROFILE
===================================================== */

.profile {

    display: flex;

    align-items: center;

    gap: 12px;

    padding:
        24px
        10px;

    border-bottom:
        1px solid
        var(--border);

}


.profile img {

    width: 52px;

    height: 52px;

    flex-shrink: 0;

    object-fit: cover;

    border-radius: 50%;

    border: 1px solid #ddd;

}


.profile-info {

    min-width: 0;

}


.profile p {

    margin: 0 0 4px;

    color: #222;

    font-size: 14px;

    font-weight: 700;

}


.profile span {

    display: block;

    color: #777;

    font-size: 11px;

    white-space: nowrap;

}


/* =====================================================
   SIDEBAR MENU
===================================================== */

.sidebar-menu {

    width: 100%;

    padding: 0;

    margin: 25px 0 0;

    list-style: none;

}


.sidebar-menu li {

    width: 100%;

    margin-bottom: 6px;

    border-radius: 9px;

    transition: .2s ease;

}


.sidebar-menu li a {

    width: 100%;

    display: flex;

    align-items: center;

    gap: 13px;

    padding: 13px 14px;

    color: #555;

    text-decoration: none;

    font-size: 14px;

    font-weight: 500;

    border-radius: 9px;

    transition: .2s ease;

}


.sidebar-menu li a i {

    width: 22px;

    color: #555;

    font-size: 20px;

}


.sidebar-menu li:hover {

    background: #f3f3f3;

    transform: translateX(2px);

}


.sidebar-menu li:hover a {

    color: #111;

}


.sidebar-menu li:hover a i {

    color: #111;

}


/* =====================================================
   PATIENT ACTIVE
===================================================== */

.sidebar-menu li.active {

    background: #eeeeee;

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


/* =====================================================
   LOGOUT
===================================================== */

.logout {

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

    transition: .2s ease;

}


.logout i {

    font-size: 18px;

}


.logout:hover {

    background: #000;

    transform: translateY(-2px);

}


/* =====================================================
   MAIN CONTAINER
===================================================== */

.container {

    width:
        calc(
            100% - var(--sidebar-width)
        );

    min-height: 100vh;

    margin-left:
        var(--sidebar-width);

    padding:
        clamp(25px, 4vw, 42px);

}


/* =====================================================
   PAGE HEADER
===================================================== */

.page-heading {

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    gap: 20px;

    margin-bottom: 28px;

}


.page-heading h1 {

    margin: 0;

    color: #111;

    font-size: 30px;

    font-weight: 700;

    letter-spacing: -.6px;

}


.page-heading p {

    margin-top: 8px;

    color: #777;

    font-size: 14px;

}


/* =====================================================
   PANEL
===================================================== */

.panel {

    overflow: hidden;

    background: #fff;

    border:
        1px solid
        var(--border);

    border-radius: 14px;

    box-shadow:
        0 5px 18px
        rgba(0,0,0,.04);

}


/* =====================================================
   SEARCH
===================================================== */

.search-area {

    display: flex;

    align-items: center;

    gap: 10px;

    padding: 18px;

    border-bottom:
        1px solid
        var(--border);

}


.search-input {

    width: min(100%, 420px);

    padding: 11px 13px;

    border:
        1px solid
        #d8d8d8;

    border-radius: 8px;

    outline: none;

    color: #333;

    font-family: inherit;

    font-size: 14px;

}


.search-input:focus {

    border-color: #999;

}


.search-button {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 11px 15px;

    border: none;

    border-radius: 8px;

    background: #222;

    color: #fff;

    font-family: inherit;

    font-size: 13px;

    font-weight: 700;

    cursor: pointer;

}


.search-button:hover {

    background: #000;

}


.clear-button {

    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding: 10px 13px;

    border-radius: 8px;

    background: #f0f0f0;

    color: #333;

    text-decoration: none;

    font-size: 13px;

    font-weight: 600;

}


.clear-button:hover {

    background: #e4e4e4;

}


/* =====================================================
   TABLE
===================================================== */

.table-wrap {

    width: 100%;

    overflow-x: auto;

}


.patient-table {

    width: 100%;

    min-width: 1100px;

    border-collapse: collapse;

}


.patient-table th,
.patient-table td {

    padding:
        15px
        18px;

    text-align: left;

    vertical-align: middle;

    border-bottom:
        1px solid
        #e9e9e9;

    font-size: 14px;

}


.patient-table th {

    color: #666;

    background: #fafafa;

    font-size: 12px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .3px;

}


.patient-table tbody tr {

    transition:
        background .2s ease;

}


.patient-table tbody tr:hover td {

    background: #fafafa;

}


.patient-table tbody tr:last-child td {

    border-bottom: 0;

}


/* =====================================================
   PATIENT NAME
===================================================== */

.patient-name {

    color: #222;

    font-size: 15px;

    font-weight: 700;

}


/* =====================================================
   ID
===================================================== */

.patient-id {

    color: #777;

    font-size: 13px;

}


/* =====================================================
   DOCTOR
===================================================== */

.doctor-name {

    color: #444;

    font-weight: 500;

}


/* =====================================================
   DATE
===================================================== */

.appointment-date {

    color: #555;

    white-space: nowrap;

}


/* =====================================================
   MEDICAL HISTORY
===================================================== */

.medical-history {

    max-width: 220px;

    color: #666;

    line-height: 1.5;

}


/* =====================================================
   GENDER
===================================================== */

.gender {

    color: #555;

}


/* =====================================================
   ACTIONS
===================================================== */

.actions {

    white-space: nowrap;

}


/* =====================================================
   ACTION BUTTON
===================================================== */

.action-btn {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    padding:
        8px
        11px;

    border: none;

    border-radius: 7px;

    text-decoration: none;

    font-family: inherit;

    font-size: 13px;

    font-weight: 700;

    cursor: pointer;

    transition: .2s ease;

}


/* =====================================================
   UPDATE BUTTON
===================================================== */

.update-btn {

    color: #333;

    background: #f0f0f0;

}


.update-btn:hover {

    background: #e2e2e2;

    transform: translateY(-1px);

}


/* =====================================================
   DELETE BUTTON
===================================================== */

.delete-btn {

    margin-left: 5px;

    color: #333;

    background: #e9e9e9;

}


.delete-btn:hover {

    background: #dcdcdc;

    transform: translateY(-1px);

}


/* =====================================================
   NO DATA
===================================================== */

.no-data {

    padding: 45px;

    color: #777;

    text-align: center;

    font-size: 14px;

}


/* =====================================================
   MESSAGE
===================================================== */

.message {

    margin-bottom: 18px;

    padding: 12px 15px;

    border-radius: 9px;

    font-size: 14px;

    font-weight: 600;

}


.message.success {

    background: #eeeeee;

    color: #222;

}


.message.error {

    background: #f1f1f1;

    color: #555;

}


/* =====================================================
   MODAL
===================================================== */

.modal {

    display: none;

    position: fixed;

    inset: 0;

    z-index: 2000;

    align-items: center;

    justify-content: center;

    padding: 20px;

    background:
        rgba(0,0,0,.45);

}


.modal.show {

    display: flex;

}


.modal-box {

    width: 100%;

    max-width: 650px;

    max-height: 90vh;

    overflow-y: auto;

    padding: 25px;

    border-radius: 14px;

    background: #fff;

    box-shadow:
        0 20px 50px
        rgba(0,0,0,.2);

}


.modal-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 22px;

}


.modal-header h2 {

    color: #222;

    font-size: 22px;

}


.close-modal {

    width: 34px;

    height: 34px;

    display: grid;

    place-items: center;

    border: none;

    border-radius: 8px;

    background: #f0f0f0;

    color: #333;

    font-size: 21px;

    cursor: pointer;

}


.close-modal:hover {

    background: #e2e2e2;

}


/* =====================================================
   FORM
===================================================== */

.form-grid {

    display: grid;

    grid-template-columns:
        repeat(2, 1fr);

    gap: 16px;

}


.form-group {

    display: flex;

    flex-direction: column;

    gap: 7px;

}


.form-group.full {

    grid-column: 1 / -1;

}


.form-group label {

    color: #444;

    font-size: 13px;

    font-weight: 700;

}


.form-group input,
.form-group select,
.form-group textarea {

    width: 100%;

    padding: 11px 12px;

    border:
        1px solid
        #d8d8d8;

    border-radius: 8px;

    outline: none;

    background: #fff;

    color: #333;

    font-family: inherit;

    font-size: 14px;

}


.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {

    border-color: #999;

}


.form-group textarea {

    min-height: 100px;

    resize: vertical;

}


.modal-actions {

    display: flex;

    justify-content: flex-end;

    gap: 9px;

    margin-top: 22px;

    padding-top: 18px;

    border-top:
        1px solid
        var(--border);

}


.cancel-btn {

    padding: 10px 15px;

    border: none;

    border-radius: 8px;

    background: #eeeeee;

    color: #333;

    font-family: inherit;

    font-size: 13px;

    font-weight: 700;

    cursor: pointer;

}


.save-btn {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 10px 15px;

    border: none;

    border-radius: 8px;

    background: #222;

    color: #fff;

    font-family: inherit;

    font-size: 13px;

    font-weight: 700;

    cursor: pointer;

}


.save-btn:hover {

    background: #000;

}


/* =====================================================
   RESPONSIVE 1000px
===================================================== */

@media (max-width: 1000px) {

    .sidebar {

        width: 220px;

    }

    .container {

        width:
            calc(
                100% - 220px
            );

        margin-left: 220px;

    }

}


/* =====================================================
   RESPONSIVE 900px
===================================================== */

@media (max-width: 900px) {

    .sidebar {

        position: relative;

        width: 100%;

        height: auto;

        min-height: auto;

        padding: 18px;

    }


    .profile {

        display: none;

    }


    .sidebar-menu {

        display: flex;

        gap: 6px;

        margin: 18px 0;

        overflow-x: auto;

    }


    .sidebar-menu li {

        flex: 0 0 auto;

        margin: 0;

    }


    .sidebar-menu li a {

        white-space: nowrap;

        padding:
            11px
            13px;

    }


    .logout {

        width: auto;

        align-self: flex-end;

        margin-top: 15px;

        padding:
            10px
            16px;

    }


    .container {

        width: 100%;

        margin-left: 0;

        padding:
            25px
            16px;

    }

}


/* =====================================================
   RESPONSIVE 600px
===================================================== */

@media (max-width: 600px) {

    .page-heading h1 {

        font-size: 25px;

    }


    .search-area {

        align-items: stretch;

        flex-direction: column;

    }


    .search-input {

        width: 100%;

    }


    .search-button,
    .clear-button {

        justify-content: center;

        width: 100%;

    }


    .form-grid {

        grid-template-columns: 1fr;

    }


    .form-group.full {

        grid-column: auto;

    }


    .modal-box {

        padding: 18px;

    }

}

</style>

</head>


<body>


<!-- =====================================================
     SIDEBAR
===================================================== -->

<div class="sidebar">


    <!-- BRAND -->

    <div class="brand">

        <i class='bx bxs-plus-square'></i>

        <span>ClinicCare</span>

    </div>


    <!-- ADMIN PROFILE -->

    <div class="profile">

        <img
            src="<?= $adminPhoto ?>"
            alt="Admin Profile"
            onerror="this.src='img/p.avif';"
        >

        <div class="profile-info">

            <p>Administrator</p>

            <span>admin@gmail.com</span>

        </div>

    </div>


    <!-- NAVIGATION -->

    <ul class="sidebar-menu">


        <!-- Dashboard -->

        <li>

            <a href="m4.php">

                <i class='bx bx-home'></i>

                <span>Dashboard</span>

            </a>

        </li>


        <!-- Doctors -->

        <li>

            <a href="adminpage.php">

                <i class='bx bxs-user-detail'></i>

                <span>Doctors</span>

            </a>

        </li>


        <!-- Services -->

        <li>

            <a href="Services3.php">

                <i class='bx bx-first-aid'></i>

                <span>Services</span>

            </a>

        </li>


        <!-- Patients ACTIVE -->

        <li class="active">

            <a href="pselect.php">

                <i class='bx bx-group'></i>

                <span>Patients</span>

            </a>

        </li>


        <!-- Admin Profile -->

        <li>

            <a href="adminprofile.php">

                <i class='bx bx-cog'></i>

                <span>Admin Profile</span>

            </a>

        </li>


    </ul>


    <!-- LOGOUT -->

    <a
        href="form.php"
        class="logout"
    >

        <i class='bx bx-log-out'></i>

        <span>Log out</span>

    </a>


</div>


<!-- =====================================================
     MAIN CONTENT
===================================================== -->

<div class="container">


    <!-- PAGE HEADER -->

    <div class="page-heading">

        <div>

            <h1>Patient records</h1>

            <p>
                Search and manage patient appointments
                and medical information.
            </p>

        </div>

    </div>


    <!-- =================================================
         MESSAGE
    ================================================= -->

    <?php

    if (isset($_GET['message'])):

        if ($_GET['message'] === 'updated'):

    ?>

        <div class="message success">

            <i class='bx bx-check-circle'></i>

            Patient information updated successfully.

        </div>

    <?php

        elseif ($_GET['message'] === 'deleted'):

    ?>

        <div class="message success">

            <i class='bx bx-check-circle'></i>

            Patient record deleted successfully.

        </div>

    <?php

        elseif (
            $_GET['message'] === 'update_failed'
            ||
            $_GET['message'] === 'delete_failed'
        ):

    ?>

        <div class="message error">

            <i class='bx bx-error-circle'></i>

            Operation failed. Please try again.

        </div>

    <?php

        endif;

    endif;

    ?>


    <!-- =================================================
         PATIENT PANEL
    ================================================= -->

    <div class="panel">


        <!-- SEARCH -->

        <form
            method="GET"
            action="pselect.php"
            class="search-area"
        >

            <input
                type="text"
                name="search"
                class="search-input"
                placeholder="Search ID, name, doctor, or date"
                value="<?= htmlspecialchars(
                    $search,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >


            <button
                type="submit"
                class="search-button"
            >

                <i class='bx bx-search'></i>

                Search

            </button>


            <?php if ($search !== ''): ?>

                <a
                    href="pselect.php"
                    class="clear-button"
                >

                    <i class='bx bx-x'></i>

                    Clear

                </a>

            <?php endif; ?>

        </form>


        <!-- =================================================
             TABLE
        ================================================= -->

        <div class="table-wrap">

            <table class="patient-table">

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

                        <th>Actions</th>

                    </tr>

                </thead>


                <tbody>

                <?php

                if (
                    $result
                    &&
                    $result->num_rows > 0
                ):

                    while (
                        $row =
                        $result->fetch_assoc()
                    ):

                        $patientId =
                            htmlspecialchars(
                                $row['id'],
                                ENT_QUOTES,
                                'UTF-8'
                            );

                        $name =
                            htmlspecialchars(
                                $row['name'],
                                ENT_QUOTES,
                                'UTF-8'
                            );

                        $age =
                            htmlspecialchars(
                                $row['age'],
                                ENT_QUOTES,
                                'UTF-8'
                            );

                        $gender =
                            htmlspecialchars(
                                $row['gender'],
                                ENT_QUOTES,
                                'UTF-8'
                            );

                        $contact =
                            htmlspecialchars(
                                $row['contact'],
                                ENT_QUOTES,
                                'UTF-8'
                            );

                        $doctorName =
                            htmlspecialchars(
                                $row['doctor_name'],
                                ENT_QUOTES,
                                'UTF-8'
                            );

                        $appointmentDate =
                            htmlspecialchars(
                                $row['appointment_date'],
                                ENT_QUOTES,
                                'UTF-8'
                            );

                        $medicalHistory =
                            htmlspecialchars(
                                $row['medical_history'],
                                ENT_QUOTES,
                                'UTF-8'
                            );

                ?>

                    <tr>

                        <!-- ID -->

                        <td>

                            <div class="patient-id">

                                <?= $patientId ?>

                            </div>

                        </td>


                        <!-- NAME -->

                        <td>

                            <div class="patient-name">

                                <?= $name ?>

                            </div>

                        </td>


                        <!-- AGE -->

                        <td>

                            <?= $age ?>

                        </td>


                        <!-- GENDER -->

                        <td>

                            <div class="gender">

                                <?= $gender ?>

                            </div>

                        </td>


                        <!-- CONTACT -->

                        <td>

                            <?= $contact ?>

                        </td>


                        <!-- DOCTOR -->

                        <td>

                            <div class="doctor-name">

                                <?= $doctorName ?>

                            </div>

                        </td>


                        <!-- APPOINTMENT DATE -->

                        <td>

                            <div class="appointment-date">

                                <?= $appointmentDate ?>

                            </div>

                        </td>


                        <!-- MEDICAL HISTORY -->

                        <td>

                            <div class="medical-history">

                                <?= $medicalHistory !== ''
                                    ? $medicalHistory
                                    : '—'
                                ?>

                            </div>

                        </td>


                        <!-- ACTIONS -->

                        <td class="actions">


                            <!-- UPDATE -->

                            <button
                                type="button"
                                class="action-btn update-btn"
                                onclick="openEditModal(
                                    <?= htmlspecialchars(
                                        json_encode(
                                            $row,
                                            JSON_HEX_TAG |
                                            JSON_HEX_APOS |
                                            JSON_HEX_QUOT |
                                            JSON_HEX_AMP
                                        ),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                )"
                            >

                                <i class='bx bx-edit'></i>

                                Update

                            </button>


                            <!-- DELETE -->

                            <form
                                method="POST"
                                action="pselect.php"
                                style="display:inline;"
                                onsubmit="
                                    return confirm(
                                        'Are you sure you want to delete this patient record?'
                                    );
                                "
                            >

                                <input
                                    type="hidden"
                                    name="delete_id"
                                    value="<?= $patientId ?>"
                                >

                                <button
                                    type="submit"
                                    class="action-btn delete-btn"
                                >

                                    <i class='bx bx-trash'></i>

                                    Delete

                                </button>

                            </form>


                        </td>

                    </tr>

                <?php

                    endwhile;

                else:

                ?>

                    <tr>

                        <td
                            colspan="9"
                            class="no-data"
                        >

                            <i class='bx bx-folder-open'></i>

                            No patient records found.

                        </td>

                    </tr>

                <?php

                endif;

                ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- =====================================================
     UPDATE MODAL
===================================================== -->

<div
    id="editModal"
    class="modal"
>


    <div class="modal-box">


        <!-- MODAL HEADER -->

        <div class="modal-header">

            <h2>Update patient</h2>

            <button
                type="button"
                class="close-modal"
                onclick="closeEditModal()"
            >

                <i class='bx bx-x'></i>

            </button>

        </div>


        <!-- UPDATE FORM -->

        <form
            method="POST"
            action="pselect.php"
        >


            <input
                type="hidden"
                name="update_patient"
                value="1"
            >


            <input
                type="hidden"
                name="patient_id"
                id="edit_patient_id"
            >


            <div class="form-grid">


                <!-- NAME -->

                <div class="form-group">

                    <label for="edit_name">
                        Patient Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="edit_name"
                        required
                    >

                </div>


                <!-- AGE -->

                <div class="form-group">

                    <label for="edit_age">
                        Age
                    </label>

                    <input
                        type="text"
                        name="age"
                        id="edit_age"
                    >

                </div>


                <!-- GENDER -->

                <div class="form-group">

                    <label for="edit_gender">
                        Gender
                    </label>

                    <select
                        name="gender"
                        id="edit_gender"
                    >

                        <option value="">
                            Select gender
                        </option>

                        <option value="Male">
                            Male
                        </option>

                        <option value="Female">
                            Female
                        </option>

                        <option value="Other">
                            Other
                        </option>

                    </select>

                </div>


                <!-- CONTACT -->

                <div class="form-group">

                    <label for="edit_contact">
                        Contact
                    </label>

                    <input
                        type="text"
                        name="contact"
                        id="edit_contact"
                    >

                </div>


                <!-- DOCTOR -->

                <div class="form-group">

                    <label for="edit_doctor">
                        Doctor
                    </label>

                    <input
                        type="text"
                        name="doctor_name"
                        id="edit_doctor"
                    >

                </div>


                <!-- APPOINTMENT DATE -->

                <div class="form-group">

                    <label for="edit_date">
                        Appointment Date
                    </label>

                    <input
                        type="text"
                        name="appointment_date"
                        id="edit_date"
                        placeholder="YYYY-MM-DD"
                    >

                </div>


                <!-- MEDICAL HISTORY -->

                <div class="form-group full">

                    <label for="edit_history">
                        Medical History
                    </label>

                    <textarea
                        name="medical_history"
                        id="edit_history"
                    ></textarea>

                </div>


            </div>


            <!-- MODAL ACTIONS -->

            <div class="modal-actions">

                <button
                    type="button"
                    class="cancel-btn"
                    onclick="closeEditModal()"
                >

                    Cancel

                </button>


                <button
                    type="submit"
                    class="save-btn"
                >

                    <i class='bx bx-save'></i>

                    Save changes

                </button>

            </div>


        </form>

    </div>

</div>


<script>

/* =====================================================
   OPEN EDIT MODAL
===================================================== */

function openEditModal(patient) {

    document.getElementById(
        "edit_patient_id"
    ).value = patient.id || "";


    document.getElementById(
        "edit_name"
    ).value = patient.name || "";


    document.getElementById(
        "edit_age"
    ).value = patient.age || "";


    document.getElementById(
        "edit_gender"
    ).value = patient.gender || "";


    document.getElementById(
        "edit_contact"
    ).value = patient.contact || "";


    document.getElementById(
        "edit_doctor"
    ).value = patient.doctor_name || "";


    document.getElementById(
        "edit_date"
    ).value = patient.appointment_date || "";


    document.getElementById(
        "edit_history"
    ).value = patient.medical_history || "";


    document.getElementById(
        "editModal"
    ).classList.add("show");

}


/* =====================================================
   CLOSE EDIT MODAL
===================================================== */

function closeEditModal() {

    document.getElementById(
        "editModal"
    ).classList.remove("show");

}


/* =====================================================
   CLICK OUTSIDE MODAL
===================================================== */

document
    .getElementById("editModal")
    .addEventListener(
        "click",
        function(event) {

            if (
                event.target === this
            ) {

                closeEditModal();

            }

        }
    );


/* =====================================================
   ESC KEY
===================================================== */

document.addEventListener(
    "keydown",
    function(event) {

        if (
            event.key === "Escape"
        ) {

            closeEditModal();

        }

    }
);

</script>


<?php

$stmt->close();

$conn->close();

?>

</body>

</html>
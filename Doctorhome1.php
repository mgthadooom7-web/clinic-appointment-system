<?php

session_start();

$isLoggedIn = isset($_SESSION['user_id']);

/* =========================================================
   DATABASE CONNECTION
========================================================= */

$host = "localhost";
$user = "root";
$password = "";
$dbname = "project";

$conn = new mysqli(
    $host,
    $user,
    $password,
    $dbname
);

if ($conn->connect_error) {
    die(
        "Database connection failed: " .
        $conn->connect_error
    );
}

$conn->set_charset("utf8mb4");


/* =========================================================
   DEPARTMENT LIST
========================================================= */

$department_query = "
    SELECT DISTINCT
        `COL 3` AS department
    FROM doctor
    WHERE `COL 1` <> 'id'
      AND `COL 3` IS NOT NULL
      AND TRIM(`COL 3`) <> ''
    ORDER BY `COL 3` ASC
";

$department_result = $conn->query($department_query);

if (!$department_result) {
    die(
        "Department query failed: " .
        $conn->error
    );
}


/* =========================================================
   SELECTED DEPARTMENT
========================================================= */

$selected_department =
    isset($_GET['department'])
        ? trim($_GET['department'])
        : '';


/* =========================================================
   DOCTOR LIST
========================================================= */

$doctor_query = "
    SELECT
        `COL 2` AS doctor_name,
        `COL 4` AS degree,
        `COL 3` AS department,
        `COL 6` AS duty_time,
        `COL 5` AS gender,
        `COL 7` AS profile_picture,
        `date` AS doctor_date
    FROM doctor
    WHERE `COL 1` <> 'id'
";


/* =========================================================
   FILTER BY DEPARTMENT
========================================================= */

if ($selected_department !== '') {

    $doctor_query .= "
        AND `COL 3` = ?
    ";

    $doctor_query .= "
        ORDER BY `COL 2` ASC
    ";

    $stmt = $conn->prepare($doctor_query);

    if (!$stmt) {
        die(
            "Error preparing doctor query: " .
            $conn->error
        );
    }

    $stmt->bind_param(
        "s",
        $selected_department
    );

    $stmt->execute();

    $result = $stmt->get_result();

} else {

    $doctor_query .= "
        ORDER BY `COL 2` ASC
    ";

    $result = $conn->query($doctor_query);

    if (!$result) {
        die(
            "Doctor query failed: " .
            $conn->error
        );
    }
}


/* =========================================================
   DUTY TIME FORMATTER
========================================================= */

function formatDutyTime($duty_time)
{
    $duty_time = trim((string)$duty_time);

    if ($duty_time === '') {
        return 'Duty time not available';
    }

    /* Convert long dash to normal dash */
    $duty_time = str_replace(
        ['–', '—'],
        '-',
        $duty_time
    );

    /* Convert "to" to "-" */
    $duty_time = preg_replace(
        '/\s+to\s+/i',
        ' - ',
        $duty_time
    );

    /* Normalize spaces around "-" */
    $duty_time = preg_replace(
        '/\s*-\s*/',
        ' - ',
        $duty_time
    );

    /* =====================================================
       TIME RANGE
    ===================================================== */

    if (strpos($duty_time, ' - ') !== false) {

        $time_parts = explode(
            ' - ',
            $duty_time,
            2
        );

        $from_time = trim($time_parts[0]);
        $to_time = trim($time_parts[1]);

        /* Try normal AM / PM or 24 hour time */
        $from_timestamp = strtotime($from_time);
        $to_timestamp = strtotime($to_time);

        if (
            $from_timestamp !== false &&
            $to_timestamp !== false
        ) {

            return
                date(
                    'h:i A',
                    $from_timestamp
                )
                .
                ' - '
                .
                date(
                    'h:i A',
                    $to_timestamp
                );
        }

        return $duty_time;
    }


    /* =====================================================
       SINGLE TIME
    ===================================================== */

    $timestamp = strtotime($duty_time);

    if ($timestamp !== false) {

        return date(
            'h:i A',
            $timestamp
        );
    }

    return $duty_time;
}


/* =========================================================
   DEPARTMENT ICON
========================================================= */

function getDepartmentIcon($department)
{
    $department = strtolower(
        trim((string)$department)
    );

    /* General Doctor */
    if (
        strpos($department, 'general doctor') !== false ||
        strpos($department, 'general medicine') !== false ||
        strpos($department, 'general practitioner') !== false ||
        strpos($department, 'general practice') !== false ||
        $department === 'general'
    ) {
        return 'bx-first-aid';
    }

    /* Dentist */
    if (
        strpos($department, 'dentist') !== false ||
        strpos($department, 'dental') !== false
    ) {
        return 'bx-plus-medical';
    }

    /* Cardiology */
    if (
        strpos($department, 'cardio') !== false ||
        strpos($department, 'heart') !== false
    ) {
        return 'bx-heart';
    }

    /* Orthopedic */
    if (
        strpos($department, 'orthopedic') !== false ||
        strpos($department, 'orthopaedic') !== false
    ) {
        return 'bx-bone';
    }

    /* Neurology */
    if (
        strpos($department, 'neurolog') !== false
    ) {
        return 'bx-brain';
    }

    /* ENT / Otology */
    if (
        strpos($department, 'otology') !== false ||
        strpos($department, 'ent') !== false ||
        strpos($department, 'ear') !== false
    ) {
        return 'bx-headphone';
    }

    /* Eye */
    if (
        strpos($department, 'eye') !== false ||
        strpos($department, 'ophthalm') !== false
    ) {
        return 'bx-low-vision';
    }

    /* Pediatrics */
    if (
        strpos($department, 'pediatric') !== false ||
        strpos($department, 'child') !== false
    ) {
        return 'bx-child';
    }

    /* Dermatology */
    if (
        strpos($department, 'dermat') !== false ||
        strpos($department, 'skin') !== false
    ) {
        return 'bx-body';
    }

    /* Gynecology */
    if (
        strpos($department, 'gyne') !== false ||
        strpos($department, 'obstetric') !== false
    ) {
        return 'bx-female';
    }

    return 'bx-first-aid';
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="ClinicCare - Find doctors and book appointments."
    >

    <title>Our Doctors | ClinicCare</title>


    <!-- BOXICONS -->

    <link
        rel="stylesheet"
        href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
    >


    <!-- GOOGLE FONTS -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap"
        rel="stylesheet"
    >


    <!-- CLINIC THEME -->

    <link
        rel="stylesheet"
        href="clinic-theme.css"
    >


<style>

:root {
    --ink: #123448;
    --muted: #718893;
    --teal: #0d8b88;
    --teal-dark: #06716f;
    --teal-light: #e9f7f5;
    --mist: #f3f8f8;
    --white: #ffffff;
    --line: #dce9e7;
    --soft-line: #edf3f2;
}

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
    min-height: 100vh;
    color: var(--ink);

    background:
        radial-gradient(
            circle at 5% 5%,
            #dff4f1 0,
            transparent 25%
        ),
        radial-gradient(
            circle at 95% 30%,
            #e9f7f5 0,
            transparent 25%
        ),
        var(--mist);

    font-family: 'DM Sans', sans-serif;
}

a {
    text-decoration: none;
}

button {
    font-family: inherit;
}


/* =========================================================
   HEADER
========================================================= */

header {
    position: sticky;
    top: 0;
    z-index: 100;

    height: 76px;

    background:
        rgba(255,255,255,.92);

    border-bottom:
        1px solid
        rgba(18,52,72,.08);

    backdrop-filter: blur(16px);
}

.header-container {
    width: min(1380px,100%);
    height: 100%;

    margin: auto;

    padding:
        0 32px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 30px;
}


/* =========================================================
   LOGO
========================================================= */

.logo {
    display: flex;
    align-items: center;
    gap: 10px;

    color: var(--ink);

    white-space: nowrap;

    font:
        800 20px
        'Manrope',
        sans-serif;
}

.logo-icon {
    width: 36px;
    height: 36px;

    display: grid;
    place-items: center;

    color: #fff;

    background:
        linear-gradient(
            135deg,
            #0d8b88,
            #18aaa5
        );

    border-radius: 11px;
}

.logo-icon i {
    font-size: 21px;
}


/* =========================================================
   NAVBAR
========================================================= */

nav ul {
    display: flex;
    align-items: center;

    gap: 60px;

    margin: 0;
    padding: 0;

    list-style: none;
}

nav a {
    position: relative;

    color: #58717d;

    font-size: 17px;
    font-weight: 700;

    transition: .2s;
}

nav a:hover,
nav a.active {
    color: var(--teal);
}

nav a.active::after {
    content: '';

    position: absolute;

    left: 50%;
    bottom: -9px;

    width: 5px;
    height: 5px;

    transform:
        translateX(-50%);

    border-radius: 50%;

    background: var(--teal);
}


/* =========================================================
   LOGIN BUTTON
========================================================= */

.login-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    gap: 6px;

    padding:
        9px 14px;

    color: var(--teal-dark);

    background:
        var(--teal-light);

    border:
        1px solid
        #d5efec;

    border-radius: 10px;

    font-size: 12px;
    font-weight: 800;

    transition: .2s;
}

.login-btn:hover {
    color: #fff;

    background:
        var(--teal);

    transform:
        translateY(-1px);
}

.login-btn i {
    font-size: 17px;
}


/* =========================================================
   MAIN
========================================================= */

.page-layout {
    width: min(1380px,100%);

    margin: auto;

    padding:
        36px 32px 50px;

    display: grid;

    grid-template-columns:
        220px 1fr;

    gap: 24px;
}


/* =========================================================
   SIDEBAR
========================================================= */

.sidebar {
    position: sticky;

    top: 95px;

    align-self: start;

    padding: 16px;

    background:
        rgba(255,255,255,.97);

    border:
        1px solid
        var(--line);

    border-radius: 17px;
}

.sidebar-title {
    display: flex;
    align-items: center;

    gap: 9px;

    padding:
        0 0 13px;

    margin-bottom:
        13px;

    border-bottom:
        1px solid
        var(--soft-line);
}

.sidebar-icon {
    width: 38px;
    height: 38px;

    display: grid;
    place-items: center;

    color: #fff;

    background:
        linear-gradient(
            135deg,
            #0d8b88,
            #18aaa5
        );

    border-radius: 10px;
}

.sidebar-icon i {
    font-size: 20px;
}

.sidebar-title h2 {
    margin: 0;

    font:
        800 14px
        'Manrope',
        sans-serif;
}

.sidebar-title p {
    margin:
        3px 0 0;

    color: var(--muted);

    font-size: 9px;
}


/* =========================================================
   FILTER
========================================================= */

.filter-label {
    display: flex;
    align-items: center;

    gap: 6px;

    margin:
        0 2px 8px;

    color: #70858e;

    font-size: 9px;
    font-weight: 800;

    letter-spacing: .07em;

    text-transform: uppercase;
}

.filter-label i {
    color: var(--teal);
    font-size: 14px;
}

.filter-form {
    display: grid;
    gap: 4px;
}

.filter-button {
    width: 100%;

    min-height: 42px;

    display: flex;
    align-items: center;

    gap: 8px;

    padding:
        6px 7px;

    border:
        1px solid
        transparent;

    border-radius: 11px;

    color: #58717d;

    background: transparent;

    cursor: pointer;

    text-align: left;

    font-size: 11px;
    font-weight: 600;

    transition: .2s;
}

.filter-button:hover {
    color: var(--teal-dark);
    background: #f0f8f7;
    transform: translateX(2px);
}

.filter-icon {
    width: 29px;
    height: 29px;

    display: grid;
    place-items: center;

    flex-shrink: 0;

    color: var(--teal);

    background:
        #edf8f6;

    border-radius: 8px;
}

.filter-icon i {
    font-size: 15px;
}

.filter-button .arrow {
    margin-left: auto;

    color: #a6b8bd;

    font-size: 15px;
}

.filter-button.active {
    color: #fff;

    background:
        linear-gradient(
            135deg,
            #0d8b88,
            #16a39a
        );

    border-color:
        var(--teal);

    box-shadow:
        0 6px 14px
        rgba(13,139,136,.18);
}

.filter-button.active .filter-icon {
    color: var(--teal);
    background: #fff;
}

.filter-button.active .arrow {
    color: #fff;
}


/* =========================================================
   CONTENT
========================================================= */

.content-head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;

    gap: 15px;

    margin:
        2px 0 20px;
}

.eyebrow {
    display: flex;
    align-items: center;

    gap: 5px;

    margin:
        0 0 6px;

    color: var(--teal);

    font-size: 9px;
    font-weight: 800;

    letter-spacing: .10em;

    text-transform: uppercase;
}

.eyebrow i {
    font-size: 14px;
}

h1 {
    margin: 0;

    color: var(--ink);

    font:
        800 clamp(24px,2.7vw,32px)
        'Manrope',
        sans-serif;
}

.result-note {
    margin: 0;

    padding:
        7px 10px;

    color: #66808b;

    background: #fff;

    border:
        1px solid
        var(--line);

    border-radius: 8px;

    font-size: 10px;
    font-weight: 700;
}


/* =========================================================
   DOCTOR GRID
========================================================= */

.doctor-grid {
    display: grid;

    grid-template-columns:
        repeat(
            auto-fill,
            minmax(205px,1fr)
        );

    gap: 14px;
}


/* =========================================================
   DOCTOR CARD
========================================================= */

.card {
    overflow: hidden;

    padding: 8px;

    background: #fff;

    border:
        1px solid
        var(--line);

    border-radius: 15px;

    box-shadow:
        0 8px 20px
        rgba(23,68,79,.05);

    transition: .25s;
}

.card:hover {
    transform:
        translateY(-4px);

    box-shadow:
        0 14px 28px
        rgba(23,68,79,.10);
}


/* =========================================================
   PHOTO
========================================================= */

.photo-wrap {
    position: relative;

    height: 145px;

    overflow: hidden;

    background:
        #e0f3f1;

    border-radius: 11px;
}

.card img {
    width: 100%;
    height: 100%;

    display: block;

    object-fit: cover;

    transition: .35s;
}

.card:hover img {
    transform:
        scale(1.03);
}


/* =========================================================
   AVAILABLE
========================================================= */

.availability {
    position: absolute;

    top: 7px;
    right: 7px;

    padding:
        4px 7px;

    color: #31796c;

    background:
        rgba(255,255,255,.94);

    border-radius:
        999px;

    font-size: 8px;
    font-weight: 800;
}

.availability::before {
    content: '';

    display: inline-block;

    width: 5px;
    height: 5px;

    margin-right: 4px;

    border-radius: 50%;

    background: #27b17d;
}


/* =========================================================
   INFO
========================================================= */

.info {
    padding:
        10px 3px 2px;
}

.department {
    display: inline-block;

    margin:
        0 0 4px;

    padding:
        4px 6px;

    color: var(--teal);

    background:
        var(--teal-light);

    border-radius: 6px;

    font-size: 8px;
    font-weight: 800;

    letter-spacing: .05em;

    text-transform: uppercase;
}

.doctor-name {
    margin: 0;

    color: var(--ink);

    font:
        800 15px
        'Manrope',
        sans-serif;

    line-height: 1.25;
}

.degree {
    min-height: 28px;

    margin:
        4px 0 8px;

    color: var(--muted);

    font-size: 10px;

    line-height: 1.4;
}


/* =========================================================
   DETAILS
========================================================= */

.details {
    display: grid;

    gap: 5px;

    padding:
        8px 0 9px;

    border-top:
        1px solid
        var(--soft-line);
}

.detail {
    display: flex;
    align-items: center;

    gap: 6px;

    color: #627983;

    font-size: 10px;
    font-weight: 600;

    line-height: 1.2;
}

.detail > i {
    width: 23px;
    height: 23px;

    display: grid;
    place-items: center;

    flex-shrink: 0;

    color: var(--teal);

    background:
        #eef8f6;

    border-radius: 6px;

    font-size: 12px;
}

.detail-text {
    overflow: hidden;

    text-overflow: ellipsis;

    white-space: nowrap;
}


/* =========================================================
   BOOK BUTTON
========================================================= */

.book-btn {
    width: 100%;

    min-height: 36px;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    padding:
        7px 9px;

    color: #fff;

    background:
        linear-gradient(
            135deg,
            #0d8b88,
            #13a19b
        );

    border-radius: 9px;

    font-size: 10px;
    font-weight: 800;

    transition: .2s;
}

.book-btn:hover {
    background:
        linear-gradient(
            135deg,
            #06716f,
            #0d8b88
        );

    transform:
        translateY(-1px);
}

.book-btn i {
    font-size: 14px;
}


/* =========================================================
   EMPTY
========================================================= */

.empty-state {
    grid-column: 1 / -1;

    padding:
        50px 20px;

    color: var(--muted);

    background: #fff;

    border:
        1px dashed
        #bcd7d3;

    border-radius: 15px;

    text-align: center;
}

.empty-state i {
    display: block;

    margin-bottom: 8px;

    color: var(--teal);

    font-size: 35px;
}

.empty-state strong {
    display: block;

    margin-bottom: 5px;

    color: var(--ink);

    font-size: 15px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 950px) {

    nav ul {
        gap: 20px;
    }

    nav a {
        font-size: 14px;
    }

    .page-layout {
        grid-template-columns:
            200px 1fr;

        padding:
            25px 20px 40px;
    }
}


@media (max-width: 850px) {

    nav {
        display: none;
    }

    .page-layout {
        grid-template-columns: 1fr;
    }

    .sidebar {
        position: static;
    }

    .filter-form {
        display: flex;

        overflow-x: auto;

        gap: 7px;
    }

    .filter-button {
        width: auto;

        min-width: max-content;
    }

    .filter-button .arrow {
        display: none;
    }
}


@media (max-width: 550px) {

    .header-container {
        padding:
            0 13px;
    }

    .page-layout {
        padding:
            18px 12px 32px;
    }

    .content-head {
        flex-direction: column;

        align-items: flex-start;
    }

    .result-note {
        width: 100%;
    }

    .doctor-grid {
        grid-template-columns: 1fr;
    }

    .photo-wrap {
        height: 185px;
    }
}

</style>

</head>


<body>


<!-- =========================================================
     HEADER
========================================================= -->

<header>

    <div class="header-container">


        <!-- LOGO -->

        <div class="logo">

            <span class="logo-icon">

                <i class="bx bxs-plus-circle"></i>

            </span>

            ClinicCare

        </div>


        <!-- NAVBAR -->

        <nav>

            <ul>

                <li>
                    <a href="home1.php">
                        Home
                    </a>
                </li>

                <li>
                    <a href="user22.php">
                        HealthInfo
                    </a>
                </li>

                <li>
                    <a
                        class="active"
                        href="Doctorhome1.php"
                    >
                        Doctors
                    </a>
                </li>

                <li>
                    <a href="index1.php">
                        Appointment
                    </a>
                </li>

                <li>
                    <a href="contant1.php">
                        Contact
                    </a>
                </li>

            </ul>

        </nav>


        <!-- LOGIN / PROFILE -->

        <?php if ($isLoggedIn): ?>

            <a
                href="profile.php"
                class="login-btn"
            >

                <i class="bx bx-user-circle"></i>

                Profile

            </a>

        <?php else: ?>

            <a
                href="form.php?redirect=Doctorhome1.php"
                class="login-btn"
            >

                <i class="bx bx-log-in"></i>

                Login

            </a>

        <?php endif; ?>


    </div>

</header>



<!-- =========================================================
     MAIN
========================================================= -->

<main class="page-layout">


    <!-- =====================================================
         SIDEBAR
    ====================================================== -->

    <aside class="sidebar">


        <div class="sidebar-title">

            <div class="sidebar-icon">

                <i class="bx bx-first-aid"></i>

            </div>

            <div>

                <h2>
                    Medical Specialists
                </h2>

                <p>
                    Choose a department
                </p>

            </div>

        </div>


        <div class="filter-label">

            <i class="bx bx-filter-alt"></i>

            Filter by department

        </div>


        <form
            method="GET"
            action="Doctorhome1.php"
        >

            <div class="filter-form">


                <!-- ALL -->

                <button
                    class="
                        filter-button
                        <?= $selected_department === ''
                            ? 'active'
                            : '' ?>
                    "
                    type="submit"
                    name="department"
                    value=""
                >

                    <span class="filter-icon">

                        <i class="bx bx-grid-alt"></i>

                    </span>

                    <span>
                        All Departments
                    </span>

                    <i class="bx bx-chevron-right arrow"></i>

                </button>


                <!-- DEPARTMENT DATA -->

                <?php while (
                    $department =
                        $department_result->fetch_assoc()
                ): ?>

                    <?php

                    $departmentName =
                        trim(
                            $department['department']
                        );

                    $departmentIcon =
                        getDepartmentIcon(
                            $departmentName
                        );

                    ?>

                    <button
                        class="
                            filter-button
                            <?= $departmentName ===
                                $selected_department
                                ? 'active'
                                : '' ?>
                        "
                        type="submit"
                        name="department"
                        value="<?= htmlspecialchars(
                            $departmentName,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                    >

                        <span class="filter-icon">

                            <i
                                class="bx <?= htmlspecialchars(
                                    $departmentIcon,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                            ></i>

                        </span>

                        <span>

                            <?= htmlspecialchars(
                                $departmentName,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </span>

                        <i
                            class="bx bx-chevron-right arrow"
                        ></i>

                    </button>

                <?php endwhile; ?>


            </div>

        </form>


    </aside>



    <!-- =====================================================
         CONTENT
    ====================================================== -->

    <section class="content">


        <!-- CONTENT HEADER -->

        <div class="content-head">

            <div>

                <p class="eyebrow">

                    <i class="bx bx-heart"></i>

                    Care starts here

                </p>

                <h1>
                    Meet our doctors
                </h1>

            </div>


            <p class="result-note">

                <?php if (
                    $selected_department !== ''
                ): ?>

                    <i class="bx bx-filter-alt"></i>

                    <?= htmlspecialchars(
                        $selected_department,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                    specialists

                <?php else: ?>

                    <i class="bx bx-first-aid"></i>

                    Browse all available specialists

                <?php endif; ?>

            </p>

        </div>



        <!-- =================================================
             DOCTOR DATA
        ================================================== -->

        <div class="doctor-grid">


            <?php if ($result->num_rows > 0): ?>


                <?php while (
                    $row =
                        $result->fetch_assoc()
                ): ?>


                    <?php

                    /* Doctor name */

                    $doctor_name =
                        trim(
                            $row['doctor_name'] ?? ''
                        );


                    /* Department */

                    $department =
                        trim(
                            $row['department'] ?? ''
                        );


                    /* Degree */

                    $degree =
                        trim(
                            $row['degree'] ?? ''
                        );


                    /* Gender */

                    $gender =
                        trim(
                            $row['gender'] ?? ''
                        );


                    /* Duty Time */

                    $duty_time =
                        formatDutyTime(
                            $row['duty_time'] ?? ''
                        );


                    /* Profile Picture */

                    $profile_picture =
                        trim(
                            $row['profile_picture'] ?? ''
                        );


                    if (
                        $profile_picture === ''
                    ) {

                        $profile_picture =
                            'img/p.avif';
                    }


                    /* Date */

                    $doctor_date =
                        $row['doctor_date']
                        ?? '';

                    ?>


                    <!-- =================================================
                         DOCTOR CARD
                    ================================================== -->

                    <article class="card">


                        <!-- PHOTO -->

                        <div class="photo-wrap">

                            <img
                                src="<?= htmlspecialchars(
                                    $profile_picture,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                alt="<?= htmlspecialchars(
                                    $doctor_name,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                onerror="
                                    this.onerror=null;
                                    this.src='img/p.avif';
                                "
                            >


                            <span class="availability">

                                Available

                            </span>

                        </div>



                        <!-- INFORMATION -->

                        <div class="info">


                            <!-- DEPARTMENT -->

                            <p class="department">

                                <?= htmlspecialchars(
                                    $department,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </p>


                            <!-- NAME -->

                            <h2 class="doctor-name">

                                Dr.

                                <?= htmlspecialchars(
                                    $doctor_name,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </h2>


                            <!-- DEGREE -->

                            <p class="degree">

                                <?= $degree !== ''
                                    ? htmlspecialchars(
                                        $degree,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    )
                                    : 'Degree not available'
                                ?>

                            </p>



                            <!-- DETAILS -->

                            <div class="details">


                                <!-- DUTY TIME -->

                                <span class="detail">

                                    <i
                                        class="bx bx-time-five"
                                    ></i>

                                    <span class="detail-text">

                                        <?= htmlspecialchars(
                                            $duty_time,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </span>

                                </span>


                                <!-- GENDER -->

                                <span class="detail">

                                    <i
                                        class="bx bx-user"
                                    ></i>

                                    <span class="detail-text">

                                        <?= $gender !== ''
                                            ? htmlspecialchars(
                                                $gender,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            )
                                            : 'Gender not available'
                                        ?>

                                    </span>

                                </span>


                                <!-- DATE -->

                                <span class="detail">

                                    <i
                                        class="bx bx-calendar"
                                    ></i>

                                    <span class="detail-text">

                                        <?php

                                        if (
                                            !empty(
                                                $doctor_date
                                            )
                                        ) {

                                            $timestamp =
                                                strtotime(
                                                    $doctor_date
                                                );

                                            if (
                                                $timestamp !==
                                                false
                                            ) {

                                                echo htmlspecialchars(
                                                    date(
                                                        'd M Y',
                                                        $timestamp
                                                    ),
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                );

                                            } else {

                                                echo htmlspecialchars(
                                                    $doctor_date,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                );
                                            }

                                        } else {

                                            echo 'Date not available';

                                        }

                                        ?>

                                    </span>

                                </span>


                            </div>



                            <!-- BOOK APPOINTMENT -->

                            <?php if ($isLoggedIn): ?>

                                <a
                                    href="form1.php?doctorName=<?= urlencode(
                                        $doctor_name
                                    ) ?>"
                                    class="book-btn"
                                >

                                    <i
                                        class="bx bx-calendar-check"
                                    ></i>

                                    Book appointment

                                </a>

                            <?php else: ?>

                                <a
                                    href="form.php?redirect=<?= urlencode(
                                        'form1.php?doctorName=' .
                                        $doctor_name
                                    ) ?>"
                                    class="book-btn"
                                >

                                    <i
                                        class="bx bx-log-in"
                                    ></i>

                                    Login to book

                                </a>

                            <?php endif; ?>


                        </div>


                    </article>


                <?php endwhile; ?>


            <?php else: ?>


                <!-- NO DATA -->

                <div class="empty-state">

                    <i
                        class="bx bx-search-alt-2"
                    ></i>

                    <strong>
                        No doctors found
                    </strong>

                    <?php if (
                        $selected_department !== ''
                    ): ?>

                        No doctors found in

                        <b>
                            <?= htmlspecialchars(
                                $selected_department,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </b>

                        department.

                    <?php else: ?>

                        No doctor data is available.

                    <?php endif; ?>

                </div>


            <?php endif; ?>


        </div>


    </section>


</main>



<?php

$conn->close();

?>

</body>

</html>
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "project");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$firstLogin = !isset($_SESSION['first_login']) || $_SESSION['first_login'] == true;
$_SESSION['first_login'] = false;


/* =========================================================
   LOAD DEPARTMENTS
========================================================= */

$department_result = $conn->query("
    SELECT DISTINCT `COL 3` AS department
    FROM doctor
    WHERE `COL 1` <> 'id'
    ORDER BY `COL 3`
");

if (!$department_result) {
    die("Unable to load departments: " . $conn->error);
}


/* =========================================================
   SELECTED DEPARTMENT
========================================================= */

$selected_department = $_GET['department'] ?? '';


/* =========================================================
   LOAD DOCTORS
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

    $doctor_query .= " AND `COL 3` = ?";

    $stmt = $conn->prepare($doctor_query);

    if (!$stmt) {
        die("Error preparing query: " . $conn->error);
    }

    $stmt->bind_param("s", $selected_department);
    $stmt->execute();

    $result = $stmt->get_result();

} else {

    $doctor_query .= " ORDER BY `COL 2` ASC";

    $result = $conn->query($doctor_query);
}


if (!$result) {
    die("Unable to load doctors: " . $conn->error);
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

<title>Our Doctors | ClinicCare</title>


<!-- =========================================================
     BOXICONS
========================================================= -->

<link
    href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css"
    rel="stylesheet"
>


<!-- =========================================================
     CLINIC THEME
========================================================= -->

<link
    rel="stylesheet"
    href="clinic-theme.css"
>


<style>

@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap');


/* =========================================================
   RESET
========================================================= */

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

html,
body {
    margin: 0;
    min-height: 100%;
}

body {
    color: #123448;
    font-family: 'DM Sans', sans-serif;
    background: #f3f8f8;
}


/* =========================================================
   BACKGROUND
========================================================= */

body::before {
    content: "";

    position: fixed;

    inset: 0;

    background:
        linear-gradient(
            rgba(246, 251, 254, 0.08),
            rgba(246, 251, 254, 0.08)
        );

    background-size: cover;

    background-position: center;

    background-repeat: no-repeat;

    z-index: -2;

    pointer-events: none;
}


/* =========================================================
   HEADER
========================================================= */

header {
    position: sticky;

    top: 0;

    z-index: 100;

    height: 76px;

    background: rgba(255,255,255,.94);

    border-bottom: 1px solid rgba(18,52,72,.08);

    backdrop-filter: blur(16px);
}


.header-container {
    width: min(1380px, 100%);

    height: 100%;

    margin: auto;

    padding: 0 32px;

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

    color: #123448;

    font: 800 20px 'Manrope', sans-serif;

    white-space: nowrap;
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

    box-shadow:
        0 7px 16px rgba(13,139,136,.20);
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

    padding: 0;

    margin: 0;

    list-style: none;
}


nav a {
    position: relative;

    color: #58717d;

    font-size: 17px;

    font-weight: 700;

    text-decoration: none;

    line-height: 1;

    white-space: nowrap;

    transition: .2s ease;
}


nav a:hover,
nav a.active {
    color: #0d8b88;
}


nav a::after {
    content: "";

    position: absolute;

    left: 50%;

    bottom: -10px;

    width: 0;

    height: 5px;

    transform: translateX(-50%);

    border-radius: 50%;

    background: #0d8b88;

    transition: .2s ease;
}


nav a.active::after {
    width: 5px;
}


/* =========================================================
   LOGIN BUTTON
========================================================= */

.login-btn {
    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 9px 14px;

    color: #06716f !important;

    background: #e9f7f5;

    border: 1px solid #d5efec;

    border-radius: 10px;

    font-size: 12px;

    font-weight: 800;

    text-decoration: none;

    transition: .2s ease;
}


.login-btn:hover {
    color: #fff !important;

    background: #0d8b88;

    transform: translateY(-1px);
}


.login-btn i {
    font-size: 17px;
}


/* =========================================================
   MAIN LAYOUT
========================================================= */

.page-layout {
    width: min(1380px, 100%);

    margin: auto;

    padding: 36px 32px 50px;

    display: grid;

    grid-template-columns: 220px 1fr;

    gap: 24px;
}


/* =========================================================
   SIDEBAR
========================================================= */

.page-layout .sidebar {
    position: sticky;

    top: 95px;

    align-self: start;

    padding: 16px;

    background: rgba(255,255,255,.97);

    border: 1px solid #dce9e7;

    border-radius: 17px;

    box-shadow:
        0 10px 28px rgba(22,68,79,.06);
}


/* =========================================================
   SIDEBAR TITLE
========================================================= */

.sidebar-title {
    display: flex;

    align-items: center;

    gap: 9px;

    padding: 0 0 13px;

    margin-bottom: 13px;

    border-bottom: 1px solid #edf3f2;
}


.sidebar-icon {
    width: 38px;

    height: 38px;

    display: grid;

    place-items: center;

    flex-shrink: 0;

    color: #fff;

    background:
        linear-gradient(
            135deg,
            #4aaee0,
            #79c9ed
        );

    border-radius: 10px;

    box-shadow:
        0 6px 14px rgba(74,174,224,.18);
}


.sidebar-icon i {
    font-size: 20px;
}


.sidebar-title h2 {
    margin: 0;

    color: #123448;

    font: 800 14px 'Manrope', sans-serif;
}


.sidebar-title p {
    margin: 3px 0 0;

    color: #718893;

    font-size: 9px;

    font-weight: 600;
}


/* =========================================================
   FILTER LABEL
========================================================= */

.filter-label {
    display: flex;

    align-items: center;

    gap: 6px;

    margin: 0 2px 8px;

    color: #70858e;

    font-size: 9px;

    font-weight: 800;

    letter-spacing: .07em;

    text-transform: uppercase;
}


.filter-label i {
    color: #4aaee0;

    font-size: 14px;
}


/* =========================================================
   FILTER FORM
========================================================= */

.filter-form {
    display: grid;

    gap: 4px;
}


/* =========================================================
   FILTER BUTTON
========================================================= */

.filter-button {
    position: relative;

    width: 100%;

    min-height: 42px;

    display: flex;

    align-items: center;

    gap: 8px;

    padding: 6px 7px;

    border: 1px solid transparent;

    border-radius: 11px;

    background: transparent;

    color: #58717d;

    cursor: pointer;

    text-align: left;

    font: 600 11px 'DM Sans', sans-serif;

    transition: .2s ease;
}


/* =========================================================
   FILTER ICON
========================================================= */

.filter-icon {
    width: 29px;

    height: 29px;

    display: grid;

    place-items: center;

    flex-shrink: 0;

    color: #4aaee0;

    background: #edf8fd;

    border-radius: 8px;

    transition: .2s ease;
}


.filter-icon i {
    font-size: 16px;
}


/* =========================================================
   ARROW
========================================================= */

.filter-button .arrow {
    margin-left: auto;

    color: #a6b8bd;

    font-size: 15px;

    transition: .2s ease;
}


/* =========================================================
   HOVER
========================================================= */

.filter-button:hover {
    color: #3198ce;

    background: #f0f8fc;

    transform: translateX(2px);
}


.filter-button:hover .filter-icon {
    color: #3198ce;

    background: #e3f4fc;
}


/* =========================================================
   ACTIVE
========================================================= */

.filter-button.active {
    color: #fff !important;

    background:
        linear-gradient(
            135deg,
            #3f9fd0,
            #69bce5
        ) !important;

    border-color: #69bce5;

    box-shadow:
        0 6px 14px rgba(63,159,208,.20);
}


.filter-button.active .filter-icon {
    color: #3f9fd0;

    background: rgba(255,255,255,.95);
}


.filter-button.active .arrow {
    color: rgba(255,255,255,.85);
}


/* =========================================================
   CONTENT HEADER
========================================================= */

.content-head {
    display: flex;

    align-items: flex-end;

    justify-content: space-between;

    gap: 15px;

    margin: 2px 0 20px;
}


.eyebrow {
    display: flex;

    align-items: center;

    gap: 5px;

    margin: 0 0 6px;

    color: #0d8b88;

    font-size: 9px;

    font-weight: 800;

    letter-spacing: .10em;

    text-transform: uppercase;
}


.eyebrow i {
    font-size: 15px;
}


h1 {
    margin: 0;

    color: #123448;

    font:
        800 clamp(24px,2.7vw,32px)
        'Manrope',
        sans-serif;

    letter-spacing: -.045em;
}


/* =========================================================
   RESULT NOTE
========================================================= */

.result-note {
    margin: 0;

    padding: 7px 10px;

    color: #66808b;

    background: #fff;

    border: 1px solid #dce9e7;

    border-radius: 8px;

    font-size: 10px;

    font-weight: 700;
}


.result-note i {
    margin-right: 3px;

    color: #4aaee0;
}


/* =========================================================
   DOCTOR GRID
========================================================= */

.doctor-grid {
    display: grid;

    grid-template-columns:
        repeat(auto-fill, minmax(205px, 1fr));

    gap: 14px;
}


/* =========================================================
   CARD
========================================================= */

.page-layout .card {
    position: relative;

    overflow: hidden;

    padding: 8px;

    background: #fff;

    border: 1px solid #dce9e7;

    border-radius: 15px;

    box-shadow:
        0 8px 20px rgba(23,68,79,.05);

    transition:
        transform .25s ease,
        box-shadow .25s ease;
}


.page-layout .card:hover {
    transform: translateY(-4px);

    border-color: #c8e4f1;

    box-shadow:
        0 14px 28px rgba(23,68,79,.10);
}


/* =========================================================
   PHOTO
========================================================= */

.photo-wrap {
    position: relative;

    height: 145px;

    overflow: hidden;

    border-radius: 11px;

    background:
        linear-gradient(
            135deg,
            #e0f3fb,
            #bcdfee
        );
}


.card img {
    display: block;

    width: 100%;

    height: 100%;

    object-fit: cover;

    transition: transform .35s ease;
}


.card:hover img {
    transform: scale(1.035);
}


/* =========================================================
   AVAILABILITY
========================================================= */

.availability {
    position: absolute;

    top: 7px;

    right: 7px;

    display: flex;

    align-items: center;

    padding: 4px 7px;

    color: #35796d;

    background: rgba(255,255,255,.94);

    border: 1px solid rgba(255,255,255,.8);

    border-radius: 999px;

    font-size: 8px;

    font-weight: 800;

    box-shadow:
        0 4px 9px rgba(0,0,0,.07);

    backdrop-filter: blur(5px);
}


.availability::before {
    content: "";

    display: inline-block;

    width: 5px;

    height: 5px;

    margin-right: 4px;

    border-radius: 50%;

    background: #29b17f;
}


/* =========================================================
   INFO
========================================================= */

.info {
    padding: 10px 3px 2px;
}


.department {
    display: inline-block;

    margin: 0 0 4px;

    padding: 4px 6px;

    color: #3198ce;

    background: #eaf6fc;

    border-radius: 6px;

    font-size: 8px;

    font-weight: 800;

    letter-spacing: .05em;

    text-transform: uppercase;
}


.doctor-name {
    margin: 0;

    color: #123448;

    font:
        800 15px
        'Manrope',
        sans-serif;

    line-height: 1.25;
}


.degree {
    min-height: 28px;

    margin: 4px 0 8px;

    color: #718893;

    font-size: 10px;

    line-height: 1.4;
}


/* =========================================================
   DETAILS
========================================================= */

.details {
    display: grid;

    gap: 5px;

    padding: 8px 0 9px;

    border-top: 1px solid #edf3f2;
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

    color: #4aaee0;

    background: #eef8fc;

    border-radius: 6px;

    font-size: 12px;
}


/* =========================================================
   DATE
========================================================= */

.doctor-date {
    color: #627983;

    font-size: 10px;

    font-weight: 600;
}


.doctor-date i {
    color: #4aaee0;
}


/* =========================================================
   BOOK BUTTON
========================================================= */

.book-btn {
    display: flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    min-height: 36px;

    padding: 7px 9px;

    color: #fff !important;

    background:
        linear-gradient(
            135deg,
            #4aaee0,
            #79c9ed
        ) !important;

    border-radius: 9px;

    text-decoration: none;

    font-size: 10px;

    font-weight: 800;

    box-shadow:
        0 5px 11px rgba(74,174,224,.16);

    transition: .2s ease;
}


.book-btn i {
    font-size: 14px;
}


.book-btn:hover {
    color: #fff !important;

    background:
        linear-gradient(
            135deg,
            #3198ce,
            #5db9e5
        ) !important;

    transform: translateY(-1px);

    box-shadow:
        0 7px 15px rgba(74,174,224,.23);
}


/* =========================================================
   EMPTY STATE
========================================================= */

.empty-state {
    grid-column: 1 / -1;

    padding: 45px 20px;

    color: #718893;

    background: #fff;

    border: 1px dashed #bcd7d3;

    border-radius: 15px;

    text-align: center;

    font-size: 13px;
}


.empty-state i {
    display: block;

    margin-bottom: 8px;

    color: #4aaee0;

    font-size: 34px;
}


.empty-state strong {
    display: block;

    margin-bottom: 4px;

    color: #123448;

    font:
        800 14px
        'Manrope',
        sans-serif;
}


/* =========================================================
   1000px
========================================================= */

@media (max-width: 1000px) {

    .page-layout {
        grid-template-columns: 200px 1fr;

        gap: 24px;

        padding-left: 24px;

        padding-right: 24px;
    }

    .doctor-grid {
        grid-template-columns:
            repeat(auto-fill, minmax(205px, 1fr));

        gap: 15px;
    }

    .photo-wrap {
        height: 138px;
    }

    nav ul {
        gap: 40px;
    }
}


/* =========================================================
   950px
========================================================= */

@media (max-width: 950px) {

    nav ul {
        gap: 18px;
    }

    nav a {
        font-size: 14px;
    }

    .page-layout {
        grid-template-columns: 200px 1fr;

        gap: 18px;

        padding-left: 20px;

        padding-right: 20px;
    }

    .header-container {
        padding-left: 20px;

        padding-right: 20px;
    }

    .doctor-grid {
        grid-template-columns:
            repeat(auto-fill, minmax(185px, 1fr));

        gap: 12px;
    }

    .photo-wrap {
        height: 132px;
    }
}


/* =========================================================
   850px
========================================================= */

@media (max-width: 850px) {

    header {
        height: 66px;
    }

    nav {
        display: none;
    }

    .page-layout {
        grid-template-columns: 1fr;

        padding: 22px 17px 40px;
    }

    .page-layout .sidebar {
        position: static;

        padding: 15px;
    }

    .filter-form {
        display: flex;

        overflow-x: auto;

        gap: 7px;

        padding-bottom: 3px;

        scrollbar-width: none;
    }

    .filter-form::-webkit-scrollbar {
        display: none;
    }

    .filter-button {
        width: auto;

        min-width: max-content;

        flex: 0 0 auto;
    }

    .filter-button .arrow {
        display: none;
    }

    .doctor-grid {
        grid-template-columns:
            repeat(auto-fill, minmax(190px, 1fr));
    }
}


/* =========================================================
   550px
========================================================= */

@media (max-width: 550px) {

    .header-container {
        padding: 0 13px;
    }

    .logo {
        font-size: 17px;
    }

    .logo-icon {
        width: 32px;

        height: 32px;
    }

    .login-btn {
        padding: 7px 10px;

        font-size: 10px;
    }

    .page-layout {
        padding: 18px 12px 32px;
    }

    .content-head {
        flex-direction: column;

        align-items: flex-start;

        margin-bottom: 18px;
    }

    .result-note {
        width: 100%;
    }

    .doctor-grid {
        grid-template-columns: 1fr;

        gap: 12px;
    }

    .photo-wrap {
        height: 185px;
    }

    .doctor-name {
        font-size: 16px;
    }
}


/* =========================================================
   360px
========================================================= */

@media (max-width: 360px) {

    .page-layout {
        padding-left: 14px;

        padding-right: 14px;
    }

    .doctor-grid {
        gap: 13px;
    }

    .page-layout .card {
        padding: 10px;
    }

    .photo-wrap {
        height: 150px;
    }
}

</style>

</head>


<body>


<!-- =======================================================
     HEADER
======================================================= -->

<header>

    <div class="header-container">


        <!-- LOGO -->

        <div class="logo">

            <span class="logo-icon">

                <i class='bx bxs-plus-circle'></i>

            </span>

            ClinicCare

        </div>


        <!-- NAVBAR -->

        <nav>

            <ul>

                <li>

                    <a href="hom.php">
                        Home
                    </a>

                </li>


                <li>

                    <a href="user2.php">
                        HealthInfo
                    </a>

                </li>


                <li>

                    <a
                        class="active"
                        href="Doctorhome.php"
                    >
                        Doctors
                    </a>

                </li>


                <li>

                    <a href="contant.php">
                        Contact
                    </a>

                </li>

            </ul>

        </nav>


        <!-- LOGIN -->

        <a
            href="form.php"
            class="login-btn"
        >

            <i class="bx bx-log-in"></i>

            Login

        </a>


    </div>

</header>


<!-- =======================================================
     MAIN
======================================================= -->

<main class="page-layout">


<!-- ===================================================
     SIDEBAR
=================================================== -->

<aside class="sidebar">


    <!-- SIDEBAR TITLE -->

    <div class="sidebar-title">

        <div class="sidebar-icon">

            <i class='bx bx-first-aid'></i>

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


    <!-- FILTER LABEL -->

    <div class="filter-label">

        <i class='bx bx-filter-alt'></i>

        Filter by department

    </div>


    <!-- FILTER FORM -->

    <form
        method="GET"
        action="Doctorhome.php"
    >

        <div class="filter-form">


            <!-- =========================================
                 ALL DEPARTMENTS
            ========================================== -->

            <button
                class="filter-button <?= $selected_department === '' ? 'active' : '' ?>"
                type="submit"
                name="department"
                value=""
            >

                <span class="filter-icon">

                    <i class='bx bx-grid-alt'></i>

                </span>

                <span>
                    All Departments
                </span>

                <i class='bx bx-chevron-right arrow'></i>

            </button>


            <!-- =========================================
                 DEPARTMENT LIST
            ========================================== -->

            <?php while ($department = $department_result->fetch_assoc()): ?>

                <?php

                $dept = strtolower(
                    trim(
                        $department['department']
                    )
                );

                $icon = 'bx-plus-medical';


                /* Dentist */

                if (
                    strpos($dept, 'dentist') !== false ||
                    strpos($dept, 'dental') !== false
                ) {

                    $icon = 'bx-plus-medical';

                }


                /* Cardiologist */

                elseif (
                    strpos($dept, 'cardio') !== false ||
                    strpos($dept, 'heart') !== false
                ) {

                    $icon = 'bx-heart';

                }


                /* Orthopedic */

                elseif (
                    strpos($dept, 'orthopedic') !== false ||
                    strpos($dept, 'orthopaedic') !== false
                ) {

                    $icon = 'bx-plus-medical';

                }


                /* Neurologist */

                elseif (
                    strpos($dept, 'neuro') !== false ||
                    strpos($dept, 'brain') !== false
                ) {

                    $icon = 'bx-brain';

                }


                /* Otology */

                elseif (
                    strpos($dept, 'otology') !== false ||
                    strpos($dept, 'ear') !== false
                ) {

                    $icon = 'bx-headphone';

                }


                /* Eye Specialist */

                elseif (
                    strpos($dept, 'eye') !== false ||
                    strpos($dept, 'ophthalm') !== false
                ) {

                    $icon = 'bx-show';

                }


                /* General Doctor */

                elseif (
                    strpos($dept, 'general') !== false
                ) {

                    $icon = 'bx-first-aid';

                }

                ?>


                <button
                    class="filter-button <?= $department['department'] == $selected_department ? 'active' : '' ?>"
                    type="submit"
                    name="department"
                    value="<?= htmlspecialchars(
                        $department['department'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >

                    <span class="filter-icon">

                        <i class="bx <?= $icon ?>"></i>

                    </span>


                    <span>

                        <?= htmlspecialchars(
                            $department['department'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </span>


                    <i class='bx bx-chevron-right arrow'></i>

                </button>


            <?php endwhile; ?>


        </div>

    </form>

</aside>


<!-- ===================================================
     CONTENT
=================================================== -->

<section class="content">


    <!-- CONTENT HEADER -->

    <div class="content-head">


        <div>

            <p class="eyebrow">

                <i class='bx bx-heart'></i>

                Care starts here

            </p>


            <h1>
                Meet our doctors
            </h1>

        </div>


        <p class="result-note">

            <i
                class='bx <?= $selected_department ? 'bx-filter-alt' : 'bx-first-aid' ?>'
            ></i>


            <?= $selected_department

                ? htmlspecialchars(
                    $selected_department,
                    ENT_QUOTES,
                    'UTF-8'
                ) . ' specialists'

                : 'Browse all available specialists'

            ?>

        </p>


    </div>


    <!-- =================================================
         DOCTOR GRID
    ================================================= -->

    <div class="doctor-grid">


        <?php while ($row = $result->fetch_assoc()): ?>


            <article class="card">


                <!-- ========================================
                     PHOTO
                ========================================= -->

                <div class="photo-wrap">


                    <?php

                    $doctor_image = !empty($row['profile_picture'])
                        ? $row['profile_picture']
                        : 'img/p.avif';

                    ?>


                    <img
                        src="<?= htmlspecialchars(
                            $doctor_image,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        alt="<?= htmlspecialchars(
                            $row['doctor_name'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        onerror="this.src='img/p.avif';"
                    >


                    <span class="availability">

                        Available

                    </span>


                </div>


                <!-- ========================================
                     INFORMATION
                ========================================= -->

                <div class="info">


                    <!-- DEPARTMENT -->

                    <p class="department">

                        <?= htmlspecialchars(
                            $row['department'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </p>


                    <!-- DOCTOR NAME -->

                    <h2 class="doctor-name">

                        Dr.

                        <?= htmlspecialchars(
                            $row['doctor_name'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </h2>


                    <!-- DEGREE -->

                    <p class="degree">

                        <?= htmlspecialchars(
                            $row['degree'] ?? '',
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </p>


                    <!-- ====================================
                         DETAILS
                    ===================================== -->

                    <div class="details">


                        <!-- DUTY TIME -->

                        <span class="detail">

                            <i class='bx bx-time-five'></i>

                            <span class="duty-time-text">

                                <?= htmlspecialchars(
                                    $row['duty_time'] ?? '-',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </span>

                        </span>


                        <!-- GENDER -->

                        <span class="detail">

                            <i class='bx bx-user'></i>

                            <span>

                                <?= htmlspecialchars(
                                    $row['gender'] ?? '-',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </span>

                        </span>


                        <!-- DATE -->

                        <span class="detail doctor-date">

                            <i class='bx bx-calendar'></i>

                            <span>

                                <?php

                                if (
                                    !empty(
                                        $row['doctor_date']
                                    )
                                ) {

                                    echo htmlspecialchars(
                                        date(
                                            'd M Y',
                                            strtotime(
                                                $row['doctor_date']
                                            )
                                        ),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );

                                } else {

                                    echo '-';

                                }

                                ?>

                            </span>

                        </span>


                    </div>


                    <!-- ====================================
                         BOOK APPOINTMENT
                    ===================================== -->

                    <a
                        href="#"
                        class="book-btn"
                        onclick="showSelectAlert(); return false;"
                    >

                        <i class='bx bx-calendar-check'></i>

                        Book appointment

                    </a>


                </div>


            </article>


        <?php endwhile; ?>


        <!-- ================================================
             EMPTY STATE
        ================================================= -->

        <?php if ($result->num_rows === 0): ?>


            <div class="empty-state">

                <i class='bx bx-search-alt-2'></i>


                <strong>
                    No doctors found
                </strong>


                No doctors were found in this department.

                Please choose another filter.


            </div>


        <?php endif; ?>


    </div>


</section>


</main>


<?php

$conn->close();

?>


<!-- =========================================================
     JAVASCRIPT
========================================================= -->

<script>


<?php if ($firstLogin): ?>

alert(
    'Welcome to ClinicCare! You have successfully logged in for the first time!'
);

<?php endif; ?>


/* =========================================================
   BOOK APPOINTMENT ALERT
========================================================= */

function showSelectAlert() {

    alert(
        'You need to log in first to book an appointment.'
    );

}


</script>


</body>

</html>
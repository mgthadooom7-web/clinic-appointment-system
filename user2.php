<?php
$conn = new mysqli("localhost", "root", "", "project");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* =========================
   DATABASE LOGIC - UNCHANGED
   ========================= */
$sql = "SELECT 
            `COL 1` AS image, 
            `COL 2` AS Eng_title, 
            `COL 3` AS Myanmar_title, 
            `COL 4` AS Description, 
            `COL 5` AS id 
        FROM services3 
        WHERE `COL 1` <> 'image'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Services | ClinicCare</title>

    <!-- Boxicons -->
    <link rel="stylesheet"
        href="https://unpkg.com/boxicons/css/boxicons.min.css">

    <!-- Google Fonts -->
    <style>

        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap');

        /* =========================
           ROOT
        ========================= */

        :root {
            --ink: #123448;
            --dark: #092d49;
            --muted: #69808d;

            --teal: #0d8b88;
            --teal-dark: #06716f;
            --teal-light: #dff5f3;

            --mist: #f2f9f9;
            --white: #ffffff;

            --line: #dce9e7;

            --shadow:
                0 12px 35px rgba(23, 68, 79, .08);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: #f6fbfb;
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
        }


        /* ==================================================
           NAV BAR
           ORIGINAL NAV BAR - DO NOT CHANGE
        ================================================== */

        header {
            height: 76px;
            position: sticky;
            top: 0;
            z-index: 1000;

            display: flex;
            align-items: center;

            background: rgba(255, 255, 255, .94);
            border-bottom: 1px solid rgba(18, 52, 72, .08);

            backdrop-filter: blur(14px);
        }

        .nav-wrap {
            width: min(1340px, 100%);
            margin: auto;
            padding: 0 32px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 26px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;

            font: 800 20px 'Manrope', sans-serif;
        }

        .logo i {
            width: 34px;
            height: 34px;

            display: grid;
            place-items: center;

            background: var(--teal);
            color: #fff;

            border-radius: 11px;

            font-size: 20px;
        }

        nav ul {
            display: flex;
            align-items: center;

            gap: 70px;

            padding: 0;
            margin: 0;

            list-style: none;
        }

        nav a {
            color: #55707c;

            text-decoration: none;

            font-size: 17px;
            line-height: 1;

            font-weight: 700;

            white-space: nowrap;

            transition: .2s;
        }

        nav a:hover,
        nav a.active {
            color: #176da0;
        }

        .profile {
            display: inline-flex;
            align-items: center;

            gap: 7px;

            padding: 10px 15px;

            border-radius: 10px;

            background: #e7f5f3;
            color: var(--teal-dark);

            font-size: 14px;
            font-weight: 700;

            text-decoration: none;

            transition: .2s;
        }

        .profile:hover {
            transform: translateY(-1px);
        }


        /* ==================================================
           HERO
        ================================================== */

        .hero {
            position: relative;

            min-height: 365px;

            overflow: hidden;

            background:
                linear-gradient(
                    100deg,
                    #edfafa 0%,
                    #f7fcfc 48%,
                    #e6f5f4 100%
                );
        }

        .hero-inner {
            width: min(1180px, 100%);

            min-height: 365px;

            margin: auto;
            padding: 45px 30px;

            display: grid;

            grid-template-columns: 1fr 1fr;

            align-items: center;

            gap: 35px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .eyebrow {
            display: inline-flex;

            align-items: center;

            gap: 9px;

            margin: 0 0 13px;

            color: var(--teal);

            font-size: 12px;
            font-weight: 800;

            letter-spacing: .09em;

            text-transform: uppercase;
        }

        .eyebrow::before {
            content: "";

            width: 42px;
            height: 2px;

            background: var(--teal);
        }

        .hero h1 {
            margin: 0;

            max-width: 650px;

            color: var(--dark);

            font:
                800 clamp(38px, 5vw, 58px)/1.05
                'Manrope',
                sans-serif;

            letter-spacing: -.045em;
        }

        .hero h1 span {
            color: var(--teal);
        }

        .hero-description {
            max-width: 530px;

            margin: 18px 0 24px;

            color: var(--muted);

            font-size: 15px;

            line-height: 1.7;
        }

        .hero-buttons {
            display: flex;

            align-items: center;

            gap: 14px;
        }

        .hero-btn {
            display: inline-flex;

            align-items: center;
            justify-content: center;

            gap: 8px;

            min-height: 45px;

            padding: 0 19px;

            border-radius: 10px;

            text-decoration: none;

            font-size: 13px;
            font-weight: 700;

            transition: .25s;
        }

        .hero-btn.primary {
            background: var(--teal);
            color: #fff;

            box-shadow:
                0 8px 20px rgba(13, 139, 136, .18);
        }

        .hero-btn.primary:hover {
            background: var(--teal-dark);
            transform: translateY(-2px);
        }

        .hero-btn.secondary {
            background: #fff;

            color: var(--teal);

            border: 1px solid #80c9c5;
        }

        .hero-btn.secondary:hover {
            background: var(--teal-light);
        }


        /* HERO IMAGE */

        .hero-image-wrap {
            height: 330px;

            display: flex;

            align-items: flex-end;
            justify-content: center;

            position: relative;
        }

        .hero-image {
            width: 100%;
            height: 330px;

            object-fit: contain;
            object-position: center bottom;

            filter:
                drop-shadow(
                    0 20px 28px rgba(24, 75, 82, .10)
                );
        }

        .hero-circle {
            position: absolute;

            width: 270px;
            height: 270px;

            right: 45px;
            bottom: -35px;

            border-radius: 50%;

            background: #dff5f3;

            z-index: 0;
        }

        .hero-image {
            position: relative;
            z-index: 1;
        }


        /* CURVED DIVIDER */

        .hero::after {
            content: "";

            position: absolute;

            left: -5%;
            bottom: -38px;

            width: 110%;
            height: 70px;

            background: #f6fbfb;

            border-radius: 50% 50% 0 0 / 100% 100% 0 0;
        }


        /* ==================================================
           SERVICES SECTION
        ================================================== */

        .services-section {
            width: min(1160px, 100%);

            margin: auto;

            padding:
                45px 25px
                55px;
        }

        .section-heading {
            text-align: center;

            margin-bottom: 30px;
        }

        .section-heading small {
            display: block;

            margin-bottom: 8px;

            color: var(--teal);

            font-size: 11px;

            font-weight: 800;

            letter-spacing: .12em;

            text-transform: uppercase;
        }

        .section-heading h2 {
            margin: 0;

            color: var(--dark);

            font:
                800 clamp(28px, 3vw, 38px)
                'Manrope',
                sans-serif;

            letter-spacing: -.035em;
        }

        .section-heading p {
            max-width: 600px;

            margin: 10px auto 0;

            color: var(--muted);

            font-size: 14px;

            line-height: 1.6;
        }


        /* ==================================================
           SERVICE GRID
        ================================================== */

        .services {
            display: grid;

            grid-template-columns:
                repeat(4, minmax(0, 1fr));

            gap: 22px;
        }


        /* ==================================================
           SERVICE CARD
        ================================================== */

        .card {
            overflow: hidden;

            background: #fff;

            border: 1px solid var(--line);

            border-radius: 17px;

            box-shadow:
                0 8px 25px
                rgba(23, 68, 79, .055);

            transition:
                transform .25s ease,
                box-shadow .25s ease,
                border-color .25s ease;
        }

        .card:hover {
            transform: translateY(-6px);

            border-color: #b7dcd8;

            box-shadow:
                0 18px 35px
                rgba(23, 68, 79, .12);
        }


        /* IMAGE */

        .card-image {
            position: relative;

            height: 145px;

            overflow: hidden;

            background: #e7f5f3;
        }

        .card-image img {
            width: 100%;
            height: 100%;

            display: block;

            object-fit: cover;

            transition: transform .35s ease;
        }

        .card:hover .card-image img {
            transform: scale(1.05);
        }


        /* ICON */

        .service-icon {
            position: absolute;

            left: 14px;
            top: 14px;

            width: 42px;
            height: 42px;

            display: grid;
            place-items: center;

            border-radius: 12px;

            background: var(--teal);

            color: #fff;

            font-size: 22px;

            box-shadow:
                0 7px 18px
                rgba(13, 139, 136, .22);
        }


        /* CARD CONTENT */

        .card-content {
            padding: 17px 17px 19px;

            text-align: center;
        }

        .card h2 {
            margin: 0 0 5px;

            color: var(--dark);

            font:
                800 16px
                'Manrope',
                sans-serif;

            line-height: 1.3;
        }

        .myanmar {
            min-height: 20px;

            margin: 0 0 8px;

            color: var(--teal);

            font-size: 12px;

            font-weight: 700;
        }

        .card-description {
            margin: 0;

            color: var(--muted);

            font-size: 12.5px;

            line-height: 1.6;
        }


        /* ==================================================
           EMPTY
        ================================================== */

        .empty {
            grid-column: 1 / -1;

            padding: 50px 25px;

            border: 1px dashed #bcd7d3;

            border-radius: 18px;

            background: #fff;

            color: var(--muted);

            text-align: center;
        }


        /* ==================================================
           APPOINTMENT BANNER
        ================================================== */

        .appointment-box {
            position: relative;

            overflow: hidden;

            margin-top: 36px;

            min-height: 125px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 25px;

            padding: 25px 35px;

            background:
                linear-gradient(
                    100deg,
                    #e9f8f7,
                    #f7fcfc
                );

            border: 1px solid #d7ece9;

            border-radius: 20px;
        }

        .appointment-box::before {
            content: "+";

            position: absolute;

            left: 30px;
            bottom: -25px;

            color: #d7efed;

            font-size: 100px;

            font-weight: 700;
        }

        .appointment-left {
            position: relative;
            z-index: 1;

            display: flex;

            align-items: center;

            gap: 18px;
        }

        .appointment-icon {
            width: 65px;
            height: 65px;

            flex: 0 0 auto;

            display: grid;
            place-items: center;

            border-radius: 50%;

            background: #d9f1ef;

            color: var(--teal);

            font-size: 31px;
        }

        .appointment-text h3 {
            margin: 0 0 5px;

            color: var(--dark);

            font:
                800 22px
                'Manrope',
                sans-serif;
        }

        .appointment-text p {
            margin: 0;

            color: var(--muted);

            font-size: 13px;

            line-height: 1.5;
        }

        .appointment-btn {
            position: relative;
            z-index: 2;

            flex: 0 0 auto;

            display: inline-flex;

            align-items: center;

            gap: 8px;

            padding: 12px 20px;

            border-radius: 10px;

            background: var(--teal);

            color: #fff;

            text-decoration: none;

            font-size: 13px;

            font-weight: 700;

            transition: .25s;
        }

        .appointment-btn:hover {
            background: var(--teal-dark);

            transform: translateY(-2px);
        }


        /* ==================================================
           RESPONSIVE
        ================================================== */

        @media (max-width: 1050px) {

            .services {
                grid-template-columns:
                    repeat(3, minmax(0, 1fr));
            }

            .hero-inner {
                padding-left: 25px;
                padding-right: 25px;
            }

        }


        @media (max-width: 850px) {

            /*
               Keep NAV BAR itself unchanged.
               Only hide navigation on smaller screens
               exactly like original CSS.
            */

            nav {
                display: none;
            }

            .nav-wrap {
                padding: 0 20px;
            }

            .hero-inner {
                grid-template-columns: 1fr;

                text-align: center;

                padding-top: 45px;
            }

            .hero-content {
                display: flex;

                flex-direction: column;

                align-items: center;
            }

            .hero-image-wrap {
                height: 270px;
            }

            .hero-image {
                height: 270px;
            }

            .hero-circle {
                right: 50%;
                transform: translateX(50%);
            }

            .services {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .appointment-box {
                flex-direction: column;

                align-items: flex-start;
            }

        }


        @media (max-width: 560px) {

            header {
                height: 65px;
            }

            .nav-wrap {
                padding: 0 18px;
            }

            .logo {
                font-size: 17px;
            }

            .profile {
                padding: 9px 11px;

                font-size: 12px;
            }

            .hero {
                min-height: auto;
            }

            .hero-inner {
                min-height: auto;

                padding:
                    45px 20px
                    35px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero-description {
                font-size: 14px;
            }

            .hero-buttons {
                flex-direction: column;

                width: 100%;
            }

            .hero-btn {
                width: 100%;
            }

            .hero-image-wrap {
                height: 230px;
            }

            .hero-image {
                height: 230px;
            }

            .hero-circle {
                width: 200px;
                height: 200px;
            }

            .services-section {
                padding:
                    35px 18px
                    45px;
            }

            .services {
                grid-template-columns: 1fr;

                gap: 17px;
            }

            .card-image {
                height: 170px;
            }

            .appointment-box {
                padding: 23px;

                text-align: center;

                align-items: center;
            }

            .appointment-left {
                flex-direction: column;
            }

            .appointment-text h3 {
                font-size: 19px;
            }

            .appointment-btn {
                width: 100%;

                justify-content: center;
            }

        }

    </style>

    <!-- Keep your existing theme file -->
    <link rel="stylesheet" href="clinic-theme.css">

</head>


<body>


<!-- =====================================================
     NAV BAR
     EXACTLY SAME AS YOUR ORIGINAL CODE
===================================================== -->

<header>
    <div class="nav-wrap">

        <div class="logo">
            <i class='bx bxs-plus-circle'></i>
            ClinicCare
        </div>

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
                    <a href="Doctorhome.php">
                        Doctors
                    </a>
                </li>

                <li>
                    <a class="active" href="contant.php">
                        Contact
                    </a>
                </li>

            </ul>
        </nav>

        <a href="form.php" class="profile">
            <i class="bx bx-log-in"></i>
            Login
        </a>

    </div>
</header>


<!-- =====================================================
     HERO
===================================================== -->

<section class="hero">

    <div class="hero-inner">

        <div class="hero-content">

            <p class="eyebrow">
                Complete care, close to you
            </p>

            <h1>
                Our Health
                <span>Services</span>
            </h1>

            <p class="hero-description">
                Explore the services our experienced clinic team
                provides to support every stage of your health journey.
                We are here to help you stay healthy and receive
                quality medical care.
            </p>

            <div class="hero-buttons">

                <a href="form.php" class="hero-btn primary">
                    <i class="bx bx-calendar-check"></i>
                    Book Appointment
                </a>

                <a href="Doctorhome.php" class="hero-btn secondary">
                    <i class="bx bx-info-circle"></i>
                    Learn More
                </a>

            </div>

        </div>


        <div class="hero-image-wrap">

            <div class="hero-circle"></div>

            <!-- Existing project image -->
            <img
                src="img/hero2.png"
                alt="ClinicCare Medical Team"
                class="hero-image"
            >

        </div>

    </div>

</section>


<!-- =====================================================
     SERVICES
===================================================== -->

<section class="services-section">


    <div class="section-heading">

        <small>
            What We Provide
        </small>

        <h2>
            Quality Healthcare Services
        </h2>

        <p>
            Professional healthcare services designed to
            support your health, treatment and wellbeing.
        </p>

    </div>


    <main class="services">


        <?php if ($result && $result->num_rows > 0): ?>


            <?php while ($row = $result->fetch_assoc()): ?>


                <article class="card">


                    <!-- SERVICE IMAGE -->

                    <div class="card-image">

                        <img
                            src="<?= htmlspecialchars(
                                $row['image'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            alt="<?= htmlspecialchars(
                                $row['Eng_title'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                        >


                        <!-- Boxicon -->
                        <div class="service-icon">

                            <i class="bx bx-plus-medical"></i>

                        </div>

                    </div>


                    <!-- SERVICE CONTENT -->

                    <div class="card-content">

                        <h2>
                            <?= htmlspecialchars(
                                $row['Eng_title'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </h2>


                        <p class="myanmar">

                            <?= htmlspecialchars(
                                $row['Myanmar_title'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </p>


                        <p class="card-description">

                            <?= htmlspecialchars(
                                $row['Description'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </p>

                    </div>


                </article>


            <?php endwhile; ?>


        <?php else: ?>


            <p class="empty">
                No services are available right now.
            </p>


        <?php endif; ?>


    </main>


    <!-- =================================================
         APPOINTMENT BANNER
    ================================================= -->

    <div class="appointment-box">


        <div class="appointment-left">

            <div class="appointment-icon">

                <i class="bx bx-calendar-check"></i>

            </div>


            <div class="appointment-text">

                <h3>
                    Take care of your health today
                </h3>

                <p>
                    Book an appointment with our specialists
                    and get the care you deserve.
                </p>

            </div>

        </div>


        <a href="form.php" class="appointment-btn">

            <i class="bx bx-calendar-check"></i>

            Book Appointment

        </a>


    </div>


</section>


<?php
$conn->close();
?>


</body>
</html>
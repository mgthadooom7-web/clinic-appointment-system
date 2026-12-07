<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ClinicCare - Hospital Management Website</title>

    <!-- Boxicons -->
    <link rel="stylesheet"
          href="https://unpkg.com/boxicons/css/boxicons.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap"
          rel="stylesheet">

    <style>

        /* =========================================================
           GLOBAL
        ========================================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #ffffff;
            color: #123448;
            font-family: 'DM Sans', sans-serif;
            overflow-x: hidden;
        }

        :root {
            --ink: #123448;
            --dark: #0d3047;
            --muted: #69808d;

            --teal: #0d9996;
            --teal-dark: #06716f;

            --blue: #2387dc;
            --green: #28a66a;

            --mist: #f3fbfa;
            --soft-teal: #e7f7f5;
            --soft-blue: #edf6ff;
            --soft-green: #edf9f3;

            --line: #dce9e7;

            --white: #ffffff;

            --shadow:
                0 10px 30px rgba(18, 52, 72, .08);

            --shadow-hover:
                0 18px 40px rgba(18, 52, 72, .13);
        }

        a {
            text-decoration: none;
        }

        img {
            max-width: 100%;
            display: block;
        }


        /* =========================================================
           NAVBAR
           SAME NAVBAR
        ========================================================= */

        header {
            height: 76px;
            position: sticky;
            top: 0;
            z-index: 1000;

            display: flex;
            align-items: center;

            background: rgba(255,255,255,.96);

            border-bottom:
                1px solid rgba(18,52,72,.08);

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

            font:
                800 20px 'Manrope',
                sans-serif;

            color: var(--ink);

            white-space: nowrap;
        }

        .logo i {
            width: 34px;
            height: 34px;

            display: grid;
            place-items: center;

            background: var(--teal);
            color: white;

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
            position: relative;

            color: #55707c;

            text-decoration: none;

            font-size: 17px;
            font-weight: 700;

            transition: .25s;
        }

        nav a:hover,
        nav a.active {
            color: var(--teal);
        }

        nav a.active::after {
            content: "";

            position: absolute;

            left: 50%;
            bottom: -8px;

            width: 4px;
            height: 4px;

            transform: translateX(-50%);

            background: var(--teal);

            border-radius: 50%;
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

            transition: .25s;
        }

        .profile:hover {
            background: var(--teal);
            color: white;
        }


        /* =========================================================
           HERO
        ========================================================= */

        .main-home {
            position: relative;

            min-height: 330px;

            overflow: hidden;

            background:
                linear-gradient(
                    90deg,
                    #effaf9 0%,
                    #f5fbfc 48%,
                    #e5f7f7 100%
                );
        }

        .main-home::before {
            content: "";

            position: absolute;

            width: 520px;
            height: 520px;

            left: -300px;
            top: -110px;

            border-radius: 50%;

            background: rgba(14,153,150,.08);
        }

        .main-home::after {
            content: "";

            position: absolute;

            width: 460px;
            height: 170px;

            right: -80px;
            bottom: -90px;

            border-radius: 50%;

            background: rgba(14,153,150,.25);

            transform: rotate(-10deg);
        }

        .home {
            position: relative;
            z-index: 2;

            width: min(1200px, 100%);

            min-height: 330px;

            margin: auto;

            padding: 45px 32px;

            display: grid;

            grid-template-columns:
                .95fr
                1.05fr;

            align-items: center;

            gap: 30px;
        }

        .home-left-content {
            position: relative;
            z-index: 3;
        }

        .hero-label {
            display: inline-flex;

            align-items: center;

            padding: 7px 13px;

            margin-bottom: 12px;

            border-radius: 20px;

            background: #e7f7f5;

            border: 1px solid #d1efeb;

            color: var(--teal);

            font-size: 11px;
            font-weight: 800;

            letter-spacing: .04em;

            text-transform: uppercase;
        }

        .home-left-content h1 {
            margin: 0 0 4px;

            font:
                800 clamp(30px, 4vw, 47px)/1.08
                'Manrope',
                sans-serif;

            color: var(--ink);

            letter-spacing: -.04em;
        }

        .home-left-content h2 {
            margin: 0 0 13px;

            font:
                800 clamp(29px, 4vw, 45px)/1.08
                'Manrope',
                sans-serif;

            color: var(--teal);

            letter-spacing: -.04em;
        }

        .lorem {
            max-width: 520px;

            margin-bottom: 20px;

            color: #536d7a;

            font-size: 14px;

            line-height: 1.7;
        }

        .home-btn {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .hero-btn {
            display: inline-flex;

            align-items: center;
            justify-content: center;

            gap: 8px;

            padding: 10px 16px;

            border-radius: 8px;

            font-size: 12px;
            font-weight: 700;

            transition: .25s;
        }

        .hero-btn.primary {
            background: var(--teal);
            color: white;

            box-shadow:
                0 8px 18px rgba(13,153,150,.22);
        }

        .hero-btn.primary:hover {
            background: var(--teal-dark);
            transform: translateY(-2px);
        }

        .hero-btn.secondary {
            background: white;

            color: var(--teal);

            border: 1px solid var(--teal);
        }

        .hero-btn.secondary:hover {
            background: var(--soft-teal);
        }

        .home-right-content {
            height: 100%;

            display: flex;
            align-items: flex-end;
            justify-content: flex-end;
        }

        .home-right-content img {
            width: 100%;
            max-width: 570px;

            height: 300px;

            object-fit: cover;

            object-position: center;

            border-radius: 0 0 80px 100px;

            filter: saturate(.95);
        }


        /* =========================================================
           FEATURE CARDS
        ========================================================= */

        .feature-section {
            width: min(1120px, 100%);

            margin: -1px auto 0;

            padding: 20px 24px 25px;

            position: relative;

            z-index: 5;
        }

        .feature-grid {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 15px;
        }

        .feature-card {
            display: flex;

            align-items: center;

            gap: 14px;

            min-height: 82px;

            padding: 15px;

            background: white;

            border:
                1px solid #edf1f2;

            border-radius: 13px;

            box-shadow: var(--shadow);

            transition: .25s;
        }

        .feature-card:hover {
            transform: translateY(-4px);

            box-shadow: var(--shadow-hover);
        }

        .feature-icon {
            width: 46px;
            height: 46px;

            flex: 0 0 46px;

            display: grid;
            place-items: center;

            border-radius: 12px;

            font-size: 25px;
        }

        .feature-card:nth-child(1) .feature-icon {
            background: #e5f7f5;
            color: var(--teal);
        }

        .feature-card:nth-child(2) .feature-icon {
            background: #edf5ff;
            color: var(--blue);
        }

        .feature-card:nth-child(3) .feature-icon {
            background: #edf9f3;
            color: var(--green);
        }

        .feature-card h3 {
            margin-bottom: 4px;

            font:
                800 14px
                'Manrope',
                sans-serif;

            color: var(--ink);
        }

        .feature-card p {
            color: var(--muted);

            font-size: 11px;

            line-height: 1.45;
        }


        /* =========================================================
           HEALTH INFORMATION
        ========================================================= */

        .technology {
            width: min(1120px, 100%);

            margin: auto;

            padding: 0 24px 28px;
        }

        .main-technology {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 15px;
        }

        .inner-technology {
            position: relative;

            overflow: hidden;

            min-height: 265px;

            padding: 20px 18px;

            border-radius: 15px;

            border: 1px solid transparent;

            transition: .25s;
        }

        .inner-technology:nth-child(1) {
            background: linear-gradient(
                145deg,
                #f1fbfa,
                #e8f8f6
            );

            border-color: #e0f0ee;
        }

        .inner-technology:nth-child(2) {
            background: linear-gradient(
                145deg,
                #f2f8ff,
                #eaf4ff
            );

            border-color: #e0ebf7;
        }

        .inner-technology:nth-child(3) {
            background: linear-gradient(
                145deg,
                #f2faf6,
                #eaf7f0
            );

            border-color: #e2eee7;
        }

        .inner-technology:hover {
            transform: translateY(-4px);

            box-shadow:
                0 12px 30px rgba(18,52,72,.08);
        }

        .tech-icon {
            width: 48px;
            height: 48px;

            display: grid;
            place-items: center;

            margin-bottom: 12px;

            border-radius: 50%;

            color: white;

            font-size: 24px;
        }

        .inner-technology:nth-child(1) .tech-icon {
            background: var(--teal);
        }

        .inner-technology:nth-child(2) .tech-icon {
            background: var(--blue);
        }

        .inner-technology:nth-child(3) .tech-icon {
            background: var(--green);
        }

        .inner-technology h2 {
            margin-bottom: 12px;

            font:
                800 16px/1.2
                'Manrope',
                sans-serif;

            color: var(--ink);
        }

        .inner-technology p {
            color: #526b78;

            font-size: 12px;

            line-height: 1.55;
        }

        .inner-technology p b {
            color: var(--ink);
        }


        /* =========================================================
           ABOUT
        ========================================================= */

        .main-about {
            width: min(1120px, 100%);

            margin: auto;

            padding: 5px 24px 30px;
        }

        .inner-main-about {
            display: grid;

            grid-template-columns:
                1fr 1fr;

            gap: 40px;

            align-items: center;
        }

        .about-inner-content-left {
            position: relative;
        }

        .about-inner-content-left::before {
            content: "";

            position: absolute;

            left: -12px;
            bottom: -10px;

            width: 65px;
            height: 65px;

            border-radius: 50%;

            background: rgba(13,153,150,.08);

            z-index: -1;
        }

        .about-inner-content-left img {
            width: 100%;

            height: 250px;

            object-fit: cover;

            border-radius: 15px;

            box-shadow:
                0 14px 35px rgba(18,52,72,.10);
        }

        .about-right-content {
            padding-right: 5px;
        }

        .about-tag {
            display: inline-flex;

            padding: 5px 11px;

            margin-bottom: 9px;

            border-radius: 20px;

            background: #e7f7f5;

            color: var(--teal);

            font-size: 10px;
            font-weight: 800;

            letter-spacing: .06em;

            text-transform: uppercase;
        }

        .about-right-content h2 {
            margin-bottom: 13px;

            font:
                800 clamp(22px, 3vw, 30px)/1.12
                'Manrope',
                sans-serif;

            color: var(--ink);

            letter-spacing: -.035em;
        }

        .about-right-content p {
            margin-bottom: 11px;

            color: #5e7480;

            font-size: 12px;

            line-height: 1.65;
        }

        .about-button {
            display: inline-flex;

            align-items: center;

            gap: 8px;

            margin-top: 3px;

            padding: 9px 13px;

            border-radius: 8px;

            background: var(--teal);

            color: white;

            font-size: 11px;
            font-weight: 700;

            transition: .25s;
        }

        .about-button:hover {
            background: var(--teal-dark);

            transform: translateY(-2px);
        }


        /* =========================================================
           SECTION TITLE
        ========================================================= */

        .section-title {
            text-align: center;

            margin-bottom: 17px;
        }

        .section-title h2 {
            display: inline-block;

            position: relative;

            font:
                800 25px
                'Manrope',
                sans-serif;

            color: var(--ink);
        }

        .section-title h2::after {
            content: "";

            position: absolute;

            left: 50%;
            bottom: -7px;

            width: 40px;
            height: 3px;

            transform: translateX(-50%);

            background: var(--teal);

            border-radius: 5px;
        }


        /* =========================================================
           SERVICES
        ========================================================= */

        .our-service {
            width: min(1200px, 100%);

            margin: auto;

            padding: 5px 24px 30px;
        }

        .main-services {
            display: grid;

            grid-template-columns:
                repeat(6, 1fr);

            gap: 10px;
        }

        .inner-services {
            min-height: 135px;

            padding: 16px 10px;

            text-align: center;

            background: white;

            border:
                1px solid #edf1f2;

            border-radius: 11px;

            box-shadow:
                0 7px 20px rgba(18,52,72,.045);

            transition: .25s;
        }

        .inner-services:hover {
            transform: translateY(-5px);

            border-color: #cbe8e5;

            box-shadow:
                0 15px 30px rgba(18,52,72,.09);
        }

        .service-icon {
            width: 43px;
            height: 43px;

            margin: 0 auto 9px;

            display: grid;
            place-items: center;

            color: var(--teal);

            font-size: 27px;
        }

        .inner-services h3 {
            margin-bottom: 7px;

            font:
                800 12px
                'Manrope',
                sans-serif;

            color: var(--ink);
        }

        .inner-services p {
            color: var(--muted);

            font-size: 10px;

            line-height: 1.45;
        }


        /* =========================================================
           REVIEWS
        ========================================================= */

        .main-review {
            width: 100%;

            margin-top: 2px;

            padding: 18px 24px 20px;

            background:
                linear-gradient(
                    180deg,
                    #f0faf9,
                    #eaf7f6
                );
        }

        .review-container {
            width: min(1050px, 100%);

            margin: auto;
        }

        .review-heading {
            text-align: center;

            margin-bottom: 14px;
        }

        .review-heading h2 {
            font:
                800 23px
                'Manrope',
                sans-serif;

            color: var(--ink);
        }

        .review-heading span {
            color: var(--teal);
        }

        .main-inner-review {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 14px;
        }

        .review-box {
            position: relative;

            min-height: 130px;

            padding: 16px;

            background: white;

            border-radius: 12px;

            box-shadow:
                0 7px 20px rgba(18,52,72,.06);
        }

        .quote-icon {
            color: var(--teal);

            font-size: 25px;

            margin-bottom: 2px;
        }

        .review-box p {
            color: #506a77;

            font-size: 11px;

            line-height: 1.5;
        }

        .review-bottom {
            display: flex;

            align-items: center;
            justify-content: space-between;

            margin-top: 9px;
        }

        .review-name {
            font-weight: 800;

            font-size: 11px;

            color: var(--ink);
        }

        .review-stars {
            display: flex;

            gap: 2px;

            color: var(--teal);

            font-size: 13px;
        }


        /* =========================================================
           FOOTER
        ========================================================= */

        .main-footer {
            background:
                linear-gradient(
                    135deg,
                    #087f80,
                    #087b82
                );

            color: white;

            padding: 28px 24px 15px;
        }

        .footer-inner {
            width: min(1120px, 100%);

            margin: auto;

            display: grid;

            grid-template-columns:
                1fr 1fr 1.2fr;

            gap: 50px;
        }

        .footer-content h1 {
            margin-bottom: 10px;

            font:
                800 15px
                'Manrope',
                sans-serif;
        }

        .footer-content .link {
            display: flex;

            flex-direction: column;

            gap: 6px;
        }

        .footer-content .link a {
            display: flex;

            align-items: center;

            gap: 6px;

            color: rgba(255,255,255,.88);

            font-size: 11px;

            transition: .2s;
        }

        .footer-content .link a:hover {
            color: white;

            transform: translateX(3px);
        }

        .footer-social {
            display: flex !important;

            flex-direction: row !important;

            gap: 9px !important;
        }

        .footer-social a {
            width: 34px;
            height: 34px;

            display: grid !important;
            place-items: center;

            border:
                1px solid rgba(255,255,255,.7);

            border-radius: 50%;

            font-size: 18px !important;
        }

        .footer-social a:hover {
            background: white;

            color: var(--teal) !important;
        }

        .footer-contact a {
            line-height: 1.4;
        }

        .footer-bottom {
            width: min(1120px, 100%);

            margin: 20px auto 0;

            padding-top: 12px;

            border-top:
                1px solid rgba(255,255,255,.15);

            text-align: center;

            color: rgba(255,255,255,.75);

            font-size: 10px;
        }


        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 950px) {

            .home {
                grid-template-columns: 1fr 1fr;
            }

            .main-services {
                grid-template-columns:
                    repeat(3, 1fr);
            }

            .inner-main-about {
                gap: 25px;
            }
        }


        @media (max-width: 800px) {

            nav {
                display: none;
            }

            .nav-wrap {
                padding: 0 20px;
            }

            .home {
                grid-template-columns: 1fr;

                padding: 35px 25px;
            }

            .home-right-content {
                display: none;
            }

            .feature-grid,
            .main-technology {
                grid-template-columns: 1fr;
            }

            .inner-main-about {
                grid-template-columns: 1fr;
            }

            .about-inner-content-left img {
                height: 260px;
            }

            .main-inner-review {
                grid-template-columns: 1fr;
            }

            .footer-inner {
                grid-template-columns:
                    1fr 1fr;
            }
        }


        @media (max-width: 550px) {

            header {
                height: 65px;
            }

            .nav-wrap {
                padding: 0 16px;
            }

            .logo {
                font-size: 17px;
            }

            .logo i {
                width: 32px;
                height: 32px;

                font-size: 18px;
            }

            .profile {
                padding: 8px 10px;

                font-size: 11px;
            }

            .home {
                padding: 30px 18px;
            }

            .home-left-content h1 {
                font-size: 30px;
            }

            .home-left-content h2 {
                font-size: 29px;
            }

            .feature-section,
            .technology,
            .main-about,
            .our-service {
                padding-left: 18px;
                padding-right: 18px;
            }

            .main-services {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .footer-inner {
                grid-template-columns: 1fr;

                gap: 25px;
            }

            .footer-content h1 {
                font-size: 14px;
            }
        }

    </style>
</head>


<body>


    <!-- <header>
        
        <div class="logo"><img src="images/logo3.png" alt=""></div>

        <nav class="navbar">
            <a href="#Home">Home</a>
            <a href="#Home">About</a>
            <a href="#Home">Service</a>
            <a href="#Home">Gallery</a>
            <a href="#Home">Blog</a>
            <a href="#Home">Contact</a>
        </nav>

        <div class="right-icons">
            <div id="menu-bars" class="fas fa-bars"></div>
            <div class="btn">Make Appointment</div>
        </div>

    </header> -->



   <link rel="stylesheet" href="https://unpkg.com/boxicons/css/boxicons.min.css">
    <!-- <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap');
        :root{--ink:#123448;--muted:#69808d;--teal:#0d8b88;--teal-dark:#06716f;--mist:#f2f8f7;--line:#dce9e7}*{box-sizing:border-box}body{margin:0;background:var(--mist);color:var(--ink);font-family:'DM Sans',sans-serif}header{height:76px;position:sticky;top:0;z-index:10;display:flex;align-items:center;background:rgba(255,255,255,.94);border-bottom:1px solid rgba(18,52,72,.08);backdrop-filter:blur(14px)}.nav-wrap{width:min(1340px,100%);margin:auto;padding:0 32px;display:flex;align-items:center;justify-content:space-between;gap:26px}.logo{display:flex;align-items:center;gap:10px;font:800 20px 'Manrope',sans-serif}.logo i{width:34px;height:34px;display:grid;place-items:center;background:var(--teal);color:#fff;border-radius:11px;font-size:20px}nav ul{display:flex;gap:28px;padding:0;margin:0;list-style:none}nav a{color:#55707c;text-decoration:none;font-size:14px;font-weight:700}nav a:hover,nav a.active{color:var(--teal)}.profile{display:inline-flex;align-items:center;gap:7px;padding:10px 15px;border-radius:10px;background:#e7f5f3;color:var(--teal-dark);font-size:14px;font-weight:700;text-decoration:none}.contact-section{width:min(1180px,100%);margin:auto;padding:65px 32px;display:grid;grid-template-columns:1.05fr .95fr;gap:50px;align-items:center}.eyebrow{margin:0 0 10px;color:var(--teal);font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase}.intro h1{margin:0;font:800 clamp(31px,4vw,48px)/1.12 'Manrope',sans-serif;letter-spacing:-.05em}.intro>p:not(.eyebrow){margin:18px 0 28px;color:var(--muted);font-size:16px;line-height:1.7}.clinic-image{width:100%;height:255px;object-fit:cover;border-radius:20px;box-shadow:0 18px 36px rgba(23,68,79,.13)}.image-caption{display:flex;align-items:center;gap:8px;margin:12px 4px 0;color:var(--muted);font-size:13px;font-weight:600}.image-caption i{color:var(--teal);font-size:17px}.contact-list{display:grid;gap:14px}.info-box{display:flex;align-items:center;gap:15px;padding:18px;background:#fff;border:1px solid var(--line);border-radius:15px;box-shadow:0 7px 18px rgba(23,68,79,.045);cursor:pointer;transition:.2s}.info-box:hover{transform:translateX(5px);border-color:#a9d5d0}.info-box>i{width:42px;height:42px;display:grid;place-items:center;flex:0 0 auto;border-radius:12px;background:#e7f5f3;color:var(--teal);font-size:21px}.info-box h3{margin:0 0 3px;font:800 15px 'Manrope',sans-serif}.info-box p{margin:0;color:var(--muted);font-size:13px;line-height:1.4}.hint{margin:14px 2px 0;color:var(--muted);font-size:12px}@media(max-width:850px){nav{display:none}.contact-section{grid-template-columns:1fr;padding:40px 20px;gap:32px}.nav-wrap{padding:0 20px}}@media(max-width:500px){header{height:65px}.nav-wrap{padding:0 18px}.logo{font-size:17px}.profile{padding:9px 11px;font-size:12px}.clinic-image{height:200px}}
    
    
    
    </style>
    <link rel="stylesheet" href="clinic-theme.css"> -->
</head>
<body>
<header><div class="nav-wrap"><div class="logo"><i class='bx bxs-plus-circle'></i> ClinicCare</div><nav><ul><li><a href="home1.php">Home</a></li><li><a href="user22.php">HealthInfo</a></li><li><a href="Doctorhome1.php">Doctors</a></li><li><a href="index1.php">Appointment</a></li><li><a class="active" href="contant1.php">Contact</a></li></ul></nav><a href="profile.php" class="profile"><i class='bx bx-user-circle'></i> Profile</a></div></header>

<<section class="main-home" id="home">

    <div class="home">

        <div class="home-left-content">

            <div class="hero-label">
                Welcome to Clinic Appointment System
            </div>

            <h1>
                We Take Care Our
            </h1>

            <h2>
                Patients Healths
            </h2>

            <p class="lorem">
                Your health is our priority. Get quality medical care,
                connect with trusted doctors and manage your appointments
                easily through ClinicCare.
            </p>

            <div class="home-btn">

                <a href="form1.php"
                   class="hero-btn primary">

                    <i class='bx bx-calendar-check'></i>

                    Book Appointment

                </a>

                <a href="user22.php"
                   class="hero-btn secondary">

                    <i class='bx bx-info-circle'></i>

                    Learn More

                </a>

            </div>

        </div>


        <div class="home-right-content">

            <img
                src="img/hero2.png"
                alt="ClinicCare Doctor">

        </div>

    </div>

</section>


<!-- =========================================================
     FEATURE CARDS
========================================================= -->

<section class="feature-section">

    <div class="feature-grid">

        <div class="feature-card">

            <div class="feature-icon">
                <i class='bx bx-heart'></i>
            </div>

            <div>
                <h3>Expert Doctors</h3>

                <p>
                    Our experienced doctors provide
                    the best care.
                </p>
            </div>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                <i class='bx bx-shield-quarter'></i>
            </div>

            <div>
                <h3>Trusted Care</h3>

                <p>
                    We are committed to providing
                    safe and effective treatment.
                </p>
            </div>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                <i class='bx bx-time-five'></i>
            </div>

            <div>
                <h3>24/7 Support</h3>

                <p>
                    We are always here to help
                    you anytime.
                </p>
            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     HEALTH INFORMATION
========================================================= -->

<section class="technology">

    <div class="main-technology">


        <!-- CARD 1 -->

        <div class="inner-technology">

            <div class="tech-icon">
                <i class='bx bx-heart-circle'></i>
            </div>

            <h2>
                A Good Way To Stay Healthy
            </h2>

            <p>
                Eat plenty of fruits, vegetables, and meat and fish,
                and limit your intake of fatty and sugary foods.
                Drink plenty of water every day.
                Exercise your body by walking, jogging, or doing
                your favorite sport for at least 30 minutes a day.
                Get 7 to 8 hours of sleep a day.
                In addition, meditation, yoga, or doing hobbies
                to reduce stress can also help.
                Avoid smoking and alcohol, and get regular
                health checkups.
            </p>

        </div>


        <!-- CARD 2 -->

        <div class="inner-technology">

            <div class="tech-icon">
                <i class='bx bx-capsule'></i>
            </div>

            <h2>
                Receive Treatment
            </h2>

            <p>

                <b>Medication</b>
                Take prescribed medicines as directed.

                <br><br>

                <b>Surgery</b>
                If necessary, undergo surgery under
                specialist supervision.

                <br><br>

                <b>Natural Remedies</b>
                Improve your diet and try natural
                healing methods if appropriate.

            </p>

        </div>


        <!-- CARD 3 -->

        <div class="inner-technology">

            <div class="tech-icon">
                <i class='bx bx-user-circle'></i>
            </div>

            <h2>
                Which Doctor Should I Consult?
            </h2>

            <p>
                Observe any symptoms you are experiencing.
                If you feel unwell, seek medical attention.
                Visit a nearby clinic or hospital.
                Clearly explain your symptoms to the doctor.
                The doctor may recommend tests such as blood
                tests, X-rays, or MRIs.
                Based on the results, the doctor will diagnose
                your condition.
            </p>

        </div>

    </div>

</section>


<!-- =========================================================
     ABOUT US
========================================================= -->

<section class="main-about">

    <div class="inner-main-about">


        <div class="about-inner-content-left">

            <img
                src="img/about1.png"
                alt="ClinicCare">

        </div>


        <div class="about-inner-content">

            <div class="about-right-content">

                <span class="about-tag">
                    About Us
                </span>

                <h2>
                    We're Setting Standards in
                    Research, What's More,
                    Clinical Care.
                </h2>

                <p>
                    We provide the most full medical services,
                    so every person could have the opportunity
                    to receive qualitative medical help.
                </p>

                <p>
                    Our Clinic has grown to provide a world class
                    facility for the treatment of tooth loss,
                    dental cosmetics and more advanced
                    restorative dentistry.
                </p>

                <a href="user2.php"
                   class="about-button">

                    Read More

                    <i class='bx bx-right-arrow-alt'></i>

                </a>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     SERVICES
========================================================= -->

<section class="our-service">

    <div class="section-title">

        <h2>
            Our <span style="color:#0d9996;">Services</span>
        </h2>

    </div>


    <div class="main-services">


        <!-- SERVICE 1 -->

        <div class="inner-services">

            <div class="service-icon">
                <i class='bx bx-plus-medical'></i>
            </div>

            <h3>
                General Checkup
            </h3>

            <p>
                Complete physical examinations
                and health screenings.
            </p>

        </div>


        <!-- SERVICE 2 -->

        <div class="inner-services">

            <div class="service-icon">
                <i class='bx bx-smile'></i>
            </div>

            <h3>
                Dental Care
            </h3>

            <p>
                Advanced dental treatments
                for stronger smiles.
            </p>

        </div>


        <!-- SERVICE 3 -->

        <div class="inner-services">

            <div class="service-icon">
                <i class='bx bx-heart'></i>
            </div>

            <h3>
                Cardiology
            </h3>

            <p>
                Expert care for heart
                and vascular health.
            </p>

        </div>


        <!-- SERVICE 4 -->

        <div class="inner-services">

            <div class="service-icon">
                <i class='bx bx-brain'></i>
            </div>

            <h3>
                Neurology
            </h3>

            <p>
                Diagnosis and treatment
                for nervous system disorders.
            </p>

        </div>


        <!-- SERVICE 5 -->

        <div class="inner-services">

            <div class="service-icon">
                <i class='bx bx-test-tube'></i>
            </div>

            <h3>
                Laboratory Test
            </h3>

            <p>
                Accurate lab tests for
                proper health assessment.
            </p>

        </div>


        <!-- SERVICE 6 -->

        <div class="inner-services">

            <div class="service-icon">
                <i class='bx bx-first-aid'></i>
            </div>

            <h3>
                Emergency Care
            </h3>

            <p>
                24/7 emergency support
                when you need it most.
            </p>

        </div>

    </div>

</section>


<!-- =========================================================
     REVIEWS
========================================================= -->

<section class="main-review">

    <div class="review-container">

        <div class="review-heading">

            <h2>
                What Our
                <span>Patients Say</span>
            </h2>

        </div>


        <div class="main-inner-review">


            <!-- REVIEW 1 -->

            <div class="review-box">

                <div class="quote-icon">
                    <i class='bx bxs-quote-left'></i>
                </div>

                <p>
                    The doctors are very professional and
                    the staff is friendly. I had a great
                    experience!
                </p>

                <div class="review-bottom">

                    <span class="review-name">
                        Lara John
                    </span>

                    <div class="review-stars">

                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bx-star'></i>

                    </div>

                </div>

            </div>


            <!-- REVIEW 2 -->

            <div class="review-box">

                <div class="quote-icon">
                    <i class='bx bxs-quote-left'></i>
                </div>

                <p>
                    Booking appointments is so easy
                    and convenient. Highly recommend
                    ClinicCare!
                </p>

                <div class="review-bottom">

                    <span class="review-name">
                        Lara John
                    </span>

                    <div class="review-stars">

                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bx-star'></i>

                    </div>

                </div>

            </div>


            <!-- REVIEW 3 -->

            <div class="review-box">

                <div class="quote-icon">
                    <i class='bx bxs-quote-left'></i>
                </div>

                <p>
                    Excellent medical care and clean
                    environment. I trust ClinicCare
                    for my family's health.
                </p>

                <div class="review-bottom">

                    <span class="review-name">
                        Lara John
                    </span>

                    <div class="review-stars">

                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bxs-star'></i>
                        <i class='bx bx-star'></i>

                    </div>

                </div>

            </div>


        </div>

    </div>

</section>


<!-- =========================================================
     FOOTER
========================================================= -->

<footer class="main-footer">

    <div class="footer-inner">


        <!-- QUICK LINKS -->

        <div class="footer-content">

            <h1>
                Quick Links
            </h1>

            <div class="link">

                <a href="hom.php">
                    Home
                    <i class='bx bx-chevron-right'></i>
                </a>

                <a href="user2.php">
                    Services
                    <i class='bx bx-chevron-right'></i>
                </a>

                <a href="Doctorhome.php">
                    Doctors
                    <i class='bx bx-chevron-right'></i>
                </a>

                <a href="contant.php">
                    Contact
                    <i class='bx bx-chevron-right'></i>
                </a>

            </div>

        </div>


        <!-- FOLLOW US -->

        <div class="footer-content">

            <h1>
                Follow Us
            </h1>

            <div class="link footer-social">

                <a href="https://facebook.com"
                   target="_blank">

                    <i class='bx bxl-facebook'></i>

                </a>

                <a href="https://instagram.com"
                   target="_blank">

                    <i class='bx bxl-instagram'></i>

                </a>

                <a href="https://twitter.com"
                   target="_blank">

                    <i class='bx bxl-twitter'></i>

                </a>

            </div>

        </div>


        <!-- CONTACT -->

        <div class="footer-content">

            <h1>
                Contact Us
            </h1>

            <div class="link footer-contact">

                <a href="tel:09445261373">

                    <i class='bx bx-phone'></i>

                    09445261373

                </a>

                <a href="mailto:info@gmail.com">

                    <i class='bx bx-envelope'></i>

                    info@gmail.com

                </a>

                <a>

                    <i class='bx bx-map'></i>

                    123 Clinic Street,
                    Myeik, Myanmar

                </a>

            </div>

        </div>


    </div>


    <div class="footer-bottom">

        © 2025 ClinicCare. All Rights Reserved.

    </div>

</footer>


<script src="script.js"></script>

</body>
</html>
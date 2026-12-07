<?php
$conn = new mysqli("localhost", "root", "", "project");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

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

<link rel="stylesheet"
      href="https://unpkg.com/boxicons/css/boxicons.min.css">

<style>

@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap');


/* =========================================================
   GLOBAL
========================================================= */

:root{
    --ink:#123b55;
    --dark:#123448;
    --muted:#668197;
    --blue:#1687c8;
    --blue-dark:#176da0;
    --teal:#159da1;
    --mist:#f4fbfd;
    --line:#dcecf3;
    --white:#ffffff;
}

*{
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
}

body{
    margin:0;
    background:var(--mist);
    color:var(--ink);
    font-family:'DM Sans',sans-serif;
}


/* =========================================================
   NAV BAR
   DO NOT CHANGE
========================================================= */

header{
    height:76px;
    position:sticky;
    top:0;
    z-index:20;
    display:flex;
    align-items:center;
    background:rgba(255,255,255,.96);
    border-bottom:1px solid rgba(18,52,72,.08);
    backdrop-filter:blur(14px);
}

.nav-wrap{
    width:min(1340px,100%);
    margin:auto;
    padding:0 32px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:26px;
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
    font:800 20px 'Manrope',sans-serif;
}

.logo i{
    width:34px;
    height:34px;
    display:grid;
    place-items:center;
    background:var(--blue);
    color:#fff;
    border-radius:11px;
    font-size:20px;
}

nav ul{
    display:flex;
    align-items:center;
    gap:64px;
    padding:0;
    margin:0;
    list-style:none;
}

nav a{
    color:#55707c;
    text-decoration:none;
    font-size:18px;
    line-height:1;
    font-weight:700;
    white-space:nowrap;
}

nav a:hover,
nav a.active{
    color:#176da0;
}

.profile{
    display:inline-flex;
    align-items:center;
    gap:7px;
    padding:10px 15px;
    border-radius:10px;
    background:#e7f5f3;
    color:var(--blue-dark);
    font-size:14px;
    font-weight:700;
    text-decoration:none;
}


/* =========================================================
   HERO
========================================================= */

.hero{
    position:relative;
    min-height:390px;
    overflow:hidden;
    display:grid;
    grid-template-columns:1fr 1fr;
    align-items:center;
    background:#f8fdff;
}


/* =========================================================
   HERO LEFT
========================================================= */

.hero-content{
    position:relative;
    z-index:3;
    width:min(570px,100%);
    margin-left:max(40px,calc((100vw - 1160px)/2));
    padding:55px 35px 55px 20px;
}


/* =========================================================
   EYEBROW
========================================================= */

.eyebrow{
    display:inline-flex;
    align-items:center;
    gap:8px;
    margin:0 0 20px;
    padding:8px 15px;

    border:1px solid #ccebef;
    border-radius:30px;

    background:#f2fcfd;
    color:#078b96;

    font-size:12px;
    font-weight:800;
    letter-spacing:.07em;
    text-transform:uppercase;
}

.eyebrow::before{
    content:'✚';

    width:25px;
    height:25px;

    display:grid;
    place-items:center;

    border-radius:50%;

    background:#d9f4f5;
    color:#078b96;

    font-size:13px;
}


/* =========================================================
   HERO TITLE
========================================================= */

.hero h1{
    margin:0;

    color:#123b55;

    font:800 clamp(38px,4.5vw,58px)/1.05
        'Manrope',sans-serif;

    letter-spacing:-.055em;
}

.hero h1::after{
    content:'';

    display:block;

    width:72px;
    height:5px;

    margin-top:24px;

    border-radius:10px;

    background:#19a5ad;
}


/* =========================================================
   HERO DESCRIPTION
========================================================= */

.hero-description{
    max-width:540px;

    margin:22px 0 0;

    color:#668197;

    font-size:16px;
    line-height:1.8;
}


/* =========================================================
   HERO IMAGE
========================================================= */

.hero-image{
    position:relative;
    height:390px;
    overflow:hidden;
}

.hero-image::before{
    content:'';

    position:absolute;

    z-index:2;

    left:-105px;
    top:-20px;

    width:220px;
    height:450px;

    background:#f8fdff;

    border-radius:50%;

    transform:rotate(16deg);
}

.hero-image::after{
    content:'';

    position:absolute;

    inset:0;

    background:
        linear-gradient(
            90deg,
            rgba(248,253,255,.10),
            rgba(255,255,255,0)
        );

    z-index:1;
}

.hero-image img{
    width:100%;
    height:100%;

    object-fit:cover;

    display:block;

    filter:saturate(.88) brightness(1.04);
}


/* =========================================================
   SERVICES SECTION
========================================================= */

.services-section{
    position:relative;

    padding:48px 20px 70px;

    background:
        radial-gradient(
            circle at 15% 20%,
            rgba(28,160,175,.05),
            transparent 30%
        ),
        #f4fbfd;
}

.services{
    width:min(1160px,100%);

    margin:auto;

    display:grid;

    grid-template-columns:repeat(2,1fr);

    gap:20px;
}


/* =========================================================
   SERVICE CARD
========================================================= */

.card{
    position:relative;

    min-height:245px;

    padding:22px 24px;

    display:grid;

    grid-template-columns:104px 1fr;

    column-gap:22px;

    background:rgba(255,255,255,.98);

    border:1px solid #dcecf3;

    border-radius:20px;

    box-shadow:
        0 8px 25px rgba(40,108,135,.055);

    overflow:hidden;

    transition:
        transform .25s ease,
        box-shadow .25s ease,
        border-color .25s ease;
}


/* Decorative circle */

.card::before{
    content:'';

    position:absolute;

    width:135px;
    height:135px;

    right:-72px;
    top:-72px;

    border-radius:50%;

    background:#effafd;
}


/* Hover */

.card:hover{
    transform:translateY(-4px);

    border-color:#b9dfea;

    box-shadow:
        0 16px 35px rgba(40,108,135,.10);
}


/* =========================================================
   CARD IMAGE
========================================================= */

.card-image-wrap{
    position:relative;

    z-index:2;

    width:104px;
    height:104px;

    overflow:hidden;

    border-radius:17px;

    background:#e8f7fb;

    box-shadow:
        0 6px 14px rgba(30,120,150,.07);
}

.card img{
    width:100%;
    height:100%;

    display:block;

    object-fit:cover;

    transition:transform .35s ease;
}

.card:hover img{
    transform:scale(1.05);
}


/* =========================================================
   CARD CONTENT
========================================================= */

.card-content{
    position:relative;

    z-index:3;

    min-width:0;

    padding-top:1px;
}


/* Title */

.card h2{
    margin:2px 0 5px;

    color:#153e57;

    font:800 19px/1.25
        'Manrope',sans-serif;

    letter-spacing:-.025em;
}


/* Myanmar title */

.myanmar{
    margin:0;

    color:#11939e;

    font-size:13px;

    line-height:1.45;

    font-weight:700;
}


/* =========================================================
   SMALL DIVIDER
========================================================= */

.card-line{
    width:38px;
    height:3px;

    margin:11px 0 12px;

    border-radius:10px;

    background:#19a5ad;
}


/* =========================================================
   BEAUTIFUL SMALL DESCRIPTION
========================================================= */

.card-description{
    position:relative;

    margin:0;

    padding:9px 11px 9px 13px;

    color:#6b8291;

    font-size:11.5px;

    font-weight:400;

    line-height:1.55;

    background:#f7fcfe;

    border:1px solid #e4f0f4;

    border-radius:9px;

    box-shadow:
        inset 0 1px 0 rgba(255,255,255,.9);

    word-break:break-word;

    overflow-wrap:anywhere;
}


/* Left accent */

.card-description::before{
    content:'';

    position:absolute;

    left:0;

    top:7px;

    bottom:7px;

    width:2px;

    border-radius:4px;

    background:#19a5ad;
}


/* =========================================================
   EMPTY
========================================================= */

.empty{
    grid-column:1/-1;

    padding:50px 25px;

    border:1px dashed #b9dce5;

    border-radius:20px;

    background:#fff;

    color:#668197;

    text-align:center;
}


/* =========================================================
   RESPONSIVE 1050px
========================================================= */

@media(max-width:1050px){

    .hero-content{
        margin-left:30px;
    }

    .services{
        grid-template-columns:1fr;

        width:min(760px,100%);
    }
}


/* =========================================================
   RESPONSIVE 850px
========================================================= */

@media(max-width:850px){

    nav{
        display:none;
    }

    .nav-wrap{
        padding:0 20px;
    }

    .hero{
        grid-template-columns:1fr;
    }

    .hero-content{
        width:min(700px,100%);

        margin:auto;

        padding:55px 25px 40px;

        text-align:center;
    }

    .hero-description{
        margin-left:auto;
        margin-right:auto;
    }

    .hero h1::after{
        margin-left:auto;
        margin-right:auto;
    }

    .hero-image{
        height:300px;
    }

    .hero-image::before{
        display:none;
    }

    .services-section{
        padding-top:35px;
    }
}


/* =========================================================
   RESPONSIVE 600px
========================================================= */

@media(max-width:600px){

    .services{
        width:100%;
    }

    .card{
        grid-template-columns:1fr;

        gap:16px;

        padding:22px;
    }

    .card-image-wrap{
        width:100px;
        height:100px;
    }

    .hero h1{
        font-size:38px;
    }

    .hero-description{
        font-size:14px;
    }

    .hero-image{
        height:250px;
    }

    .card-description{
        font-size:11.5px;

        line-height:1.55;

        padding:9px 11px 9px 13px;
    }
}


/* =========================================================
   RESPONSIVE 500px
========================================================= */

@media(max-width:500px){

    header{
        height:65px;
    }

    .nav-wrap{
        padding:0 18px;
    }

    .logo{
        font-size:17px;
    }

    .logo i{
        width:31px;
        height:31px;

        font-size:18px;
    }

    .profile{
        padding:9px 11px;

        font-size:12px;
    }

    .hero-content{
        padding:42px 18px 35px;
    }

    .hero h1{
        font-size:34px;
    }

    .eyebrow{
        font-size:10px;
    }

    .hero-image{
        height:220px;
    }

    .services-section{
        padding:25px 15px 55px;
    }

    .card-description{
        font-size:11px;

        line-height:1.5;
    }
}

</style>

<link rel="stylesheet" href="clinic-theme.css">

</head>

<body>


<!-- =========================================================
     NAV BAR
     UNCHANGED
========================================================= -->

<header>

    <div class="nav-wrap">

        <div class="logo">

            <i class='bx bxs-plus-circle'></i>

            ClinicCare

        </div>


        <nav>

            <ul>

                <li>
                    <a href="home1.php">Home</a>
                </li>

                <li>
                    <a href="user22.php">HealthInfo</a>
                </li>

                <li>
                    <a href="Doctorhome1.php">Doctors</a>
                </li>

                <li>
                    <a href="index1.php">Appointment</a>
                </li>

                <li>
                    <a class="active" href="contant1.php">Contact</a>
                </li>

            </ul>

        </nav>


        <a href="profile.php" class="profile">

            <i class='bx bx-user-circle'></i>

            Profile

        </a>

    </div>

</header>


<!-- =========================================================
     HERO
========================================================= -->

<section class="hero">

    <div class="hero-content">

        <p class="eyebrow">
            Complete care, close to you
        </p>

        <h1>
            Our health services
        </h1>

        <p class="hero-description">
            Explore the services our experienced clinic team provides
            to support every stage of your health journey.
        </p>

    </div>


    <div class="hero-image">

        <img
            src="img/contant.jpg"
            alt="ClinicCare clinic"
        >

    </div>

</section>


<!-- =========================================================
     SERVICES
========================================================= -->

<section class="services-section">

    <main class="services">

        <?php if($result && $result->num_rows > 0): ?>

            <?php while($row = $result->fetch_assoc()): ?>

                <article class="card">

                    <div class="card-image-wrap">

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

                    </div>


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


                        <div class="card-line"></div>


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


        <?php $conn->close(); ?>

    </main>

</section>


</body>
</html>
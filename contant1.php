<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact ClinicCare</title>
    <link rel="stylesheet" href="https://unpkg.com/boxicons/css/boxicons.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap');
        :root{--ink:#123448;--muted:#69808d;--teal:#0d8b88;--teal-dark:#06716f;--mist:#f2f8f7;--line:#dce9e7}*{box-sizing:border-box}body{margin:0;background:var(--mist);color:var(--ink);font-family:'DM Sans',sans-serif}header{height:76px;position:sticky;top:0;z-index:10;display:flex;align-items:center;background:rgba(255,255,255,.94);border-bottom:1px solid rgba(18,52,72,.08);backdrop-filter:blur(14px)}.nav-wrap{width:min(1340px,100%);margin:auto;padding:0 32px;display:flex;align-items:center;justify-content:space-between;gap:26px}.logo{display:flex;align-items:center;gap:10px;font:800 20px 'Manrope',sans-serif}.logo i{width:34px;height:34px;display:grid;place-items:center;background:var(--teal);color:#fff;border-radius:11px;font-size:20px}nav ul{display:flex;gap:28px;padding:0;margin:0;list-style:none}nav a{color:#55707c;text-decoration:none;font-size:14px;font-weight:700}nav a:hover,nav a.active{color:var(--teal)}.profile{display:inline-flex;align-items:center;gap:7px;padding:10px 15px;border-radius:10px;background:#e7f5f3;color:var(--teal-dark);font-size:14px;font-weight:700;text-decoration:none}.contact-section{width:min(1180px,100%);margin:auto;padding:65px 32px;display:grid;grid-template-columns:1.05fr .95fr;gap:50px;align-items:center}.eyebrow{margin:0 0 10px;color:var(--teal);font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase}.intro h1{margin:0;font:800 clamp(31px,4vw,48px)/1.12 'Manrope',sans-serif;letter-spacing:-.05em}.intro>p:not(.eyebrow){margin:18px 0 28px;color:var(--muted);font-size:16px;line-height:1.7}.clinic-image{width:100%;height:255px;object-fit:cover;border-radius:20px;box-shadow:0 18px 36px rgba(23,68,79,.13)}.image-caption{display:flex;align-items:center;gap:8px;margin:12px 4px 0;color:var(--muted);font-size:13px;font-weight:600}.image-caption i{color:var(--teal);font-size:17px}.contact-list{display:grid;gap:14px}.info-box{display:flex;align-items:center;gap:15px;padding:18px;background:#fff;border:1px solid var(--line);border-radius:15px;box-shadow:0 7px 18px rgba(23,68,79,.045);cursor:pointer;transition:.2s}.info-box:hover{transform:translateX(5px);border-color:#a9d5d0}.info-box>i{width:42px;height:42px;display:grid;place-items:center;flex:0 0 auto;border-radius:12px;background:#e7f5f3;color:var(--teal);font-size:21px}.info-box h3{margin:0 0 3px;font:800 15px 'Manrope',sans-serif}.info-box p{margin:0;color:var(--muted);font-size:13px;line-height:1.4}.hint{margin:14px 2px 0;color:var(--muted);font-size:12px}@media(max-width:850px){nav{display:none}.contact-section{grid-template-columns:1fr;padding:40px 20px;gap:32px}.nav-wrap{padding:0 20px}}@media(max-width:500px){header{height:65px}.nav-wrap{padding:0 18px}.logo{font-size:17px}.profile{padding:9px 11px;font-size:12px}.clinic-image{height:200px}}
   
   av ul{
    display:flex;
    align-items:center;
    gap:70px;
    padding:0;
    margin:0;
    list-style:none;
}

nav a{
    color:#55707c;
    text-decoration:none;
    font-size:17px;
    line-height:1;
    font-weight:700;
    white-space:nowrap;
}

nav a:hover,
nav a.active{
    color:#176da0;
}
   </style>
    <link rel="stylesheet" href="clinic-theme.css">
</head>
<body>
<header><div class="nav-wrap"><div class="logo"><i class='bx bxs-plus-circle'></i> ClinicCare</div><nav><ul><li><a href="home1.php">Home</a></li><li><a href="user22.php">HealthInfo</a></li><li><a href="Doctorhome1.php">Doctors</a></li><li><a href="index1.php">Appointment</a></li><li><a class="active" href="contant1.php">Contact</a></li></ul></nav><a href="profile.php" class="profile"><i class='bx bx-user-circle'></i> Profile</a></div></header>
<main class="contact-section"><section class="intro"><p class="eyebrow">We are here to help</p><h1>Care is only a message away.</h1><p>Get in touch with ClinicCare for appointments, questions, or support. Our friendly team is ready to help you take the next step toward better health.</p><img src="img/contant.jpg" alt="ClinicCare reception" class="clinic-image"><p class="image-caption"><i class='bx bx-heart'></i> Our clinic is always ready to serve you.</p></section><section><div class="contact-list"><article class="info-box" onclick="showAlert('Phone: 09 445 261 373')"><i class='bx bx-phone-call'></i><div><h3>Call us</h3><p>09 445 261 373</p></div></article><article class="info-box" onclick="showAlert('Email: info@clinic.com')"><i class='bx bx-envelope'></i><div><h3>Email us</h3><p>info@clinic.com</p></div></article><article class="info-box" onclick="showAlert('Location: 123 Clinic Street, Myeik, Tanintharyi Region, Myanmar')"><i class='bx bx-map'></i><div><h3>Visit our clinic</h3><p>123 Clinic Street, Myeik, Tanintharyi Region, Myanmar</p></div></article></div><p class="hint">Tap any contact card to view its details.</p></section></main>
<script>function showAlert(message){alert(message);}</script>
</body>
</html>

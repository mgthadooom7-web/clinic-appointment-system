<?php
session_start();
require 'c.php';

if (!$conn) {
    die("Database connection failed.");
}

/* =========================================================
   USER INFORMATION
   COL 1 = ID
   COL 2 = Full Name
   COL 3 = Email
   COL 4 = Password
   ========================================================= */

$email = isset($_SESSION['email']) ? trim($_SESSION['email']) : '';

$full_name = "N/A";
$db_email = "";
$user_id = "";
$current_db_password = "";

$message = "";
$message_type = "";


/* =========================================================
   GET CURRENT USER
   ========================================================= */

if ($email !== '') {

    $query = "SELECT
                `COL 1` AS user_id,
                `COL 2` AS full_name,
                `COL 3` AS email,
                `COL 4` AS user_password
              FROM users
              WHERE `COL 3` = ?
              AND `COL 1` <> 'id'
              LIMIT 1";

    $stmt = mysqli_prepare($conn, $query);

    if (!$stmt) {
        die("Query preparation failed: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_bind_result(
        $stmt,
        $user_id,
        $full_name,
        $db_email,
        $current_db_password
    );

    if (!mysqli_stmt_fetch($stmt)) {

        $full_name = "User not found";
        $db_email = $email;

    } else {

        $email = $db_email;
    }

    mysqli_stmt_close($stmt);

} else {

    $email = "N/A";
}


/* =========================================================
   CHANGE PASSWORD
   ========================================================= */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['change_password'])
) {

    $current_password = isset($_POST['current_password'])
        ? trim($_POST['current_password'])
        : '';

    $new_password = isset($_POST['new_password'])
        ? trim($_POST['new_password'])
        : '';

    $confirm_password = isset($_POST['confirm_password'])
        ? trim($_POST['confirm_password'])
        : '';


    /* Validate user */

    if (
        $email === '' ||
        $email === 'N/A' ||
        $user_id === ''
    ) {

        $message = "User account could not be found. Please login again.";
        $message_type = "error";


    } elseif ($current_password === '') {

        $message = "Please enter your current password.";
        $message_type = "error";


    } elseif ($new_password === '') {

        $message = "Please enter a new password.";
        $message_type = "error";


    } elseif (strlen($new_password) < 8) {

        $message = "New password must be at least 8 characters.";
        $message_type = "error";


    } elseif ($confirm_password === '') {

        $message = "Please confirm your new password.";
        $message_type = "error";


    } elseif ($new_password !== $confirm_password) {

        $message = "New password and confirm password do not match.";
        $message_type = "error";


    } elseif ($current_password === $new_password) {

        $message = "New password must be different from your current password.";
        $message_type = "error";


    } else {

        /* =================================================
           CHECK CURRENT PASSWORD

           Supports:
           1. password_hash()
           2. Existing plain-text passwords
           ================================================= */

        $password_is_correct = false;


        /* Check hashed password */

        if (
            !empty($current_db_password) &&
            password_verify(
                $current_password,
                $current_db_password
            )
        ) {

            $password_is_correct = true;

        }


        /* Check existing plain-text password */

        elseif (
            !empty($current_db_password) &&
            hash_equals(
                (string)$current_db_password,
                (string)$current_password
            )
        ) {

            $password_is_correct = true;

        }


        if (!$password_is_correct) {

            $message = "Current password is incorrect.";
            $message_type = "error";

        } else {

            /* =================================================
               KEEP EXISTING DATABASE COMPATIBILITY
               ================================================= */

            $password_info =
                password_get_info($current_db_password);

            $is_hashed_password =
                $password_info['algo'] !== 0;


            if ($is_hashed_password) {

                $password_to_save =
                    password_hash(
                        $new_password,
                        PASSWORD_DEFAULT
                    );

            } else {

                $password_to_save =
                    $new_password;
            }


            /* =================================================
               UPDATE PASSWORD
               ================================================= */

            $update_query = "UPDATE users
                             SET `COL 4` = ?
                             WHERE `COL 1` = ?
                             AND `COL 3` = ?
                             LIMIT 1";

            $update_stmt =
                mysqli_prepare(
                    $conn,
                    $update_query
                );


            if (!$update_stmt) {

                $message =
                    "Unable to prepare the password update query.";

                $message_type = "error";

            } else {

                mysqli_stmt_bind_param(
                    $update_stmt,
                    "sss",
                    $password_to_save,
                    $user_id,
                    $email
                );


                if (mysqli_stmt_execute($update_stmt)) {

                    $message =
                        "Password changed successfully.";

                    $message_type = "success";


                    /* Update local password */

                    $current_db_password =
                        $password_to_save;


                    /* Clear fields */

                    $_POST['current_password'] = '';
                    $_POST['new_password'] = '';
                    $_POST['confirm_password'] = '';

                } else {

                    $message =
                        "An error occurred while changing the password.";

                    $message_type = "error";
                }


                mysqli_stmt_close($update_stmt);
            }
        }
    }
}


/* =========================================================
   SAFE OUTPUT
   ========================================================= */

$safe_name = htmlspecialchars(
    $full_name,
    ENT_QUOTES,
    'UTF-8'
);

$safe_email = htmlspecialchars(
    $email,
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

<title>My Profile | ClinicCare</title>


<link
    rel="stylesheet"
    href="https://unpkg.com/boxicons/css/boxicons.min.css"
>

<script src="Profile.js" defer></script>


<style>

@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap');

/* =========================================================
   ROOT
========================================================= */

:root {
    --ink:#123448;
    --muted:#69808d;

    --teal:#0d8b88;
    --teal-dark:#06716f;
    --teal-light:#e7f5f3;

    --mist:#f3f8f8;

    --line:#dce9e7;

    --white:#ffffff;

    --danger:#c64c42;
    --danger-bg:#fff7f6;

    --shadow:0 18px 45px rgba(23,68,79,.09);
}


/* =========================================================
   RESET
========================================================= */

* {
    box-sizing:border-box;
}

html {
    scroll-behavior:smooth;
}

body {
    min-height:100vh;
    margin:0;

    background:
        radial-gradient(
            circle at 10% 10%,
            rgba(13,139,136,.06),
            transparent 30%
        ),
        var(--mist);

    color:var(--ink);

    font-family:'DM Sans',sans-serif;
}


/* =========================================================
   NAVBAR
   DO NOT CHANGE
========================================================= */

header {
    height:76px;

    position:sticky;
    top:0;
    z-index:10;

    display:flex;
    align-items:center;

    background:rgba(255,255,255,.94);

    border-bottom:
        1px solid
        rgba(18,52,72,.08);

    backdrop-filter:blur(14px);
}

.nav-wrap {
    width:min(1340px,100%);

    display:flex;
    align-items:center;
    justify-content:space-between;

    gap:26px;

    margin:auto;
    padding:0 32px;
}

.logo {
    display:flex;
    align-items:center;
    gap:10px;

    font:
        800 20px
        'Manrope',
        sans-serif;
}

.logo i {
    width:34px;
    height:34px;

    display:grid;
    place-items:center;

    border-radius:11px;

    color:#fff;
    background:var(--teal);

    font-size:20px;
}

nav ul {
    display:flex;

    gap:28px;

    margin:0;
    padding:0;

    list-style:none;
}

nav a {
    color:#55707c;

    text-decoration:none;

    font-size:14px;
    font-weight:700;

    transition:.2s ease;
}

nav a:hover,
nav a.active {
    color:var(--teal);
}

.profile-link {
    display:inline-flex;

    gap:7px;
    align-items:center;

    padding:10px 15px;

    border-radius:10px;

    color:#fff;
    background:var(--teal);

    text-decoration:none;

    font-size:14px;
    font-weight:700;

    transition:.2s ease;
}

.profile-link:hover {
    background:var(--teal-dark);
}


/* =========================================================
   PROFILE PAGE
========================================================= */

.profile-page {

    width:min(1080px,calc(100% - 40px));

    margin:auto;

    padding:42px 0 55px;

    display:grid;

    grid-template-columns:
        .78fr
        1.22fr;

    gap:28px;

    align-items:start;
}


/* =========================================================
   LEFT WELCOME CARD
========================================================= */

.profile-welcome {

    position:sticky;

    top:104px;

    min-height:620px;

    overflow:hidden;

    padding:40px 34px;

    border-radius:26px;

    color:#fff;

    background:
        linear-gradient(
            145deg,
            #0d8b88 0%,
            #075e67 100%
        );

    box-shadow:
        0 20px 45px
        rgba(23,68,79,.14);
}


/* Decorative circles */

.profile-welcome::before {

    content:"";

    position:absolute;

    width:240px;
    height:240px;

    right:-115px;
    top:-90px;

    border-radius:50%;

    border:
        1px solid
        rgba(255,255,255,.13);

    box-shadow:
        0 0 0 35px
        rgba(255,255,255,.025),
        0 0 0 72px
        rgba(255,255,255,.018);
}

.profile-welcome::after {

    content:"";

    position:absolute;

    width:190px;
    height:190px;

    left:-115px;
    bottom:-95px;

    border-radius:50%;

    border:
        1px solid
        rgba(255,255,255,.08);
}


/* Welcome icon */

.profile-welcome > i {

    position:relative;
    z-index:2;

    width:58px;
    height:58px;

    display:grid;
    place-items:center;

    border-radius:17px;

    background:
        rgba(255,255,255,.14);

    border:
        1px solid
        rgba(255,255,255,.12);

    font-size:30px;
}


/* Eyebrow */

.eyebrow {

    position:relative;
    z-index:2;

    margin:
        28px 0
        10px;

    color:#bfece6;

    font-size:11px;
    font-weight:800;

    letter-spacing:.13em;

    text-transform:uppercase;
}


/* Heading */

.profile-welcome h1 {

    position:relative;
    z-index:2;

    max-width:370px;

    margin:0;

    font:
        800 clamp(34px,4vw,46px)/1.08
        'Manrope',
        sans-serif;

    letter-spacing:-.05em;
}


/* Description */

.welcome-text {

    position:relative;
    z-index:2;

    max-width:360px;

    margin:23px 0 0;

    color:#e0f4f2;

    font-size:13px;

    line-height:1.75;
}


/* Privacy */

.privacy-note {

    position:absolute;
    z-index:3;

    left:34px;
    right:34px;
    bottom:32px;

    display:flex;

    align-items:flex-start;

    gap:10px;

    padding-top:18px;

    border-top:
        1px solid
        rgba(255,255,255,.18);

    color:#cef0ec;

    font-size:11px;

    line-height:1.6;
}

.privacy-note i {

    flex:0 0 auto;

    font-size:18px;
}


/* =========================================================
   RIGHT CARD
========================================================= */

.profile-container {

    padding:32px;

    background:#fff;

    border:
        1px solid
        var(--line);

    border-radius:26px;

    box-shadow:var(--shadow);

    text-align:left;
}


/* =========================================================
   PROFILE HEADER
========================================================= */

.profile-header {

    text-align:center;

    margin-bottom:22px;
}

.profile-header h2 {

    margin:0;

    color:var(--ink);

    font:
        800 27px
        'Manrope',
        sans-serif;

    letter-spacing:-.04em;
}

.profile-header p {

    margin:7px 0 0;

    color:var(--muted);

    font-size:12px;

    line-height:1.5;
}


/* =========================================================
   PROFILE PHOTO
========================================================= */

.profile-pic {

    position:relative;

    display:block;

    width:max-content;

    margin:
        0 auto
        24px;
}

.profile-pic img {

    width:118px;
    height:118px;

    display:block;

    object-fit:cover;

    border:
        5px solid
        #e7f5f3;

    border-radius:50%;

    box-shadow:
        0 0 0 1px
        #dce9e7;
}


/* Camera */

.upload-btn {

    position:absolute;

    right:-2px;
    bottom:2px;

    width:36px;
    height:36px;

    display:grid;
    place-items:center;

    border-radius:50%;

    color:#fff;

    background:var(--teal);

    cursor:pointer;

    box-shadow:
        0 5px 13px
        rgba(13,139,136,.28);

    transition:.2s ease;
}

.upload-btn:hover {

    transform:scale(1.07);

    background:var(--teal-dark);
}

.upload-btn i {

    font-size:19px;
}


/* =========================================================
   INFORMATION SECTION
========================================================= */

.profile-info {

    width:100%;

    text-align:left;
}


/* Section heading */

.info-heading {

    display:flex;

    align-items:center;

    gap:8px;

    margin-bottom:14px;

    color:var(--teal);

    font-size:14px;
    font-weight:800;
}

.info-heading i {

    width:30px;
    height:30px;

    display:grid;
    place-items:center;

    border-radius:9px;

    background:var(--teal-light);

    font-size:17px;
}


/* =========================================================
   INFORMATION GRID
========================================================= */

.info-grid {

    display:grid;

    grid-template-columns:
        1fr 1fr;

    gap:14px;
}


/* Label */

.profile-info label {

    display:block;

    margin-bottom:6px;

    color:#47636f;

    font-size:11px;

    font-weight:800;
}


/* Normal field */

.field {

    width:100%;

    min-height:46px;

    display:flex;

    align-items:center;

    gap:9px;

    padding:
        10px 11px;

    border:
        1px solid
        #d8e6e4;

    border-radius:10px;

    background:#fbfdfd;
}

.field i {

    flex:0 0 auto;

    color:var(--teal);

    font-size:17px;
}

.field input {

    width:100%;
    min-width:0;

    padding:0;

    border:0;
    outline:0;

    background:transparent;

    color:var(--ink);

    font:
        13px
        'DM Sans',
        sans-serif;
}

.field input:disabled {

    opacity:1;

    cursor:default;
}


/* =========================================================
   DIVIDER
========================================================= */

.profile-divider {

    width:100%;
    height:1px;

    margin:22px 0;

    background:#e3eeee;
}


/* =========================================================
   ACCOUNT STATUS
========================================================= */

.account-box {

    display:flex;

    align-items:center;

    gap:11px;

    padding:
        12px 13px;

    border:
        1px solid
        #dce9e7;

    border-radius:12px;

    background:#f8fcfb;
}

.account-icon {

    width:36px;
    height:36px;

    flex:0 0 auto;

    display:grid;
    place-items:center;

    border-radius:10px;

    color:var(--teal);

    background:#e7f5f3;
}

.account-icon i {

    font-size:19px;
}

.account-text {

    min-width:0;
}

.account-text strong {

    display:block;

    color:var(--ink);

    font-size:12px;
    font-weight:800;
}

.account-text span {

    display:block;

    margin-top:3px;

    color:var(--muted);

    font-size:10px;
}


/* =========================================================
   CHANGE PASSWORD SECTION
========================================================= */

.password-section {

    margin-top:23px;

    padding-top:21px;

    border-top:
        1px solid
        #e3eeee;
}


/* Password heading */

.password-heading {

    display:flex;

    align-items:center;

    gap:8px;

    margin-bottom:14px;

    color:var(--teal);

    font-size:14px;
    font-weight:800;
}

.password-heading i {

    width:30px;
    height:30px;

    display:grid;
    place-items:center;

    border-radius:9px;

    background:var(--teal-light);

    font-size:17px;
}


/* Password grid */

.password-grid {

    display:grid;

    grid-template-columns:
        1fr 1fr;

    gap:13px;
}


/* Make current password full width */

.password-grid > div:first-child {

    grid-column:
        1 / -1;
}


/* Password field */

.password-field {

    position:relative;

    width:100%;

    min-height:46px;

    display:flex;

    align-items:center;

    gap:8px;

    padding:
        10px 40px
        10px 11px;

    border:
        1px solid
        #d8e6e4;

    border-radius:10px;

    background:#fbfdfd;

    transition:.2s ease;
}

.password-field:focus-within {

    border-color:var(--teal);

    box-shadow:
        0 0 0 3px
        rgba(13,139,136,.07);
}

.password-field > i {

    flex:0 0 auto;

    color:var(--teal);

    font-size:17px;
}

.password-field input {

    width:100%;
    min-width:0;

    padding:0;

    border:0;
    outline:0;

    background:transparent;

    color:var(--ink);

    font:
        13px
        'DM Sans',
        sans-serif;
}

.password-field input::placeholder {

    color:#8a9ca3;
}


/* Show password */

.show-password {

    position:absolute;

    top:50%;
    right:9px;

    transform:
        translateY(-50%);

    width:26px;
    height:26px;

    display:grid;
    place-items:center;

    padding:0;

    border:0;

    background:transparent;

    color:#718995;

    cursor:pointer;

    border-radius:7px;
}

.show-password:hover {

    color:var(--teal);

    background:#eef8f7;
}

.show-password i {

    font-size:17px;
}


/* =========================================================
   PASSWORD TIP
========================================================= */

.password-tip {

    display:flex;

    align-items:flex-start;

    gap:8px;

    margin-top:11px;

    padding:
        9px 11px;

    border:
        1px solid
        #d7e9ee;

    border-radius:10px;

    color:#617d88;

    background:#f8fcfd;

    font-size:10px;

    line-height:1.5;
}

.password-tip i {

    flex:0 0 auto;

    color:var(--teal);

    font-size:16px;
}


/* =========================================================
   SERVER FEEDBACK
========================================================= */

.feedback {

    display:flex;

    align-items:flex-start;

    gap:8px;

    margin-top:10px;

    padding:
        9px 11px;

    border-radius:10px;

    font-size:10px;

    font-weight:700;

    line-height:1.5;
}

.feedback i {

    flex:0 0 auto;

    font-size:16px;
}

.feedback.success {

    color:#167c61;

    background:#effaf6;

    border:
        1px solid
        #bde8da;
}

.feedback.error {

    color:#c14c47;

    background:#fff5f4;

    border:
        1px solid
        #f0c5c1;
}


/* =========================================================
   CHANGE PASSWORD BUTTON
========================================================= */

.update-password-btn {

    width:100%;

    min-height:46px;

    display:flex;

    justify-content:center;

    align-items:center;

    gap:8px;

    margin-top:12px;

    padding:11px;

    border:0;

    border-radius:10px;

    color:#fff;

    background:
        linear-gradient(
            135deg,
            var(--teal),
            var(--teal-dark)
        );

    cursor:pointer;

    font:
        800 13px
        'DM Sans',
        sans-serif;

    box-shadow:
        0 6px 16px
        rgba(13,139,136,.20);

    transition:.2s ease;
}

.update-password-btn:hover {

    transform:translateY(-1px);

    box-shadow:
        0 9px 20px
        rgba(13,139,136,.27);
}

.update-password-btn i {

    font-size:17px;
}


/* =========================================================
   LOGOUT BUTTON
========================================================= */

.logout-btn {

    width:100%;

    min-height:46px;

    display:flex;

    justify-content:center;
    align-items:center;

    gap:8px;

    margin-top:14px;

    padding:11px;

    border:
        1px solid
        #f2c6c1;

    border-radius:10px;

    color:var(--danger);

    background:var(--danger-bg);

    cursor:pointer;

    font:
        800 13px
        'DM Sans',
        sans-serif;

    transition:.2s ease;
}

.logout-btn:hover {

    color:#fff;

    background:var(--danger);

    border-color:var(--danger);
}

.logout-btn i {

    font-size:17px;
}


/* =========================================================
   DARK MODE
========================================================= */

.dark-mode {

    --ink:#e6f2f1;
    --muted:#abc3c1;

    --mist:#102c35;

    --line:#294b52;

    --white:#173943;

    background:#102c35;
}

.dark-mode header {

    background:
        rgba(23,57,67,.96);
}

.dark-mode .profile-container {

    background:#173943;

    border-color:#294b52;
}

.dark-mode .profile-header h2 {

    color:#e6f2f1;
}

.dark-mode .profile-header p {

    color:#abc3c1;
}

.dark-mode .field,
.dark-mode .password-field {

    background:#1b4049;

    border-color:#315860;
}

.dark-mode .field input,
.dark-mode .password-field input {

    color:#e6f2f1;
}

.dark-mode .profile-info label {

    color:#d0e3e2;
}

.dark-mode .account-box {

    background:#1a4048;

    border-color:#315860;
}

.dark-mode .account-text strong {

    color:#e6f2f1;
}

.dark-mode .profile-divider,
.dark-mode .password-section {

    border-color:#31535b;
}

.dark-mode .password-tip {

    background:#193c44;

    border-color:#315860;

    color:#abc3c1;
}

.dark-mode .feedback.success {

    background:#183e39;

    border-color:#286457;
}

.dark-mode .feedback.error {

    background:#452d2c;

    border-color:#70423e;
}

.dark-mode .show-password:hover {

    background:#234b54;
}

.dark-mode .theme-toggle {

    background:#173943;

    border-color:#315860;
}


/* =========================================================
   DARK MODE BUTTON
========================================================= */

.theme-toggle {

    position:fixed;

    right:22px;
    bottom:22px;

    width:42px;
    height:42px;

    display:grid;
    place-items:center;

    border:
        1px solid
        var(--line);

    border-radius:50%;

    color:var(--teal);

    background:#fff;

    cursor:pointer;

    box-shadow:
        0 7px 18px
        rgba(23,68,79,.12);

    z-index:100;

    transition:.2s ease;
}

.theme-toggle:hover {

    transform:translateY(-2px);
}

.theme-toggle i {

    font-size:20px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width:950px) {

    .profile-page {

        width:min(720px,calc(100% - 30px));

        grid-template-columns:1fr;

        padding:
            30px 0
            45px;
    }

    .profile-welcome {

        position:relative;

        top:auto;

        min-height:390px;
    }

    .privacy-note {

        position:relative;

        left:auto;
        right:auto;
        bottom:auto;

        margin-top:45px;
    }
}


@media(max-width:850px) {

    nav {
        display:none;
    }

    .nav-wrap {
        padding:
            0 20px;
    }
}


@media(max-width:650px) {

    .profile-container {

        padding:27px 21px;
    }

    .password-grid {

        grid-template-columns:1fr;
    }

    .password-grid > div:first-child {

        grid-column:auto;
    }
}


@media(max-width:600px) {

    header {
        height:65px;
    }

    .nav-wrap {
        padding:
            0 18px;
    }

    .logo {
        font-size:17px;
    }

    .logo i {

        width:34px;
        height:34px;

        font-size:20px;
    }

    .profile-link {

        padding:
            9px 11px;

        font-size:12px;
    }

    .profile-page {

        width:
            calc(100% - 22px);

        padding:
            20px 0
            35px;
    }

    .profile-welcome {

        padding:
            30px 25px;

        border-radius:20px;
    }

    .profile-welcome h1 {

        font-size:35px;
    }

    .profile-container {

        border-radius:20px;
    }

    .info-grid {

        grid-template-columns:1fr;

        gap:14px;
    }
}


@media(max-width:420px) {

    .profile-welcome h1 {

        font-size:31px;
    }

    .profile-header h2 {

        font-size:23px;
    }

    .profile-pic img {

        width:112px;
        height:112px;
    }

    .privacy-note {

        margin-top:35px;
    }

    .theme-toggle {

        right:14px;
        bottom:14px;
    }
}

</style>
<link rel="stylesheet" href="clinic-theme.css">

</head>


<body>


<!-- =====================================================
     NAVIGATION
     UNCHANGED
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
<a href="Doctorhome1.php">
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


<a
    href="profile.php"
    class="profile-link"
>

<i class='bx bx-user-circle'></i>

Profile

</a>

</div>

</header>


<!-- =====================================================
     MAIN
     ===================================================== -->

<main class="profile-page">


<!-- =====================================================
     LEFT WELCOME
     ===================================================== -->

<section class="profile-welcome">

<i class='bx bx-heart-circle'></i>


<p class="eyebrow">

Your ClinicCare account

</p>


<h1>

Welcome to your health space.

</h1>


<p class="welcome-text">

Keep your personal details close at hand and
manage your ClinicCare experience with ease.

</p>


<div class="privacy-note">

<i class='bx bx-shield-quarter'></i>

<span>

Your information is displayed securely and is
only used for your clinic experience.

</span>

</div>

</section>


<!-- =====================================================
     RIGHT PROFILE CARD
     ===================================================== -->

<section class="profile-container">


<div class="profile-header">

<h2>
My profile
</h2>

<p>
View your personal account information.
</p>

</div>


<!-- PROFILE IMAGE -->

<div class="profile-pic">

<img
    id="profile-img"
    src="img/p.avif"
    alt="Profile picture"
>

<label
    for="file-input"
    class="upload-btn"
    title="Change profile photo"
>

<i class='bx bx-camera'></i>

</label>

<input
    type="file"
    id="file-input"
    accept="image/*"
    style="display:none;"
>

</div>


<!-- =====================================================
     PROFILE INFORMATION
     ===================================================== -->

<div class="profile-info">


<div class="info-heading">

<i class='bx bx-user'></i>

<span>
Personal Information
</span>

</div>


<div class="info-grid">


<!-- FULL NAME -->

<div>

<label for="profile-name">
Full name
</label>

<div class="field">

<i class='bx bx-user'></i>

<input
    id="profile-name"
    type="text"
    value="<?= $safe_name ?>"
    disabled
>

</div>

</div>


<!-- EMAIL -->

<div>

<label for="profile-email">
Email address
</label>

<div class="field">

<i class='bx bx-envelope'></i>

<input
    id="profile-email"
    type="email"
    value="<?= $safe_email ?>"
    disabled
>

</div>

</div>


</div>


<!-- ACCOUNT STATUS -->

<div class="profile-divider"></div>


<div class="account-box">

<div class="account-icon">

<i class='bx bx-check-shield'></i>

</div>

<div class="account-text">

<strong>
ClinicCare Account
</strong>

<span>
Your account information is securely connected.
</span>

</div>

</div>


<!-- =====================================================
     CHANGE PASSWORD
     ===================================================== -->

<div class="password-section">


<div class="password-heading">

<i class='bx bx-lock-alt'></i>

<span>
Change Password
</span>

</div>


<form
    method="POST"
    action=""
    id="password-form"
    autocomplete="off"
>


<div class="password-grid">


<!-- CURRENT PASSWORD -->

<div>

<label for="current-password">
Current Password
</label>

<div class="password-field">

<i class='bx bx-lock'></i>

<input
    type="password"
    name="current_password"
    id="current-password"
    placeholder="Enter current password"
    autocomplete="current-password"
    required
>

<button
    type="button"
    class="show-password"
    data-target="current-password"
    aria-label="Show password"
>

<i class='bx bx-show'></i>

</button>

</div>

</div>


<!-- NEW PASSWORD -->

<div>

<label for="new-password">
New Password
</label>

<div class="password-field">

<i class='bx bx-lock-alt'></i>

<input
    type="password"
    name="new_password"
    id="new-password"
    placeholder="Enter new password"
    autocomplete="new-password"
    minlength="8"
    required
>

<button
    type="button"
    class="show-password"
    data-target="new-password"
    aria-label="Show password"
>

<i class='bx bx-show'></i>

</button>

</div>

</div>


<!-- CONFIRM PASSWORD -->

<div>

<label for="confirm-password">
Confirm New Password
</label>

<div class="password-field">

<i class='bx bx-lock-alt'></i>

<input
    type="password"
    name="confirm_password"
    id="confirm-password"
    placeholder="Confirm new password"
    autocomplete="new-password"
    minlength="8"
    required
>

<button
    type="button"
    class="show-password"
    data-target="confirm-password"
    aria-label="Show password"
>

<i class='bx bx-show'></i>

</button>

</div>

</div>


</div>


<!-- PASSWORD TIP -->

<div class="password-tip">

<i class='bx bx-info-circle'></i>

<span>
Use at least 8 characters for your new password.
</span>

</div>


<!-- SERVER MESSAGE -->

<?php if ($message !== ''): ?>

<div class="feedback <?= $message_type ?>">

<?php if ($message_type === 'success'): ?>

<i class='bx bx-check-circle'></i>

<?php else: ?>

<i class='bx bx-error-circle'></i>

<?php endif; ?>

<span>

<?= htmlspecialchars(
    $message,
    ENT_QUOTES,
    'UTF-8'
) ?>

</span>

</div>

<?php endif; ?>


<!-- UPDATE PASSWORD -->

<button
    type="submit"
    name="change_password"
    class="update-password-btn"
>

<i class='bx bx-lock-alt'></i>

Change Password

</button>


</form>

</div>


<!-- =====================================================
     LOGOUT
     ===================================================== -->

<button
    id="logout-btn"
    class="logout-btn"
    type="button"
>

<i class='bx bx-log-out'></i>

Logout

</button>


</div>

</section>

</main>


<!-- =====================================================
     DARK MODE
     ===================================================== -->

<button
    class="theme-toggle"
    type="button"
    title="Toggle dark mode"
>

<i
    class='bx bx-moon'
    id="dark-mode-toggle"
></i>

</button>


<script>


/* =========================================================
   PROFILE IMAGE PREVIEW
   ========================================================= */

const fileInput =
    document.getElementById("file-input");

const profileImg =
    document.getElementById("profile-img");


if (fileInput && profileImg) {

    fileInput.addEventListener(
        "change",
        function () {

            const file = this.files[0];

            if (!file) {
                return;
            }


            if (!file.type.startsWith("image/")) {

                alert(
                    "Please select an image file."
                );

                this.value = "";

                return;
            }


            const reader =
                new FileReader();


            reader.onload =
                function (event) {

                    profileImg.src =
                        event.target.result;

                };


            reader.readAsDataURL(file);

        }
    );
}



/* =========================================================
   SHOW / HIDE PASSWORD
   ========================================================= */

document.querySelectorAll(
    ".show-password"
).forEach(function (button) {

    button.addEventListener(
        "click",
        function () {

            const targetId =
                this.getAttribute("data-target");

            const input =
                document.getElementById(targetId);

            const icon =
                this.querySelector("i");


            if (!input) {
                return;
            }


            if (input.type === "password") {

                input.type = "text";

                icon.classList.remove(
                    "bx-show"
                );

                icon.classList.add(
                    "bx-hide"
                );

            } else {

                input.type = "password";

                icon.classList.remove(
                    "bx-hide"
                );

                icon.classList.add(
                    "bx-show"
                );
            }

        }
    );

});



/* =========================================================
   PASSWORD VALIDATION
   ========================================================= */

const passwordForm =
    document.getElementById(
        "password-form"
    );


if (passwordForm) {

    passwordForm.addEventListener(
        "submit",
        function (event) {

            const current =
                document.getElementById(
                    "current-password"
                ).value.trim();


            const newPassword =
                document.getElementById(
                    "new-password"
                ).value.trim();


            const confirmPassword =
                document.getElementById(
                    "confirm-password"
                ).value.trim();


            /* Current password */

            if (current === "") {

                event.preventDefault();

                alert(
                    "Please enter your current password."
                );

                return;
            }


            /* New password */

            if (newPassword.length < 8) {

                event.preventDefault();

                alert(
                    "New password must be at least 8 characters."
                );

                return;
            }


            /* Confirm password */

            if (newPassword !== confirmPassword) {

                event.preventDefault();

                alert(
                    "New password and confirm password do not match."
                );

                return;
            }


            /* Same password */

            if (current === newPassword) {

                event.preventDefault();

                alert(
                    "New password must be different from your current password."
                );

                return;
            }


            /* Confirm */

            const confirmed =
                confirm(
                    "Are you sure you want to change your password?"
                );


            if (!confirmed) {

                event.preventDefault();

                return;
            }

        }
    );
}



/* =========================================================
   LOGOUT
   ========================================================= */

const logoutBtn =
    document.getElementById(
        "logout-btn"
    );


if (logoutBtn) {

    logoutBtn.addEventListener(
        "click",
        function () {

            const confirmLogout =
                confirm(
                    "Are you sure you want to logout?"
                );


            if (confirmLogout) {

                window.location.href =
                    "form.php";

            }

        }
    );
}



/* =========================================================
   DARK MODE
   ========================================================= */

const themeButton =
    document.querySelector(
        ".theme-toggle"
    );


const darkIcon =
    document.getElementById(
        "dark-mode-toggle"
    );


/* Load saved mode */

if (
    localStorage.getItem(
        "cliniccare-dark-mode"
    ) === "true"
) {

    document.body.classList.add(
        "dark-mode"
    );


    darkIcon.classList.remove(
        "bx-moon"
    );


    darkIcon.classList.add(
        "bx-sun"
    );
}


/* Toggle */

if (themeButton) {

    themeButton.addEventListener(
        "click",
        function () {

            document.body.classList.toggle(
                "dark-mode"
            );


            const isDark =
                document.body.classList.contains(
                    "dark-mode"
                );


            localStorage.setItem(
                "cliniccare-dark-mode",
                isDark
            );


            if (isDark) {

                darkIcon.classList.remove(
                    "bx-moon"
                );

                darkIcon.classList.add(
                    "bx-sun"
                );

            } else {

                darkIcon.classList.remove(
                    "bx-sun"
                );

                darkIcon.classList.add(
                    "bx-moon"
                );
            }

        }
    );
}

</script>


</body>
</html>
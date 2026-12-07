<?php
require 'c.php';

$adminEmail = 'admin@gmail.com';
$message = '';
$messageType = 'success';

$photoConfig = 'admin_profile_photo.txt';
$adminPhoto = 'img/p.avif';

/* =====================================================
   LOAD ADMIN PHOTO
===================================================== */

if (is_file($photoConfig)) {
    $savedPhoto = trim((string) file_get_contents($photoConfig));

    if ($savedPhoto !== '' && is_file($savedPhoto)) {
        $adminPhoto = $savedPhoto;
    }
}


/* =====================================================
   LOAD CURRENT ADMIN NAME
===================================================== */

$adminName = 'Administrator';

$stmt = mysqli_prepare(
    $conn,
    "SELECT `COL 2` AS full_name
     FROM users
     WHERE `COL 3` = ?
       AND `COL 1` <> 'id'
     LIMIT 1"
);

if ($stmt) {

    mysqli_stmt_bind_param(
        $stmt,
        's',
        $adminEmail
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($result && $row = mysqli_fetch_assoc($result)) {
        if (trim($row['full_name']) !== '') {
            $adminName = $row['full_name'];
        }
    }

    mysqli_stmt_close($stmt);
}


/* =====================================================
   UPDATE ADMIN PROFILE
===================================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $newAdminName = trim(
        $_POST['full_name'] ?? ''
    );

    /* ---------------------------------------------
       VALIDATE NAME
    --------------------------------------------- */

    if ($newAdminName === '') {

        $message = 'Please enter an administrator name.';
        $messageType = 'error';

    } else {

        /* -----------------------------------------
           UPLOAD PROFILE PHOTO
        ----------------------------------------- */

        if (
            isset($_FILES['profile_photo']) &&
            $_FILES['profile_photo']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            if (
                $_FILES['profile_photo']['error'] !== UPLOAD_ERR_OK
            ) {

                $message = 'Profile image upload failed.';
                $messageType = 'error';

            } elseif (
                $_FILES['profile_photo']['size'] >
                2 * 1024 * 1024
            ) {

                $message = 'Profile image must be smaller than 2 MB.';
                $messageType = 'error';

            } else {

                $imageInfo = getimagesize(
                    $_FILES['profile_photo']['tmp_name']
                );

                $extension = strtolower(
                    pathinfo(
                        $_FILES['profile_photo']['name'],
                        PATHINFO_EXTENSION
                    )
                );

                $allowedExtensions = [
                    'jpg',
                    'jpeg',
                    'png',
                    'gif'
                ];

                if (
                    $imageInfo === false ||
                    !in_array(
                        $extension,
                        $allowedExtensions,
                        true
                    )
                ) {

                    $message =
                        'Only JPG, JPEG, PNG, and GIF images are allowed.';

                    $messageType = 'error';

                } else {

                    $uploadDir = 'uploads/';

                    if (!is_dir($uploadDir)) {
                        mkdir(
                            $uploadDir,
                            0755,
                            true
                        );
                    }

                    $newPhoto =
                        $uploadDir .
                        'admin-profile-' .
                        time() .
                        '.' .
                        $extension;

                    if (
                        move_uploaded_file(
                            $_FILES['profile_photo']['tmp_name'],
                            $newPhoto
                        )
                    ) {

                        file_put_contents(
                            $photoConfig,
                            $newPhoto,
                            LOCK_EX
                        );

                        $adminPhoto = $newPhoto;

                    } else {

                        $message =
                            'The profile image could not be uploaded.';

                        $messageType = 'error';
                    }
                }
            }
        }


        /* -----------------------------------------
           UPDATE DATABASE
        ----------------------------------------- */

        if ($messageType !== 'error') {

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE users
                 SET `COL 2` = ?
                 WHERE `COL 3` = ?
                   AND `COL 1` <> 'id'"
            );

            if ($stmt) {

                mysqli_stmt_bind_param(
                    $stmt,
                    'ss',
                    $newAdminName,
                    $adminEmail
                );

                if (mysqli_stmt_execute($stmt)) {

                    $adminName = $newAdminName;

                    $message =
                        'Administrator profile updated successfully.';

                    $messageType = 'success';

                } else {

                    $message =
                        'Unable to update administrator profile.';

                    $messageType = 'error';
                }

                mysqli_stmt_close($stmt);

            } else {

                $message =
                    'Database query could not be prepared.';

                $messageType = 'error';
            }
        }
    }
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

    <title>ClinicCare - Admin Profile</title>


    <!-- Boxicons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css"
    >


    <!-- Roboto -->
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

    margin: 0;

    color: #555;

    font-size: 20px;

}


/* =====================================================
   HOVER
===================================================== */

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
   ACTIVE ADMIN PROFILE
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

    display: grid;

    grid-template-columns:
        240px
        1fr;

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
   PROFILE PREVIEW
===================================================== */

.profile-preview {

    padding: 35px 25px;

    text-align: center;

    background: #f5f5f5;

    border-right:
        1px solid
        var(--border);

}


.profile-preview img {

    width: 125px;

    height: 125px;

    display: block;

    margin: 0 auto 18px;

    object-fit: cover;

    border-radius: 50%;

    border:
        1px solid
        #d5d5d5;

    background: #fff;

}


.profile-preview h2 {

    color: #222;

    font-size: 18px;

    font-weight: 700;

    margin-bottom: 6px;

}


.profile-preview p {

    color: #777;

    font-size: 13px;

}


/* =====================================================
   FORM AREA
===================================================== */

.form-area {

    padding: 35px;

}


.form-area h2 {

    margin-bottom: 6px;

    color: #222;

    font-size: 20px;

}


.form-description {

    margin-bottom: 25px;

    color: #777;

    font-size: 13px;

    line-height: 1.5;

}


/* =====================================================
   MESSAGE
===================================================== */

.message {

    margin-bottom: 20px;

    padding: 12px 14px;

    border-radius: 8px;

    font-size: 13px;

    font-weight: 500;

}


.message.success {

    background: #eeeeee;

    color: #333;

    border:
        1px solid
        #dddddd;

}


.message.error {

    background: #f5e5e5;

    color: #8b2222;

    border:
        1px solid
        #e2caca;

}


/* =====================================================
   FORM
===================================================== */

.form-group {

    margin-bottom: 20px;

}


.form-group label {

    display: block;

    margin-bottom: 8px;

    color: #333;

    font-size: 13px;

    font-weight: 700;

}


.form-group input {

    width: 100%;

    padding:
        11px
        12px;

    border:
        1px solid
        #d8d8d8;

    border-radius: 8px;

    background: #fff;

    color: #333;

    font-family: inherit;

    font-size: 14px;

    outline: none;

    transition: .2s ease;

}


.form-group input:focus {

    border-color: #999;

    box-shadow:
        0 0 0 3px
        rgba(0,0,0,.05);

}


.form-group input[readonly] {

    background: #f5f5f5;

    color: #777;

}


/* =====================================================
   FILE INPUT
===================================================== */

.form-group input[type="file"] {

    padding: 9px;

    cursor: pointer;

}


/* =====================================================
   SAVE BUTTON
===================================================== */

.save-button {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    padding:
        12px
        17px;

    border: none;

    border-radius: 8px;

    background: #222;

    color: #fff;

    font-family: inherit;

    font-size: 14px;

    font-weight: 700;

    cursor: pointer;

    transition: .2s ease;

}


.save-button i {

    font-size: 18px;

}


.save-button:hover {

    background: #000;

    transform: translateY(-2px);

}


/* =====================================================
   CURRENT PHOTO
===================================================== */

.current-photo {

    margin-top: 10px;

    color: #777;

    font-size: 12px;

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


    .panel {

        grid-template-columns: 1fr;

    }


    .profile-preview {

        border-right: none;

        border-bottom:
            1px solid
            var(--border);

    }

}


/* =====================================================
   RESPONSIVE 600px
===================================================== */

@media (max-width: 600px) {

    .page-heading h1 {

        font-size: 25px;

    }


    .form-area {

        padding: 25px 20px;

    }


    .profile-preview {

        padding: 28px 20px;

    }


    .profile-preview img {

        width: 105px;

        height: 105px;

    }


    .save-button {

        width: 100%;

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
            src="<?= htmlspecialchars(
                $adminPhoto,
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
            alt="Admin Profile"
        >

        <div class="profile-info">

            <p>
                <?= htmlspecialchars(
                    $adminName,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </p>

            <span>
                <?= htmlspecialchars(
                    $adminEmail,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </span>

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


        <!-- Patients -->

        <li>

            <a href="pselect.php">

                <i class='bx bx-group'></i>

                <span>Patients</span>

            </a>

        </li>


        <!-- Admin Profile ACTIVE -->

        <li class="active">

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

        <h1>
            Admin profile
        </h1>

        <p>
            Manage the administrator information
            displayed in the clinic dashboard.
        </p>

    </div>


    <!-- =================================================
         PROFILE PANEL
    ================================================== -->

    <div class="panel">


        <!-- PROFILE PREVIEW -->

        <div class="profile-preview">

            <img
                src="<?= htmlspecialchars(
                    $adminPhoto,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                alt="Admin Profile"
            >

            <h2>
                <?= htmlspecialchars(
                    $adminName,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </h2>

            <p>
                Clinic Administrator
            </p>

        </div>


        <!-- FORM AREA -->

        <div class="form-area">

            <h2>
                Profile information
            </h2>

            <p class="form-description">

                Update your administrator name
                and profile photo.

            </p>


            <!-- MESSAGE -->

            <?php if ($message !== ''): ?>

                <div
                    class="message <?= $messageType ?>"
                >

                    <?= htmlspecialchars(
                        $message,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            <?php endif; ?>


            <!-- FORM -->

            <form
                method="POST"
                enctype="multipart/form-data"
            >


                <!-- NAME -->

                <div class="form-group">

                    <label for="full_name">

                        Administrator name

                    </label>

                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        value="<?= htmlspecialchars(
                            $adminName,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        placeholder="Enter administrator name"
                        required
                    >

                </div>


                <!-- EMAIL -->

                <div class="form-group">

                    <label for="email">

                        Email address

                    </label>

                    <input
                        type="email"
                        id="email"
                        value="<?= htmlspecialchars(
                            $adminEmail,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        readonly
                    >

                </div>


                <!-- PROFILE PHOTO -->

                <div class="form-group">

                    <label for="profile_photo">

                        Profile photo

                    </label>

                    <input
                        type="file"
                        id="profile_photo"
                        name="profile_photo"
                        accept="image/jpeg,image/png,image/gif"
                    >

                    <div class="current-photo">

                        JPG, JPEG, PNG or GIF.
                        Maximum size: 2 MB.

                    </div>

                </div>


                <!-- SAVE -->

                <button
                    type="submit"
                    class="save-button"
                >

                    <i class='bx bx-save'></i>

                    Save profile

                </button>


            </form>

        </div>

    </div>

</div>


</body>
</html>

<?php

if (isset($conn) && $conn instanceof mysqli) {
    mysqli_close($conn);
}

?>
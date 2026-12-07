<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = trim($_POST['id']);
    $name = trim($_POST['name']);
    $degree = trim($_POST['degree']);
    $department = trim($_POST['department']);

    // Get duty time from and to
    $duty_time_from = trim($_POST['duty_time_from']);
    $duty_time_to = trim($_POST['duty_time_to']);

    $gender = $_POST['gender'];

    // Get date
    $date = trim($_POST['date']);


    /* =========================================================
       VALIDATE DATE
    ========================================================= */

    if (empty($date)) {

        echo "<script>
                alert('Please select a date!');
                window.history.back();
              </script>";
        exit;
    }


    /* =========================================================
       VALIDATE DUTY TIME
    ========================================================= */

    if (empty($duty_time_from) || empty($duty_time_to)) {

        echo "<script>
                alert('Please select both duty starting time and ending time!');
                window.history.back();
              </script>";
        exit;
    }


    // Make sure ending time is later than starting time
    if ($duty_time_from >= $duty_time_to) {

        echo "<script>
                alert('Duty ending time must be later than starting time!');
                window.history.back();
              </script>";
        exit;
    }


    /* =========================================================
       CONVERT TIME TO 12-HOUR FORMAT
    ========================================================= */

    $from_time = date("h:i A", strtotime($duty_time_from));
    $to_time = date("h:i A", strtotime($duty_time_to));

    // Store as:
    // 08:00 AM - 12:00 PM

    $duty_time = $from_time . " - " . $to_time;


    /* =========================================================
       CHECK DUPLICATE DOCTOR NAME
    ========================================================= */

    $check_stmt = $conn->prepare(
        "SELECT `COL 1` FROM doctor WHERE `COL 2` = ?"
    );

    $check_stmt->bind_param("s", $name);

    $check_stmt->execute();

    $check_stmt->store_result();


    if ($check_stmt->num_rows > 0) {

        echo "<script>
                alert('Doctor with this name already exists!');
                window.history.back();
              </script>";

        exit;
    }


    /* =========================================================
       HANDLE PROFILE PICTURE UPLOAD
    ========================================================= */

    $profile_picture = "";


    if (
        isset($_FILES['profile_picture']) &&
        $_FILES['profile_picture']['error'] == 0
    ) {

        $target_dir = "uploads/";


        if (!is_dir($target_dir)) {

            mkdir($target_dir, 0777, true);
        }


        $target_file = $target_dir . basename(
            $_FILES["profile_picture"]["name"]
        );


        $imageFileType = strtolower(
            pathinfo($target_file, PATHINFO_EXTENSION)
        );


        /* =====================================================
           CHECK IF IMAGE
        ===================================================== */

        $check = getimagesize(
            $_FILES["profile_picture"]["tmp_name"]
        );


        if ($check === false) {

            echo "<script>
                    alert('File is not an image!');
                    window.history.back();
                  </script>";

            exit;
        }


        /* =====================================================
           CHECK FILE EXISTS
        ===================================================== */

        if (file_exists($target_file)) {

            echo "<script>
                    alert('Sorry, file already exists.');
                    window.history.back();
                  </script>";

            exit;
        }


        /* =====================================================
           CHECK FILE SIZE
        ===================================================== */

        if (
            $_FILES["profile_picture"]["size"] > 2097152
        ) {

            echo "<script>
                    alert('Sorry, your file is too large.');
                    window.history.back();
                  </script>";

            exit;
        }


        /* =====================================================
           ALLOWED IMAGE FORMAT
        ===================================================== */

        if (
            !in_array(
                $imageFileType,
                ["jpg", "jpeg", "png", "gif"]
            )
        ) {

            echo "<script>
                    alert('Sorry, only JPG, JPEG, PNG & GIF files are allowed.');
                    window.history.back();
                  </script>";

            exit;
        }


        /* =====================================================
           MOVE UPLOADED FILE
        ===================================================== */

        if (
            move_uploaded_file(
                $_FILES["profile_picture"]["tmp_name"],
                $target_file
            )
        ) {

            $profile_picture = $target_file;

        } else {

            echo "<script>
                    alert('Sorry, there was an error uploading your file.');
                    window.history.back();
                  </script>";

            exit;
        }
    }


    /* =========================================================
       INSERT DOCTOR DATA
    ========================================================= */

    $stmt = $conn->prepare(
        "INSERT INTO doctor
        (`COL 1`, `COL 2`, `COL 4`, `COL 3`, `COL 6`, `COL 5`, `COL 7`, `date`)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );


    $stmt->bind_param(
        "ssssssss",
        $id,
        $name,
        $degree,
        $department,
        $duty_time,
        $gender,
        $profile_picture,
        $date
    );


    /* =========================================================
       EXECUTE
    ========================================================= */

    if ($stmt->execute()) {

        echo "<script>
                alert('Doctor added successfully!');
                window.location.href = 'adminpage.php';
              </script>";

        exit();

    } else {

        echo "Error: " . $stmt->error;
    }


    $stmt->close();
    $conn->close();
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

<title>Add Doctor | ClinicCare</title>


<link
    rel="stylesheet"
    href="https://unpkg.com/boxicons/css/boxicons.min.css"
>


<link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap"
    rel="stylesheet"
>


<style>

/* =========================================================
   ROOT
========================================================= */

:root {

    --ink:#123448;
    --muted:#69808d;
    --blue:#1687c8;
    --blue-dark:#176da0;
    --teal:#159da1;
    --soft-blue:#eaf7fc;
    --mist:#f4fbfd;
    --line:#dcecf3;
    --white:#ffffff;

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

    padding:42px 20px;

    font-family:'DM Sans',sans-serif;

    color:var(--ink);

    background:

        radial-gradient(
            circle at 10% 10%,
            rgba(22,135,200,.12),
            transparent 28%
        ),

        radial-gradient(
            circle at 90% 90%,
            rgba(21,157,161,.10),
            transparent 30%
        ),

        linear-gradient(
            135deg,
            #eefaff 0%,
            #f9fcff 50%,
            #eefaf9 100%
        );
}


/* =========================================================
   PAGE
========================================================= */

.page {

    width:min(1080px,100%);

    margin:auto;

    display:grid;

    grid-template-columns:
        .76fr
        1.24fr;

    gap:30px;

    align-items:stretch;
}


/* =========================================================
   LEFT DOCTOR PANEL
========================================================= */

.doctor-intro {

    position:relative;

    min-height:690px;

    overflow:hidden;

    padding:42px 36px;

    border-radius:26px;

    color:#fff;

    background:
        linear-gradient(
            145deg,
            #1687c8,
            #126c9e
        );

    box-shadow:
        0 22px 50px
        rgba(18,109,159,.18);
}


.doctor-intro::before {

    content:"";

    position:absolute;

    width:290px;

    height:290px;

    right:-145px;

    top:-105px;

    border-radius:50%;

    border:
        1px solid
        rgba(255,255,255,.15);

    box-shadow:

        0 0 0 35px
        rgba(255,255,255,.035),

        0 0 0 75px
        rgba(255,255,255,.025);
}


.doctor-intro::after {

    content:"";

    position:absolute;

    width:220px;

    height:220px;

    left:-125px;

    bottom:-105px;

    border-radius:50%;

    border:
        1px solid
        rgba(255,255,255,.10);
}


/* =========================================================
   DOCTOR ICON
========================================================= */

.doctor-icon {

    position:relative;

    z-index:2;

    width:68px;

    height:68px;

    display:grid;

    place-items:center;

    border-radius:19px;

    color:#fff;

    background:
        rgba(255,255,255,.15);

    border:
        1px solid
        rgba(255,255,255,.16);

    box-shadow:
        0 10px 25px
        rgba(0,0,0,.08);
}


.doctor-icon i {

    font-size:37px;
}


/* =========================================================
   LABEL
========================================================= */

.intro-label {

    position:relative;

    z-index:2;

    margin:
        30px 0
        10px;

    color:#c9efff;

    font-size:12px;

    font-weight:800;

    letter-spacing:.13em;

    text-transform:uppercase;
}


/* =========================================================
   HEADING
========================================================= */

.doctor-intro h1 {

    position:relative;

    z-index:2;

    max-width:390px;

    margin:0;

    font:
        800 clamp(34px,4vw,48px)/1.08
        'Manrope',
        sans-serif;

    letter-spacing:-.05em;
}


/* =========================================================
   DESCRIPTION
========================================================= */

.intro-text {

    position:relative;

    z-index:2;

    max-width:390px;

    margin:24px 0 0;

    color:#e2f6ff;

    font-size:14px;

    line-height:1.75;
}


/* =========================================================
   FEATURES
========================================================= */

.feature-list {

    position:absolute;

    z-index:2;

    left:36px;

    right:36px;

    bottom:38px;

    display:flex;

    flex-direction:column;

    gap:12px;

    padding-top:20px;

    border-top:
        1px solid
        rgba(255,255,255,.18);
}


.feature {

    display:flex;

    align-items:center;

    gap:10px;

    color:#e0f6ff;

    font-size:12px;

    font-weight:600;
}


.feature i {

    width:28px;

    height:28px;

    display:grid;

    place-items:center;

    border-radius:8px;

    color:#fff;

    background:
        rgba(255,255,255,.13);

    font-size:17px;
}


/* =========================================================
   FORM CARD
========================================================= */

.form-card {

    padding:38px 40px;

    background:
        rgba(255,255,255,.97);

    border:
        1px solid
        var(--line);

    border-radius:26px;

    box-shadow:
        0 20px 50px
        rgba(32,101,133,.12);
}


/* =========================================================
   HEADER
========================================================= */

.form-header {

    display:flex;

    align-items:center;

    gap:14px;

    margin-bottom:28px;
}


.form-header-icon {

    width:52px;

    height:52px;

    flex:0 0 auto;

    display:grid;

    place-items:center;

    border-radius:15px;

    color:var(--blue);

    background:var(--soft-blue);
}


.form-header-icon i {

    font-size:27px;
}


.form-header h2 {

    margin:0;

    font:
        800 27px
        'Manrope',
        sans-serif;

    letter-spacing:-.035em;
}


.form-header p {

    margin:5px 0 0;

    color:var(--muted);

    font-size:12px;
}


/* =========================================================
   FORM GRID
========================================================= */

.form-grid {

    display:grid;

    grid-template-columns:
        1fr 1fr;

    gap:18px;
}


.form-group {

    margin-bottom:18px;
}


.form-group.full {

    grid-column:
        1 / -1;
}


/* =========================================================
   LABEL
========================================================= */

label {

    display:flex;

    align-items:center;

    gap:6px;

    margin-bottom:8px;

    color:#36576a;

    font-size:12px;

    font-weight:800;
}


label i {

    color:var(--blue);

    font-size:16px;
}


/* =========================================================
   INPUT WRAPPER
========================================================= */

.input-wrap {

    position:relative;
}


.input-wrap > i {

    position:absolute;

    left:14px;

    top:50%;

    transform:
        translateY(-50%);

    color:#7c9baa;

    font-size:19px;

    pointer-events:none;

    z-index:2;
}


/* =========================================================
   INPUTS
========================================================= */

input[type="text"],
input[type="date"],
select,
input[type="time"] {

    width:100%;

    min-height:48px;

    padding:
        12px
        13px
        12px
        43px;

    font:
        14px
        'DM Sans',
        sans-serif;

    color:var(--ink);

    background:#fbfdff;

    border:
        1px solid
        #d3e4ec;

    border-radius:11px;

    outline:none;

    transition:
        border-color .2s ease,
        box-shadow .2s ease,
        background .2s ease;
}


input[type="text"]:focus,
input[type="date"]:focus,
select:focus,
input[type="time"]:focus {

    border-color:
        var(--blue);

    background:#fff;

    box-shadow:
        0 0 0 4px
        rgba(22,135,200,.10);
}


select {

    appearance:none;

    cursor:pointer;
}


/* =========================================================
   DATE INPUT
========================================================= */

input[type="date"] {

    cursor:pointer;
}


/* =========================================================
   TIME GROUP
========================================================= */

.time-grid {

    display:grid;

    grid-template-columns:
        1fr 1fr;

    gap:12px;
}


.time-box {

    position:relative;
}


.time-label {

    display:block;

    margin-bottom:6px;

    color:#8096a0;

    font-size:10px;

    font-weight:700;
}


.time-box input {

    padding-left:43px;
}


/* =========================================================
   PROFILE IMAGE
========================================================= */

.upload-box {

    position:relative;

    min-height:130px;

    display:flex;

    align-items:center;

    gap:18px;

    padding:16px;

    border:
        1.5px dashed
        #bddce8;

    border-radius:13px;

    background:#f8fcfe;

    transition:.2s ease;
}


.upload-box:hover {

    border-color:
        var(--blue);

    background:#f3fbff;
}


/* =========================================================
   PHOTO PREVIEW
========================================================= */

.photo-preview {

    width:86px;

    height:86px;

    flex:0 0 auto;

    display:grid;

    place-items:center;

    overflow:hidden;

    border-radius:50%;

    border:
        4px solid
        #e4f4fa;

    background:#eaf7fc;

    color:#71a5bb;
}


.photo-preview i {

    font-size:38px;
}


.photo-preview img {

    width:100%;

    height:100%;

    display:none;

    object-fit:cover;
}


/* =========================================================
   UPLOAD CONTENT
========================================================= */

.upload-content {

    min-width:0;

    flex:1;
}


.upload-content strong {

    display:block;

    margin-bottom:5px;

    color:var(--ink);

    font-size:13px;

    font-weight:800;
}


.upload-content span {

    display:block;

    margin-bottom:10px;

    color:#7a929d;

    font-size:10px;

    line-height:1.5;
}


input[type="file"] {

    width:100%;

    color:#607c89;

    font:
        11px
        'DM Sans',
        sans-serif;

    cursor:pointer;
}


input[type="file"]::file-selector-button {

    margin-right:9px;

    padding:
        8px
        11px;

    color:#126b9b;

    font:
        700 11px
        'DM Sans',
        sans-serif;

    background:#e3f4fc;

    border:0;

    border-radius:7px;

    cursor:pointer;
}


/* =========================================================
   GENDER
========================================================= */

.gender-wrap {

    position:relative;
}


.gender-wrap::after {

    content:"";

    position:absolute;

    right:14px;

    top:50%;

    transform:
        translateY(-50%);

    width:0;

    height:0;

    border-left:5px solid transparent;

    border-right:5px solid transparent;

    border-top:6px solid #76909b;

    pointer-events:none;
}


/* =========================================================
   DATE WRAP
========================================================= */

.date-wrap {

    position:relative;
}


/* =========================================================
   SUBMIT
========================================================= */

.submit-btn {

    width:100%;

    min-height:50px;

    display:flex;

    justify-content:center;

    align-items:center;

    gap:8px;

    margin-top:8px;

    padding:13px 20px;

    color:#fff;

    font:
        800 14px
        'DM Sans',
        sans-serif;

    background:
        linear-gradient(
            135deg,
            #168fd0,
            #1475b3
        );

    border:0;

    border-radius:11px;

    box-shadow:
        0 8px 18px
        rgba(20,127,194,.20);

    cursor:pointer;

    transition:
        transform .2s ease,
        box-shadow .2s ease;
}


.submit-btn:hover {

    transform:
        translateY(-2px);

    box-shadow:
        0 12px 24px
        rgba(20,127,194,.28);
}


.submit-btn i {

    font-size:19px;
}


/* =========================================================
   NOTE
========================================================= */

.form-note {

    display:flex;

    align-items:flex-start;

    gap:8px;

    margin-top:15px;

    padding:
        10px 12px;

    color:#6b8591;

    background:#f8fcfd;

    border:
        1px solid
        #dcecf3;

    border-radius:10px;

    font-size:10px;

    line-height:1.5;
}


.form-note i {

    flex:0 0 auto;

    color:var(--blue);

    font-size:16px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width:900px) {

    .page {

        width:min(700px,100%);

        grid-template-columns:1fr;
    }


    .doctor-intro {

        min-height:390px;
    }


    .feature-list {

        position:relative;

        left:auto;

        right:auto;

        bottom:auto;

        margin-top:45px;
    }
}


@media(max-width:650px) {

    body {

        padding:
            22px 12px;
    }


    .doctor-intro {

        padding:
            30px 25px;

        border-radius:20px;
    }


    .doctor-intro h1 {

        font-size:35px;
    }


    .form-card {

        padding:
            28px 20px;

        border-radius:20px;
    }


    .form-grid {

        grid-template-columns:1fr;
    }


    .form-group.full {

        grid-column:auto;
    }


    .time-grid {

        grid-template-columns:1fr 1fr;
    }


    .upload-box {

        align-items:flex-start;

        flex-direction:column;
    }


    .upload-content {

        width:100%;
    }
}


@media(max-width:420px) {

    .doctor-intro h1 {

        font-size:31px;
    }


    .form-header h2 {

        font-size:23px;
    }


    .form-header-icon {

        width:45px;

        height:45px;
    }


    .time-grid {

        grid-template-columns:1fr;
    }
}

</style>

</head>


<body>


<div class="page">


    <!-- =================================================
         LEFT DOCTOR INFORMATION
    ================================================== -->

    <section class="doctor-intro">


        <div class="doctor-icon">

            <i class='bx bxs-user-badge'></i>

        </div>


        <p class="intro-label">
            ClinicCare Administration
        </p>


        <h1>
            Add a new doctor.
        </h1>


        <p class="intro-text">

            Create a professional doctor profile by
            entering the doctor's personal information,
            department, duty schedule, gender, date and
            profile picture.

        </p>


        <div class="feature-list">


            <div class="feature">

                <i class='bx bx-user-check'></i>

                <span>
                    Professional doctor profile
                </span>

            </div>


            <div class="feature">

                <i class='bx bx-time-five'></i>

                <span>
                    Set accurate duty hours
                </span>

            </div>


            <div class="feature">

                <i class='bx bx-shield-check'></i>

                <span>
                    Securely connected to database
                </span>

            </div>


        </div>

    </section>



    <!-- =================================================
         FORM
    ================================================== -->

    <section class="form-card">


        <div class="form-header">


            <div class="form-header-icon">

                <i class='bx bx-user-plus'></i>

            </div>


            <div>

                <h2>
                    Doctor Information
                </h2>

                <p>
                    Enter the doctor's details below.
                </p>

            </div>


        </div>



        <form
            action=""
            method="POST"
            enctype="multipart/form-data"
        >


            <div class="form-grid">


                <!-- =================================================
                     ID
                ================================================== -->

                <!-- <div class="form-group">

                    <label for="id">

                        <i class='bx bx-id-card'></i>

                        Doctor ID -->

                    <!-- </label>


                    <div class="input-wrap">

                        <i class='bx bx-hash'></i>

                        <input
                            type="text"
                            id="id"
                            name="id"
                            placeholder="Enter doctor ID"
                            required
                        >

                    </div>

                </div> -->



                <!-- =================================================
                     NAME
                ================================================== -->

                <div class="form-group">

                    <label for="name">

                        <i class='bx bx-user'></i>

                        Doctor Name

                    </label>


                    <div class="input-wrap">

                        <i class='bx bx-user'></i>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter doctor name"
                            required
                        >

                    </div>

                </div>



                <!-- =================================================
                     DEGREE
                ================================================== -->

                <div class="form-group">

                    <label for="degree">

                        <i class='bx bx-certification'></i>

                        Degree

                    </label>


                    <div class="input-wrap">

                        <i class='bx bx-book-medical'></i>

                        <input
                            type="text"
                            id="degree"
                            name="degree"
                            placeholder="e.g. MBBS, MD"
                            required
                        >

                    </div>

                </div>



                <!-- =================================================
                     DEPARTMENT
                ================================================== -->

                <div class="form-group">

                    <label for="department">

                        <i class='bx bx-clinic'></i>

                        Department

                    </label>


                    <div class="input-wrap">

                        <i class='bx bx-plus-medical'></i>

                        <select
                            id="department"
                            name="department"
                            required
                        >

                            <option
                                value=""
                                selected
                                disabled
                            >
                                Select department
                            </option>


                            <option value="Dentist">
                                Dentist
                            </option>


                            <option value="Cardiologist">
                                Cardiologist
                            </option>


                            <option value="Orthopedic">
                                Orthopedic
                            </option>


                            <option value="Neurologist">
                                Neurologist
                            </option>


                            <option value="Otology">
                                Otology
                            </option>


                            <option value="General Doctor">
                                General Doctor
                            </option>


                            <option value="Eye Specialist">
                                Eye Specialist
                            </option>

                        </select>

                    </div>

                </div>



                <!-- =================================================
                     DUTY TIME
                ================================================== -->

                <div class="form-group full">

                    <label>

                        <i class='bx bx-time-five'></i>

                        Duty Time

                    </label>


                    <div class="time-grid">


                        <div class="time-box">

                            <span class="time-label">
                                Starting Time
                            </span>


                            <div class="input-wrap">

                                <i class='bx bx-time'></i>

                                <input
                                    type="time"
                                    id="duty_time_from"
                                    name="duty_time_from"
                                    required
                                >

                            </div>

                        </div>



                        <div class="time-box">

                            <span class="time-label">
                                Ending Time
                            </span>


                            <div class="input-wrap">

                                <i class='bx bx-time-five'></i>

                                <input
                                    type="time"
                                    id="duty_time_to"
                                    name="duty_time_to"
                                    required
                                >

                            </div>

                        </div>


                    </div>

                </div>



                <!-- =================================================
                     GENDER
                ================================================== -->

                <div class="form-group">

                    <label for="gender">

                        <i class='bx bx-male-female'></i>

                        Gender

                    </label>


                    <div class="gender-wrap">

                        <div class="input-wrap">

                            <i class='bx bx-user-circle'></i>

                            <select
                                id="gender"
                                name="gender"
                                required
                            >

                                <option
                                    value=""
                                    selected
                                    disabled
                                >
                                    Select gender
                                </option>


                                <option value="Male">
                                    Male
                                </option>


                                <option value="Female">
                                    Female
                                </option>

                            </select>

                        </div>

                    </div>

                </div>



                <!-- =================================================
                     DATE
                ================================================== -->

                <div class="form-group">

                    <label for="date">

                        <i class='bx bx-calendar'></i>

                        Date

                    </label>


                    <div class="date-wrap">

                        <div class="input-wrap">

                            <i class='bx bx-calendar-event'></i>

                            <input
                                type="date"
                                id="date"
                                name="date"
                                value="<?php echo date('Y-m-d'); ?>"
                                required
                            >

                        </div>

                    </div>

                </div>



                <!-- =================================================
                     PROFILE PICTURE
                ================================================== -->

                <div class="form-group full">

                    <label for="profile_picture">

                        <i class='bx bx-image-add'></i>

                        Profile Picture

                    </label>


                    <div class="upload-box">


                        <div class="photo-preview">

                            <i
                                class='bx bx-user'
                                id="preview-icon"
                            ></i>


                            <img
                                id="preview-image"
                                src=""
                                alt="Doctor preview"
                            >

                        </div>



                        <div class="upload-content">

                            <strong>
                                Upload Doctor Photo
                            </strong>


                            <span>

                                Choose a clear profile picture.
                                Maximum file size is 2MB.

                            </span>


                            <input
                                type="file"
                                id="profile_picture"
                                name="profile_picture"
                                accept="image/*"
                            >

                        </div>


                    </div>

                </div>


            </div>



            <!-- =================================================
                 NOTE
            ================================================== -->

            <div class="form-note">

                <i class='bx bx-info-circle'></i>

                <span>

                    Doctor information including the date
                    will be saved to the ClinicCare doctor
                    database.

                </span>

            </div>



            <!-- =================================================
                 SUBMIT
            ================================================== -->

            <button
                type="submit"
                class="submit-btn"
            >

                <i class='bx bx-user-plus'></i>

                Add Doctor

            </button>


        </form>


    </section>

</div>



<script>

/* =========================================================
   PROFILE IMAGE PREVIEW
========================================================= */

const profileInput =
    document.getElementById("profile_picture");


const previewImage =
    document.getElementById("preview-image");


const previewIcon =
    document.getElementById("preview-icon");


if (profileInput) {

    profileInput.addEventListener(
        "change",
        function() {

            const file = this.files[0];


            if (!file) {

                previewImage.style.display = "none";

                previewImage.src = "";

                previewIcon.style.display = "block";

                return;
            }


            if (!file.type.startsWith("image/")) {

                previewImage.style.display = "none";

                previewImage.src = "";

                previewIcon.style.display = "block";

                alert("Please select an image file.");

                this.value = "";

                return;
            }


            // Check maximum 2MB
            if (file.size > 2097152) {

                alert("Image size must be less than 2MB.");

                this.value = "";

                previewImage.style.display = "none";

                previewImage.src = "";

                previewIcon.style.display = "block";

                return;
            }


            const reader =
                new FileReader();


            reader.onload =
                function(event) {

                    previewImage.src =
                        event.target.result;

                    previewImage.style.display =
                        "block";

                    previewIcon.style.display =
                        "none";

                };


            reader.readAsDataURL(file);

        }
    );

}


/* =========================================================
   DUTY TIME VALIDATION
========================================================= */

const fromTime =
    document.getElementById("duty_time_from");

const toTime =
    document.getElementById("duty_time_to");


function validateDutyTime() {

    if (
        fromTime.value &&
        toTime.value &&
        fromTime.value >= toTime.value
    ) {

        toTime.setCustomValidity(
            "Duty ending time must be later than starting time."
        );

    } else {

        toTime.setCustomValidity("");

    }

}


if (fromTime && toTime) {

    fromTime.addEventListener(
        "change",
        validateDutyTime
    );

    toTime.addEventListener(
        "change",
        validateDutyTime
    );

}

</script>


</body>

</html>
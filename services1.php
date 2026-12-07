<?php 
// Database connection 
$host = "localhost"; // Replace with your host 
$username = "root"; // Replace with your database username 
$password = ""; // Replace with your database password 
$database = "project"; // Replace with your database name 
 
$conn = new mysqli($host, $username, $password, $database); 
 
// Check connection 
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
} 
 
// Handle form submission 
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) { 
        exit('Please choose a valid service image.'); 
    } 
 
    $eng_title = trim($_POST['eng_title'] ?? ''); 
    $myanmar_title = trim($_POST['myanmar_title'] ?? ''); 
    $description = trim($_POST['description'] ?? ''); 
    if ($eng_title === '' || $myanmar_title === '' || $description === '') { 
        exit('Please complete all service fields.'); 
    } 
 
    // Upload image to server 
    $uploadDir = "uploads/"; // Directory to store images 
    if (!is_dir($uploadDir)) { 
        mkdir($uploadDir, 0755, true); // Create directory if it doesn't exist 
    } 
 
    $imageName = basename($_FILES["image"]["name"]); 
    $imagePath = $uploadDir . $imageName; 
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath)) { 
        // Imported service tables use COL 1 to COL 5; COL 5 is the service ID. 
        $idResult = $conn->query("SELECT COALESCE(MAX(CAST(`COL 5` AS UNSIGNED)), 0) + 1 AS next_id FROM services3 WHERE `COL 5` REGEXP '^[0-9]+$'"); 
        $serviceId = (string) $idResult->fetch_assoc()['next_id']; 
 
        $sql = "INSERT INTO %s (`COL 1`, `COL 2`, `COL 3`, `COL 4`, `COL 5`) VALUES (?, ?, ?, ?, ?)"; 
        $conn->begin_transaction(); 
        try { 
            foreach (['services1', 'services3'] as $table) { 
                $statement = $conn->prepare(sprintf($sql, $table)); 
                $statement->bind_param("sssss", $imagePath, $eng_title, $myanmar_title, $description, $serviceId); 
                $statement->execute(); 
                $statement->close(); 
            } 
            $conn->commit(); 
            header("Location: Services3.php"); 
            exit(); 
        } catch (mysqli_sql_exception $exception) { 
            $conn->rollback(); 
            exit('Unable to save the service. Please try again.'); 
        } 
    } else { 
        echo "Error uploading image."; 
    } 
} 
 
$conn->close(); 
?> 

<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Upload Service | ClinicCare</title> 

    <!-- Boxicons -->
    <link 
        rel="stylesheet" 
        href="https://unpkg.com/boxicons/css/boxicons.min.css"
    >

    <!-- Google Fonts -->
    <link 
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" 
        rel="stylesheet"
    >

    <style> 

        /* =====================================================
           ROOT
        ===================================================== */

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

            --shadow:
                0 20px 50px
                rgba(32, 101, 133, .12);
        }


        /* =====================================================
           RESET
        ===================================================== */

        * {
            box-sizing:border-box;
        }

        html {
            scroll-behavior:smooth;
        }

        body {
            min-height:100vh;
            margin:0;

            display:flex;
            align-items:center;
            justify-content:center;

            padding:45px 20px;

            font-family:'DM Sans', sans-serif;

            color:var(--ink);

            background:
                radial-gradient(
                    circle at 10% 10%,
                    rgba(22,135,200,.12),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 90% 85%,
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


        /* =====================================================
           MAIN WRAPPER
        ===================================================== */

        .page {
            width:min(100%, 1080px);

            display:grid;

            grid-template-columns:
                .78fr
                1.22fr;

            gap:28px;

            align-items:stretch;
        }


        /* =====================================================
           LEFT INTRO CARD
        ===================================================== */

        .intro-card {

            position:relative;

            min-height:650px;

            overflow:hidden;

            padding:42px 36px;

            border-radius:26px;

            color:#fff;

            background:
                linear-gradient(
                    145deg,
                    #1687c8,
                    #126d9f
                );

            box-shadow:
                0 22px 50px
                rgba(18,109,159,.20);
        }


        /* Decorative circles */

        .intro-card::before {

            content:"";

            position:absolute;

            width:280px;
            height:280px;

            right:-135px;
            top:-100px;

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


        .intro-card::after {

            content:"";

            position:absolute;

            width:210px;
            height:210px;

            left:-120px;
            bottom:-100px;

            border-radius:50%;

            border:
                1px solid
                rgba(255,255,255,.10);
        }


        /* Medical icon */

        .medical-icon {

            position:relative;

            z-index:2;

            width:64px;
            height:64px;

            display:grid;
            place-items:center;

            border-radius:18px;

            color:#fff;

            background:
                rgba(255,255,255,.15);

            border:
                1px solid
                rgba(255,255,255,.15);

            box-shadow:
                0 10px 25px
                rgba(0,0,0,.08);
        }

        .medical-icon i {
            font-size:34px;
        }


        /* Small title */

        .intro-label {

            position:relative;

            z-index:2;

            margin:
                30px 0
                10px;

            color:#c8efff;

            font-size:12px;

            font-weight:800;

            letter-spacing:.13em;

            text-transform:uppercase;
        }


        /* Main title */

        .intro-card h1 {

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


        /* Description */

        .intro-text {

            position:relative;

            z-index:2;

            max-width:390px;

            margin:24px 0 0;

            color:#e2f6ff;

            font-size:14px;

            line-height:1.75;
        }


        /* Features */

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

            color:#dff6ff;

            font-size:12px;

            font-weight:600;
        }


        .feature i {

            width:27px;
            height:27px;

            display:grid;
            place-items:center;

            border-radius:8px;

            color:#fff;

            background:
                rgba(255,255,255,.13);

            font-size:16px;
        }


        /* =====================================================
           FORM CARD
        ===================================================== */

        .form-card {

            padding:38px 40px;

            background:rgba(255,255,255,.96);

            border:
                1px solid
                var(--line);

            border-radius:26px;

            box-shadow:var(--shadow);
        }


        /* Header */

        .form-header {

            display:flex;

            align-items:center;

            gap:14px;

            margin-bottom:30px;
        }


        .form-header-icon {

            width:50px;
            height:50px;

            flex:0 0 auto;

            display:grid;
            place-items:center;

            border-radius:14px;

            color:var(--blue);

            background:var(--soft-blue);
        }


        .form-header-icon i {
            font-size:25px;
        }


        .form-header h2 {

            margin:0;

            font:
                800 26px
                'Manrope',
                sans-serif;

            letter-spacing:-.035em;
        }


        .form-header p {

            margin:4px 0 0;

            color:var(--muted);

            font-size:12px;
        }


        /* =====================================================
           FORM GROUP
        ===================================================== */

        .form-group {
            margin-bottom:20px;
        }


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


        /* =====================================================
           INPUT
        ===================================================== */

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
        }


        input[type="text"],
        textarea {

            width:100%;

            padding:
                13px
                14px
                13px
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
        textarea:focus {

            border-color:
                var(--blue);

            background:#fff;

            box-shadow:
                0 0 0 4px
                rgba(22,135,200,.10);
        }


        textarea {

            min-height:125px;

            resize:vertical;

            line-height:1.6;

            padding-top:13px;
        }


        /* =====================================================
           FILE UPLOAD
        ===================================================== */

        .upload-area {

            position:relative;

            padding:18px;

            border:
                1.5px dashed
                #bcdce9;

            border-radius:13px;

            background:#f8fcfe;

            transition:.2s ease;
        }


        .upload-area:hover {

            border-color:
                var(--blue);

            background:#f3fbff;
        }


        input[type="file"] {

            width:100%;

            font:
                12px
                'DM Sans',
                sans-serif;

            color:#607c89;

            cursor:pointer;
        }


        input[type="file"]::file-selector-button {

            margin-right:12px;

            padding:
                9px
                14px;

            color:#126b9b;

            font:
                700 12px
                'DM Sans',
                sans-serif;

            background:#e3f4fc;

            border:0;

            border-radius:8px;

            cursor:pointer;

            transition:.2s ease;
        }


        input[type="file"]::file-selector-button:hover {

            background:#d4edf9;
        }


        .upload-hint {

            display:flex;

            align-items:center;

            gap:7px;

            margin-top:9px;

            color:#7b939e;

            font-size:10px;
        }


        .upload-hint i {

            color:var(--blue);

            font-size:15px;
        }


        /* =====================================================
           SUBMIT BUTTON
        ===================================================== */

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
                box-shadow .2s ease,
                background .2s ease;
        }


        .submit-btn:hover {

            transform:
                translateY(-2px);

            box-shadow:
                0 12px 24px
                rgba(20,127,194,.28);

            background:
                linear-gradient(
                    135deg,
                    #1288c7,
                    #126da9
                );
        }


        .submit-btn i {
            font-size:19px;
        }


        /* =====================================================
           BOTTOM NOTE
        ===================================================== */

        .form-note {

            display:flex;

            align-items:flex-start;

            gap:8px;

            margin-top:17px;

            padding:
                10px
                12px;

            border:
                1px solid
                #dcecf3;

            border-radius:10px;

            color:#6b8591;

            background:#f8fcfd;

            font-size:10px;

            line-height:1.5;
        }


        .form-note i {

            flex:0 0 auto;

            color:var(--blue);

            font-size:16px;
        }


        /* =====================================================
           IMAGE PREVIEW
        ===================================================== */

        .image-preview {

            display:none;

            margin-top:12px;

            overflow:hidden;

            border-radius:10px;

            border:
                1px solid
                #dcecf3;

            background:#fff;
        }


        .image-preview img {

            width:100%;

            height:130px;

            display:block;

            object-fit:cover;
        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media(max-width:900px) {

            .page {

                grid-template-columns:1fr;

                width:min(700px, 100%);
            }

            .intro-card {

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


        @media(max-width:600px) {

            body {

                padding:
                    22px 12px;
            }

            .intro-card {

                padding:
                    30px 25px;

                border-radius:20px;
            }

            .intro-card h1 {

                font-size:35px;
            }

            .form-card {

                padding:
                    28px 20px;

                border-radius:20px;
            }

            .form-header h2 {

                font-size:23px;
            }

            .form-header-icon {

                width:44px;
                height:44px;
            }

            .feature-list {

                left:auto;
                right:auto;
            }
        }


        @media(max-width:420px) {

            .intro-card h1 {

                font-size:31px;
            }

            .form-header {

                align-items:flex-start;
            }

            .form-header-icon {

                width:42px;
                height:42px;
            }

            .form-header-icon i {

                font-size:21px;
            }

            input[type="file"]::file-selector-button {

                padding:
                    8px
                    10px;
            }
        }

    </style> 
</head> 

<body> 

<div class="page">

    <!-- =================================================
         LEFT INTRO
    ================================================== -->

    <section class="intro-card">

        <div class="medical-icon">
            <i class='bx bxs-first-aid'></i>
        </div>

        <p class="intro-label">
            ClinicCare Administration
        </p>

        <h1>
            Add a new clinic service.
        </h1>

        <p class="intro-text">
            Create and publish a new service with
            its title, description, Myanmar translation,
            and professional service image.
        </p>

        <div class="feature-list">

            <div class="feature">
                <i class='bx bx-check'></i>
                <span>Organized service information</span>
            </div>

            <div class="feature">
                <i class='bx bx-image-add'></i>
                <span>High-quality service image</span>
            </div>

            <div class="feature">
                <i class='bx bx-shield-check'></i>
                <span>Connected with ClinicCare database</span>
            </div>

        </div>

    </section>


    <!-- =================================================
         FORM CARD
    ================================================== -->

    <section class="form-card">

        <div class="form-header">

            <div class="form-header-icon">
                <i class='bx bx-plus-medical'></i>
            </div>

            <div>

                <h2>
                    Upload Service
                </h2>

                <p>
                    Enter the service details below.
                </p>

            </div>

        </div>


        <form 
            action="services1.php" 
            method="POST" 
            enctype="multipart/form-data"
        >


            <!-- ENGLISH TITLE -->

            <div class="form-group">

                <label for="eng_title">
                    <i class='bx bx-text'></i>
                    English Title
                </label>

                <div class="input-wrap">

                    <i class='bx bx-heading'></i>

                    <input 
                        type="text" 
                        id="eng_title" 
                        name="eng_title" 
                        placeholder="Enter English service title"
                        required
                    >

                </div>

            </div>


            <!-- MYANMAR TITLE -->

            <div class="form-group">

                <label for="myanmar_title">
                    <i class='bx bx-language'></i>
                    Myanmar Title
                </label>

                <div class="input-wrap">

                    <i class='bx bx-edit-alt'></i>

                    <input 
                        type="text" 
                        id="myanmar_title" 
                        name="myanmar_title" 
                        placeholder="Enter Myanmar service title"
                        required
                    >

                </div>

            </div>


            <!-- DESCRIPTION -->

            <div class="form-group">

                <label for="description">
                    <i class='bx bx-detail'></i>
                    Description
                </label>

                <div class="input-wrap">

                    <i class='bx bx-notepad'></i>

                    <textarea 
                        id="description" 
                        name="description" 
                        rows="4" 
                        placeholder="Write a short description about this service..."
                        required
                    ></textarea>

                </div>

            </div>


            <!-- IMAGE -->

            <div class="form-group">

                <label for="image">
                    <i class='bx bx-image'></i>
                    Service Image
                </label>

                <div class="upload-area">

                    <input 
                        type="file" 
                        id="image" 
                        name="image" 
                        accept="image/*" 
                        required
                    >

                    <div class="upload-hint">

                        <i class='bx bx-info-circle'></i>

                        <span>
                            Select JPG, PNG, GIF, or another image format.
                        </span>

                    </div>

                    <div 
                        class="image-preview" 
                        id="image-preview"
                    >
                        <img 
                            id="preview-image" 
                            src="" 
                            alt="Image preview"
                        >
                    </div>

                </div>

            </div>


            <!-- SUBMIT -->

            <button 
                type="submit" 
                class="submit-btn"
            >

                <i class='bx bx-cloud-upload'></i>

                Submit Service

            </button>


            <!-- NOTE -->

            <div class="form-note">

                <i class='bx bx-info-circle'></i>

                <span>
                    Your service information will be saved
                    to the ClinicCare service database.
                </span>

            </div>

        </form>

    </section>

</div>


<script> 

    // Check if the image input is not empty before form submission 
    document.querySelector("form").addEventListener("submit", function(e) { 

        let imageInput = document.getElementById("image"); 
 
        if (imageInput.files.length === 0) { 
            alert("Please upload an image."); 
            e.preventDefault(); // Prevent form submission 
        } 
    });


    /* =====================================================
       IMAGE PREVIEW
       Design enhancement only
    ===================================================== */

    const imageInput =
        document.getElementById("image");

    const imagePreview =
        document.getElementById("image-preview");

    const previewImage =
        document.getElementById("preview-image");


    if (imageInput) {

        imageInput.addEventListener(
            "change",
            function() {

                const file = this.files[0];

                if (!file) {

                    imagePreview.style.display = "none";

                    previewImage.src = "";

                    return;
                }


                if (!file.type.startsWith("image/")) {

                    imagePreview.style.display = "none";

                    previewImage.src = "";

                    return;
                }


                const reader =
                    new FileReader();


                reader.onload =
                    function(event) {

                        previewImage.src =
                            event.target.result;

                        imagePreview.style.display =
                            "block";
                    };


                reader.readAsDataURL(file);

            }
        );

    }

</script> 

</body> 
</html>
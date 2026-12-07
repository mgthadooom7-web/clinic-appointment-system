
<?php
/*
|--------------------------------------------------------------------------
| ClinicCare Sign-Up Page
|--------------------------------------------------------------------------
| Database logic is NOT changed.
|
| Form submits to:
|     check.php
|
| Existing POST names:
|     full_name
|     email
|     password
|     confirm_password
|--------------------------------------------------------------------------
*/
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ClinicCare - Create an Account</title>

    <!-- Boxicons -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/boxicons/css/boxicons.min.css"
    >

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <style>

        /* =========================================================
           RESET
        ========================================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            width: 100%;
            min-height: 100%;
        }

        body {
            width: 100%;
            min-height: 100vh;

            margin: 0;
            padding: 0;

            font-family: "Poppins", sans-serif;

            color: #173b57;

            overflow-x: hidden;

            background:
                radial-gradient(
                    circle at 5% 55%,
                    rgba(67, 174, 247, 0.20),
                    transparent 25%
                ),
                radial-gradient(
                    circle at 96% 80%,
                    rgba(139, 124, 255, 0.17),
                    transparent 28%
                ),
                linear-gradient(
                    135deg,
                    #e9f7ff 0%,
                    #f5fbff 48%,
                    #f2efff 100%
                );
        }


        /* =========================================================
           BACKGROUND DECORATION
        ========================================================= */

        body::before {
            content: "";

            position: fixed;

            width: 450px;
            height: 450px;

            left: -210px;
            top: 250px;

            border-radius: 50%;

            background: rgba(73, 174, 244, 0.10);

            pointer-events: none;

            z-index: 0;
        }

        body::after {
            content: "";

            position: fixed;

            width: 520px;
            height: 520px;

            right: -250px;
            bottom: -180px;

            border-radius: 50%;

            background: rgba(142, 127, 255, 0.10);

            pointer-events: none;

            z-index: 0;
        }


        /* =========================================================
           NAVBAR
        ========================================================= */

        header {
            width: 100%;
            height: 76px;

            position: sticky;

            top: 0;
            left: 0;

            z-index: 100;

            display: flex;
            align-items: center;

            background: rgba(255, 255, 255, 0.97);

            border-bottom: 1px solid rgba(32, 111, 164, 0.08);

            box-shadow:
                0 5px 22px rgba(39, 104, 145, 0.07);

            backdrop-filter: blur(15px);
        }

        .nav-wrap {
            width: min(1340px, calc(100% - 56px));

            height: 100%;

            margin: 0 auto;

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

            flex-shrink: 0;

            color: #166fa4;

            font-size: 25px;

            font-weight: 700;

            letter-spacing: -0.6px;
        }

        .logo i {
            width: 42px;
            height: 42px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 12px;

            background:
                linear-gradient(
                    135deg,
                    #269bd4,
                    #3caee3
                );

            color: #ffffff;

            font-size: 24px;

            box-shadow:
                0 7px 18px rgba(36, 146, 204, 0.20);
        }


        /* =========================================================
           NAVIGATION
        ========================================================= */

        nav {
            flex: 1;

            display: flex;

            align-items: center;

            justify-content: center;
        }

        nav ul {
            margin: 0;
            padding: 0;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 42px;

            list-style: none;
        }

        nav li {
            margin: 0;
            padding: 0;
        }

        nav a {
            position: relative;

            display: inline-flex;

            align-items: center;

            padding: 8px 0;

            color: #496c81;

            text-decoration: none;

            font-size: 16px;

            font-weight: 600;

            transition: color 0.25s ease;
        }

        nav a::after {
            content: "";

            position: absolute;

            left: 50%;
            bottom: 0;

            width: 0;
            height: 2px;

            transform: translateX(-50%);

            border-radius: 10px;

            background: #1684bd;

            transition: width 0.25s ease;
        }

        nav a:hover,
        nav a.active {
            color: #0877b1;
        }

        nav a:hover::after,
        nav a.active::after {
            width: 70%;
        }


        /* =========================================================
           LOGIN BUTTON
        ========================================================= */

        .profile {
            height: 44px;

            padding: 0 18px;

            display: inline-flex;

            align-items: center;
            justify-content: center;

            gap: 8px;

            flex-shrink: 0;

            border-radius: 12px;

            background: #e7f5f4;

            color: #0875a9;

            text-decoration: none;

            font-size: 15px;

            font-weight: 600;

            transition:
                background 0.25s ease,
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }

        .profile i {
            font-size: 21px;
        }

        .profile:hover {
            background: #d9efed;

            transform: translateY(-1px);

            box-shadow:
                0 7px 18px rgba(25, 120, 150, 0.10);
        }


        /* =========================================================
           SIGNUP AREA
        ========================================================= */

        .signup-wrapper {
            width: 100%;

            min-height: calc(100vh - 76px);

            padding: 25px 20px 40px;

            display: flex;

            align-items: flex-start;

            justify-content: center;

            position: relative;

            z-index: 2;
        }

        .signup-container {
            width: 100%;

            max-width: 500px;

            padding: 28px 32px 25px;

            position: relative;

            z-index: 5;

            background: rgba(255, 255, 255, 0.96);

            border: 1px solid rgba(197, 222, 239, 0.90);

            border-radius: 20px;

            box-shadow:
                0 20px 50px rgba(51, 105, 145, 0.12),
                0 6px 20px rgba(53, 100, 140, 0.06);

            backdrop-filter: blur(15px);
        }


        /* =========================================================
           ACCOUNT ICON
        ========================================================= */

        .account-icon {
            width: 68px;
            height: 68px;

            margin: 0 auto 10px;

            display: flex;

            align-items: center;
            justify-content: center;

            border: 2px solid #299cf5;

            border-radius: 50%;

            color: #258de4;

            background: #ffffff;

            box-shadow:
                0 8px 22px rgba(38, 143, 225, 0.13);
        }

        .account-icon i {
            font-size: 38px;
        }


        /* =========================================================
           TITLE
        ========================================================= */

        .signup-form h2 {
            margin-bottom: 4px;

            color: #183e59;

            text-align: center;

            font-size: 27px;

            line-height: 1.2;

            font-weight: 700;
        }

        .subtitle {
            margin-bottom: 17px;

            color: #6d899c;

            text-align: center;

            font-size: 13px;
        }


        /* =========================================================
           INPUTS
        ========================================================= */

        .input-group {
            width: 100%;

            height: 52px;

            margin-bottom: 10px;

            display: flex;

            align-items: center;

            position: relative;

            overflow: hidden;

            border: 1px solid #d4e7f5;

            border-radius: 12px;

            background: rgba(255, 255, 255, 0.98);

            box-shadow:
                0 4px 12px rgba(51, 111, 151, 0.035);

            transition:
                border-color 0.25s ease,
                box-shadow 0.25s ease;
        }

        .input-group:focus-within {
            border-color: #299cf5;

            box-shadow:
                0 0 0 3px rgba(41, 156, 245, 0.08);
        }

        .input-group .icon {
            width: 52px;
            height: 100%;

            flex-shrink: 0;

            display: flex;

            align-items: center;
            justify-content: center;

            color: #137bb5;

            background:
                linear-gradient(
                    135deg,
                    #f3faff,
                    #eaf5fd
                );

            border-right: 1px solid #dcebf6;
        }

        .input-group .icon i {
            font-size: 21px;
        }

        .input-group input {
            width: 100%;

            height: 100%;

            padding: 0 48px 0 14px;

            border: none;

            outline: none;

            background: transparent;

            color: #284b63;

            font-family: "Poppins", sans-serif;

            font-size: 13px;
        }

        .input-group input::placeholder {
            color: #8aa0af;
        }


        /* =========================================================
           PASSWORD BUTTON
        ========================================================= */

        .password-toggle {
            width: 36px;
            height: 36px;

            position: absolute;

            top: 50%;
            right: 5px;

            transform: translateY(-50%);

            display: flex;

            align-items: center;
            justify-content: center;

            padding: 0;

            border: none;

            border-radius: 8px;

            background: transparent;

            color: #287ba8;

            font-size: 19px;

            cursor: pointer;
        }

        .password-toggle:hover {
            background: #eef8fd;
        }


        /* =========================================================
           SIGN UP BUTTON
        ========================================================= */

        .signup-form > button[type="submit"] {
            width: 100%;

            height: 50px;

            margin-top: 3px;

            border: none;

            border-radius: 12px;

            background:
                linear-gradient(
                    100deg,
                    #0877d9 0%,
                    #2096ed 50%,
                    #40a9ef 100%
                );

            color: #ffffff;

            font-family: "Poppins", sans-serif;

            font-size: 14px;

            font-weight: 600;

            cursor: pointer;

            box-shadow:
                0 9px 20px rgba(28, 125, 224, 0.20);

            transition:
                transform 0.2s ease,
                box-shadow 0.2s ease;
        }

        .signup-form > button[type="submit"]:hover {
            transform: translateY(-1px);

            box-shadow:
                0 12px 24px rgba(28, 125, 224, 0.25);
        }

        .signup-form > button[type="submit"]:active {
            transform: translateY(0);
        }


        /* =========================================================
           ERROR MESSAGE
        ========================================================= */

        .error-message {
            min-height: 18px;

            margin-top: 7px;

            color: #dc3545;

            text-align: center;

            font-size: 11px;

            line-height: 1.5;
        }


        /* =========================================================
           LOGIN LINK
        ========================================================= */

        .login-link {
            margin-top: 7px;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 4px;

            color: #71889a;

            text-align: center;

            font-size: 12px;
        }

        .login-link a {
            color: #0877b1;

            text-decoration: none;

            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }


        /* =========================================================
           VALID / INVALID
        ========================================================= */

        .input-valid {
            border-color: #31b66f !important;
        }

        .input-invalid {
            border-color: #dc3545 !important;
        }


        /* =========================================================
           TABLET
        ========================================================= */

        @media (max-width: 900px) {

            .nav-wrap {
                width: calc(100% - 36px);
            }

            nav ul {
                gap: 25px;
            }

            nav a {
                font-size: 14px;
            }

            .signup-wrapper {
                padding-top: 35px;
            }

            .signup-container {
                max-width: 570px;
            }
        }


        /* =========================================================
           MOBILE
        ========================================================= */

        @media (max-width: 700px) {

            header {
                height: 68px;
            }

            .nav-wrap {
                width: calc(100% - 28px);

                gap: 10px;
            }

            .logo {
                font-size: 20px;
            }

            .logo i {
                width: 37px;
                height: 37px;

                border-radius: 10px;

                font-size: 21px;
            }

            nav {
                display: none;
            }

            .profile {
                height: 40px;

                padding: 0 13px;

                border-radius: 10px;

                font-size: 13px;
            }

            .profile i {
                font-size: 19px;
            }

            .signup-wrapper {
                min-height: calc(100vh - 68px);

                padding: 25px 13px 40px;

                align-items: flex-start;
            }

            .signup-container {
                max-width: 100%;

                padding: 30px 20px 28px;

                border-radius: 20px;
            }

            .account-icon {
                width: 72px;
                height: 72px;

                margin-bottom: 13px;
            }

            .account-icon i {
                font-size: 40px;
            }

            .signup-form h2 {
                font-size: 27px;
            }

            .subtitle {
                margin-bottom: 21px;

                font-size: 13px;
            }

            .input-group {
                height: 54px;

                margin-bottom: 11px;

                border-radius: 13px;
            }

            .input-group .icon {
                width: 55px;
            }

            .input-group .icon i {
                font-size: 22px;
            }

            .input-group input {
                font-size: 14px;

                padding-left: 14px;

                padding-right: 48px;
            }

            .password-toggle {
                width: 38px;
                height: 38px;

                right: 6px;

                font-size: 20px;
            }

            .signup-form > button[type="submit"] {
                height: 53px;

                font-size: 15px;

                border-radius: 12px;
            }
        }


        /* =========================================================
           SMALL MOBILE
        ========================================================= */

        @media (max-width: 400px) {

            .nav-wrap {
                width: calc(100% - 20px);
            }

            .logo {
                font-size: 18px;
            }

            .logo i {
                width: 34px;
                height: 34px;

                font-size: 19px;
            }

            .profile {
                padding: 0 10px;

                font-size: 12px;
            }

            .profile i {
                font-size: 17px;
            }

            .signup-container {
                padding: 25px 14px;
            }

            .signup-form h2 {
                font-size: 24px;
            }

            .subtitle {
                font-size: 12px;
            }
        }


        /* =========================================================
           VERY SMALL MOBILE
        ========================================================= */

        @media (max-width: 340px) {

            .logo {
                font-size: 16px;
            }

            .logo i {
                width: 32px;
                height: 32px;
            }

            .profile span {
                display: none;
            }

            .profile {
                width: 38px;

                padding: 0;
            }

            .signup-form h2 {
                font-size: 22px;
            }
        }

    </style>

</head>


<body>


    <!-- =========================================================
         NAVBAR
    ========================================================= -->

    <header>

        <div class="nav-wrap">

            <!-- LOGO -->

            <div class="logo">

                <i class="bx bxs-plus-circle"></i>

                <span>ClinicCare</span>

            </div>


            <!-- NAVIGATION -->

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
                        <a href="contant.php">
                            Contact
                        </a>
                    </li>

                </ul>

            </nav>


            <!-- LOGIN -->

            <a
                href="form.php"
                class="profile"
            >

                <i class="bx bx-log-in"></i>

                <span>Login</span>

            </a>

        </div>

    </header>


    <!-- =========================================================
         SIGNUP AREA
    ========================================================= -->

    <main class="signup-wrapper">

        <div class="signup-container">

            <form
                class="signup-form"
                action="check.php"
                method="post"
                id="signupForm"
                enctype="multipart/form-data"
                novalidate
            >

                <!-- ACCOUNT ICON -->

                <div class="account-icon">

                    <i class="bx bx-user"></i>

                </div>


                <!-- TITLE -->

                <h2>
                    Create an Account
                </h2>

                <p class="subtitle">
                    Sign up to book your appointment
                </p>


                <!-- FULL NAME -->

                <div
                    class="input-group"
                    id="fullnameGroup"
                >

                    <span class="icon">
                        <i class="bx bx-user"></i>
                    </span>

                    <input
                        type="text"
                        id="fullname"
                        name="full_name"
                        placeholder="Full Name"
                        autocomplete="name"
                        maxlength="100"
                        required
                    >

                </div>


                <!-- EMAIL -->

                <div
                    class="input-group"
                    id="emailGroup"
                >

                    <span class="icon">
                        <i class="bx bx-envelope"></i>
                    </span>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Email Address"
                        autocomplete="email"
                        maxlength="150"
                        required
                    >

                </div>


                <!-- PASSWORD -->

                <div
                    class="input-group"
                    id="passwordGroup"
                >

                    <span class="icon">
                        <i class="bx bx-lock-alt"></i>
                    </span>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Password"
                        autocomplete="new-password"
                        maxlength="50"
                        required
                    >

                    <button
                        class="password-toggle"
                        type="button"
                        aria-label="Show password"
                        data-password-toggle="password"
                    >

                        <i class="bx bx-hide"></i>

                    </button>

                </div>


                <!-- CONFIRM PASSWORD -->

                <div
                    class="input-group"
                    id="confirmPasswordGroup"
                >

                    <span class="icon">
                        <i class="bx bx-lock-alt"></i>
                    </span>

                    <input
                        type="password"
                        id="confirm-password"
                        name="confirm_password"
                        placeholder="Confirm Password"
                        autocomplete="new-password"
                        maxlength="50"
                        required
                    >

                    <button
                        class="password-toggle"
                        type="button"
                        aria-label="Show password"
                        data-password-toggle="confirm-password"
                    >

                        <i class="bx bx-hide"></i>

                    </button>

                </div>


                <!-- SUBMIT -->

                <button type="submit">
                    Sign Up
                </button>


                <!-- ERROR MESSAGE -->

                <p
                    class="error-message"
                    id="errorMessage"
                    aria-live="polite"
                ></p>


                <!-- LOGIN LINK -->

                <p class="login-link">

                    <span>
                        Already have an account?
                    </span>

                    <a href="form.php">
                        Login
                    </a>

                </p>

            </form>

        </div>

    </main>


    <!-- =========================================================
         JAVASCRIPT VALIDATION
    ========================================================= -->

    <script>

        document.addEventListener("DOMContentLoaded", function () {

            /* =====================================================
               FORM ELEMENTS
            ===================================================== */

            const signupForm =
                document.getElementById("signupForm");

            const fullname =
                document.getElementById("fullname");

            const email =
                document.getElementById("email");

            const password =
                document.getElementById("password");

            const confirmPassword =
                document.getElementById("confirm-password");

            const errorMessage =
                document.getElementById("errorMessage");


            const fullnameGroup =
                document.getElementById("fullnameGroup");

            const emailGroup =
                document.getElementById("emailGroup");

            const passwordGroup =
                document.getElementById("passwordGroup");

            const confirmPasswordGroup =
                document.getElementById("confirmPasswordGroup");


            /* =====================================================
               REGULAR EXPRESSIONS
            ===================================================== */


            /*
            ---------------------------------------------------------
            FULL NAME REGEX

            Each word:
            - First letter MUST be CAPITAL
            - Remaining letters MUST be lowercase
            - English letters only
            - One space between words

            Correct:
                Aung Aung
                Mg Mg
                John Smith
                Aung Ko Min

            Wrong:
                aung aung
                Aung aung
                AUNG AUNG
                Aung123
                Aung@Aung
                Aung  Aung
            ---------------------------------------------------------
            */

            const nameRegex =
                /^[A-Z][a-z]*(?:\s[A-Z][a-z]*)*$/;


            /*
            ---------------------------------------------------------
            EMAIL REGEX

            MUST be Gmail.

            Correct:
                aung@gmail.com
                john123@gmail.com
                john.smith@gmail.com
                aung123@yahoo.com  <-- WRONG

            Wrong:
                aung@gmail
                aung@yahoo.com
                @gmail.com
                aung@gmail.co
                aung@gmail.
            ---------------------------------------------------------
            */

            const emailRegex =
                /^[A-Za-z0-9._%+-]+@gmail\.com$/i;


            /*
            ---------------------------------------------------------
            PASSWORD REGEX

            Requirements:
            - Minimum 8 characters
            - At least 1 uppercase
            - At least 1 lowercase
            - At least 1 number
            - At least 1 special character

            Allowed special characters:
                @ $ ! % * ? &

            Correct:
                Clinic@123
                Password@1
                Aung@2026

            Wrong:
                password
                Password
                password123
                PASSWORD123
                Pass123
            ---------------------------------------------------------
            */

            const passwordRegex =
                /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;


            /* =====================================================
               PASSWORD SHOW / HIDE
            ===================================================== */

            const passwordButtons =
                document.querySelectorAll(".password-toggle");


            passwordButtons.forEach(function (button) {

                button.addEventListener("click", function () {

                    const inputId =
                        button.getAttribute("data-password-toggle");

                    const input =
                        document.getElementById(inputId);

                    const icon =
                        button.querySelector("i");


                    if (!input || !icon) {
                        return;
                    }


                    if (input.type === "password") {

                        input.type = "text";

                        icon.classList.remove("bx-hide");

                        icon.classList.add("bx-show");

                        button.setAttribute(
                            "aria-label",
                            "Hide password"
                        );

                    }

                    else {

                        input.type = "password";

                        icon.classList.remove("bx-show");

                        icon.classList.add("bx-hide");

                        button.setAttribute(
                            "aria-label",
                            "Show password"
                        );

                    }

                });

            });


            /* =====================================================
               SHOW ERROR WITH ALERT
            ===================================================== */

            function showError(message, input, group) {

                errorMessage.textContent = message;

                group.classList.remove("input-valid");

                group.classList.add("input-invalid");

                alert(message);

                input.focus();

            }


            /* =====================================================
               CLEAR VALIDATION
            ===================================================== */

            function clearValidation() {

                fullnameGroup.classList.remove(
                    "input-valid",
                    "input-invalid"
                );

                emailGroup.classList.remove(
                    "input-valid",
                    "input-invalid"
                );

                passwordGroup.classList.remove(
                    "input-valid",
                    "input-invalid"
                );

                confirmPasswordGroup.classList.remove(
                    "input-valid",
                    "input-invalid"
                );

                errorMessage.textContent = "";

            }


            /* =====================================================
               FORM SUBMIT VALIDATION
            ===================================================== */

            signupForm.addEventListener(
                "submit",
                function (event) {

                    event.preventDefault();

                    clearValidation();


                    /* =============================================
                       FULL NAME
                    ============================================= */

                    const nameValue =
                        fullname.value.trim();


                    if (nameValue === "") {

                        showError(
                            "Please enter your Full Name.",
                            fullname,
                            fullnameGroup
                        );

                        return;
                    }


                    if (!nameRegex.test(nameValue)) {

                        showError(
                            "Invalid Full Name!\n\nEach word must start with a capital letter.\nExample: Aung Aung",
                            fullname,
                            fullnameGroup
                        );

                        return;
                    }


                    fullnameGroup.classList.add(
                        "input-valid"
                    );


                    /* =============================================
                       EMAIL
                    ============================================= */

                    const emailValue =
                        email.value.trim();


                    if (emailValue === "") {

                        showError(
                            "Please enter your Email Address.",
                            email,
                            emailGroup
                        );

                        return;
                    }


                    if (!emailRegex.test(emailValue)) {

                        showError(
                            "Invalid Email!\n\nPlease use a Gmail address ending with @gmail.com.\n\nExample: aung@gmail.com",
                            email,
                            emailGroup
                        );

                        return;
                    }


                    emailGroup.classList.add(
                        "input-valid"
                    );


                    /* =============================================
                       PASSWORD
                    ============================================= */

                    const passwordValue =
                        password.value;


                    if (passwordValue === "") {

                        showError(
                            "Please enter your Password.",
                            password,
                            passwordGroup
                        );

                        return;
                    }


                    if (!passwordRegex.test(passwordValue)) {

                        showError(
                            "Invalid Password!\n\nPassword must contain:\n• At least 8 characters\n• 1 uppercase letter\n• 1 lowercase letter\n• 1 number\n• 1 special character (@ $ ! % * ? &)\n\nExample: Clinic@123",
                            password,
                            passwordGroup
                        );

                        return;
                    }


                    passwordGroup.classList.add(
                        "input-valid"
                    );


                    /* =============================================
                       CONFIRM PASSWORD
                    ============================================= */

                    const confirmValue =
                        confirmPassword.value;


                    if (confirmValue === "") {

                        showError(
                            "Please confirm your Password.",
                            confirmPassword,
                            confirmPasswordGroup
                        );

                        return;
                    }


                    if (!passwordRegex.test(confirmValue)) {

                        showError(
                            "Invalid Confirm Password!\n\nConfirm Password must follow the same password format.",
                            confirmPassword,
                            confirmPasswordGroup
                        );

                        return;
                    }


                    if (passwordValue !== confirmValue) {

                        showError(
                            "Password and Confirm Password do not match!",
                            confirmPassword,
                            confirmPasswordGroup
                        );

                        return;
                    }


                    confirmPasswordGroup.classList.add(
                        "input-valid"
                    );


                    /* =============================================
                       ALL VALID
                    ============================================= */

                    errorMessage.textContent = "";


                    /*
                    -------------------------------------------------
                    ALL REGEX VALID

                    Now submit to check.php.

                    POST names remain unchanged:
                        full_name
                        email
                        password
                        confirm_password
                    -------------------------------------------------
                    */

                    signupForm.submit();

                }
            );


            /* =====================================================
               LIVE FULL NAME VALIDATION
            ===================================================== */

            fullname.addEventListener(
                "input",
                function () {

                    const value =
                        fullname.value.trim();

                    fullnameGroup.classList.remove(
                        "input-valid",
                        "input-invalid"
                    );

                    if (value === "") {
                        return;
                    }

                    if (nameRegex.test(value)) {

                        fullnameGroup.classList.add(
                            "input-valid"
                        );

                    }

                    else {

                        fullnameGroup.classList.add(
                            "input-invalid"
                        );

                    }

                }
            );


            /* =====================================================
               LIVE EMAIL VALIDATION
            ===================================================== */

            email.addEventListener(
                "input",
                function () {

                    const value =
                        email.value.trim();

                    emailGroup.classList.remove(
                        "input-valid",
                        "input-invalid"
                    );

                    if (value === "") {
                        return;
                    }

                    if (emailRegex.test(value)) {

                        emailGroup.classList.add(
                            "input-valid"
                        );

                    }

                    else {

                        emailGroup.classList.add(
                            "input-invalid"
                        );

                    }

                }
            );


            /* =====================================================
               LIVE PASSWORD VALIDATION
            ===================================================== */

            password.addEventListener(
                "input",
                function () {

                    const value =
                        password.value;

                    passwordGroup.classList.remove(
                        "input-valid",
                        "input-invalid"
                    );


                    if (value === "") {
                        return;
                    }


                    if (passwordRegex.test(value)) {

                        passwordGroup.classList.add(
                            "input-valid"
                        );

                    }

                    else {

                        passwordGroup.classList.add(
                            "input-invalid"
                        );

                    }


                    /* Re-check Confirm Password */

                    if (confirmPassword.value !== "") {

                        confirmPasswordGroup.classList.remove(
                            "input-valid",
                            "input-invalid"
                        );


                        if (
                            passwordRegex.test(
                                confirmPassword.value
                            )
                            &&
                            confirmPassword.value === value
                        ) {

                            confirmPasswordGroup.classList.add(
                                "input-valid"
                            );

                        }

                        else {

                            confirmPasswordGroup.classList.add(
                                "input-invalid"
                            );

                        }

                    }

                }
            );


            /* =====================================================
               LIVE CONFIRM PASSWORD VALIDATION
            ===================================================== */

            confirmPassword.addEventListener(
                "input",
                function () {

                    const value =
                        confirmPassword.value;

                    confirmPasswordGroup.classList.remove(
                        "input-valid",
                        "input-invalid"
                    );


                    if (value === "") {
                        return;
                    }


                    if (
                        passwordRegex.test(value)
                        &&
                        value === password.value
                    ) {

                        confirmPasswordGroup.classList.add(
                            "input-valid"
                        );

                    }

                    else {

                        confirmPasswordGroup.classList.add(
                            "input-invalid"
                        );

                    }

                }
            );

        });

    </script>

</body>

</html>


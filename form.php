<?php
/*
|--------------------------------------------------------------------------
| ClinicCare User Login Page
|--------------------------------------------------------------------------
| Normal user login:
|     logincheck.php
|
| Admin login:
|     admin@gmail.com
|     admin123
|
| Admin redirect:
|     m4.php
|--------------------------------------------------------------------------
*/
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ClinicCare - Login</title>

    <!-- Boxicons -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/boxicons/css/boxicons.min.css"
    >

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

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

            gap: 42px;

            list-style: none;
        }


        nav a {
            position: relative;

            display: inline-flex;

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
           NAVBAR LOGIN BUTTON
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
           LOGIN WRAPPER
        ========================================================= */

        .login-wrapper {
            width: 100%;

            min-height: calc(100vh - 76px);

            padding: 35px 20px 50px;

            display: flex;

            align-items: flex-start;

            justify-content: center;

            position: relative;

            z-index: 2;
        }


        /* =========================================================
           SMALL LOGIN CARD
        ========================================================= */

        .login-container {
            width: 100%;

            max-width: 500px;

            padding: 32px 38px 28px;

            background: rgba(255, 255, 255, 0.96);

            border: 1px solid rgba(197, 222, 239, 0.90);

            border-radius: 22px;

            box-shadow:
                0 22px 55px rgba(51, 105, 145, 0.12),
                0 7px 22px rgba(53, 100, 140, 0.06);

            backdrop-filter: blur(15px);

            position: relative;

            z-index: 5;
        }


        /* =========================================================
           LOGIN FORM
        ========================================================= */

        .login-form {
            width: 100%;
        }


        /* =========================================================
           ACCOUNT ICON
        ========================================================= */

        .account-icon {
            width: 70px;
            height: 70px;

            margin: 0 auto 12px;

            display: flex;

            align-items: center;
            justify-content: center;

            border: 3px solid #299cf5;

            border-radius: 50%;

            color: #258de4;

            background: #ffffff;

            box-shadow:
                0 10px 25px rgba(38, 143, 225, 0.13);
        }


        .account-icon i {
            font-size: 38px;
        }


        /* =========================================================
           TITLE
        ========================================================= */

        .login-form h2 {
            margin-bottom: 5px;

            color: #183e59;

            text-align: center;

            font-size: 29px;

            line-height: 1.2;

            font-weight: 700;
        }


        .subtitle {
            margin-bottom: 21px;

            color: #6d899c;

            text-align: center;

            font-size: 13px;
        }


        /* =========================================================
           INPUT GROUP
        ========================================================= */

        .input-group {
            width: 100%;

            height: 53px;

            margin-bottom: 12px;

            display: flex;

            align-items: center;

            position: relative;

            overflow: hidden;

            border: 1px solid #d4e7f5;

            border-radius: 13px;

            background: #ffffff;

            transition:
                border-color 0.25s ease,
                box-shadow 0.25s ease;
        }


        .input-group:focus-within {
            border-color: #39a4f4;

            box-shadow:
                0 0 0 4px rgba(47, 158, 239, 0.08),
                0 7px 18px rgba(55, 126, 180, 0.08);
        }


        /* =========================================================
           INPUT ICON
        ========================================================= */

        .input-group .icon {
            width: 55px;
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


        /* =========================================================
           INPUT
        ========================================================= */

        .input-group input {
            width: 100%;
            height: 100%;

            padding: 0 15px;

            border: none;

            outline: none;

            background: transparent;

            color: #284b63;

            font-family: "Poppins", sans-serif;

            font-size: 14px;
        }


        .input-group input::placeholder {
            color: #748ba9;
        }


        /* =========================================================
           LOGIN BUTTON
        ========================================================= */

        .login-form > button[type="submit"] {
            width: 100%;

            height: 52px;

            margin-top: 5px;

            border: none;

            border-radius: 13px;

            background:
                linear-gradient(
                    100deg,
                    #0877d9 0%,
                    #2096ed 50%,
                    #40a9ef 100%
                );

            color: #ffffff;

            font-family: "Poppins", sans-serif;

            font-size: 15px;

            font-weight: 600;

            cursor: pointer;

            box-shadow:
                0 10px 23px rgba(28, 125, 224, 0.20);

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }


        .login-form > button[type="submit"]:hover {
            transform: translateY(-2px);

            box-shadow:
                0 14px 28px rgba(28, 125, 224, 0.26);
        }


        .login-form > button[type="submit"]:active {
            transform: translateY(0);
        }


        /* =========================================================
           ERROR MESSAGE
        ========================================================= */

        .error-message {
            min-height: 17px;

            margin-top: 7px;

            color: #dc3545;

            text-align: center;

            font-size: 12px;

            font-weight: 500;
        }


        /* =========================================================
           REGISTER LINK
        ========================================================= */

        .register-link {
            margin-top: 9px;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 4px;

            color: #71889a;

            text-align: center;

            font-size: 12px;
        }


        .register-link a {
            color: #0879c4;

            font-weight: 600;

            text-decoration: none;
        }


        .register-link a:hover {
            color: #005b96;

            text-decoration: underline;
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

                font-size: 21px;
            }


            nav {
                display: none;
            }


            .profile {
                height: 40px;

                padding: 0 13px;

                font-size: 13px;
            }


            .profile i {
                font-size: 19px;
            }


            .login-wrapper {
                min-height: calc(100vh - 68px);

                padding: 22px 13px 35px;
            }


            .login-container {
                max-width: 100%;

                padding: 27px 20px 25px;

                border-radius: 19px;
            }


            .account-icon {
                width: 62px;
                height: 62px;
            }


            .account-icon i {
                font-size: 34px;
            }


            .login-form h2 {
                font-size: 25px;
            }


            .subtitle {
                font-size: 12px;
            }


            .input-group {
                height: 51px;
            }


            .input-group .icon {
                width: 50px;
            }


            .input-group .icon i {
                font-size: 20px;
            }


            .input-group input {
                font-size: 13px;
            }


            .login-form > button[type="submit"] {
                height: 50px;

                font-size: 14px;
            }

        }


        /* =========================================================
           SMALL MOBILE
        ========================================================= */

        @media (max-width: 400px) {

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


            .login-container {
                padding: 24px 14px;
            }


            .login-form h2 {
                font-size: 23px;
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


            .login-form h2 {
                font-size: 21px;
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
         LOGIN FORM
    ========================================================= -->

    <main class="login-wrapper">

        <div class="login-container">

            <form
                class="login-form"
                id="loginForm"
                action="logincheck.php"
                method="POST"
            >


                <!-- ACCOUNT ICON -->

                <div class="account-icon">

                    <i class="bx bx-user"></i>

                </div>


                <!-- TITLE -->

                <h2>
                    Welcome Back
                </h2>


                <p class="subtitle">
                    Login to book your appointment
                </p>


                <!-- EMAIL -->

                <div class="input-group">

                    <span class="icon">

                        <i class="bx bx-envelope"></i>

                    </span>


                    <input
                        type="email"
                        name="email"
                        id="email"
                        placeholder="Email Address"
                        autocomplete="email"
                        required
                    >

                </div>


                <!-- PASSWORD -->

                <div class="input-group">

                    <span class="icon">

                        <i class="bx bx-lock-alt"></i>

                    </span>


                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Password"
                        autocomplete="current-password"
                        required
                    >

                </div>


                <!-- LOGIN -->

                <button type="submit">
                    Login
                </button>


                <!-- ERROR MESSAGE -->

                <p
                    class="error-message"
                    id="errorMessage"
                ></p>


                <!-- SIGN UP -->

                <p class="register-link">

                    <span>
                        Don't have an account?
                    </span>

                    <a href="userlogin.php">
                        Sign Up
                    </a>

                </p>


            </form>

        </div>

    </main>


    <!-- =========================================================
         LOGIN JAVASCRIPT
         EXISTING LOGIC PRESERVED
    ========================================================= -->

    <script>

        document
            .getElementById("loginForm")
            .addEventListener("submit", function(event) {

                event.preventDefault();


                // Get input values

                var email =
                    document.getElementById("email").value;

                var password =
                    document.getElementById("password").value;


                // Check for admin login

                if (
                    email === "admin@gmail.com" &&
                    password === "admin123"
                ) {

                    window.location.href = "m4.php";

                }

                else {

                    // Normal user login

                    this.submit();

                }

            });

    </script>


</body>

</html>
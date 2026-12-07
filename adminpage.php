<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "project";

/* =========================================
   DATABASE CONNECTION
========================================= */

$conn = new mysqli(
    $host,
    $user,
    $password,
    $dbname
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


/* =========================================
   DEPARTMENT LIST
========================================= */

$department_query = "
    SELECT DISTINCT `COL 3` AS department
    FROM doctor
    WHERE `COL 1` <> 'id'
    ORDER BY `COL 3`
";

$department_result = $conn->query(
    $department_query
);


/* =========================================
   SELECTED DEPARTMENT
========================================= */

$selected_department = isset($_GET['department'])
    ? trim($_GET['department'])
    : '';



/* =========================================
   DOCTOR QUERY
   DATE INCLUDED
========================================= */

$doctor_query = "
    SELECT
        `COL 1` AS id,
        `COL 2` AS doctor_name,
        `COL 4` AS degree,
        `COL 3` AS department,
        `COL 6` AS duty_time,
        `COL 5` AS gender,
        `COL 7` AS profile_picture,
        `date` AS doctor_date

    FROM doctor

    WHERE `COL 1` <> 'id'
";


/* =========================================
   DEPARTMENT FILTER
========================================= */

if ($selected_department !== '') {

    $doctor_query .= "
        AND `COL 3` = ?
    ";
}


/* =========================================
   ID ASCENDING ORDER
   1, 2, 3, 4, 5, 6, 10, 11, 12
========================================= */

$doctor_query .= "
    ORDER BY CAST(`COL 1` AS UNSIGNED) ASC
";


/* =========================================
   PREPARE DOCTOR QUERY
========================================= */

$stmt = $conn->prepare(
    $doctor_query
);

if (!$stmt) {
    die(
        "Query preparation failed: "
        . $conn->error
    );
}


/* =========================================
   BIND DEPARTMENT
========================================= */

if ($selected_department !== '') {

    $stmt->bind_param(
        "s",
        $selected_department
    );
}


/* =========================================
   EXECUTE
========================================= */

$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>ClinicCare - Doctors</title>


    <!-- =========================================
         BOXICONS
    ========================================== -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css"
    >


    <!-- =========================================
         GOOGLE FONT
    ========================================== -->

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >


<style>

/* =========================================
   RESET
========================================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}


/* =========================================
   BODY
========================================= */

body {

    min-height: 100vh;

    background: #f7f7f7;

    color: #222;

    font-family:
        "Poppins",
        "Segoe UI",
        Arial,
        sans-serif;
}


/* =========================================
   SIDEBAR
========================================= */

.sidebar {

    position: fixed;

    left: 0;
    top: 0;

    width: 245px;
    height: 100vh;

    display: flex;

    flex-direction: column;

    padding: 25px 16px;

    background: #ffffff;

    color: #222;

    border-right:
        1px solid #e5e5e5;

    box-shadow:
        2px 0 12px
        rgba(0,0,0,.05);

    z-index: 1000;
}


/* =========================================
   BRAND
========================================= */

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
        1px solid #e5e5e5;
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


/* =========================================
   PROFILE
========================================= */

.profile {

    display: flex;

    align-items: center;

    gap: 12px;

    padding:
        24px
        10px;

    border-bottom:
        1px solid #e5e5e5;
}


.profile img {

    width: 52px;
    height: 52px;

    flex-shrink: 0;

    object-fit: cover;

    border-radius: 50%;

    border:
        1px solid #ddd;
}


.profile-info {

    min-width: 0;
}


.profile-info p {

    margin:
        0
        0
        4px;

    color: #222;

    font-size: 14px;

    font-weight: 700;
}


.profile-info span {

    display: block;

    color: #777;

    font-size: 11px;

    white-space: nowrap;
}


/* =========================================
   SIDEBAR MENU
========================================= */

.sidebar-menu {

    width: 100%;

    margin:
        25px
        0
        0;

    padding: 0;

    list-style: none;
}


.sidebar-menu li {

    width: 100%;

    margin-bottom: 6px;

    border-radius: 9px;

    transition:
        .2s ease;
}


.sidebar-menu li a {

    width: 100%;

    display: flex;

    align-items: center;

    gap: 13px;

    padding:
        13px
        14px;

    color: #555;

    text-decoration: none;

    font-size: 14px;

    font-weight: 500;

    border-radius: 9px;

    transition:
        .2s ease;
}


.sidebar-menu li a i {

    width: 22px;

    color: #555;

    font-size: 20px;

    transition:
        .2s ease;
}


/* =========================================
   HOVER
========================================= */

.sidebar-menu li:hover {

    background: #f3f3f3;

    transform:
        translateX(2px);
}


.sidebar-menu li:hover a {

    color: #111;
}


.sidebar-menu li:hover a i {

    color: #111;
}


/* =========================================
   ACTIVE DOCTORS
========================================= */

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


/* =========================================
   LOGOUT
========================================= */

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

    transition:
        .2s ease;
}


.logout i {

    font-size: 18px;
}


.logout:hover {

    background: #000;

    transform:
        translateY(-2px);
}


/* =========================================
   MAIN CONTENT
========================================= */

.main-content {

    margin-left: 245px;

    min-height: 100vh;

    padding: 42px;
}


/* =========================================
   PAGE HEADER
========================================= */

.page-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    margin-bottom: 30px;
}


.page-title h1 {

    margin: 0;

    color: #111;

    font-size: 30px;

    font-weight: 700;

    letter-spacing: -.6px;
}


.page-title p {

    margin-top: 8px;

    color: #777;

    font-size: 14px;
}


/* =========================================
   ADD DOCTOR BUTTON
========================================= */

.add-doctor {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    padding:
        11px
        16px;

    border:
        1px solid #222;

    border-radius: 8px;

    background: #222;

    color: #fff;

    text-decoration: none;

    font-size: 13px;

    font-weight: 600;

    transition:
        .2s ease;
}


.add-doctor i {

    font-size: 18px;
}


.add-doctor:hover {

    background: #000;

    border-color: #000;

    transform:
        translateY(-2px);
}


/* =========================================
   MAIN PANEL
========================================= */

.panel {

    overflow: hidden;

    background: #fff;

    border:
        1px solid #e2e2e2;

    border-radius: 13px;

    box-shadow:
        0 5px 18px
        rgba(0,0,0,.04);
}


/* =========================================
   FILTER
========================================= */

.filter-form {

    display: flex;

    align-items: center;

    gap: 12px;

    padding:
        20px
        22px;

    border-bottom:
        1px solid #e5e5e5;
}


.filter-form label {

    color: #333;

    font-size: 13px;

    font-weight: 600;
}


.filter-form select {

    min-width: 250px;

    padding:
        10px
        12px;

    border:
        1px solid #d6d6d6;

    border-radius: 8px;

    background: #fff;

    color: #333;

    outline: none;

    font-family: inherit;

    font-size: 13px;

    cursor: pointer;
}


.filter-form select:focus {

    border-color: #222;

    box-shadow:
        0 0 0 2px
        rgba(0,0,0,.06);
}


.filter-button {

    padding:
        10px
        16px;

    border: 0;

    border-radius: 8px;

    background: #222;

    color: #fff;

    cursor: pointer;

    font-family: inherit;

    font-size: 13px;

    font-weight: 600;

    transition:
        .2s ease;
}


.filter-button:hover {

    background: #000;

    transform:
        translateY(-1px);
}


/* =========================================
   TABLE WRAPPER
========================================= */

.table-wrap {

    width: 100%;

    overflow-x: auto;
}


/* =========================================
   TABLE
========================================= */

.doctor-table {

    width: 100%;

    min-width: 1050px;

    border-collapse: collapse;
}


/* =========================================
   TABLE HEADER
========================================= */

.doctor-table th {

    padding:
        15px
        18px;

    text-align: left;

    color: #666;

    background: #fafafa;

    border-bottom:
        1px solid #e5e5e5;

    font-size: 11px;

    font-weight: 700;

    letter-spacing: .5px;

    text-transform: uppercase;

    white-space: nowrap;
}


/* =========================================
   TABLE DATA
========================================= */

.doctor-table td {

    padding:
        15px
        18px;

    text-align: left;

    vertical-align: middle;

    color: #333;

    border-bottom:
        1px solid #e9e9e9;

    font-size: 13px;

    white-space: nowrap;
}


/* =========================================
   TABLE HOVER
========================================= */

.doctor-table tbody tr {

    transition:
        .15s ease;
}


.doctor-table tbody tr:hover {

    background: #fafafa;
}


.doctor-table tbody tr:last-child td {

    border-bottom: 0;
}


/* =========================================
   PROFILE IMAGE
========================================= */

.profile-cell {

    width: 80px;

    text-align: center !important;
}


.doctor-photo {

    width: 52px;
    height: 52px;

    display: block;

    margin: auto;

    object-fit: cover;

    border-radius: 50%;

    border:
        1px solid #ddd;

    background: #f1f1f1;
}


/* =========================================
   DOCTOR NAME
========================================= */

.doctor-name {

    color: #222 !important;

    font-weight: 700 !important;
}


/* =========================================
   DEPARTMENT
========================================= */

.department {

    display: inline-block;

    padding:
        5px
        9px;

    border-radius: 6px;

    background: #f1f1f1;

    color: #333;

    font-size: 11px;

    font-weight: 600;
}


/* =========================================
   DATE
========================================= */

.doctor-date {

    color: #555;

    font-size: 12px;

    font-weight: 600;
}


/* =========================================
   ACTION BUTTONS
========================================= */

.action-buttons {

    display: flex;

    align-items: center;

    gap: 6px;
}


.action-btn {

    display: inline-flex;

    align-items: center;

    gap: 4px;

    padding:
        7px
        10px;

    border-radius: 6px;

    text-decoration: none;

    font-size: 12px;

    font-weight: 600;

    transition:
        .2s ease;
}


.edit-btn {

    background: #f0f0f0;

    color: #222;

    border:
        1px solid #ddd;
}


.edit-btn:hover {

    background: #e5e5e5;

    border-color: #ccc;
}


.remove-btn {

    background: #222;

    color: #fff;

    border:
        1px solid #222;
}


.remove-btn:hover {

    background: #000;

    border-color: #000;
}


/* =========================================
   NO DATA
========================================= */

.no-data {

    padding: 45px !important;

    color: #777 !important;

    text-align: center !important;

    font-size: 14px !important;

    white-space: normal !important;
}


/* =========================================
   FOOTER INFORMATION
========================================= */

.table-footer {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding:
        14px
        20px;

    border-top:
        1px solid #e5e5e5;

    background: #fafafa;

    color: #777;

    font-size: 12px;
}


/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 1000px) {

    .main-content {

        padding: 30px;
    }

    .sidebar {

        width: 220px;
    }

    .main-content {

        margin-left: 220px;
    }
}


@media (max-width: 850px) {

    .sidebar {

        position: relative;

        width: 100%;

        height: auto;

        padding: 18px;
    }

    .main-content {

        margin-left: 0;

        padding:
            25px
            16px;
    }

    .profile {

        display: none;
    }

    .sidebar-menu {

        display: flex;

        gap: 6px;

        margin:
            18px
            0;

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
}


@media (max-width: 600px) {

    .page-header {

        align-items: flex-start;

        flex-direction: column;
    }

    .add-doctor {

        width: 100%;

        justify-content: center;
    }

    .filter-form {

        align-items: stretch;

        flex-direction: column;
    }

    .filter-form select {

        width: 100%;

        min-width: 0;
    }

    .filter-button {

        width: 100%;
    }

    .page-title h1 {

        font-size: 25px;
    }
}

</style>

</head>


<body>


<!-- =========================================
     SIDEBAR
========================================= -->

<div class="sidebar">


    <!-- BRAND -->

    <div class="brand">

        <i class='bx bxs-plus-square'></i>

        <span>ClinicCare</span>

    </div>


    <!-- PROFILE -->

    <div class="profile">

        <?php

        $admin_photo = 'img/p.avif';

        if (file_exists('admin_profile_photo.txt')) {

            $saved_photo = trim(
                (string)
                file_get_contents(
                    'admin_profile_photo.txt'
                )
            );

            if ($saved_photo !== '') {

                $admin_photo = $saved_photo;

            }

        }

        ?>

        <img
            src="<?php echo htmlspecialchars(
                $admin_photo,
                ENT_QUOTES,
                'UTF-8'
            ); ?>"
            alt="Admin Profile"
            onerror="this.src='img/p.avif';"
        >


        <div class="profile-info">

            <p>
                Administrator
            </p>

            <span>
                admin@gmail.com
            </span>

        </div>

    </div>


    <!-- NAVIGATION -->

    <ul class="sidebar-menu">


        <!-- Dashboard -->

        <li>

            <a href="m4.php">

                <i class='bx bx-home'></i>

                <span>
                    Dashboard
                </span>

            </a>

        </li>


        <!-- Doctors -->

        <li class="active">

            <a href="adminpage.php">

                <i class='bx bxs-user-detail'></i>

                <span>
                    Doctors
                </span>

            </a>

        </li>


        <!-- Services -->

        <li>

            <a href="Services3.php">

                <i class='bx bx-first-aid'></i>

                <span>
                    Services
                </span>

            </a>

        </li>


        <!-- Patients -->

        <li>

            <a href="pselect.php">

                <i class='bx bx-group'></i>

                <span>
                    Patients
                </span>

            </a>

        </li>


        <!-- Admin Profile -->

        <li>

            <a href="adminprofile.php">

                <i class='bx bx-cog'></i>

                <span>
                    Admin Profile
                </span>

            </a>

        </li>

    </ul>


    <!-- LOGOUT -->

    <a
        href="form.php"
        class="logout"
    >

        <i class='bx bx-log-out'></i>

        <span>
            Log out
        </span>

    </a>

</div>



<!-- =========================================
     MAIN CONTENT
========================================= -->

<div class="main-content">


    <!-- PAGE HEADER -->

    <div class="page-header">

        <div class="page-title">

            <h1>
                Doctor directory
            </h1>

            <p>
                Manage clinic doctors,
                specialties, and schedules.
            </p>

        </div>


        <a
            href="DoctorForm.php"
            class="add-doctor"
        >

            <i class='bx bx-plus'></i>

            Add doctor

        </a>

    </div>



    <!-- =====================================
         DOCTOR PANEL
    ====================================== -->

    <div class="panel">


        <!-- FILTER -->

        <form
            method="GET"
            action="adminpage.php"
            class="filter-form"
        >

            <label for="department">

                Department

            </label>


            <select
                name="department"
                id="department"
            >

                <option value="">

                    All departments

                </option>


                <?php

                if ($department_result):

                    while (
                        $department =
                        $department_result->fetch_assoc()
                    ):

                ?>

                    <option
                        value="<?php echo htmlspecialchars(
                            $department['department'],
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>"

                        <?php

                        if (
                            $department['department']
                            ==
                            $selected_department
                        ) {

                            echo 'selected';

                        }

                        ?>
                    >

                        <?php echo htmlspecialchars(
                            $department['department'],
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>

                    </option>


                <?php

                    endwhile;

                endif;

                ?>

            </select>


            <button
                type="submit"
                class="filter-button"
            >

                Apply filter

            </button>

        </form>



        <!-- =================================
             TABLE
        ================================== -->

        <div class="table-wrap">

            <table class="doctor-table">


                <thead>

                    <tr>

                        <th>
                            Profile
                        </th>

                        <th>
                            ID
                        </th>

                        <th>
                            Doctor Name
                        </th>

                        <th>
                            Degree
                        </th>

                        <th>
                            Department
                        </th>

                        <th>
                            Duty Time
                        </th>

                        <th>
                            Gender
                        </th>

                        <th>
                            Date
                        </th>

                        <th>
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>


                <?php

                if (
                    $result
                    &&
                    $result->num_rows > 0
                ):

                    while (
                        $row =
                        $result->fetch_assoc()
                    ):

                ?>


                    <tr>


                        <!-- PROFILE -->

                        <td class="profile-cell">

                            <?php

                            $photo =
                                trim(
                                    (string)
                                    (
                                        $row[
                                            'profile_picture'
                                        ]
                                        ?? ''
                                    )
                                );

                            if ($photo === '') {

                                $photo =
                                    'img/p.avif';

                            }

                            ?>

                            <img
                                src="<?php echo htmlspecialchars(
                                    $photo,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>"
                                alt="Doctor Profile"
                                class="doctor-photo"
                                onerror="this.src='img/p.avif';"
                            >

                        </td>


                        <!-- ID -->

                        <td>

                            <?php echo htmlspecialchars(
                                $row['id'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>

                        </td>


                        <!-- DOCTOR NAME -->

                        <td class="doctor-name">

                            <?php echo htmlspecialchars(
                                $row['doctor_name'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>

                        </td>


                        <!-- DEGREE -->

                        <td>

                            <?php echo htmlspecialchars(
                                $row['degree'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>

                        </td>


                        <!-- DEPARTMENT -->

                        <td>

                            <span class="department">

                                <?php echo htmlspecialchars(
                                    $row['department'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>

                            </span>

                        </td>


                        <!-- DUTY TIME -->

                        <td>

                            <?php echo htmlspecialchars(
                                $row['duty_time'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>

                        </td>


                        <!-- GENDER -->

                        <td>

                            <?php echo htmlspecialchars(
                                $row['gender'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>

                        </td>


                        <!-- DATE -->

                        <td class="doctor-date">

                            <?php

                            if (
                                !empty(
                                    $row['doctor_date']
                                )
                            ) {

                                $timestamp = strtotime(
                                    $row['doctor_date']
                                );

                                if ($timestamp !== false) {

                                    echo htmlspecialchars(
                                        date(
                                            'Y-m-d',
                                            $timestamp
                                        ),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );

                                } else {

                                    echo htmlspecialchars(
                                        $row['doctor_date'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );

                                }

                            } else {

                                echo '-';

                            }

                            ?>

                        </td>


                        <!-- ACTIONS -->

                        <td>

                            <div class="action-buttons">


                                <!-- EDIT -->

                                <a
                                    href="edit.php?id=<?php echo urlencode(
                                        $row['id']
                                    ); ?>"
                                    class="action-btn edit-btn"
                                >

                                    <i
                                        class='bx bx-edit'
                                    ></i>

                                    Edit

                                </a>


                                <!-- REMOVE -->

                                <a
                                    href="delete.php?id=<?php echo urlencode(
                                        $row['id']
                                    ); ?>"
                                    class="action-btn remove-btn"

                                    onclick="
                                        return confirm(
                                            'Are you sure you want to remove this doctor?'
                                        );
                                    "
                                >

                                    <i
                                        class='bx bx-trash'
                                    ></i>

                                    Remove

                                </a>


                            </div>

                        </td>


                    </tr>


                <?php

                    endwhile;

                else:

                ?>


                    <tr>

                        <td
                            colspan="9"
                            class="no-data"
                        >

                            <i
                                class='bx bx-user-x'
                                style="
                                    font-size:40px;
                                    display:block;
                                    margin-bottom:10px;
                                "
                            ></i>

                            No doctors found.

                        </td>

                    </tr>


                <?php

                endif;

                ?>


                </tbody>

            </table>

        </div>



        <!-- =================================
             TABLE FOOTER
        ================================== -->

        <div class="table-footer">

            <span>

                Doctor directory

            </span>

            <span>

                <?php

                echo $result
                    ? $result->num_rows
                    : 0;

                ?>

                doctor(s)

            </span>

        </div>


    </div>

</div>


</body>

</html>


<?php

$stmt->close();

$conn->close();

?>
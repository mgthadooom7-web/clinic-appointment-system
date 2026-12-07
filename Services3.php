<?php
// =====================================================
// DATABASE CONNECTION
// =====================================================

$host = "localhost";
$username = "root";
$password = "";
$database = "project";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die(
        "Database connection failed: "
        . $conn->connect_error
    );
}

$conn->set_charset("utf8mb4");


// =====================================================
// DELETE SERVICE
// =====================================================

if (isset($_GET['delete_id'])) {

    $delete_id = trim(
        (string) $_GET['delete_id']
    );

    if ($delete_id !== '') {

        $delete_sql = "
            DELETE FROM services3
            WHERE `COL 5` = ?
              AND `COL 1` <> 'image'
        ";

        $delete_stmt =
            $conn->prepare($delete_sql);

        if (!$delete_stmt) {
            die(
                "Delete query preparation failed: "
                . $conn->error
            );
        }

        $delete_stmt->bind_param(
            "s",
            $delete_id
        );

        $delete_stmt->execute();

        $delete_stmt->close();
    }

    header(
        "Location: Services3.php"
    );

    exit;
}


// =====================================================
// SEARCH
// =====================================================

$search = isset($_GET['search'])
    ? trim($_GET['search'])
    : '';


// =====================================================
// GET SERVICES
//
// services3 table:
// COL 1 = image
// COL 2 = English title
// COL 3 = Myanmar title
// COL 4 = Description
// COL 5 = ID
// =====================================================

$sql = "
    SELECT
        `COL 1` AS image,
        `COL 2` AS Eng_title,
        `COL 3` AS Myanmar_title,
        `COL 4` AS Description,
        `COL 5` AS id
    FROM services3
    WHERE `COL 1` <> 'image'
";


// =====================================================
// SEARCH FILTER
// =====================================================

if ($search !== '') {

    $sql .= "
        AND (
            `COL 2` LIKE ?
            OR `COL 3` LIKE ?
            OR `COL 4` LIKE ?
        )
    ";

}

$sql .= "
    ORDER BY `COL 5` ASC
";


// =====================================================
// PREPARE QUERY
// =====================================================

$stmt = $conn->prepare($sql);

if (!$stmt) {

    die(
        "Query preparation failed: "
        . $conn->error
    );

}


// =====================================================
// BIND SEARCH
// =====================================================

if ($search !== '') {

    $search_value =
        "%" . $search . "%";

    $stmt->bind_param(
        "sss",
        $search_value,
        $search_value,
        $search_value
    );

}


// =====================================================
// EXECUTE
// =====================================================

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

    <title>
        ClinicCare - Services
    </title>


    <!-- =================================================
         BOXICONS
    ================================================== -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css"
    >


    <!-- =================================================
         GOOGLE FONT
    ================================================== -->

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

    border-right:
        1px solid
        var(--border);

    box-shadow:
        2px 0 12px
        rgba(0,0,0,.05);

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

    border:
        1px solid
        #ddd;

}


.profile-info {

    min-width: 0;

}


.profile p {

    margin:
        0
        0
        4px;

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

    margin:
        25px
        0
        0;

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

    padding:
        13px
        14px;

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

    transform:
        translateX(2px);

}


.sidebar-menu li:hover a {

    color: #111;

}


.sidebar-menu li:hover a i {

    color: #111;

}


/* =====================================================
   SERVICES ACTIVE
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

    transform:
        translateY(-2px);

}


/* =====================================================
   MAIN CONTAINER
===================================================== */

.container {

    width:
        calc(
            100% -
            var(--sidebar-width)
        );

    min-height: 100vh;

    margin-left:
        var(--sidebar-width);

    padding:
        clamp(
            25px,
            4vw,
            42px
        );

}


/* =====================================================
   PAGE HEADER
===================================================== */

.page-heading {

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    gap: 20px;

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
   ADD SERVICE
===================================================== */

.add-service {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    padding:
        12px
        16px;

    border-radius: 9px;

    background: #222;

    color: #fff;

    text-decoration: none;

    font-size: 14px;

    font-weight: 700;

    white-space: nowrap;

    transition: .2s ease;

}


.add-service i {

    font-size: 18px;

}


.add-service:hover {

    background: #000;

    transform:
        translateY(-2px);

}


/* =====================================================
   PANEL
===================================================== */

.panel {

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
   SEARCH AREA
===================================================== */

.filter-area {

    display: flex;

    align-items: center;

    gap: 12px;

    padding: 18px;

    border-bottom:
        1px solid
        var(--border);

    background: #fff;

}


.filter-area label {

    color: #444;

    font-size: 13px;

    font-weight: 700;

}


.search-input {

    width: 300px;

    padding:
        10px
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

}


.search-input:focus {

    border-color: #999;

}


.filter-button {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding:
        10px
        14px;

    border: none;

    border-radius: 8px;

    background: #222;

    color: #fff;

    font-family: inherit;

    font-size: 13px;

    font-weight: 700;

    cursor: pointer;

    transition: .2s ease;

}


.filter-button:hover {

    background: #000;

}


.clear-filter {

    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding:
        9px
        12px;

    border-radius: 8px;

    background: #f0f0f0;

    color: #333;

    text-decoration: none;

    font-size: 13px;

    font-weight: 600;

}


.clear-filter:hover {

    background: #e4e4e4;

}


/* =====================================================
   TABLE WRAPPER
===================================================== */

.table-wrap {

    width: 100%;

    overflow-x: auto;

}


/* =====================================================
   SERVICE TABLE
===================================================== */

.services-table {

    width: 100%;

    min-width: 1000px;

    border-collapse: collapse;

}


/* =====================================================
   TABLE CELLS
===================================================== */

.services-table th,
.services-table td {

    padding:
        15px
        18px;

    text-align: left;

    vertical-align: middle;

    border-bottom:
        1px solid
        #e9e9e9;

    font-size: 14px;

}


.services-table th {

    color: #666;

    background: #fafafa;

    font-size: 12px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .3px;

}


/* =====================================================
   ROW HOVER
===================================================== */

.services-table tbody tr {

    transition:
        background .2s ease;

}


.services-table tbody tr:hover td {

    background: #fafafa;

}


.services-table tbody tr:last-child td {

    border-bottom: 0;

}


/* =====================================================
   IMAGE
===================================================== */

.image-cell {

    width: 115px;

    text-align: center !important;

}


.service-image {

    width: 78px;

    height: 78px;

    display: block;

    margin: auto;

    object-fit: cover;

    border-radius: 10px;

    border:
        1px solid
        #ddd;

    background: #f3f3f3;

}


/* =====================================================
   ENGLISH TITLE
===================================================== */

.english-title {

    color: #222;

    font-size: 15px;

    font-weight: 700;

}


/* =====================================================
   MYANMAR TITLE
===================================================== */

.myanmar-title {

    color: #444;

    font-size: 14px;

    font-weight: 500;

}


/* =====================================================
   DESCRIPTION
===================================================== */

.description {

    max-width: 500px;

    color: #555;

    line-height: 1.5;

}


/* =====================================================
   ACTIONS
===================================================== */

.actions {

    white-space: nowrap;

}


.action-btn {

    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding:
        8px
        11px;

    border-radius: 7px;

    text-decoration: none;

    font-size: 13px;

    font-weight: 700;

    transition: .2s ease;

}


.update-btn {

    color: #333;

    background: #f0f0f0;

}


.update-btn:hover {

    background: #e3e3e3;

}


.delete-btn {

    margin-left: 5px;

    color: #333;

    background: #e9e9e9;

}


.delete-btn:hover {

    background: #dcdcdc;

}


/* =====================================================
   NO DATA
===================================================== */

.no-data {

    padding: 45px;

    color: #777;

    text-align: center;

    font-size: 14px;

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
                100% -
                220px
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

        flex:
            0 0 auto;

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


    .filter-area {

        flex-wrap: wrap;

    }

}


/* =====================================================
   RESPONSIVE 600px
===================================================== */

@media (max-width: 600px) {

    .page-heading {

        display: block;

    }


    .page-heading h1 {

        font-size: 25px;

    }


    .add-service {

        width: 100%;

        justify-content: center;

        margin-top: 18px;

    }


    .filter-area {

        align-items: stretch;

        flex-direction: column;

    }


    .search-input {

        width: 100%;

    }


    .filter-button,
    .clear-filter {

        width: 100%;

        justify-content: center;

    }


    .panel {

        border-radius: 10px;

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
            src="<?=
                is_file(
                    'admin_profile_photo.txt'
                )
                &&
                trim(
                    (string)
                    file_get_contents(
                        'admin_profile_photo.txt'
                    )
                ) !== ''

                ?

                htmlspecialchars(
                    trim(
                        (string)
                        file_get_contents(
                            'admin_profile_photo.txt'
                        )
                    ),
                    ENT_QUOTES,
                    'UTF-8'
                )

                :

                'img/p.avif'
            ?>"
            alt="Admin Profile"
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


    <!-- =================================================
         NAVIGATION
    ================================================== -->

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

        <li>

            <a href="adminpage.php">

                <i class='bx bxs-user-detail'></i>

                <span>
                    Doctors
                </span>

            </a>

        </li>


        <!-- Services ACTIVE -->

        <li class="active">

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



<!-- =====================================================
     MAIN CONTENT
===================================================== -->

<div class="container">


    <!-- PAGE HEADER -->

    <div class="page-heading">

        <div>

            <h1>
                Service directory
            </h1>

            <p>
                Manage the services
                available at your clinic.
            </p>

        </div>


        <!-- ADD SERVICE -->

        <a
            href="services1.php"
            class="add-service"
        >

            <i class='bx bx-plus'></i>

            Add service

        </a>

    </div>



    <!-- =================================================
         SERVICE PANEL
    ================================================== -->

    <div class="panel">


        <!-- SEARCH -->

        <form
            method="GET"
            action="Services3.php"
            class="filter-area"
        >

            <label for="search">

                Search

            </label>


            <input
                type="text"
                name="search"
                id="search"
                class="search-input"
                placeholder="Search service..."
                value="<?=
                    htmlspecialchars(
                        $search,
                        ENT_QUOTES,
                        'UTF-8'
                    )
                ?>"
            >


            <button
                type="submit"
                class="filter-button"
            >

                <i class='bx bx-search'></i>

                Search

            </button>


            <?php

            if ($search !== ''):

            ?>

                <a
                    href="Services3.php"
                    class="clear-filter"
                >

                    <i class='bx bx-x'></i>

                    Clear

                </a>

            <?php

            endif;

            ?>

        </form>



        <!-- =================================================
             TABLE
        ================================================== -->

        <div class="table-wrap">

            <table class="services-table">


                <thead>

                    <tr>

                        <th>
                            Image
                        </th>

                        <th>
                            English Title
                        </th>

                        <th>
                            Myanmar Title
                        </th>

                        <th>
                            Description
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


                        $image =
                            htmlspecialchars(
                                (string)
                                $row['image'],
                                ENT_QUOTES,
                                'UTF-8'
                            );


                        $englishTitle =
                            htmlspecialchars(
                                (string)
                                $row['Eng_title'],
                                ENT_QUOTES,
                                'UTF-8'
                            );


                        $myanmarTitle =
                            htmlspecialchars(
                                (string)
                                $row['Myanmar_title'],
                                ENT_QUOTES,
                                'UTF-8'
                            );


                        $description =
                            htmlspecialchars(
                                (string)
                                $row['Description'],
                                ENT_QUOTES,
                                'UTF-8'
                            );


                        $serviceId =
                            urlencode(
                                (string)
                                $row['id']
                            );

                ?>


                    <tr>


                        <!-- IMAGE -->

                        <td class="image-cell">

                            <img
                                src="<?= $image ?>"
                                alt="Service Image"
                                class="service-image"
                                onerror="
                                    this.src='img/p.avif';
                                "
                            >

                        </td>


                        <!-- ENGLISH TITLE -->

                        <td>

                            <div
                                class="english-title"
                            >

                                <?= $englishTitle ?>

                            </div>

                        </td>


                        <!-- MYANMAR TITLE -->

                        <td>

                            <div
                                class="myanmar-title"
                            >

                                <?= $myanmarTitle ?>

                            </div>

                        </td>


                        <!-- DESCRIPTION -->

                        <td>

                            <div
                                class="description"
                            >

                                <?= $description ?>

                            </div>

                        </td>


                        <!-- ACTIONS -->

                        <td class="actions">


                            <!-- UPDATE -->

                            <a
                                href="update.php?id=<?= $serviceId ?>"
                                class="action-btn update-btn"
                            >

                                <i
                                    class='bx bx-edit'
                                ></i>

                                Update

                            </a>


                            <!-- DELETE -->

                            <a
                                href="Services3.php?delete_id=<?= $serviceId ?>"
                                class="action-btn delete-btn"
                                onclick="
                                    return confirm(
                                        'Are you sure you want to delete this service?'
                                    );
                                "
                            >

                                <i
                                    class='bx bx-trash'
                                ></i>

                                Delete

                            </a>


                        </td>


                    </tr>


                <?php

                    endwhile;

                else:

                ?>


                    <tr>

                        <td
                            colspan="5"
                            class="no-data"
                        >

                            No services found.

                        </td>

                    </tr>


                <?php

                endif;

                ?>


                </tbody>

            </table>

        </div>

    </div>

</div>



<?php

$stmt->close();

$conn->close();

?>

</body>

</html>
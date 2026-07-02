<?php
require("../connection.php");
require("../function.php");


if (isset($_SESSION['USER_LOGIN']) && $_SESSION['USER_LOGIN'] != '') {
} else {
    header('location:login.php');
    die();
}

$emp = $_SESSION['empno'];

$emp_query = mysqli_query($con, "SELECT * FROM user WHERE epfno = '$emp'");
$emp_row   = mysqli_fetch_assoc($emp_query);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>IM - User</title>
    <!-- CSS files -->
    <link href="./dist/css/tabler.min.css?1684106062" rel="stylesheet" />
    <link href="./dist/css/tabler-flags.min.css?1684106062" rel="stylesheet" />
    <!-- <link href="./dist/css/tabler-payments.min.css?1684106062" rel="stylesheet" /> -->
    <!-- <link href="./dist/css/tabler-vendors.min.css?1684106062" rel="stylesheet" /> -->
    <!-- <link href="./dist/css/demo.min.css?1684106062" rel="stylesheet" /> -->
    <script src="js/chart.min.js" integrity="sha512-ElRFoEQdI5Ht6kZvyzXhYG9NqjtkmlkfYk0wr6wHxU9JEHakS7UJZNeml5ALk+8IKlU6jDgMabC3vkumRokgJA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="css/dataTables.dateTime.min.css">
    <script src="../js/fontawesome.js" crossorigin="anonymous"></script>
    <style>
        @import url('css/rsms.me_inter_inter.css');

        :root {
            --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }

        body {
            /* font-feature-settings: "cv03", "cv04", "cv11";*/
            font-size: 12pt;
            background-image: url("images/bg2.webp");
            /* Use 'url()' to specify the path to your image */
            background-size: cover;
            /* Adjust background size as needed */
            background-repeat: no-repeat;
            /* Prevent the background from repeating */
            font-family: 'Segoe UI', sans-serif;
        }

        .datagrid-title {
            font-size: 10pt;
        }

        .cardborder {
            font-size: 13pt;
            border: 2px solid #C3F0D2;
            border-radius: 0.375rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .tile {
            border: 1px solid #C3F0D2;
            width: 100%;
            height: 150px;
            border-radius: 5px;
            text-align: center;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .important {
            background: radial-gradient(circle at -3.1% -4.3%, rgb(57, 255, 186) 0%, rgb(255, 255, 153) 50%);
            color: #000;
            /* Adjust the color as needed */
        }


        .importantlower {
            background-color: white;
            /* Green for important tiles */
            /*background: radial-gradient(circle at -3.1% -4.3%, rgb(57, 255, 186) 0%, rgb(255, 255, 153) 50%);*/
        }

        .tile:hover {
            transform: scale(1.05);
        }

        .tile h3 {
            margin-top: 0;
            font-size: 18px;
            /* color: #333; */
        }

        ::placeholder {
            font-size: 15px;
        }

        .tile a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }

        .tile p {
            margin-bottom: 0;
            color: #666;
        }

        .cardprob {
            border: 2px solid #28a745;
        }

        .btn-submit {
            background-color: #28a745;
            border-color: #28a745;
            display: inline-block;
            vertical-align: middle;
            width: 200px;
            margin: 0 auto;
            color: white;
        }

        .button-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .button-wrapper {
            flex-grow: 3;
            text-align: center;
        }

        .btn-submit:hover {
            background-color: #218838;
            /* Darker green on hover */
            border-color: #218838;
            color: white;
        }

        .back-btn img {
            vertical-align: middle;
        }

        .btn-row {
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>

<body>
    <script src=" ./dist/js/demo-theme.min.js?1684106062">
    </script>
    <div class="page">
        <!-- Navbar -->
        <header class="navbar navbar-expand-md d-print-none importantlower">
            <div class="container-xl">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu" aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
                    <a href=".">
                        <img src="./static/Noritake Logo.png" width="150" height="60" alt="Tabler" class="">
                    </a>
                </h1>
                <div class="navbar-nav flex-row order-md-last">
                    <div class="nav-item dropdown">
                        <div class="nav-link d-flex lh-1 text-reset p-0">
                            <span class="avatar avatar-sm" style="background-image: url(./static/avatars/User-avatar.svg.png)"></span>
                            <div class="d-none d-xl-block ps-2">
                                <div><?php echo $emp_row['fname'] . " " . $emp_row['lname'] ?></div>
                                <div class="mt-1 small text-muted"><?php //echo $emp_row['designation'] 
                                                                    ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <header class="navbar-expand-md">
            <div class="collapse navbar-collapse" id="navbar-menu">
                <div class="navbar importantlower">
                    <div class="container-xl">
                        <!-- Page header -->
                        <div class="page-header d-print-none ">
                            <div class="container-xl">
                                <div class="row g-2 align-items-center">
                                    <div class="col">
                                        <!-- Page pre-title -->
                                        <div class="page-pretitle" id="runningTime">
                                            <!-- real show time -->
                                        </div>
                                        <h2 class="page-title">
                                            Welcome <?php echo  $emp_row['fname'] . " " . $emp_row['lname']; ?>
                                        </h2>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="navbar-nav flex-row order-md-last">
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link" href="../logout.php" onclick='return Quit();'>
                                        <span class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler-icons.io/i/checkbox -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-logout" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"></path>
                                                <path d="M9 12h12l-3 -3"></path>
                                                <path d="M18 15l3 -3"></path>
                                            </svg>
                                        </span>
                                        <span class="nav-link-title">
                                            Log Out
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </header>




        <script type="text/javascript">
            function Quit() {
                var result = confirm("Want to Quit?");
                if (result) {
                    return true;
                } else {
                    return false;
                }
            }
        </script>
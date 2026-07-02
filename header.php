<?php

require("connection.php");
require("function.php");

if (isset($_SESSION['ADMIN_LOGIN']) && $_SESSION['ADMIN_LOGIN'] != '') {
} else {
    header('location:login.php');
    die();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- <meta http-equiv="refresh" content="900"> -->
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Inventory</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <link rel="stylesheet" href="css/jquery-ui.css">

    <script src="js/jquery.min.js"></script>
    <script src="js/jquery-ui.min.js"></script>

    <script src="js/chart.min.js" integrity="sha512-ElRFoEQdI5Ht6kZvyzXhYG9NqjtkmlkfYk0wr6wHxU9JEHakS7UJZNeml5ALk+8IKlU6jDgMabC3vkumRokgJA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <link href="css/styles.css" rel="stylesheet" />
    <script src="js/fontawesome.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="css/buttons.dataTables.min.css">

    <link rel="icon" type="image/x-icon" href="assets/img/desktop.png">

    <style>
        #alert_popover {
            display: block;
            position: absolute;
            bottom: 50px;
            left: 50px;
        }

        .wrapper {
            display: table-cell;
            vertical-align: bottom;
            height: auto;
            width: 200px;
        }

        .alert_default {
            color: #333333;
            background-color: #f2f2f2;
            border-color: #cccccc;
        }
    </style>



</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- bg-dark -->
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3 " href="index.php">Admin Panel</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>

        <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search" action="global_search.php" method="post">
            <div class="input-group">
                <input type="text" name="globle_serach" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                <div class="input-group-append">
                    <button class="btn btn-primary" name="search">
                        <i class="fas fa-search fa-sm"></i>
                    </button>
                </div>
            </div>
        </form>

        <ul class="navbar-nav ms-auto me-0 me-md-3 my-2 my-md-0">

            <li class="nav-item"><a class="nav-link" aria-expanded="false" href="requestedjobs.php">
                    <i class="fas fa-envelope fa-lg"></i> <span class="counter counter-lg" id="notifi">
                    </span> </a></li>

            <li class="nav-item">
                <a class="nav-link fa-lg" onclick='return Quit();' href="logout.php"><i class="fa fa-sign-out"></i></a>
            </li>

        </ul>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark " id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <hr>
                        <a class="nav-link" href="index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>

                        <hr>

                        <a class="nav-link" href="user.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-user"></i></div>
                            User Details
                        </a>

                        <hr>

                        <a class="nav-link" href="item.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-laptop"></i></div>
                            Item List
                        </a>

                        <a class="nav-link" href="spareparts.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-cogs"></i></div>
                            Spare Parts
                        </a>

                        <a class="nav-link" href="software.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-list"></i></div>
                            Software List
                        </a>
                        <hr>

                        <a class="nav-link" href="jobrequest.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-briefcase"></i></div>
                            Requeste For Jobs
                        </a>

                        <a class="nav-link" href="requestedjobs.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-briefcase"></i></div>
                            Jobs
                        </a>

                        <hr>

                        <a class="nav-link" href="assignproduct.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-desktop"></i></div>
                            Assigned-Product
                        </a>

                        <a class="nav-link" href="temp_assignproduct.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-desktop"></i></div>
                            Tempory Assigned-Product
                        </a>

                        <a class="nav-link" href="assignedsoftware.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-list"></i></div>
                            Assigned-Software
                        </a>

                        <a class="nav-link" href="ipaddress.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-server"></i></div>
                            Ip Address
                        </a>

                        <a class="nav-link" href="otherdevice.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-tablet"></i></div>
                            Other Devices
                        </a>

                        <a class="nav-link" href="item_assign.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-database"></i></div>
                            Assign Item
                        </a>

                        <a class="nav-link" href="software_assign.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-list"></i></div>
                            Assign Software
                        </a>

                        <a class="nav-link" href="bufferstock.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-database"></i></div>
                            Buffer Stocks
                        </a>
                        <hr>

                        <a class="nav-link" href="report.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-file"></i></div>
                            Reports
                        </a>

                        <a class="nav-link" href="vendor.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-address-book"></i></div>
                            Vendor Details
                        </a>

                        <a class="nav-link" href="ewaste.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-trash"></i></div>
                            E-waste
                        </a>

                        <hr>
                        <a class="nav-link" href="tabel_manage.php">
                            <div class="sb-nav-link-icon"><i class="fa fa-table"></i></div>
                            Tabel Management
                        </a>

                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small" style="color:white;">Logged in as:</div>
                    <div style="color:white;"><?php echo ucfirst($_SESSION['admin']); ?> </div>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <!-- 
            <div id="alert_popover">
                <div class="wrapper">
                <div class="content">

            </div>
            </div>
            </div> -->


            <script type="text/javascript">
                function Quit() {
                    var result = confirm("Want to Quit?");
                    if (result) {
                        return true;
                    } else {
                        return false;
                    }
                }

                function loadDoc() {
                    setInterval(function() {
                        var xhttp = new XMLHttpRequest();
                        xhttp.onreadystatechange = function() {
                            if (this.readyState == 4 && this.status == 200) {
                                document.getElementById("notifi").innerHTML = this.responseText;
                            }
                        };
                        xhttp.open("GET", "notificationcount.php", true);
                        xhttp.send();
                    }, 1000);
                }
                loadDoc();
            </script>
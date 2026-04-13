<?php

if (!isset($_SESSION['admin_name'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location: .././login.php');
}
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['admin_name']);
    header("location: .././login.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>
        TechShop|Admin
    </title>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no'
        name='viewport' />
    <!--     Fonts and icons     -->
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css">
    <!-- CSS Files -->
    <link href="assets/css/material-dashboard.css?v=2.1.0" rel="stylesheet" />
    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link href="assets/demo/demo.css" rel="stylesheet" />
    <style>
        .sidebar .logo {
            text-align: center;
            padding: 18px 0;
        }

        .sidebar .logo a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .sidebar .logo img {
            max-width: 140px;
            height: auto;
        }

        .sidebar .sidebar-wrapper {
            padding-top: 1rem;
        }

        .sidebar .nav .nav-item {
            margin: 0.35rem 0;
        }

        .sidebar .nav .nav-link {
            border-radius: 1rem;
            padding: 0.85rem 1rem;
            margin: 0 0.75rem;
            transition: all .25s ease;
            color: rgba(255, 255, 255, .92);
        }

        .sidebar .nav .nav-link i.material-icons {
            font-size: 1.25rem;
            margin-right: 0.85rem;
        }

        .sidebar .nav .nav-link:hover,
        .sidebar .nav .nav-item.active .nav-link {
            background: rgba(255, 255, 255, .08);
        }

        .navbar {
            padding: 0.8rem 1rem;
        }

        .navbar .navbar-brand {
            font-weight: 700;
            color: #fff;
            letter-spacing: .02em;
        }

        .navbar .navbar-nav .nav-item a {
            color: #fff;
            opacity: .9;
            transition: opacity .2s ease;
        }

        .navbar .navbar-nav .nav-item a:hover {
            opacity: 1;
        }

        .footer {
            padding: 0.9rem 0;
            background: rgba(255, 255, 255, .03);
            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        .footer .copyright {
            font-size: .92rem;
            color: #cfd8dc;
        }

        .card .card-header.card-header-primary {
            background: linear-gradient(135deg, #7b1fa2, #9c27b0);
        }

        .card .card-header h4,
        .card .card-header p {
            color: #fff;
        }

        .table thead th {
            color: #ffffff;
            opacity: .85;
            letter-spacing: .02em;
        }

        .table tbody tr:hover {
            background: rgba(255, 255, 255, .04);
        }

        .btn-primary {
            background-color: #8e24aa;
            border-color: #7b1fa2;
        }

        .btn-primary:hover {
            background-color: #9c27b0;
            border-color: #8e24aa;
        }

        .btn.btn-success {
            background-color: #43a047;
            border-color: #388e3c;
        }
    </style>
</head>

<body class="dark-edition">
    <div class="wrapper ">
        <div class="sidebar" data-color="purple" data-background-color="black" data-image="../assets/img/sidebar-2.jpg">
            <!--
        Tip 1: You can change the color of the sidebar using: data-color="purple | azure | green | orange | danger"

        Tip 2: you can also add an image using data-image tag
    -->
            <div class="logo"><a href="index.php" class="simple-text logo-normal">
                    <img src="./assets/img/capture.png" style="width: 150px;">
                </a></div>
            <div class="sidebar-wrapper">
                <ul class="nav">
                    <li class="nav-item active  ">
                        <a class="nav-link" href="index.php">
                            <i class="material-icons">dashboard</i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="addsuppliers.php">
                            <i class="material-icons">person_add</i>
                            <p>Add Users</p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="add_products.php">
                            <i class="material-icons">add_box</i>
                            <p>Add Products</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products_list.php">
                            <i class="material-icons">view_list</i>
                            <p>Products List</p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="manageuser.php">
                            <i class="material-icons">group</i>
                            <p>Manage Users</p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="activity.php">
                            <i class="material-icons">timeline</i>
                            <p>Activities</p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="profile.php">
                            <i class="material-icons">settings</i>
                            <p>Settings</p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="salesofday.php">
                            <i class="material-icons">bar_chart</i>
                            <p>Sales</p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="../../chat/login.php">
                            <i class="material-icons">chat</i>
                            <p>Discussion</p>
                        </a>
                    </li>
                    <!-- <li class="nav-item active-pro ">
                <a class="nav-link" href="./upgrade.html">
                    <i class="material-icons">unarchive</i>
                    <p>Upgrade to PRO</p>
                </a>
            </li> -->
                </ul>
            </div>
        </div>
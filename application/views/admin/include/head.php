<!doctype html>
<html lang="en">
    
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Admin Dashboard</title>
        <meta content="Admin Dashboard" name="description" />
        <meta content="Themesbrand" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <!-- App Icons -->
        <link rel="shortcut icon" href="<?=base_url()?>assets/public/assets/images/favicon.ico">

<!-- C3 charts css -->
<link href="<?=base_url()?>assets/public/plugins/c3/c3.min.css" rel="stylesheet" type="text/css" />


<!-- App css -->
<link href="<?=base_url()?>assets/public/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
<link href="<?=base_url()?>assets/public/assets/css/icons.css" rel="stylesheet" type="text/css" />
<link href="<?=base_url()?>assets/public/assets/css/style.css" rel="stylesheet" type="text/css" />
</head>
<body class="fixed-left">

        <div id="preloader"><div id="status"><div class="spinner"></div></div></div>
        <!-- Begin page -->
        <div id="wrapper">

           <!-- ========== Left Sidebar Start ========== -->
   <div class="left side-menu">

<!-- LOGO -->
<div class="topbar-left">
    <div class="">
        <!--<a href="index.php" class="logo text-center">Admiria</a>-->
        <a href="<?=base_url()?>admin/index" class="logo"><img src="<?=base_url()?>assets/public/assets/images/logo-sm.png" height="36" alt="logo"></a>
    </div>
</div>

<div class="sidebar-inner slimscrollleft">
    <div id="sidebar-menu">
        <ul>
            <li class="menu-title">Main</li>

			<li>
                <a href="<?=base_url()?>admin/index" class="waves-effect"><i class="mdi mdi-view-dashboard"></i><span> Dashboard </span></a>
            </li>

            <li class="has_sub">
                <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-account-multiple"></i> <span> Add Game <span class="pull-right"><i class="mdi mdi-chevron-right"></i></span> </span> </a>
                <ul class="list-unstyled">
                    <li><a href="<?=base_url()?>admin/game">View Game</a></li>
                    <li><a href="<?=base_url()?>admin/addgame">Add Game</a></li>
                </ul>
            </li>

             <li class="has_sub">
                <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-television-guide"></i> <span> Balance <span class="pull-right"><i class="mdi mdi-chevron-right"></i></span> </span> </a>
                <ul class="list-unstyled">
                    <li><a href="<?=base_url()?>admin/balance">View Balance</a></li>
                </ul>
            </li>

            <li class="has_sub">
                <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-television-guide"></i> <span> User <span class="pull-right"><i class="mdi mdi-chevron-right"></i></span> </span> </a>
                <ul class="list-unstyled">
                    <li><a href="<?=base_url()?>admin/user">View User</a></li>
                    <li><a href="<?=base_url()?>admin/adduser">Add User</a></li>
                </ul>
            </li>

            <li>
                <a href="<?=base_url()?>admin/withdraw" class="waves-effect"><i class="mdi mdi-television-guide"></i><span> Withdraw Req. </span></a>
            </li>

			<li>
                <a href="<?=base_url()?>admin/playgame" class="waves-effect"><i class="mdi mdi-television-guide"></i><span> Played Game </span></a>
            </li>

			<li class="has_sub">
                <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-television-guide"></i> <span> Result <span class="pull-right"><i class="mdi mdi-chevron-right"></i></span> </span> </a>
                <ul class="list-unstyled">
                    <li><a href="<?=base_url()?>admin/result">View Result</a></li>
                    <li><a href="<?=base_url()?>admin/addresult">Add Result</a></li>
                </ul>
            </li>

			<li>
                <a href="<?=base_url()?>admin/winnerlist" class="waves-effect"><i class="mdi mdi-television-guide"></i><span> Winer List </span></a>
            </li>

			<li>
                <a href="<?=base_url()?>admin/pagesetting" class="waves-effect"><i class="mdi mdi-television-guide"></i><span> Page Setting </span></a>
            </li>

			<li>
                <a href="<?=base_url()?>admin/advancesetting" class="waves-effect"><i class="mdi mdi-television-guide"></i><span> Advance Setting </span></a>
            </li>
            
        </ul>
    </div>
    <div class="clearfix"></div>
</div> <!-- end sidebarinner -->
</div>
<!-- Left Sidebar End -->

            <!-- Start right Content here -->
            <div class="content-page">
                <!-- Start content -->
                <div class="content">

                    <!-- Top Bar Start -->
                    <div class="topbar">

                        <nav class="navbar-custom">
                            <!-- Search input -->
                            <div class="search-wrap" id="search-wrap">
                                <div class="search-bar">
                                    <input class="search-input" type="search" placeholder="Search" />
                                    <a href="#" class="close-search toggle-search" data-target="#search-wrap">
                                        <i class="mdi mdi-close-circle"></i>
                                    </a>
                                </div>
                            </div>

                            <ul class="list-inline float-right mb-0">
                                <!-- Search -->
                                <li class="list-inline-item dropdown notification-list">
                                    <a class="nav-link waves-effect toggle-search" href="#"  data-target="#search-wrap">
                                        <i class="mdi mdi-magnify noti-icon"></i>
                                    </a>
                                </li>
                               
                                <!-- notification-->
                                <li class="list-inline-item dropdown notification-list">
                                    <a class="nav-link dropdown-toggle arrow-none waves-effect" data-toggle="dropdown" href="#" role="button"
                                       aria-haspopup="false" aria-expanded="false">
                                        <i class="ion-ios7-bell noti-icon"></i>
                                        <span class="badge badge-danger noti-icon-badge">3</span>
                                    </a>
                                </li>
                                <!-- User-->
                                <li class="list-inline-item dropdown notification-list">
                                    <a class="nav-link dropdown-toggle arrow-none waves-effect nav-user" data-toggle="dropdown" href="#" role="button"
                                       aria-haspopup="false" aria-expanded="false">
                                        <img src="<?=base_url()?>assets/public/assets/images/users/avatar-1.jpg" alt="user" class="rounded-circle">
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right profile-dropdown ">
                                        <!-- <a class="dropdown-item" href="profile"><i class="dripicons-user text-muted"></i> Profile</a>
                                        <a class="dropdown-item" href="my-wallet"><i class="dripicons-wallet text-muted"></i> My Wallet</a> -->
                                        
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="<?=base_url()?>admin/logout"><i class="dripicons-exit text-muted"></i> Logout</a>
                                    </div>
                                </li>
                            </ul>

                            <!-- Page title -->
                            <ul class="list-inline menu-left mb-0">
                                <li class="list-inline-item">
                                    <button type="button" class="button-menu-mobile open-left waves-effect">
                                        <i class="ion-navicon"></i>
                                    </button>
                                </li>
                                <li class="hide-phone list-inline-item app-search">
                                    <h3 class="page-title">Dashboard</h3>
                                </li>
                            </ul>

                            <div class="clearfix"></div>
                        </nav>

                    </div>

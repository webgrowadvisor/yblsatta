<?php
date_default_timezone_set("Asia/Calcutta"); 

$current_time = date("h:i A");
$current_date = date("d-m-Y");
?>
<!DOCTYPE html>
<html lang="en">
  
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover, shrink-to-fit=no">
    <meta name="description" content="Suha - Multipurpose Ecommerce Mobile HTML Template">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="theme-color" content="#fff">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <!-- The above tags *must* come first in the head, any other head content must come *after* these tags -->
    <!-- Title -->
    <title>ZB Satta</title>
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet">
    <!-- Favicon -->
    <link rel="icon" href="<?=base_url()?>img/icons/icon-72x72.png">
    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" href="<?=base_url()?>img/icons/icon-96x96.png">
    <link rel="apple-touch-icon" sizes="152x152" href="<?=base_url()?>img/icons/icon-152x152.png">
    <link rel="apple-touch-icon" sizes="167x167" href="<?=base_url()?>img/icons/icon-167x167.png">
    <link rel="apple-touch-icon" sizes="180x180" href="<?=base_url()?>img/icons/icon-180x180.png">
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="<?=base_url()?>css/bootstrap.min.css">
    <link rel="stylesheet" href="<?=base_url()?>css/animate.css">
    <link rel="stylesheet" href="<?=base_url()?>css/all.min.css">
    <link rel="stylesheet" href="<?=base_url()?>css/brands.min.css">
    <link rel="stylesheet" href="<?=base_url()?>css/solid.min.css">
    <link rel="stylesheet" href="<?=base_url()?>css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?=base_url()?>css/magnific-popup.css">
    <link rel="stylesheet" href="<?=base_url()?>css/nice-select.css">
    <!-- Stylesheet -->
    <link rel="stylesheet" href="<?=base_url()?>style.css">
    <!-- Web App Manifest -->
    <link rel="manifest" href="manifest.json">

    <style>
      body { background:#f4cade !important; height: 100vh}
    </style>

  </head>
  <body>
    <!-- Preloader-->
    <div class="preloader" id="preloader">
      <div class="spinner-grow text-secondary" role="status">
        <div class="sr-only"></div>
      </div>
    </div>
    <!-- Header Area -->
    <div class="header-area" id="headerArea">
      <div class="container h-100 d-flex align-items-center justify-content-between d-flex rtl-flex-d-row-r">
        <!-- Navbar Toggler -->
          <div class="suha-navbar-toggler" data-bs-toggle="offcanvas" data-bs-target="#suhaOffcanvas" aria-controls="suhaOffcanvas">
            <div><span></span><span></span><span></span></div>
          </div>

        <!-- Logo Wrapper -->
        <div class="logo-wrapper"><a href="<?=base_url(); ?>users/index"><img src="<?=base_url()?>img/core-img/logo-small.png" alt=""></a></div>
				<h5><?php if(isset($gamename[0]->game_name)){ echo $gamename[0]->game_name; } ?></h5>
        <div class="navbar-logo-container d-flex align-items-center">
          <!-- Home Icon -->
          <div class="cart-icon-wrap ms-3"><a href="<?=base_url(); ?>users/index"><i class="fa-solid fa-home"></i></a></div>
          <!-- Wallet Icon -->
          <div class="cart-icon-wrap d-flex ms-3"><a><i class="fa-solid fa-wallet"></i></a>
					 	<!-- 520 -->
						<?php 
						 $uid = $this->session->userdata('id'); 
						 $bel = $this->User->sumbal($uid); 
						 if($bel == ''){ echo "0"; }else{ echo $bel; }
				// 		 $setting = $this->User->getlist('setting');
						 ?>
					</div>
          <!-- User Profile Icon -->
          <div class="user-profile-icon ms-3"><a onclick="window.location.reload();" href="javascript:void(0)"><i class="fa fa-undo"></i></a></div>
          
        </div>
      </div>
    </div>
    <div class="offcanvas offcanvas-start suha-offcanvas-wrap" tabindex="-1" id="suhaOffcanvas" aria-labelledby="suhaOffcanvasLabel">
      <!-- Sidenav Profile-->
        <div class="sidenav-profile pb-3">
          <div class="user-profile"><img src="<?=base_url()?>img/bg-img/10.jpg" alt=""></div>
          <div class="user-info">
            <h5 class="user-name mb-1 text-white"><?= $this->session->userdata('name') ?></h5>
            <p class="available-balance text-white">+91-<?= $this->session->userdata('mobile') ?></p>
          </div>
        </div>

      <!-- Close button-->
      <!-- <button class="btn-close btn-close-white" type="button" data-bs-dismiss="offcanvas" aria-label="Close"></button> -->
      <!-- Offcanvas body-->
      <div class="offcanvas-body">
        
        <!-- Sidenav Nav-->
        <ul class="sidenav-nav ps-0">
          <li><a href="<?=base_url()?>users/index"><i class="fa-solid fa-home"></i>Home</a></li>
          <li><a href="<?=base_url()?>users/bidhistory"><i class="fa fa-history"></i>Bid History</a></li>
          <li><a href="<?=base_url()?>users/transactiondetails"><i class="fa-solid fa-file-code"></i>Transaction Details</a></li>
          <li><a href="<?=base_url()?>users/ratechart"><i class="fa-solid fa-inr"></i>Rate Chart</a></li>
          <!--<li><a href="https://api.whatsapp.com/send?phone=<?=$setting[0]->whatsapp;?>&text=Amount To be Add: 500, User Id: <?=$uid?>"><i class="fa-solid fa-inr"></i>Add Money</a></li>-->
          <li><a href="<?=base_url()?>users/add_money"><i class="fa-solid fa-inr"></i>Add Money</a></li>
          <li><a href="<?=base_url()?>users/withdrawrequest"><i class="fa fa-print"></i>Withdraw Request</a></li>
          <li><a href="<?=base_url()?>users/aboutus"><i class="fa fa-exclamation-circle"></i>About Us</a></li>
          <li><a href="<?=base_url()?>users/notice"><i class="fa fa-warning"></i>Notice</a></li>
          <li><a href="https://api.whatsapp.com/send?phone=<?= $this->session->userdata('mobile') ?>&text=Let me reocmmend you this application"><i class="fa-solid fa-share"></i>Share</a></li>
          <li><a href="<?=base_url()?>users/changepassword"><i class="fa-solid fa-lock"></i>Change Password</a></li>
          <li><a href="<?=base_url()?>users/logout"><i class="fa-solid fa-toggle-off"></i>Sign Out</a></li>
        </ul>
      </div>
    </div>
    
    <?php
		if($this->session->userdata('deliverdata')){
            
		?> 
         <!--PWA Install Alert -->
        <div class="toast pwa-install-alert shadow bg-white" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000" data-bs-autohide="true">
          <div class="toast-body">
            <div class="content d-flex align-items-center mb-2">
              <h6 class="mb-0">Bid Details</h6>
            <?php
               
              $deliveryData   = $this->session->userdata('deliverdata');
            ?>
            </div>
            <table class="table text-center">
              <thead>
                <tr>
                  <th scope="col">Digits</th>
                  <th scope="col">Points</th>
                  <th scope="col">Amount</th>
                </tr>
              </thead>
              <tbody>
            <?php foreach($deliveryData as $key => $val){ ?>
                <tr>
                  <th scope="row"> <?= $val['digit'] ?> </th>
                  <td><?= $val['point'] ?></td>
                  <td><?= $val['point'] ?> <i style="color:red" data-bal="<?=$val['bal_id']?>" data-session="<?=$key?>" data-id="<?= $val['id'] ?>" class="fa fa-trash did"></i></td>
                </tr>
            <?php } ?>
              </tbody>
            </table>
            <small style="color: green;">*Note: Game once played will not be cancelled</small>
            
            <div class="row mt-1">
                <!--<div class="col-6 p-1"><a class="btn btn-danger w-100" href="javascript:void(0)">Cancel</a></div>-->
                <div class="col-12 p-1"><a class="btn btn-success w-100 cart"  href="javascript:void(0)">Confirm</a></div>
            </div>
    
          </div>
        </div>
        <?php } ?>


    


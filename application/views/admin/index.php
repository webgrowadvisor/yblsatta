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
        <!-- App css -->
        <link href="<?=base_url()?>assets/public/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="<?=base_url()?>assets/public/assets/css/icons.css" rel="stylesheet" type="text/css" />
        <link href="<?=base_url()?>assets/public/assets/css/style.css" rel="stylesheet" type="text/css" />
</head>
    <body class="fixed-left">

        <div id="preloader"><div id="status"><div class="spinner"></div></div></div>
        <!-- Begin page -->
        <div class="accountbg"></div>
        <div class="wrapper-page">

            <div class="card">
                <div class="card-body">

                    <h3 class="text-center m-0">
                        <a href="<?=base_url()?>" class="logo logo-admin"><img src="<?=base_url()?>assets/public/assets/images/logo.png" height="30" alt="logo"></a>
                    </h3>

                    <div class="p-3">
                        <h4 class="font-18 m-b-5 text-center">Welcome Back !</h4>
                        <p class="text-muted text-center">Sign in to continue to Admin.</p>
                       

                        <form class="form-horizontal m-t-30" id="from" >

                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" class="form-control" name="username" placeholder="Enter username">
                            </div>

                            <div class="form-group">
                                <label for="userpassword">Password</label>
                                <input type="password" class="form-control" name="password" placeholder="Enter password">
                            </div>

                            <div class="form-group row m-t-20">
                                
                                <div class="col-sm-12 text-right">
                                    <button class="btn btn-primary w-100 waves-effect waves-light" type="submit">Log In</button>
                                </div>
                            </div>

                        </form>
                    </div>

                </div>
            </div>

            <!-- <div class="m-t-40 text-center">
                <p class="text-white">Don't have an account ? <a href="pages-register.php" class="font-500 font-14 text-white font-secondary"> Signup Now </a> </p>
                <p class="text-white">© 2022 - 2023  Admiria. Crafted with <i class="mdi mdi-heart text-danger"></i> by Themesbrand</p>
            </div> -->

        </div>

        
        <script src="<?=base_url()?>assets/public/assets/js/jquery.min.js"></script>
        <script src="<?=base_url()?>assets/public/assets/js/bootstrap.bundle.min.js"></script>
        <script src="<?=base_url()?>assets/public/assets/js/modernizr.min.js"></script>
        <script src="<?=base_url()?>assets/public/assets/js/jquery.slimscroll.js"></script>
        <script src="<?=base_url()?>assets/public/assets/js/waves.js"></script>
        <script src="<?=base_url()?>assets/public/assets/js/jquery.nicescroll.js"></script>
        <script src="<?=base_url()?>assets/public/assets/js/jquery.scrollTo.min.js"></script>

        <!-- App js -->
        <script src="<?=base_url()?>assets/public/assets/js/app.js"></script>
		<script>
		$(document).ready(function(){   

				$("#from").on('submit', function(e)
				{      
					// alert('Hello'); 
					e.preventDefault();
						$.ajax({
								type: "POST",
								url: "<?=base_url() . 'Welcome/adminaccess'?>", 
								data: new FormData(this), 
								cache:false,
								processData: false,
								contentType: false,
								async: false,
								success:function(data){
										alert(data); 
										if(data == "Admin Valied")	{
											window.location.href ="<?=base_url() . 'Admin/index'?>";
										}
								}
						});
				});


		});
		</script>
    </body>

<!-- Mirrored from admiria-v.php.themesbrand.com/pages-login.php by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 22 Feb 2023 10:14:14 GMT -->
</html>

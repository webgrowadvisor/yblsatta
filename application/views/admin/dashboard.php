<?php
$this->load->view('admin/include/head');
?>
                    <!-- Top Bar End -->

                    <!-- ==================
                         PAGE CONTENT START
                         ================== -->

                    <div class="page-content-wrapper">

                        <div class="container-fluid">

                            <div class="row">
                                <div class="col-md-6 col-xl-6">
                                    <div class="mini-stat clearfix bg-white">
                                        <span class="mini-stat-icon bg-purple mr-0 float-right"><i class="mdi mdi-basket"></i></span>
                                        <div class="mini-stat-info">
											<?php $one = $this->Main->get_count('user'); ?>
                                            <span class="counter text-purple"> <?= $one; ?> </span>
                                             Total User
                                        </div>
                                        <div class="clearfix"></div>
                                        <!-- <p class=" mb-0 m-t-20 text-muted">Total income: $22506 <span class="pull-right"><i class="fa fa-caret-up m-r-5"></i>10.25%</span></p> -->
                                    </div>
                                </div>
                                <div class="col-md-6 col-xl-6">
                                    <div class="mini-stat clearfix bg-white">
									<span class="mini-stat-icon bg-purple mr-0 float-right"><i class="mdi mdi-basket"></i></span>
                                        <div class="mini-stat-info">
											<?php $two = $this->Main->get_count('game_list'); ?>
                                            <span class="counter text-blue-grey"> <?= $two; ?> </span>
											Total Game
                                        </div>
                                        <div class="clearfix"></div>
                                        <!-- <p class="text-muted mb-0 m-t-20">Total income: $22506 <span class="pull-right"><i class="fa fa-caret-up m-r-5"></i>10.25%</span></p> -->
                                    </div>
                                </div>

								<div class="col-md-6 col-xl-6">
                                    <div class="mini-stat clearfix bg-white">
                                        <span class="mini-stat-icon bg-blue-grey mr-0 float-right"><i class="mdi mdi-black-mesa"></i></span>
                                        <div class="mini-stat-info">
											<?php $three = $this->Main->get_count_date('play_game', 'dob'); ?>
                                            <span class="counter text-blue-grey"> <?= $three ?> </span>
                                            Today Game Play
                                        </div>
                                        <div class="clearfix"></div>
                                        <!-- <p class="text-muted mb-0 m-t-20">Total income: $22506 <span class="pull-right"><i class="fa fa-caret-up m-r-5"></i>10.25%</span></p> -->
                                    </div>
                                </div>

								<div class="col-md-6 col-xl-6">
                                    <div class="mini-stat clearfix bg-white">
                                        <span class="mini-stat-icon bg-blue-grey mr-0 float-right"><i class="mdi mdi-black-mesa"></i></span>
                                        <div class="mini-stat-info">
											<?php $four = $this->Main->get_count_date('result', 'date'); ?>
                                            <span class="counter text-blue-grey"> <?= $four; ?> </span>
                                            Total Result Give
                                        </div>
                                        <div class="clearfix"></div>
                                        <!-- <p class="text-muted mb-0 m-t-20">Total income: $22506 <span class="pull-right"><i class="fa fa-caret-up m-r-5"></i>10.25%</span></p> -->
                                    </div>
                                </div>
                               
                                
                            </div>


                           

                           
                        </div><!-- container -->

                    </div> <!-- Page content Wrapper -->

                </div> <!-- content -->

                <footer class="footer">
         			© 2023 - 2024 <span class="text-muted d-none d-sm-inline-block float-right">Crafted with <i class="mdi mdi-heart text-danger"></i> by web3creations.com</span>
				</footer>
            </div>
            <!-- End Right content here -->

        </div>
        <!-- END wrapper -->

	<?php
		$this->load->view('admin/include/foot');
	?>

       
    </body>

</html>

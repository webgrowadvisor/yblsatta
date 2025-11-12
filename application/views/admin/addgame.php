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

                                <div class="col-xl-12">
                                    <div class="card m-b-20">
                                        <div class="card-body">
									<form id="from" enctype="multipart/form-data">
                                         <div class="row">
                                             	<div class="col-xl-12">
                                   					<h4 class="mt-0 header-title">Add New GAME</h4>
                                            		<p></p>
                               			 		</div> 
                                                <div class="form-group col-xl-6">
                                                    <label>Game Name</label>
                                                    <input type="text" class="form-control" name="game_name" placeholder="Enter Game Name">
                                                </div>

                                                <div class="form-group col-xl-6">
                                                    <label>Open Time</label>
                                                    <input type="time" class="form-control" name="open_time" >
                                                </div>

                                                <div class="form-group col-xl-6">
                                                    <label>Close Time</label>
                                                    <input type="time" class="form-control" name="close_time" >
                                                </div>

												<div class="form-group col-xl-6">
                                                    <label>Game Status</label>
                                                    <select name="active" class="custom-select">
                                                        <option value="1">Active</option>
                                                        <option value="0">Block</option>
                                                    </select>
                                                </div>
                                               
                                                <div class="form-group col-xl-12">
                                                    <div>
                                                        <button name="add" type="submit" class="btn btn-pink waves-effect waves-light m-r-5">
                                                            Submit
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>

                                                </div>
                                        </div>
                                    </div>
                                </div>

                                
                            </div>

                        </div><!-- container -->

                    </div> <!-- Page content Wrapper -->

                </div> <!-- content -->

                <footer class="footer">
         			© 2022 - 2023 Admiria <span class="text-muted d-none d-sm-inline-block float-right">Crafted with <i class="mdi mdi-heart text-danger"></i> by Themesbrand</span>
				</footer>
            </div>
            <!-- End Right content here -->

        </div>
        <!-- END wrapper -->

        <?php  $this->load->view('admin/include/foot'); ?>

		<script>
		$(document).ready(function(){   

			$("#from").on("submit", function(e)
			{       
				// alert('Hello');
				e.preventDefault();
				$.ajax({
					type: "POST",
					url: "<?= base_url() ?>Admin/addgameajax", 
					data: new FormData(this),
					contentType: false,  
                    cache: false,  
                    processData:false, 
                    async:false, 
					success: function(data){
						alert(data); 
						$("#from")[0].reset(); 
					}
				});
			});
		});

		</script>

    </body>

<!-- Mirrored from admiria-v.php.themesbrand.com/index.php by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 22 Feb 2023 10:10:20 GMT -->
</html>

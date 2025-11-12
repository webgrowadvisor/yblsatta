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
									<form id="from">
                                         <div class="row">
                                            <div class="col-xl-12">
                                   			<h4 class="mt-0 header-title">Add New Result</h4>
                                            <p></p>
                               			 </div>     

												<div class="form-group col-xl-4">
                                                    <label>Game Name</label>
                                                    <select name="game" class="custom-select">
														<?php foreach($game_list as $game){ ?>
                                                        <option value="<?= $game->id ?>"><?= $game->game_name ?></option>
														<?php } ?>
                                                    </select>
                                                </div>

                                                <div class="form-group col-xl-4">
                                                    <label> OPEN</label>
                                                    <input type="text" class="form-control" name="open" placeholder="Enter OPEN">
                                                </div>

                                                <div class="form-group col-xl-4">
                                                    <label> OPEN SINGLE</label>
                                                    <input type="text" class="form-control" name="open_single" placeholder="Enter OPEN SINGLE">
                                                </div>

												<div class="form-group col-xl-4">
                                                    <label> CLOSE SINGLE</label>
                                                    <input type="text" class="form-control" name="close_single" placeholder="Enter CLOSE SINGLE">
                                                </div>

                                                <div class="form-group col-xl-4">
                                                    <label> CLOSE</label>
                                                    <input type="text" class="form-control" name="close" placeholder="Enter CLOSE">
                                                </div>
												<div class="form-group col-xl-4">
                                                    <label> DATE</label>
                                                    <input required="" type="date" class="form-control" name="date" >
                                                </div>

                                                <div class="form-group col-xl-12">
                                                    <div>
                                                        <button type="submit" class="btn btn-pink waves-effect waves-light m-r-5">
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
					url: "<?= base_url() ?>Admin/addresultajax", 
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

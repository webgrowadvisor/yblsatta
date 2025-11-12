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

                                         <div class="row">
                                             <div class="col-xl-6">
                                   				<h4 class="mt-0 header-title">Add Clients</h4>
                                            	<p></p>
                               				</div>     

                               				<div class="col-xl-6"> <a href="<?=base_url()?>admin/addgame" class="btn btn-sm btn-success m-b-20 pull-right">Add New Clients</a></div>
                                         </div>
                                           

                                            <div class="table-rep-plugin">
                                                <div class="table-responsive mb-0" data-pattern="priority-columns">
                                                    <table id="tech-companies-1" class="table  table-striped">
                                                        <thead>
                                                        <tr>
                                                            <th data-priority="1">Game Name</th>
                                                            <th data-priority="3">Game Open</th>
                                                            <th data-priority="3">Game Close</th>
                                                            <th data-priority="3">Game Status</th>
                                                            <th data-priority="6">Action</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
														<?php foreach($game as $data){ ?>
                                                        <tr>
                                                            <td> <?= $data->game_name ?> </td>
                                                            <td><?= $data->open_time ?></td>
                                                            <td><?= $data->close_time ?></td>
                                                            <td>
																<?php if($data->active == '1'){ ?>
																	<span class="badge badge-pill badge-success"><?php echo "Active"; ?></span>
																<?php }else{ ?>
																	<span class="badge badge-pill badge-warning"><?php echo "Block"; ?></span>
																<?php } ?>
															</td>
                                                            <td>
                                                                <a href="<?=base_url()?>admin/update_game/<?= $data->id ?>" class="m-r-15 text-muted" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"><i class="mdi mdi-pencil font-18"></i></a>
                                                                <a href="javascript:void(0);" class="text-muted del" data-id="<?= $data->id ?>" title="" ><i class="mdi mdi-close font-18"></i></a>
                                                            </td>
                                                        </tr>
														<?php } ?>
                                                       
                                                        
                                                        </tbody>
                                                    </table>
                                                </div>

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

				$(".del").click(function(){
					var con = confirm("Are You Want Delete?");
					if(con == true){
						var id = $(this).data("id");
						$.ajax({
							type: 'GET',
							url: "<?=base_url() .'admin/delete_row/'?>" + id,
							contentType: false,  
							cache: false,  
							processData:false, 
							async:false, 
							success: function(response) {
								// alert(response);
								if(response == 'Delete'){
									window.location.reload();
								}
							}
						});
					}else{
						alert("Delete Request Cancel!");
					}
				})
			});
		</script>
    </body>

<!-- Mirrored from admiria-v.php.themesbrand.com/index.php by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 22 Feb 2023 10:10:20 GMT -->
</html>

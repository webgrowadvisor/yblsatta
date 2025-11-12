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
									<form id="form" >
										<div class="row">
                                             <div class="col-xl-4">
											 		<label>Select User</label>
                                                    <select name="user" class="custom-select">
                                                        <option selected>Select User</option>
														<?php foreach($use as $dab){ ?>
                                                        	<option value="<?= $dab->id; ?>"> <?= $dab->name; ?> </option>
														<?php } ?>
                                                    </select>
                               				 </div>
											 <div class="col-xl-4">
											 		<label>Enter Balance</label>
													<input type="text" class="form-control" name="amount" placeholder="Enter Amount">
                               				 </div>
											 <div class="col-xl-4">
											 		 <br>
													<input type="submit" class="mt-1 btn btn-success" name="add" value="Add" >
                               				 </div>
                                         </div>
									</form>
										<br>
                                         <div class="row">
                                             <div class="col-xl-6">
                                   				<h4 class="mt-0 header-title">Add Balance</h4>
                                            	<p></p>
                               				 </div>     
                                         </div>
                                           

                                            <div class="table-rep-plugin">
                                                <div class="table-responsive mb-0" data-pattern="priority-columns">
                                                    <table id="tech-companies-1" class="table  table-striped">
                                                        <thead>
                                                        <tr>
                                                            <!-- <th data-priority="1">Add Project</th> -->
                                                            <th data-priority="1">Client Name</th>
                                                            <th data-priority="3">Client Mobile</th>
                                                            <th data-priority="3">Balance</th>
                                                            <th data-priority="6">Status</th>
                                                            <th data-priority="6">Action</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
													<?php foreach($bala as $data){ ?>
                                                        <tr> 
															<?php $bals = $this->Main->getBycolumntable('user', 'id', $data->user_id); ?>
															<td> <?php if(!empty($bals)){ echo $bals[0]->name; } ?> </td>
															<td> <?php if(!empty($bals)){ echo $bals[0]->mobile; } ?> </td>
															<td> <?= $data->bal ?> </td>	
                                                            <td>
																<?php if($bals[0]->status == "1"){ ?>
																<span class="badge badge-pill badge-success"><?= "Active" ?></span>
																<?php }else{ ?>
																	<span class="badge badge-pill badge-warning"><?= "Unactive" ?></span>
																<?php } ?>
															</td>
                                                            <td>
                                                                <!-- <a href="<?=base_url()?>admin/update_project/<?=$data->id?>" class="m-r-15 text-muted"  title="" data-original-title="Edit"><i class="mdi mdi-pencil font-18"></i></a> -->
                                                                <a href="javascript:void(0);" class="text-muted del" data-id="<?= $data->id ?>" data-placement="top" title="" data-original-title="Delete"><i class="mdi mdi-close font-18"></i></a>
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


				$("#form").on("submit", function(e)
				{       
					// alert('Hello');
					e.preventDefault();
					$.ajax({
						type: "POST",
						url: "<?= base_url() ?>admin/addamountajax", 
						data: new FormData(this),
						contentType: false,
						cache: false,
						processData:false,
						async:false,
						success: function(data){
							if(data == "Successfully"){
								location.reload();
							}else{
								alert(data);
							}
							// $("#form")[0].reset(); 
						}
					});
				});

				$(".del").click(function(){
					var con = confirm("Are You Want Delete?");
					if(con == true){
						var id = $(this).data("id");
						$.ajax({
							type: 'GET',
							url: "<?=base_url() .'admin/delete_balance/'?>" + id,
							contentType: false,  
							cache: false,  
							processData:false, 
							async:false, 
							success: function(response) {
								alert(response);
								location.reload();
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

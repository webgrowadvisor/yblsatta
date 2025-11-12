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
                                             <div class="col-xl-4">
                                   			<h4 class="mt-0 header-title"> Result</h4>
                                            <p></p>
											</div>     

											<div class="col-xl-4">
												<?php if($this->session->flashdata('msg')){ ?>
												<h4 class="mt-0 text-success"> <?= $this->session->flashdata('msg'); ?> </h4>
												<p></p>
												<?php } ?>
											</div> 

											<div class="col-xl-4"> <a href="<?=base_url()?>admin/addresult" class="btn btn-sm btn-success m-b-20 pull-right">Add Result</a></div>
                                         </div>
                                           

                                            <div class="table-rep-plugin">
                                                <div class="table-responsive mb-0" data-pattern="priority-columns">
                                                    <table id="tech-companies-1" class="table  table-striped">
                                                        <thead>
                                                        <tr>
                                                            <th data-priority="1">Game Name</th>
                                                            <th data-priority="3"> Open</th>
                                                            <th data-priority="3"> Open Single</th>
                                                            <th data-priority="3"> Close Single</th>
                                                            <th data-priority="6">Close</th>
                                                            <th data-priority="6">View Result</th>
                                                            <th data-priority="6">Date</th>
                                                            <th data-priority="6">Action</th>
                                                            <th data-priority="6"> Money Send </th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
														<?php foreach($result as $data){ 
															$use = $this->Main->getBycolumntable('game_list', 'id', $data->game_id);
														?>
                                                        <tr>
                                                            <td> <?= $use[0]->game_name ?> </td>
                                                            <td> <?= $data->open ?> </td>
                                                            <td> <?= $data->open_single ?> </td>
                                                            <td> <?= $data->close_single ?> </td>
                                                            <td> <?= $data->close ?> </td> 
                                                            <td> <h6 class="mb-2 blue"><b>
																<?php if($data->open != ''){ echo $data->open; }else{ echo "***"; } ?>-<?php if($data->open_single != ''){ echo $data->open_single; }else{ echo "*"; } ?><?php if($data->close_single != ''){ echo $data->close_single; }else{ echo "*"; } ?>-<?php if($data->close != ''){ echo $data->close; }else{ echo "***"; } ?>
															</b></h6></td>
                                                            <td> <?= $data->date ?> </td>
                                                            <td>
                                                                <a href="<?=base_url()?>admin/update_result/<?= $data->id ?>" class="m-r-15 text-muted" title="Edit" data-original-title="Edit"><i class="mdi mdi-pencil font-18"></i></a>
                                                                <a href="javascript:void(0);" class="text-muted del" data-id="<?= $data->id ?>" data-placement="top" title="" data-original-title="Delete"><i class="mdi mdi-close font-18"></i></a>
                                                            </td>
															<td> 
															<?php if($data->close != ''){ ?>
																<a href="<?=base_url()?>Result/closemoney/<?=$data->game_id?>/<?=$data->date?>/<?=$data->open?>/<?=$data->open_single?>/<?=$data->close_single?>/<?=$data->close?>" class="btn btn-sm btn-success m-b-20 pull-right ml-2">Close</a>
																<a href="<?=base_url()?>Result/openmoney/<?=$data->game_id?>/<?=$data->date?>/<?=$data->open?>/<?=$data->open_single?>/<?=$data->close_single?>/<?=$data->close?>" class="btn btn-sm btn-success m-b-20 pull-right">Open</a>
															<?php } ?>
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
							url: "<?=base_url() .'admin/resultdelete/'?>" + id,
							contentType: false,  
							cache: false,  
							processData:false, 
							async:false, 
							success: function(response) {
								// alert(response);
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

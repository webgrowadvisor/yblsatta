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
												<h4 class="mt-0 header-title">Winner List</h4>
												<p></p>
											</div>   
											<div class="col-xl-4">
												<?php if($this->session->flashdata('msg')){ ?>
												<h4 class="mt-0 text-center text-success"> <?= $this->session->flashdata('msg'); ?> </h4>
												<p></p>
												<?php } ?>
											</div> 

											<div class="col-xl-4"> 
												<a href="<?=base_url()?>admin/sendwinnermoney" class="btn btn-sm btn-success m-b-20 pull-right">Send Money to All</a>
											</div>
											<?php // echo "<pre>"; print_r($open); echo "</pre>"; ?><br><br>
											<?php // echo "<pre>"; print_r($close); echo "</pre>"; ?>
                                         </div>
                                           

                                            <div class="table-rep-plugin">
                                                <div class="table-responsive mb-0" data-pattern="priority-columns">
                                                    <table id="tech-companies-1" class="table  table-striped">
                                                        <thead>
                                                        <tr>
                                                            <th data-priority="1">User Name</th>
                                                            <th data-priority="1">User Mob.</th>
                                                            <th data-priority="1">Game Name</th>
                                                            <th data-priority="3">Game Bal.</th>
                                                            <th data-priority="3">Win Total</th>
                                                            <th data-priority="6">Desc.</th>
                                                            <th data-priority="6">Action</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
														<!-- open type  -->
														<?php foreach($open as $data){ 
															$game = $this->Main->getBycolumntable('game_list', 'id', $data['game_id']);
															$user = $this->Main->getBycolumntable('user', 'id', $data['user_id']);
														?>
                                                        <tr>
                                                            <td> <?= $user[0]->name ?> </td>
                                                            <td> <?= $user[0]->mobile ?> </td>
                                                            <td> <?= $game[0]->game_name ?> </td>
                                                            <td> <?= $data['game_val'] ?> </td>
                                                            <td> <?= $data['bal'] ?> </td>
                                                            <td> <?= $data['desc'] ?> </td>
                                                            <td>
                                                                <a href="javascript:void(0);" class="text-muted del" data-id="<?= $data['id'] ?>" data-placement="top" title="" data-original-title="Delete"><i class="mdi mdi-close font-18"></i></a>
                                                            </td>
                                                        </tr>
														<?php } ?>
														<!-- close type  -->
														<?php foreach($close as $da){ 
															$game1 = $this->Main->getBycolumntable('game_list', 'id', $da['game_id']);
															$user1 = $this->Main->getBycolumntable('user', 'id', $da['user_id']);
														?>
                                                        <tr>
															<td> <?= $user1[0]->name ?> </td>
                                                            <td> <?= $user1[0]->mobile ?> </td>
                                                            <td> <?= $game1[0]->game_name ?> </td>
                                                            <td> <?= $da['game_val'] ?> </td>
                                                            <td> <?= $da['bal'] ?> </td>
                                                            <td> <?= $da['desc'] ?> </td>
                                                            <td>
                                                                <a href="javascript:void(0);" class="text-muted del" data-id="<?= $da['id'] ?>" data-placement="top" title="" data-original-title="Delete"><i class="mdi mdi-close font-18"></i></a>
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
							url: "<?=base_url() .'admin/winnerdelete/'?>" + id,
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

</html>

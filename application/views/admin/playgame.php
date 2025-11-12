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
										<form action="<?=base_url()?>admin/playgameget" method="post">
                                         <div class="row">
										 	 <div class="col-xl-4">
											 		<label>Select Game</label>
                                                    <select name="game" class="custom-select">
                                                        <option selected>Select Game</option>
														<?php foreach($game as $dab){ ?>
                                                        	<option <?php if(!empty($gameid)){ if($gameid == $dab->id){ echo "selected"; } } ?> value="<?= $dab->id; ?>"> <?= $dab->game_name; ?> </option>
														<?php } ?>
                                                    </select>
                               				 </div>
											 <div class="col-xl-4">
											 		<label>Select Date</label>
													<input type="date" value="<?php if(!empty($date)){ echo $date; } ?>" class="form-control" name="date" >
                               				 </div>
											 <div class="col-xl-4">
											 	 <br>
												 <input type="submit" class="mt-1 btn btn-success" name="add" value="Search" >
                               				 </div>     
                                         </div>
										</form>
										<br>
                                            <div class="table-rep-plugin">
                                                <div class="table-responsive mb-0" data-pattern="priority-columns">
                                                    <table id="tech-companies-1" class="table  table-striped">
                                                        <thead>
                                                        <tr>
                                                            <th data-priority="1">Game Name</th>
                                                            <th data-priority="3">Game Mobile</th>
                                                            <th data-priority="3">Game Name</th>
                                                            <th data-priority="3">Game Type</th>
                                                            <th data-priority="3">DOB</th>
                                                            <th data-priority="3">Game Cat.</th>
                                                            <th data-priority="3">Game No</th>
                                                            <th data-priority="3">Game Val</th>
                                                            <th data-priority="6">Action</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
														<?php 
														if(!empty($palying)){
															foreach($palying as $data){ 
															$use = $this->Main->getBycolumntable('user', 'id', $data->user_id);
															$game_list = $this->Main->getBycolumntable('game_list', 'id', $data->game_id);
														if($data->gamename == "half sangam"){
														?>
                                                        <tr>
                                                            <td> <?= $use[0]->name ?> </td>
                                                            <td> <?= $use[0]->mobile ?> </td>
                                                            <td><?= $game_list[0]->game_name ?></td>
                                                            <td><?= strtoupper($data->gametype) ?></td>
                                                            <td><?= $data->dob ?></td>
                                                            <td><?= strtoupper($data->gamename) ?></td>
                                                            <td> 
																<?= ucwords($data->typepana) ?> : <?= $data->pana ?> <br>
																<?php if($data->typepana == 'open pana'){ echo"Close Single"; }else{ echo"Open Single"; } ?> : <?= $data->singel ?>
															</td>
                                                            <td><?= $data->game_val ?></td>
                                                            
                                                            <td>
                                                                <!-- <a href="<?=base_url()?>admin/update_game/<?= $data->id ?>" class="m-r-15 text-muted" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"><i class="mdi mdi-pencil font-18"></i></a> -->
                                                                <?php if($data->set == "not_set"){ ?>
                                                                	<a href="javascript:void(0);" class="text-muted del" data-id="<?= $data->id ?>" title="" ><i class="mdi mdi-close font-18"></i></a>
																<?php }else{ ?>
																	<a href="javascript:void(0);" class="btn btn-success"  title="Game Set" >Set</a>
																<?php } ?>
                                                            </td>
                                                        </tr>
														<?php }else if($data->gamename == "full sangam"){ ?>
														<tr>
															<td> <?= $use[0]->name ?> </td>
                                                            <td> <?= $use[0]->mobile ?> </td>
                                                            <td><?= $game_list[0]->game_name ?></td>
                                                            <td><?= strtoupper($data->gametype) ?></td>
                                                            <td><?= $data->dob ?></td>
                                                            <td><?= strtoupper($data->gamename) ?></td>
                                                            <td> 
																<?= ucwords($data->typepana) ?> : <?= $data->pana ?> <br>
																<?php echo"Close Pana"; ?> : <?= $data->singel ?>
															</td>
                                                            <td><?= $data->game_val ?></td>
															<td>
																<?php if($data->set == "not_set"){ ?>
                                                                	<a href="javascript:void(0);" class="text-muted del" data-id="<?= $data->id ?>" title="" ><i class="mdi mdi-close font-18"></i></a>
																<?php }else{ ?>
																	<a href="javascript:void(0);" class="btn btn-success"  title="Game Set" >Set</a>
																<?php } ?>
                                                            </td>
                                                        </tr>
														<?php }else{ ?>
														<tr>
                                                            <td> <?= $use[0]->name ?> </td>
                                                            <td> <?= $use[0]->mobile ?> </td>
                                                            <td><?= $game_list[0]->game_name ?></td>
                                                            <td><?= strtoupper($data->gametype) ?></td>
                                                            <td><?= $data->dob ?></td>
                                                            <td><?= strtoupper($data->gamename) ?></td>
                                                            <td><?= $data->game_no ?>
																<?php 
																	$rol = json_decode($data->multi_game_no);
																	if(!empty($rol)){
																		foreach($rol as $d){
																			echo "<br> => ".$d;
																		}
																	}
																?>
															</td>
                                                            <td><?= $data->game_val ?></td>
                                                            <td>
                                                                <!-- <a href="<?=base_url()?>admin/update_game/<?= $data->id ?>" class="m-r-15 text-muted" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"><i class="mdi mdi-pencil font-18"></i></a> -->
                                                                <?php if($data->set == "not_set"){ ?>
                                                                	<a href="javascript:void(0);" class="text-muted del" data-id="<?= $data->id ?>" title="" ><i class="mdi mdi-close font-18"></i></a>
																<?php }else{ ?>
																	<a href="javascript:void(0);" class="btn btn-success"  title="Game Set" >Set</a>
																<?php } ?>
                                                            </td>
                                                        </tr>
														<?php }
														} } ?>
                                                        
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
							url: "<?=base_url() .'admin/delete_myself/'?>" + id,
							contentType: false,  
							cache: false,  
							processData:false, 
							async:false, 
							success: function(response) {
								// alert(response);
								if(response == 'Delete'){
									// window.location.reload();
									alert('Delete Successfully!');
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

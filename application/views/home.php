<?php
include('include/head.php');
?>
    
    <div class="page-content-wrapper" style="background:#f4cade">
      
      <!-- Hero Wrapper -->
      <div class="hero-wrapper">
        <div class="container-fluid p-0">
          <div class="pt-0">
            <!-- Hero Slides-->
            <div class="hero-slides owl-carousel">
              
              <img src="<?=base_url()?>img/banner.jpg">
              
            </div>
          </div>
        </div>
      </div>
      
      
      
      <div class="product-catagories-wrapper py-1">
        <div class="container">
         <div class="row mt-0">
                      <div class="col-6 p-1">
                        <a href="https://api.whatsapp.com/send?phone=<?=$setting[0]->whatsapp;?>&text=Hello">
                        	<div class="btn btn-dark w-100"><i style="font-size: 19px;" class="fa fa-whatsapp"></i> +91<?=$setting[0]->whatsapp;?></div>
                        </a>
                      </div>
                    <div class="col-6 p-1"><a href="tel:<?=$setting[0]->tel;?>">
						<div class="btn btn-dark w-100"><i style="font-size: 19px;" class="fa fa-phone"></i> +91<?=$setting[0]->tel;?></div>
					</a></div>
         </div>
        </div>

        <div class="container-fluid p-0">
         <div class="row mt-1">
                 <div class="col-12 text-center">
                    <div class="btn btn-dark new w-100">
                    <a class="text-white" href="#"><h5 class="text-white"><img src="<?=base_url()?>img/icons/crown.png" width="30px"> Jodi Bazaar</h5></a></div>
                </div>

              </div>
         </div>
        </div>
      
     
     <div class="weekly-best-seller-area py-1">
        <div class="container-fluid p-0">
          
				<?php 
				date_default_timezone_set('Asia/Calcutta');
				$time = date('H:i');
				$cur_date = date('Y-m-d');
				// print_r($game_result);
				$count = 1;
				foreach($list as $data){ 
				$gameclsoe = $data->close_time;
				$opentime = $data->open_time;
				$game_result = $this->User->getresultforindex($cur_date, $data->id);
				?>
             <div class="checkout-wrapper-area">
              <!-- Billing Address-->
              <div class="billing-information-card mb-2">
                
                <div class="card user-data-card">
                  <div class="card-body p-3">                                   
                    <div class="row">
                      <div class="col-8 text-center">
                        <h2 class="mb-2 text-dark"><b> <?= $data->game_name; ?> </b></h2>

											<?php if(!empty($game_result)){ ?>
                        <h3 class="mb-2 blue"><b>
												<?php if($game_result[0]->open != ''){ echo $game_result[0]->open; }else{ echo "***"; } ?>-<?php if($game_result[0]->open_single != ''){ echo $game_result[0]->open_single; }else{ echo "*"; } ?><?php if($game_result[0]->close_single != ''){ echo $game_result[0]->close_single; }else{ echo "*"; } ?>-<?php if($game_result[0]->close != ''){ echo $game_result[0]->close; }else{ echo "***"; } ?>
												</b></h3>
											<?php }else{ ?>
												<h3 class="mb-2 blue"><b>***-**-***</b></h3>
											<?php } ?>

											<?php if($data->active == 1){ if($gameclsoe < $time && $time > $data->open_time){ ?>
													<h6 class="broun">Betting is Close for today</h6>
											<?php }else{ ?>
													<h6 class="green">Betting is running for today</h6>
                      <?php } } ?>
                      </div>
    
                    <div class="col-4 text-center">
                      <h4 class="mt-3"><a href="" data-bs-toggle="modal" data-bs-target="#exampleModal<?=$count?>"><img src="<?=base_url()?>img/icons/play.png" alt="" width="60px"></a></h4>
                    </div>
                  </div>
    
                  <div class="box2 p-1 mt-2">
                    <div class="row">
                      <div class="col-6 text-center text-dark"><small>Open Time <?php echo date( 'h:i: A', strtotime($data->open_time)); ?> </small></div>
                    <div class="col-6 text-center text-dark"><small>Close Time <?php echo date( 'h:i: A', strtotime($data->close_time)); ?> </small></div>
                    </div>
                  </div>
                  </div>
                </div>
              </div>
            </div>

						<!-- Modal -->
						<div class="modal fade" id="exampleModal<?=$count?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
							<div class="modal-dialog">
								<div class="modal-content">
									<div class="modal-header">
										<h1 class="modal-title text-center text-white fs-5" id="exampleModalLabel">CHOOSE GAME TYPE </h1>
										<!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
									</div>
									<div class="modal-body">
										<div class="row">
										<?php if($data->open_time > $time && $data->active != 0){ ?>
											<div class="col-6 p-0"><a href="game/<?=$data->id;?>"><img src="<?=base_url()?>img/icons/open.png"></a></div>
											<div class="col-6 p-0"><a href="close/<?=$data->id;?>"><img src="<?=base_url()?>img/icons/close.png"></a></div>
										<?php }else if($gameclsoe > $time && $data->active != 0){ ?>
											<div class="col-6 p-0"></div>
											<div class="col-6 p-0"><a href="close/<?=$data->id;?>"><img src="<?=base_url()?>img/icons/close.png"></a></div>
										<?php }else{ ?>
											<div class="col-12 p-4"><h5 class="broun" >Bazaar is close right now</h5></div>
										<?php } ?>
										</div>
									</div>
								</div>
							</div>
						</div>
				<?php $count++; } ?>
            
            <!-- <div class="checkout-wrapper-area">
              <div class="billing-information-card mb-2">
                
                <div class="card user-data-card">
                  <div class="card-body p-3">                                   
                    <div class="row">
                      <div class="col-8 text-center">
                        <h2 class="mb-2 text-dark"><b>Delhi Day</b></h2>
                        <h3 class="mb-2 blue"><b>230-56-880</b></h3>
                        <h6 class="broun">Betting is chosed for today</h6>
                       
                      </div>
    
                    <div class="col-4 text-center">
                      <h4 class="mt-3"><a href="" data-bs-toggle="modal" data-bs-target="#exampleModal"><img src="<?=base_url()?>img/icons/play.png" alt="" width="60px"></a></h4>
                    </div>
                  </div>
    
                  <div class="box2 p-1 mt-2">
                    <div class="row">
                      <div class="col-6 text-center text-dark"><small>Open Time 10:05 AM</small></div>
                    <div class="col-6 text-center text-dark"><small>Close Time 11:06 AM</small></div>
                    </div>
                  </div>
                  </div>
                </div>
              </div>
            </div> -->
    

        </div>
      </div>
     
    </div>
      
    <!--</div>-->

    <!-- Modal -->
		<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h1 class="modal-title text-center text-white fs-5" id="exampleModalLabel">CHOOSE GAME TYPE</h1>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="col-6 p-0"><a href="game"><img src="<?=base_url()?>img/icons/open.png"></a></div>
							<div class="col-6 p-0"><a href="close"><img src="<?=base_url()?>img/icons/close.png"></a></div>
						</div>
					</div>
				</div>
			</div>
		</div>


    <?php
		include('include/foot.php');
		?>

		<script>
			setInterval(function() {
				window.location.reload();
			}, 90000);
		</script>

  </body>


</html>

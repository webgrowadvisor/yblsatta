<?php
include('include/head.php');
date_default_timezone_set('Asia/Calcutta');
$time = date('H:i');
$cur_date = date('Y-m-d');

$timecheck = $this->User->gettimeofgame($gameid);

if($timecheck[0]->close_time < $time && $time > $timecheck[0]->open_time){
	echo "<script> window.location = '".base_url('users/index')."' </script>";
}
?>
    
    <div class="page-content-wrapper" style="background:#f4f4f4">
  
      
      
      <div class="product-catagories-wrapper py-1">
        
    
      
     
     <div class="weekly-best-seller-area py-1">
        <div class="container">
          
         <div class="row">
              <div class="col-4 text-center p-1">
                      <a href="<?=base_url(); ?>users/single/<?= $data ?>/<?= $gameid ?>"><img src="<?=base_url()?>img/game/single.png"></a>
              </div>
              <div class="col-4 text-center p-1">
                      <a href="<?=base_url(); ?>users/double/<?= $data ?>/<?= $gameid ?>"><img src="<?=base_url()?>img/game/double.png"></a>
              </div>
              <div class="col-4 text-center p-1">
                      <a href="<?=base_url(); ?>users/singlepatti/<?= $data ?>/<?= $gameid ?>"><img src="<?=base_url()?>img/game/single-patti.png"></a>
              </div>
              <div class="col-4 text-center p-1">
                      <a href="<?=base_url(); ?>users/doublepatti/<?= $data ?>/<?= $gameid ?>"><img src="<?=base_url()?>img/game/double-patti.png"></a>
              </div>
              <div class="col-4 text-center p-1">
                      <a href="<?=base_url(); ?>users/triplepatti/<?= $data ?>/<?= $gameid ?>"><img src="<?=base_url()?>img/game/triple-patti.png"></a>
              </div>
              <div class="col-4 text-center p-1">
                      <a href="<?=base_url(); ?>users/halfsangam/<?= $data ?>/<?= $gameid ?>"><img src="<?=base_url()?>img/game/half-sangam.png"></a>
              </div>
              <div class="col-4 text-center p-1">
                      <a href="<?=base_url(); ?>users/fullsangam/<?= $data ?>/<?= $gameid ?>"><img src="<?=base_url()?>img/game/full-sangam.png"></a>
              </div>
              <div class="col-4 text-center p-1">
                      <a href="<?=base_url(); ?>users/sp/<?= $data ?>/<?= $gameid ?>"><img src="<?=base_url()?>img/game/sp.png"></a>
              </div>
              <div class="col-4 text-center p-1">
                      <a href="<?=base_url(); ?>users/dp/<?= $data ?>/<?= $gameid ?>"><img src="<?=base_url()?>img/game/dp.png"></a>
              </div>
              <div class="col-4 text-center p-1">
                      <a href="<?=base_url(); ?>users/familyjodi/<?= $data ?>/<?= $gameid ?>"><img src="<?=base_url()?>img/game/family-jodi.png"></a>
              </div>
              <div class="col-4 text-center p-1">
                      <a href="<?=base_url(); ?>users/redjodi/<?= $data ?>/<?= $gameid ?>"><img src="<?=base_url()?>img/game/red-jodi.png"></a>
              </div>
              <div class="col-4 text-center p-1">
                      <a href="<?=base_url(); ?>users/redfamilyjodi/<?= $data ?>/<?= $gameid ?>"><img src="<?=base_url()?>img/game/red-family-jodi.png"></a>
              </div>
          </div>
        
        </div>
      </div>
     
    </div>
      
    </div>

    <!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title text-center text-white fs-5" id="exampleModalLabel">CHOOSE GAME TYPE</h1>
        <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-6 p-0"><a href="game"><img src="img/icons/open.png"></a></div>
          <div class="col-6 p-0"><a href="game"><img src="img/icons/close.png"></a></div>
        </div>
      </div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div> -->
    </div>
  </div>
</div>


    <!-- Internet Connection Status-->
    <?php
		include('include/foot.php');
		?>
  </body>


</html>

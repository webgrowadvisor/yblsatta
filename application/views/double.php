<?php
include('include/head.php');
?>
    
    
    
    <div class="page-content-wrapper" style="background:#f4f4f4">
      
      <div class="product-catagories-wrapper py-1">
     
     <div class="weekly-best-seller-area py-1">
			<center><h5><?php
					if($this->session->flashdata('message')){
						echo $this->session->flashdata('message');
					}
				?></h5></center>
        <div class="container">
				<form action="<?=base_url('Game/index')?>" method="post">
					<input type="hidden" name="gameid" value="<?=$gameid?>" >
					<input type="hidden" name="gametype" value="<?=$data?>" >
					<input type="hidden" name="gamename" value="double" >
          
         <div class="row mt-2">
              <div class="col-12 p-1">
                <label class="blue mb-1"><b>Choose Date</b></label>
                  <select class="form-control">
                    <option ><?= date('Y-m-d'); ?></option>
                  </select>
                <input class="form-control" value="<?= date('Y-m-d'); ?> " type="hidden" name="dob" placeholder="Enter Date">
              </div>
						<?php for($i=0; $i<100; $i++){ ?>
              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2"> <?php if($i<10){echo '0'.$i;}else{ echo $i; }?> </div>
                  </div>
                  <input type="text" name="double[<?php if($i<10){echo '0'.$i;}else{ echo $i; }?>]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>
						<?php } ?>

              

              <!-- <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">100</div>
                  </div>
                  <input type="text" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div> -->

              <div class="col-12 mt-3 p-1">
                <button class="btn btn-warning btn-lg w-100 up" type="submit">Submit</button>
              </div>
						</from>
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
          <div class="col-6 p-0"><a href="game.html"><img src="img/icons/open.png"></a></div>
          <div class="col-6 p-0"><a href="game.html"><img src="img/icons/close.png"></a></div>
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

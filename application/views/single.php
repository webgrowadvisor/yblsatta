<?php
include('include/head.php');
?>

    
        
    <div class="page-content-wrapper" style="background:#f4f4f4">
  
      <div class="product-catagories-wrapper py-1">
        
    
         <div class="weekly-best-seller-area py-1">
    		<center><h5><?php if($this->session->flashdata('message')){	echo $this->session->flashdata('message');	} ?></h5></center>
    		
            
            <div class="container">
                
                
                <form action='<?= base_url('Bidinfo/index') ?>' method="post" > 
                        
    					<input type="hidden" name="gameid" value="<?=$gameid?>" >
    					<input type="hidden" name="gametype" value="<?=$data?>" >
    					<input type="hidden" name="gamename" value="single" >
                        <div class="row mt-2">
                          <div class="col-12 p-1">
                            <label class="blue mb-1"><b>Choose Date</b></label>
                            <select class="form-control">
                                <option ><?= date('Y-m-d'); ?></option>
                              </select>
                            <input class="form-control" value="<?= date('Y-m-d'); ?> " type="hidden" name="dob" placeholder="Enter Date">
                          </div>
            
                          <div class="col-6 p-1">
                            <div class="input-group mb-0 bor2">
                              <div class="input-group-prepend">
                                <div class="input-group-text input2">0</div>
                              </div>
                              <input type="text" name="single[]" class="form-control bornew p-0" id="" placeholder="Point">
                            </div>
                          </div>
            
                          <div class="col-6 p-1">
                            <div class="input-group mb-0 bor2">
                              <div class="input-group-prepend">
                                <div class="input-group-text input2">1</div>
                              </div>
                              <input type="text" name="single[]" class="form-control bornew p-0" id="" placeholder="Point">
                            </div>
                          </div>
            
                          <div class="col-6 p-1">
                            <div class="input-group mb-0 bor2">
                              <div class="input-group-prepend">
                                <div class="input-group-text input2">2</div>
                              </div>
                              <input type="text" name="single[]" class="form-control bornew p-0" id="" placeholder="Point">
                            </div>
                          </div>
            
                          <div class="col-6 p-1">
                            <div class="input-group mb-0 bor2">
                              <div class="input-group-prepend">
                                <div class="input-group-text input2">3</div>
                              </div>
                              <input type="text" name="single[]" class="form-control bornew p-0" id="" placeholder="Point">
                            </div>
                          </div>
            
                          <div class="col-6 p-1">
                            <div class="input-group mb-0 bor2">
                              <div class="input-group-prepend">
                                <div class="input-group-text input2">4</div>
                              </div>
                              <input type="text" name="single[]" class="form-control bornew p-0" id="" placeholder="Point">
                            </div>
                          </div>
            
                          <div class="col-6 p-1">
                            <div class="input-group mb-0 bor2">
                              <div class="input-group-prepend">
                                <div class="input-group-text input2">5</div>
                              </div>
                              <input type="text" name="single[]" class="form-control bornew p-0" id="" placeholder="Point">
                            </div>
                          </div>
            
                          <div class="col-6 p-1">
                            <div class="input-group mb-0 bor2">
                              <div class="input-group-prepend">
                                <div class="input-group-text input2">6</div>
                              </div>
                              <input type="text" name="single[]" class="form-control bornew p-0" id="" placeholder="Point">
                            </div>
                          </div>
            
                          <div class="col-6 p-1">
                            <div class="input-group mb-0 bor2">
                              <div class="input-group-prepend">
                                <div class="input-group-text input2">7</div>
                              </div>
                              <input type="text" name="single[]" class="form-control bornew p-0" id="" placeholder="Point">
                            </div>
                          </div>
            
                          <div class="col-6 p-1">
                            <div class="input-group mb-0 bor2">
                              <div class="input-group-prepend">
                                <div class="input-group-text input2">8</div>
                              </div>
                              <input type="text" name="single[]" class="form-control bornew p-0" id="" placeholder="Point">
                            </div>
                          </div>
            
                          <div class="col-6 p-1">
                            <div class="input-group mb-0 bor2">
                              <div class="input-group-prepend">
                                <div class="input-group-text input2">9</div>
                              </div>
                              <input type="text" name="single[]" class="form-control bornew p-0" id="" placeholder="Point">
                            </div>
                          </div>
            
                          <div class="col-12 mt-3 p-1 ">
                                <button class="btn btn-warning btn-lg w-100 up" type="submit" >Submit</button>
                          </div>
                      </div>
                    </form>
            
            </div>
          </div>
     
      </div>
      
    </div>

    <!-- Internet Connection Status-->
    <?php
		include('include/foot.php');
		?>
	
  </body>


</html>

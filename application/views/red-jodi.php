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
					<input type="hidden" name="gamename" value="red jodi" >
         <div class="row mt-2">
              <div class="col-12 p-1">
                <div class="card coupon-card mb-2 mt-2 text-left">
                  <a class="btn btn-primary" href="#">Red Jodi</a>
                </div>
              </div>

              <div class="col-12 p-1">
                  <select class="form-control">
                    <option ><?= date('Y-m-d'); ?></option>
                  </select>
									<input class="form-control" value="<?= date('Y-m-d'); ?> " type="hidden" name="dob" placeholder="Enter Date">
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">11</div>
                  </div>
                  <input type="text" name="redjodi[11]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">16</div>
                  </div>
                  <input type="text" name="redjodi[16]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">22</div>
                  </div>
                  <input type="text" name="redjodi[22]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">61</div>
                  </div>
                  <input type="text" name="redjodi[61]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">33</div>
                  </div>
                  <input type="text" name="redjodi[33]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">27</div>
                  </div>
                  <input type="text" name="redjodi[27]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">44</div>
                  </div>
                  <input type="text" name="redjodi[44]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">72</div>
                  </div>
                  <input type="text" name="redjodi[72]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">55</div>
                  </div>
                  <input type="text" name="redjodi[55]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">38</div>
                  </div>
                  <input type="text" name="redjodi[38]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">66</div>
                  </div>
                  <input type="text" name="redjodi[66]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">83</div>
                  </div>
                  <input type="text" name="redjodi[83]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">77</div>
                  </div>
                  <input type="text" name="redjodi[77]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">49</div>
                  </div>
                  <input type="text" name="redjodi[49]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">88</div>
                  </div>
                  <input type="text" name="redjodi[88]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">94</div>
                  </div>
                  <input type="text" name="redjodi[94]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">99</div>
                  </div>
                  <input type="text" name="redjodi[99]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">50</div>
                  </div>
                  <input type="text" name="redjodi[50]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">00</div>
                  </div>
                  <input type="text" name="redjodi[0]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">05</div>
                  </div>
                  <input type="text" name="redjodi[5]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-12 mt-3 p-1">
                <button class="btn btn-warning btn-lg w-100 up" type="submit">Proceed</button>
              </div>
						</from>
          </div>
        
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

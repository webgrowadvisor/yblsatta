<?php
include('include/head.php');
?>

    <style>
			.nav-tabs .nav-link.active {
				background: #000000;
				color: #fff;
				border: none;
			}

			.nav-tabs .nav-link {
				background: #323232;
				color: #fff;
				border: none;
				border-radius: 0px;
			}
    </style>
    
    
    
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
					<input type="hidden" name="gamename" value="single patti" >
         <div class="row mt-2">
              <div class="col-12 p-1">
                <label class="blue mb-1"><b>Date</b></label>
                    <select class="form-control">
                    <option ><?= date('Y-m-d'); ?></option>
                  </select>
                <input class="form-control" value="<?= date('Y-m-d'); ?> " type="hidden" name="dob" placeholder="Enter Date">
              </div>

              <div class="col-12 p-1">
                  
                <ul class="nav nav-tabs" id="myTab" role="tablist" style="background:#323232">
  
									<li class="nav-item" role="presentation" style="text-align: center; width: 10%">
										<button class="nav-link active w-100" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">0</button>
									</li>
									<li class="nav-item" role="presentation" style="text-align: center; width: 10%">
										<button class="nav-link w-100" id="profile-tab2" data-bs-toggle="tab" data-bs-target="#profile-tab-pane2" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">1</button>
									</li>
									<li class="nav-item" role="presentation" style="text-align: center; width: 10%">
										<button class="nav-link w-100" id="profile-tab3" data-bs-toggle="tab" data-bs-target="#profile-tab-pane3" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">2</button>
									</li>
									<li class="nav-item" role="presentation" style="text-align: center; width: 10%">
										<button class="nav-link w-100" id="profile-tab4" data-bs-toggle="tab" data-bs-target="#profile-tab-pane4" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">3</button>
									</li>
									<li class="nav-item" role="presentation" style="text-align: center; width: 10%">
										<button class="nav-link w-100" id="profile-tab5" data-bs-toggle="tab" data-bs-target="#profile-tab-pane5" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">4</button>
									</li>
									<li class="nav-item" role="presentation" style="text-align: center; width: 10%">
										<button class="nav-link w-100" id="profile-tab6" data-bs-toggle="tab" data-bs-target="#profile-tab-pane6" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">5</button>
									</li>
									<li class="nav-item" role="presentation" style="text-align: center; width: 10%">
										<button class="nav-link w-100" id="profile-tab7" data-bs-toggle="tab" data-bs-target="#profile-tab-pane7" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">6</button>
									</li>
									<li class="nav-item" role="presentation" style="text-align: center; width: 10%">
										<button class="nav-link w-100" id="profile-tab8" data-bs-toggle="tab" data-bs-target="#profile-tab-pane8" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">7</button>
									</li>
									<li class="nav-item" role="presentation" style="text-align: center; width: 10%">
										<button class="nav-link w-100" id="profile-tab9" data-bs-toggle="tab" data-bs-target="#profile-tab-pane9" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">8</button>
									</li>
									<li class="nav-item" role="presentation" style="text-align: center; width: 10%">
										<button class="nav-link w-100" id="profile-tab10" data-bs-toggle="tab" data-bs-target="#profile-tab-pane10" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">9</button>
									</li>

								</ul>

<div class="tab-content" id="myTabContent">

  <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
    
    <div class="card coupon-card mb-2 mt-2 text-left" style="background:none">
            <div class="container">
              <div class="row">
                <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">127</div>
                  </div>
                  <input type="text" name="singlepatti[127]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">136</div>
                  </div>
                  <input type="text" name="singlepatti[136]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">145</div>
                  </div>
                  <input type="text" name="singlepatti[145]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">190</div>
                  </div>
                  <input type="text" name="singlepatti[190]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">235</div>
                  </div>
                  <input type="text" name="singlepatti[235]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">280</div>
                  </div>
                  <input type="text" name="singlepatti[280]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">370</div>
                  </div>
                  <input type="text" name="singlepatti[370]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">389</div>
                  </div>
                  <input type="text" name="singlepatti[389]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">460</div>
                  </div>
                  <input type="text" name="singlepatti[460]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">479</div>
                  </div>
                  <input type="text" name="singlepatti[479]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">569</div>
                  </div>
                  <input type="text" name="singlepatti[569]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">578</div>
                  </div>
                  <input type="text" name="singlepatti[578]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>
              
              </div>
            </div>
          </div>

  </div>

  <div class="tab-pane fade" id="profile-tab-pane2" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
      
      <div class="card coupon-card mb-2 mt-2 text-left" style="background:none">
            <div class="container">
              <div class="row">
                <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">137</div>
                  </div>
                  <input type="text" name="singlepatti[137]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">128</div>
                  </div>
                  <input type="text" name="singlepatti[128]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">146</div>
                  </div>
                  <input type="text" name="singlepatti[146]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">236</div>
                  </div>
                  <input type="text" name="singlepatti[236]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">245</div>
                  </div>
                  <input type="text" name="singlepatti[245]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">290</div>
                  </div>
                  <input type="text" name="singlepatti[290]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">380</div>
                  </div>
                  <input type="text" name="singlepatti[380]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">470</div>
                  </div>
                  <input type="text" name="singlepatti[470]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">489</div>
                  </div>
                  <input type="text" name="singlepatti[489]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">560</div>
                  </div>
                  <input type="text" name="singlepatti[560]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">678</div>
                  </div>
                  <input type="text" name="singlepatti[678]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">579</div>
                  </div>
                  <input type="text" name="singlepatti[579]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>
              
              </div>
            </div>
          </div>
    
  </div>

  <div class="tab-pane fade" id="profile-tab-pane3" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
      
      <div class="card coupon-card mb-2 mt-2 text-left" style="background:none">
            <div class="container">
              <div class="row">
                <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">129</div>
                  </div>
                  <input type="text" name="singlepatti[129]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">138</div>
                  </div>
                  <input type="text" name="singlepatti[138]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">147</div>
                  </div>
                  <input type="text" name="singlepatti[147]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">156</div>
                  </div>
                  <input type="text" name="singlepatti[156]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">237</div>
                  </div>
                  <input type="text" name="singlepatti[237]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">246</div>
                  </div>
                  <input type="text" name="singlepatti[246]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">345</div>
                  </div>
                  <input type="text" name="singlepatti[345]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">390</div>
                  </div>
                  <input type="text" name="singlepatti[390]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">480</div>
                  </div>
                  <input type="text" name="singlepatti[480]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">570</div>
                  </div>
                  <input type="text" name="singlepatti[570]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">589</div>
                  </div>
                  <input type="text" name="singlepatti[589]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">679</div>
                  </div>
                  <input type="text" name="singlepatti[679]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>
              
              </div>
            </div>
          </div>
    
  </div>

  <div class="tab-pane fade" id="profile-tab-pane4" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
      
      <div class="card coupon-card mb-2 mt-2 text-left" style="background:none">
            <div class="container">
              <div class="row">
                <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">120</div>
                  </div>
                  <input type="text" name="singlepatti[120]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">139</div>
                  </div>
                  <input type="text" name="singlepatti[139]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">148</div>
                  </div>
                  <input type="text" name="singlepatti[148]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">157</div>
                  </div>
                  <input type="text" name="singlepatti[157]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">238</div>
                  </div>
                  <input type="text" name="singlepatti[238]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">247</div>
                  </div>
                  <input type="text" name="singlepatti[247]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">256</div>
                  </div>
                  <input type="text" name="singlepatti[256]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">346</div>
                  </div>
                  <input type="text" name="singlepatti[346]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">490</div>
                  </div>
                  <input type="text" name="singlepatti[490]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">580</div>
                  </div>
                  <input type="text" name="singlepatti[580]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">670</div>
                  </div>
                  <input type="text" name="singlepatti[670]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">689</div>
                  </div>
                  <input type="text" name="singlepatti[689]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>
              
              </div>
            </div>
          </div>
    
  </div>

  <div class="tab-pane fade" id="profile-tab-pane5" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
      
      <div class="card coupon-card mb-2 mt-2 text-left" style="background:none">
            <div class="container">
              <div class="row">
                <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">130</div>
                  </div>
                  <input type="text" name="singlepatti[130]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">149</div>
                  </div>
                  <input type="text" name="singlepatti[149]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">158</div>
                  </div>
                  <input type="text" name="singlepatti[158]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">167</div>
                  </div>
                  <input type="text" name="singlepatti[167]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">239</div>
                  </div>
                  <input type="text" name="singlepatti[239]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">248</div>
                  </div>
                  <input type="text" name="singlepatti[248]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">257</div>
                  </div>
                  <input type="text" name="singlepatti[257]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">347</div>
                  </div>
                  <input type="text" name="singlepatti[347]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">356</div>
                  </div>
                  <input type="text" name="singlepatti[356]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">590</div>
                  </div>
                  <input type="text" name="singlepatti[590]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">680</div>
                  </div>
                  <input type="text" name="singlepatti[680]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">789</div>
                  </div>
                  <input type="text" name="singlepatti[789]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>
              
              </div>
            </div>
          </div>
    
  </div>

  <div class="tab-pane fade" id="profile-tab-pane6" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
      
      <div class="card coupon-card mb-2 mt-2 text-left" style="background:none">
            <div class="container">
              <div class="row">
                <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">140</div>
                  </div>
                  <input type="text" name="singlepatti[140]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">159</div>
                  </div>
                  <input type="text" name="singlepatti[159]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">168</div>
                  </div>
                  <input type="text" name="singlepatti[168]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">230</div>
                  </div>
                  <input type="text" name="singlepatti[230]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">249</div>
                  </div>
                  <input type="text" name="singlepatti[249]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">258</div>
                  </div>
                  <input type="text" name="singlepatti[258]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">267</div>
                  </div>
                  <input type="text" name="singlepatti[267]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">348</div>
                  </div>
                  <input type="text" name="singlepatti[348]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">357</div>
                  </div>
                  <input type="text" name="singlepatti[357]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">456</div>
                  </div>
                  <input type="text" name="singlepatti[456]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">690</div>
                  </div>
                  <input type="text" name="singlepatti[690]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">780</div>
                  </div>
                  <input type="text" name="singlepatti[780]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>
              
              </div>
            </div>
          </div>
    
  </div>

  <div class="tab-pane fade" id="profile-tab-pane7" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
      
      <div class="card coupon-card mb-2 mt-2 text-left" style="background:none">
            <div class="container">
              <div class="row">
                <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">123</div>
                  </div>
                  <input type="text" name="singlepatti[123]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">150</div>
                  </div>
                  <input type="text" name="singlepatti[150]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">169</div>
                  </div>
                  <input type="text" name="singlepatti[169]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">178</div>
                  </div>
                  <input type="text" name="singlepatti[178]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">240</div>
                  </div>
                  <input type="text" name="singlepatti[240]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">259</div>
                  </div>
                  <input type="text" name="singlepatti[259]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">268</div>
                  </div>
                  <input type="text" name="singlepatti[268]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">349</div>
                  </div>
                  <input type="text" name="singlepatti[349]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">358</div>
                  </div>
                  <input type="text" name="singlepatti[358]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">367</div>
                  </div>
                  <input type="text" name="singlepatti[367]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">457</div>
                  </div>
                  <input type="text" name="singlepatti[457]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">790</div>
                  </div>
                  <input type="text" name="singlepatti[790]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>
              
              </div>
            </div>
          </div>
    
  </div>

  <div class="tab-pane fade" id="profile-tab-pane8" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
      
      <div class="card coupon-card mb-2 mt-2 text-left" style="background:none">
            <div class="container">
              <div class="row">
                <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">124</div>
                  </div>
                  <input type="text" name="singlepatti[124]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">160</div>
                  </div>
                  <input type="text" name="singlepatti[160]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">179</div>
                  </div>
                  <input type="text" name="singlepatti[179]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">250</div>
                  </div>
                  <input type="text" name="singlepatti[250]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">269</div>
                  </div>
                  <input type="text" name="singlepatti[269]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">278</div>
                  </div>
                  <input type="text" name="singlepatti[278]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">340</div>
                  </div>
                  <input type="text" name="singlepatti[340]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">359</div>
                  </div>
                  <input type="text" name="singlepatti[359]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">368</div>
                  </div>
                  <input type="text" name="singlepatti[368]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">458</div>
                  </div>
                  <input type="text" name="singlepatti[458]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">467</div>
                  </div>
                  <input type="text" name="singlepatti[467]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">890</div>
                  </div>
                  <input type="text" name="singlepatti[890]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>
              
              </div>
            </div>
          </div>
    
  </div>

  <div class="tab-pane fade" id="profile-tab-pane9" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
      
      <div class="card coupon-card mb-2 mt-2 text-left" style="background:none">
            <div class="container">
              <div class="row">
                <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">125</div>
                  </div>
                  <input type="text" name="singlepatti[125]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">134</div>
                  </div>
                  <input type="text" name="singlepatti[134]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">170</div>
                  </div>
                  <input type="text" name="singlepatti[170]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">189</div>
                  </div>
                  <input type="text" name="singlepatti[189]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">260</div>
                  </div>
                  <input type="text" name="singlepatti[260]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">279</div>
                  </div>
                  <input type="text" name="singlepatti[279]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">350</div>
                  </div>
                  <input type="text" name="singlepatti[350]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">369</div>
                  </div>
                  <input type="text" name="singlepatti[369]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">378</div>
                  </div>
                  <input type="text" name="singlepatti[378]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">459</div>
                  </div>
                  <input type="text" name="singlepatti[459]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">468</div>
                  </div>
                  <input type="text" name="singlepatti[468]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">567</div>
                  </div>
                  <input type="text" name="singlepatti[567]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>
              
              </div>
            </div>
          </div>
    
  </div>

  <div class="tab-pane fade" id="profile-tab-pane10" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
      
      <div class="card coupon-card mb-2 mt-2 text-left" style="background:none">
            <div class="container">
              <div class="row">
                <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">126</div>
                  </div>
                  <input type="text" name="singlepatti[126]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">135</div>
                  </div>
                  <input type="text" name="singlepatti[135]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">180</div>
                  </div>
                  <input type="text" name="singlepatti[180]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">234</div>
                  </div>
                  <input type="text" name="singlepatti[234]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">270</div>
                  </div>
                  <input type="text" name="singlepatti[270]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">289</div>
                  </div>
                  <input type="text" name="singlepatti[289]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">360</div>
                  </div>
                  <input type="text" name="singlepatti[360]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">379</div>
                  </div>
                  <input type="text" name="singlepatti[379]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">450</div>
                  </div>
                  <input type="text" name="singlepatti[450]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">469</div>
                  </div>
                  <input type="text" name="singlepatti[469]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">478</div>
                  </div>
                  <input type="text" name="singlepatti[478]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>

              <div class="col-6 p-1">
                <div class="input-group mb-0 bor2">
                  <div class="input-group-prepend">
                    <div class="input-group-text input2">568</div>
                  </div>
                  <input type="text" name="singlepatti[568]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
                </div>
              </div>
              
              </div>
            </div>
          </div>
    
  </div>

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

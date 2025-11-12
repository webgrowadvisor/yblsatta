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
					<input type="hidden" name="gamename" value="double patti" >
         <div class="row mt-2">
              <div class="col-12 p-1">
                <label class="blue mb-1"><b>Choose Date</b></label>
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
																	<div class="input-group-text input2">118</div>
																</div>
																<input type="text" name="doubalpatti[118]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">226</div>
																</div>
																<input type="text" name="doubalpatti[226]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">244</div>
																</div>
																<input type="text" name="doubalpatti[244]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">299</div>
																</div>
																<input type="text" name="doubalpatti[299]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">334</div>
																</div>
																<input type="text" name="doubalpatti[334]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">488</div>
																</div>
																<input type="text" name="doubalpatti[488]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">668</div>
																</div>
																<input type="text" name="doubalpatti[668]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">677</div>
																</div>
																<input type="text" name="doubalpatti[677]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">550</div>
																</div>
																<input type="text" name="doubalpatti[550]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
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
																	<div class="input-group-text input2">119</div>
																</div>
																<input type="text" name="doubalpatti[119]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">155</div>
																</div>
																<input type="text" name="doubalpatti[155]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">227</div>
																</div>
																<input type="text" name="doubalpatti[227]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">335</div>
																</div>
																<input type="text" name="doubalpatti[335]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">344</div>
																</div>
																<input type="text" name="doubalpatti[344]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">399</div>
																</div>
																<input type="text" name="doubalpatti[399]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">588</div>
																</div>
																<input type="text" name="doubalpatti[588]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">669</div>
																</div>
																<input type="text" name="doubalpatti[669]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">100</div>
																</div>
																<input type="text" name="doubalpatti[100]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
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
																	<div class="input-group-text input2">110</div>
																</div>
																<input type="text" name="doubalpatti[110]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">228</div>
																</div>
																<input type="text" name="doubalpatti[228]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">255</div>
																</div>
																<input type="text" name="doubalpatti[255]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">336</div>
																</div>
																<input type="text" name="doubalpatti[336]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">499</div>
																</div>
																<input type="text" name="doubalpatti[499]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">660</div>
																</div>
																<input type="text" name="doubalpatti[660]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">688</div>
																</div>
																<input type="text" name="doubalpatti[688]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">778</div>
																</div>
																<input type="text" name="doubalpatti[778]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">200</div>
																</div>
																<input type="text" name="doubalpatti[200]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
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
																	<div class="input-group-text input2">166</div>
																</div>
																<input type="text" name="doubalpatti[166]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">229</div>
																</div>
																<input type="text" name="doubalpatti[229]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">337</div>
																</div>
																<input type="text" name="doubalpatti[337]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">355</div>
																</div>
																<input type="text" name="doubalpatti[355]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">445</div>
																</div>
																<input type="text" name="doubalpatti[445]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">599</div>
																</div>
																<input type="text" name="doubalpatti[599]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">779</div>
																</div>
																<input type="text" name="doubalpatti[779]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">788</div>
																</div>
																<input type="text" name="doubalpatti[788]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">300</div>
																</div>
																<input type="text" name="doubalpatti[300]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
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
																	<div class="input-group-text input2">112</div>
																</div>
																<input type="text" name="doubalpatti[112]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">220</div>
																</div>
																<input type="text" name="doubalpatti[220]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">266</div>
																</div>
																<input type="text" name="doubalpatti[266]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">338</div>
																</div>
																<input type="text" name="doubalpatti[338]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">446</div>
																</div>
																<input type="text" name="doubalpatti[446]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">455</div>
																</div>
																<input type="text" name="doubalpatti[455]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">699</div>
																</div>
																<input type="text" name="doubalpatti[699]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">770</div>
																</div>
																<input type="text" name="doubalpatti[770]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">400</div>
																</div>
																<input type="text" name="doubalpatti[400]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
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
																	<div class="input-group-text input2">113</div>
																</div>
																<input type="text" name="doubalpatti[113]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">122</div>
																</div>
																<input type="text" name="doubalpatti[122]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">177</div>
																</div>
																<input type="text" name="doubalpatti[177]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">339</div>
																</div>
																<input type="text" name="doubalpatti[339]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">366</div>
																</div>
																<input type="text" name="doubalpatti[366]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">447</div>
																</div>
																<input type="text" name="doubalpatti[447]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">799</div>
																</div>
																<input type="text" name="doubalpatti[799]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">889</div>
																</div>
																<input type="text" name="doubalpatti[889]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">500</div>
																</div>
																<input type="text" name="doubalpatti[500]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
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
																	<div class="input-group-text input2">114</div>
																</div>
																<input type="text" name="doubalpatti[114]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">277</div>
																</div>
																<input type="text" name="doubalpatti[277]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">330</div>
																</div>
																<input type="text" name="doubalpatti[330]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">448</div>
																</div>
																<input type="text" name="doubalpatti[448]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">466</div>
																</div>
																<input type="text" name="doubalpatti[466]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">556</div>
																</div>
																<input type="text" name="doubalpatti[556]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">880</div>
																</div>
																<input type="text" name="doubalpatti[880]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">899</div>
																</div>
																<input type="text" name="doubalpatti[899]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">600</div>
																</div>
																<input type="text" name="doubalpatti[600]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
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
																	<div class="input-group-text input2">115</div>
																</div>
																<input type="text" name="doubalpatti[115]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">133</div>
																</div>
																<input type="text" name="doubalpatti[133]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">188</div>
																</div>
																<input type="text" name="doubalpatti[188]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">223</div>
																</div>
																<input type="text" name="doubalpatti[223]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">377</div>
																</div>
																<input type="text" name="doubalpatti[377]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">449</div>
																</div>
																<input type="text" name="doubalpatti[449]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">557</div>
																</div>
																<input type="text" name="doubalpatti[557]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">566</div>
																</div>
																<input type="text" name="doubalpatti[566]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">700</div>
																</div>
																<input type="text" name="doubalpatti[700]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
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
																	<div class="input-group-text input2">116</div>
																</div>
																<input type="text" name="doubalpatti[116]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">224</div>
																</div>
																<input type="text" name="doubalpatti[224]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">233</div>
																</div>
																<input type="text" name="doubalpatti[233]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">288</div>
																</div>
																<input type="text" name="doubalpatti[288]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">440</div>
																</div>
																<input type="text" name="doubalpatti[440]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">477</div>
																</div>
																<input type="text" name="doubalpatti[477]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">558</div>
																</div>
																<input type="text" name="doubalpatti[558]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">990</div>
																</div>
																<input type="text" name="doubalpatti[990]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">800</div>
																</div>
																<input type="text" name="doubalpatti[800]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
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
																	<div class="input-group-text input2">117</div>
																</div>
																<input type="text" name="doubalpatti[117]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">144</div>
																</div>
																<input type="text" name="doubalpatti[144]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">199</div>
																</div>
																<input type="text" name="doubalpatti[199]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">225</div>
																</div>
																<input type="text" name="doubalpatti[225]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">388</div>
																</div>
																<input type="text" name="doubalpatti[388]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">559</div>
																</div>
																<input type="text" name="doubalpatti[559]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">577</div>
																</div>
																<input type="text" name="doubalpatti[577]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">667</div>
																</div>
																<input type="text" name="doubalpatti[667]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
															</div>
														</div>

														<div class="col-6 p-1">
															<div class="input-group mb-0 bor2">
																<div class="input-group-prepend">
																	<div class="input-group-text input2">900</div>
																</div>
																<input type="text" name="doubalpatti[900]" class="form-control bornew p-0" id="inlineFormInputGroup" placeholder="Point">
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

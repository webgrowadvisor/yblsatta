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
					<input type="hidden" name="gamename" value="family jodi" >
         <div class="row mt-2">
              <div class="col-12 p-1">
                <div class="card coupon-card mb-2 mt-2 text-left">
                  <a class="btn btn-primary" href="#">Family Jodi</a>
                </div>
              </div>

              <div class="col-12 p-1">
                  <select class="form-control">
                    <option ><?= date('Y-m-d'); ?></option>
                  </select>
				  <input class="form-control" value="<?= date('Y-m-d'); ?>" type="hidden" name="dob" placeholder="Enter Date">
              </div>

							<div class="col-4 p-1">
									<label class="blue mb-1"><b class="text-dark">Bet Patties :</b></label>
              </div>

							<div class="col-8 p-1 text-dark">
									<div id="bidvalue"></div>
              </div>


               <div class="col-6 p-1">
                <label class="blue mb-1"><b class="text-dark">Bet Patties</b></label>
                <select class="form-control" name="game_no" id="sel1" required="">
                  <option value="" selected>Select Bid</option>
                  <option value="12" >12</option>
                  <option value="13" >13</option>
                  <option value="14" >14</option>
                  <option value="15" >15</option>
                  <option value="23" >23</option>
                  <option value="24" >24</option>
                  <option value="25" >25</option>
                  <option value="34" >34</option>
                  <option value="35" >35</option>
                  <option value="45" >45</option>
                </select>
              </div>

              <div class="col-6 p-1">
                <label class="blue mb-1"><b>&nbsp;</b></label>
                <input class="form-control" required="" type="text" name="point" placeholder="Enter Points">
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

						<script>
								$(document).ready(function(){   

									$('#sel1').on('change', function() {
										$value = $(this).val();
										// alert($value);
										var str = "";
										if($value == 12){
											str += '<p>' + 
														'<h5 class="text-dark">12, 17, 21, 26, 62, 67, 71, 76 </h5>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="12" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="17" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="21" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="26" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="62" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="67" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="71" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="76" > </span>' +
                            '</p>'
										}else if($value == 13){
											str += '<p>' + 
														'<h5 class="text-dark">13, 18, 31, 36, 63, 68, 81, 86 </h5>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="13" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="18" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="31" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="36" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="63" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="68" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="81" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="86" > </span>' +
                            '</p>'
										}else if($value == 14){
											str += '<p>' + 
														'<h5 class="text-dark">14, 19, 41, 46, 64, 69, 91, 96 </h5>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="14" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="19" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="41" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="46" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="64" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="69" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="91" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="96" > </span>' +
                            '</p>'
										}else if($value == 15){
											str += '<p>' + 
														'<h5 class="text-dark">01, 06, 10, 15, 51, 56, 60, 65 </h5>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="01" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="06" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="10" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="15" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="51" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="56" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="60" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="65" > </span>' +
                            '</p>'
										}else if($value == 23){
											str += '<p>' + 
														'<h5 class="text-dark">23, 28, 32, 37, 73, 78, 82, 87 </h5>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="23" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="28" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="32" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="37" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="73" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="78" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="82" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="87" > </span>' +
                            '</p>'
										}else if($value == 24){
											str += '<p>' + 
														'<h5 class="text-dark">24, 29, 42, 47, 74, 79, 92, 97 </h5>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="24" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="29" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="42" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="47" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="74" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="79" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="92" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="97" > </span>' +
                            '</p>'
										}else if($value == 25){
											str += '<p>' + 
														'<h5 class="text-dark">02, 07, 20, 25, 52, 57, 70, 75 </h5>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="02" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="07" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="20" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="25" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="52" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="57" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="70" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="75" > </span>' +
                            '</p>'
										}else if($value == 34){
											str += '<p>' + 
														'<h5 class="text-dark">34, 39, 43, 48, 84, 89, 93, 98 </h5>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="34" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="39" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="43" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="48" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="84" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="89" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="93" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="98" > </span>' +
                            '</p>'
										}else if($value == 35){
											str += '<p>' + 
														'<h5 class="text-dark">03, 08, 30, 35, 53, 58, 80, 85 </h5>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="03" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="08" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="30" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="35" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="53" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="58" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="80" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="85" > </span>' +
                            '</p>'
										}else if($value == 45){
											str += '<p>' + 
														'<h5 class="text-dark">04, 09, 40, 45, 54, 59, 90, 95 </h5>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="04" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="09" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="40" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="45" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="54" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="59" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="90" > </span>' +
                            '<span > <input type="hidden" name="familyjodi[]" value="95" > </span>' +
                            '</p>'
										}

										$('#bidvalue').html(str);
									});

								});
								
						</script>

  </body>


</html>

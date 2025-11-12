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
					<input type="hidden" name="gamename" value="red family jodi" >
          
         <div class="row mt-2">

            <div class="col-12 p-1">
                <div class="card coupon-card mb-2 mt-2 text-left">
                  <a class="btn btn-primary" href="#">Red Family Jodi</a>
                </div>
              </div>

              <div class="col-12 p-1">
                  <select class="form-control">
                    <option ><?= date('Y-m-d'); ?></option>
                  </select>
                <input class="form-control" value="<?= date('Y-m-d') ?>" type="hidden" name="dob" placeholder="Enter Points">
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
									<option value="0" >00</option>
                  <option value="11" >11</option>
                  <option value="22" >22</option>
                  <option value="33" >33</option>
                  <option value="44" >44</option>
                </select>
              </div>

              <div class="col-6 p-1">
                <label class="blue mb-1"><b>&nbsp;</b></label>
                <input class="form-control" required="" type="text" name="point" placeholder="Enter Point">
              </div>

              <div class="col-12 mt-3 p-1">
                <button class="btn btn-warning btn-lg w-100 up" type="submit">Submit</button>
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
										if($value == 0){
											str += '<p>' + 
														'<h5 class="text-dark">00, 55, 05, 50 </h5>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="0" > </span>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="55" > </span>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="5" > </span>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="50" > </span>' +
                            '</p>'
										}else if($value == 11){
											str += '<p>' + 
														'<h5 class="text-dark">11, 66, 16, 61</h5>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="11" > </span>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="66" > </span>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="16" > </span>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="61" > </span>' +
                            '</p>'
										}else if($value == 22){
											str += '<p>' + 
														'<h5 class="text-dark">22, 77, 27, 72 </h5>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="22" > </span>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="77" > </span>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="27" > </span>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="72" > </span>' +
                            '</p>'
										}else if($value == 33){
											str += '<p>' + 
														'<h5 class="text-dark">33, 88, 38, 83 </h5>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="33" > </span>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="88" > </span>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="38" > </span>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="83" > </span>' +
                            '</p>'
										}else if($value == 44){
											str += '<p>' + 
														'<h5 class="text-dark">44, 99, 49, 94 </h5>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="44" > </span>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="99" > </span>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="49" > </span>' +
                            '<span > <input type="hidden" name="redfamilyjodi[]" value="94" > </span>' +
                            '</p>'
										}

										$('#bidvalue').html(str);
									});

								});
								
						</script>

  </body>


</html>

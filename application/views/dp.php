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
					<input type="hidden" name="gamename" value="dp" >
         <div class="row mt-2">
              <div class="col-6 p-1">
                <select class="form-control" >
                  <option selected><?=$data?></option>
                </select>
              </div>

              <div class="col-6 p-1">
                <select class="form-control" >
                  <option selected><?= date('Y-m-d'); ?></option>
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
                  <option value="1" >1</option>
                  <option value="2" >2</option>
                  <option value="3" >3</option>
                  <option value="4" >4</option>
                  <option value="5" >5</option>
                  <option value="6" >6</option>
                  <option value="7" >7</option>
                  <option value="8" >8</option>
                  <option value="9" >9</option>
                  <option value="0" >0</option>
                </select>
              </div>

              <div class="col-6 p-1">
                <label class="blue mb-1"><b>&nbsp;</b></label>
                <input class="form-control" required=""  type="text" name="point" placeholder="Enter Point">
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
										if($value == 1){
											str += '<p>' + 
														'<h5 class="text-dark">100, 119, 155, 227, 335, 344, 399, 588, 669 </h5>' +
                            '<span > <input type="hidden" name="dp[]" value="100" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="119" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="155" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="227" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="335" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="344" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="399" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="588" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="669" > </span>' +
                            '</p>'
										}else if($value == 2){
											str += '<p>' + 
														'<h5 class="text-dark">110, 200, 228, 255, 336, 499, 660, 688, 778 </h5>' +
                            '<span > <input type="hidden" name="dp[]" value="110" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="200" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="228" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="255" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="336" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="499" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="660" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="688" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="778" > </span>' +
                            '</p>'
										}else if($value == 3){
											str += '<p>' + 
														'<h5 class="text-dark">166, 229, 300, 337, 355, 445, 599, 779, 788 </h5>' +
                            '<span > <input type="hidden" name="dp[]" value="166" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="229" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="300" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="337" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="355" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="445" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="599" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="779" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="788" > </span>' +
                            '</p>'
										}else if($value == 4){
											str += '<p>' + 
														'<h5 class="text-dark">112, 220, 266, 400, 446, 455, 699, 770, 338 </h5>' +
                            '<span > <input type="hidden" name="dp[]" value="112" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="220" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="266" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="400" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="446" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="455" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="699" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="770" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="338" > </span>' +
                            '</p>'
										}else if($value == 5){
											str += '<p>' + 
														'<h5 class="text-dark">113, 122, 177, 339, 366, 447, 500, 799, 889 </h5>' +
                            '<span > <input type="hidden" name="dp[]" value="113" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="122" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="177" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="339" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="366" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="447" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="500" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="799" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="889" > </span>' +
                            '</p>'
										}else if($value == 6){
											str += '<p>' + 
														'<h5 class="text-dark">114, 277, 330, 448, 466, 556, 600, 880, 899 </h5>' +
                            '<span > <input type="hidden" name="dp[]" value="114" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="277" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="330" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="448" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="466" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="556" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="600" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="880" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="899" > </span>' +
                            '</p>'
										}else if($value == 7){
											str += '<p>' + 
														'<h5 class="text-dark">115, 133, 188, 223, 377, 449, 557, 566, 700 </h5>' +
                            '<span > <input type="hidden" name="dp[]" value="115" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="133" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="188" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="223" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="377" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="449" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="557" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="566" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="700" > </span>' +
                            '</p>'
										}else if($value == 8){
											str += '<p>' + 
														'<h5 class="text-dark">116, 224, 233, 288, 440, 477, 558, 800, 990 </h5>' +
                            '<span > <input type="hidden" name="dp[]" value="116" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="224" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="233" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="288" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="440" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="477" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="558" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="800" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="990" > </span>' +
                            '</p>'
										}else if($value == 9){
											str += '<p>' + 
														'<h5 class="text-dark">117, 144, 199, 225, 388, 559, 577, 667, 900 </h5>' +
                            '<span > <input type="hidden" name="dp[]" value="117" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="144" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="199" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="225" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="388" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="559" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="577" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="667" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="900" > </span>' +
                            '</p>'
										}else if($value == 0){
											str += '<p>' + 
														'<h5 class="text-dark">118, 226, 244, 299, 334, 488, 550, 668, 677 </h5>' +
                            '<span > <input type="hidden" name="dp[]" value="118" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="226" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="244" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="299" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="334" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="488" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="550" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="668" > </span>' +
                            '<span > <input type="hidden" name="dp[]" value="677" > </span>' +
                            '</p>'
										}

										$('#bidvalue').html(str);
									});

								});
								
						</script>

  </body>


</html>

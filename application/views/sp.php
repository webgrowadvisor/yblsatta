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
					<input type="hidden" name="gamename" value="sp" >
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
										if($value == 1){
											str += '<p>' + 
														'<h5 class="text-dark">128, 137, 146, 236, 245, 290, 380, 470, 489, 560, 579, 678 </h5>' +
                            '<span > <input type="hidden" name="sp[]" value="128" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="137" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="146" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="236" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="245" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="290" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="380" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="470" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="489" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="560" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="579" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="678" > </span>' +
                            '</p>'
										}else if($value == 2){
											str += '<p>' + 
														'<h5 class="text-dark">129, 138, 147, 156, 237, 246, 345, 390, 480, 570, 589, 679 </h5>' +
                            '<span > <input type="hidden" name="sp[]" value="129" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="138" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="147" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="156" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="237" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="246" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="345" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="390" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="480" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="570" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="589" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="679" > </span>' +
                            '</p>'
										}else if($value == 3){
											str += '<p>' + 
														'<h5 class="text-dark">120, 139, 148, 157, 238, 247, 256, 346, 490, 580, 670, 689 </h5>' +
                            '<span > <input type="hidden" name="sp[]" value="120" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="139" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="148" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="157" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="238" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="247" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="256" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="346" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="490" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="580" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="670" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="689" > </span>' +
                            '</p>'
										}else if($value == 4){
											str += '<p>' + 
														'<h5 class="text-dark">130, 149, 158, 167, 239, 248, 257, 347, 356, 590, 680, 789 </h5>' +
                            '<span > <input type="hidden" name="sp[]" value="130" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="149" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="158" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="167" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="239" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="248" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="257" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="347" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="356" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="590" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="680" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="789" > </span>' +
                            '</p>'
										}else if($value == 5){
											str += '<p>' + 
														'<h5 class="text-dark">140, 159, 168, 230, 249, 258, 267, 348, 357, 456, 690, 780 </h5>' +
                            '<span > <input type="hidden" name="sp[]" value="140" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="159" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="168" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="230" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="249" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="258" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="267" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="348" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="357" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="456" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="690" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="780" > </span>' +
                            '</p>'
										}else if($value == 6){
											str += '<p>' + 
														'<h5 class="text-dark">123, 150, 169, 178, 240, 259, 268, 349, 358, 367, 457, 790 </h5>' +
                            '<span > <input type="hidden" name="sp[]" value="123" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="150" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="169" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="178" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="240" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="259" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="268" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="349" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="358" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="367" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="457" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="790" > </span>' +
                            '</p>'
										}else if($value == 7){
											str += '<p>' + 
														'<h5 class="text-dark">124, 160, 179, 250, 269, 278, 340, 359, 368, 458, 467, 890 </h5>' +
                            '<span > <input type="hidden" name="sp[]" value="124" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="160" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="179" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="250" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="269" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="278" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="340" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="359" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="368" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="458" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="467" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="890" > </span>' +
                            '</p>'
										}else if($value == 8){
											str += '<p>' + 
														'<h5 class="text-dark">125, 134, 170, 189, 260, 279, 350, 369, 378, 459, 468, 567 </h5>' +
                            '<span > <input type="hidden" name="sp[]" value="125" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="134" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="170" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="189" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="260" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="279" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="350" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="369" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="378" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="459" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="468" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="567" > </span>' +
                            '</p>'
										}else if($value == 9){
											str += '<p>' + 
														'<h5 class="text-dark">126, 135, 180, 234, 270, 289, 360, 379, 450, 469, 478, 568 </h5>' +
                            '<span > <input type="hidden" name="sp[]" value="126" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="135" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="180" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="234" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="270" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="289" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="360" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="379" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="450" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="469" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="478" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="568" > </span>' +
                            '</p>'
										}else if($value == 0){
											str += '<p>' + 
														'<h5 class="text-dark">127, 136, 145, 190, 235, 280, 370, 389, 460, 479, 569, 578 </h5>' +
                            '<span > <input type="hidden" name="sp[]" value="127" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="136" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="145" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="190" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="235" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="280" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="370" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="389" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="460" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="479" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="569" > </span>' +
                            '<span > <input type="hidden" name="sp[]" value="578" > </span>' +
                            '</p>'
										}

										$('#bidvalue').html(str);
									});

								});
								
						</script>
  </body>


</html>

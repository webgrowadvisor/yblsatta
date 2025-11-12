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
				<form action="<?= base_url('Game/index') ?>" method="post">
				<!-- <form id="from" > -->
					<input type="hidden" name="gameid" value="<?=$gameid?>">
					<input type="hidden" name="gametype" value="<?=$data?>">
					<input type="hidden" name="gamename" value="half sangam">

					<div class="row mt-2">
						<div class="col-12 p-1">
							<label class="blue mb-1"><b>Choose Date</b></label>
							<select class="form-control">
                                <option ><?= date('Y-m-d'); ?></option>
                            </select>
							<input class="form-control" value="<?= date('Y-m-d'); ?> " type="hidden" name="dob"
								placeholder="Enter Date">
						</div>

						<div>
							<div class="row mt-2">
								<label class="blue mb-1 zero"><b>Open Pana</b></label>
								<!-- <label style="display: none;" class="blue mb-1 two"><b>Close Pana</b></label> -->
								<div class="col-12 p-1">
									<input class="one" value="open pana" type="hidden" name="typepana">
										
									<select name="pana" class="form-control" required="" >
									    <option value="">Bid Number</option>
									<?php 
										$gameumber = $this->User->getlist('game_number'); 
										foreach($gameumber as $num){
									?>
										<option value="<?= $num->number; ?>">
											<?= $num->number; ?>
										</option>
									<?php } ?>
									</select>
								</div>
								<div class="col-12 p-1">
									<label class="blue mb-1 two"><b>Close Singel</b></label>
									<!-- <label style="display: none;" class="blue mb-1 two"><b>Open Singel</b></label> -->
									<input class="form-control" required="" maxlength="1" type="text" name="singel"
										placeholder="Bid Number">
								</div>
							</div>
						</div>

						<div class="col-12 p-1">
							<label class="blue mb-1"><b>Points</b></label>
							<input class="form-control" required="" type="text" value="" name="points"
								placeholder="Enter Points">
						</div>

						<div class="col-6 mt-3 p-1">
							<button class="btn btn-warning btn-lg w-100 up" type="submit" >Submit</button>
						</div>
					</form>
						<div class="col-6 mt-3 p-1">
							<button class="btn btn-warning btn-lg w-100 up" id="sel2" type="button">Flip Game </button>
							<button style="display: none;" class="btn btn-warning btn-lg w-100 up" id="sel3" type="button">Flip Game </button>
						</div>
					</div>
			</div>

		</div>

	</div>

</div>

<!--Internet Connection Status-->
<?php
	include('include/foot.php');
?>
	<script> 
        $(document).ready(function() { 

			$("#sel2").click(function() { 
				$(".zero").html('<label class="blue mb-1 "><b>Close Pana</b></label>');
				$(".one").html('<input value="close pana" type="hidden" name="typepana">');
				$(".two").html('<label class="blue mb-1"><b>Open Singel</b></label>');
				$(this).css('display','none');
				$("#sel3").css('display','block');
			});

			$("#sel3").click(function() { 
				$(".zero").html('<label class="blue mb-1 zero"><b>Open Pana</b></label>');
				$(".one").html('<input value="open pana" type="hidden" name="typepana">');
				$(".two").html('<label class="blue mb-1 two"><b>Close Singel</b></label>');
				$(this).css('display','none');
				$("#sel2").css('display','block');
			});

            // $("#sel2").click(function() { 

			// 	$(".one").css('display','none');
			// 	$(".two").css('display','block');
			// 	$(this).css('display','none');
			// 	$("#sel3").css('display','block');
            // });

			// $("#sel3").click(function() { 
			// 	$(".one").css('display','block');
			// 	$(".two").css('display','none');
			// 	$(this).css('display','none');
			// 	$("#sel2").css('display','block');
            // });

        });
    </script> 

</body>


</html>

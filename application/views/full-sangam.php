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
					<input type="hidden" name="gamename" value="full sangam">

				<div class="row mt-2">
					<div class="col-12 p-1">
						<label class="blue mb-1"><b>Choose Date</b></label>
						<select class="form-control">
                            <option ><?= date('Y-m-d'); ?></option>
                          </select>
						<input class="form-control" value="<?= date('Y-m-d') ?>" type="hidden" name="dob" placeholder="Enter Date">
					</div>

					<label class="blue mb-1"><b>Open Pana</b></label>
					<!-- <div class="col-2 p-1">
						<input class="form-control" required="" maxlength="1"  type="text" name="" placeholder="">
					</div> -->
					<div class="col-12 p-1" id="bidvalue">
						<select name="openpana" id="" class=" form-control" required="" >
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

					<label class="blue mb-1"><b>Close Pana</b></label>
					<!-- <div class="col-2 p-1"
						<input class="form-control" required="" maxlength="1" type="text" name="" placeholder="">
					</div> -->
					<div class="col-12 p-1" id="bidvalue">
						<select name="closepana" id="" class=" form-control" required="">
						    <option value="">Bid Number</option>
							<?php 
								foreach($gameumber as $num){
							?>
								<option value="<?= $num->number; ?>">
									<?= $num->number; ?>
								</option>
							<?php } ?>
						</select>
					</div>

					<div class="col-12 p-1">
						<label class="blue mb-1"><b>Points</b></label>
						<input class="form-control" required="" type="text" name="points" placeholder="Enter Points">
					</div>

					<div class="col-12 mt-3 p-1">
						<button class="btn btn-warning btn-lg w-100 up" type="submit">Add</button>
					</div>
				</form>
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
	$(document).ready(function () {

		

	});

</script>
</body>


</html>

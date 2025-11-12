<?php
include('include/head.php');
?>

<div class="page-content-wrapper" style="background:#f4f4f4">



	<div class="product-catagories-wrapper py-1">




		<div class="weekly-best-seller-area py-1">
			<div class="container">

				<div class="row mt-2">

				<?php foreach($transaction as $data){ ?>
					<div class="col-12 p-1">
						<div class="card coupon-card mb-2 text-left">
							<div class="card-body">
								<div class="apply-coupon">
									<h5 class="mb-3 green">₹ <?= $data->bal ?> </h5>
									<h6 class="mb-3"><?= $data->add_by ?> </h6>
									<h6 class="mb-3">Date : <?= $data->date_time ?></h6>
									<?php if(!empty($data->debit_for)){ ?><h6 class="mb-3 green"> <?=$data->debit_for?></h6> <?php } ?>
								</div>
							</div>
						</div>
					</div>
				<?php } ?>
					<!-- <div class="col-12 p-1">
						<div class="card coupon-card mb-2 text-left">
							<div class="card-body">
								<div class="apply-coupon">
									<h5 class="mb-3 green">₹ 1000 <span class="gray">Debited</span></h5>
									<h6 class="mb-3">single digit 9</h6>
									<h6 class="mb-3">Date : 2023-12-29 12:18:44</h6>
									<h6 class="mb-3 green">SRIDEVI close</h6>
								</div>
							</div>
						</div>
					</div> -->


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

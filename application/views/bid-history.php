<?php
include('include/head.php');
?>

<div class="page-content-wrapper" style="background:#f4f4f4">

	<div class="product-catagories-wrapper py-1">

		<div class="weekly-best-seller-area py-1">
			<div class="container">

				<div class="row mt-2">
					<div class="col-12 p-1">

						<ul class="nav nav-tabs" id="myTab" role="tablist">
							<li class="nav-item" role="presentation" style="width:49%; text-align: center; margin-right: 1%;">
								<button class="nav-link active w-100" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane"
									type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Game</button>
							</li>
							<li class="nav-item" role="presentation" style="width:49%; text-align: center;">
								<button class="nav-link w-100" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane"
									type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">Jodi Bazar</button>
							</li>

						</ul>
						<div class="tab-content" id="myTabContent">
							<div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab"
								tabindex="0">

							<?php 
							if(count($play_game) > 0){
								foreach($play_game as $game){ 
								$game_name = $this->User->getBycolumntable('game_list', 'id' , $game->game_id);
								if($game->gamename == 'half sangam' || $game->gamename == 'full sangam'){
							?>
								<div class="card coupon-card mb-2 text-left">
									<div class="card-body">
										<div class="apply-coupon">
											<h6 class="mb-3 green">Game Type : <?= $game_name[0]->game_name ?> - <?= $game->gametype?></h6>
											<h6 class="mb-3">Type : <?= $game->gamename ?> - <?= $game->typepana ?></h6>
											<h6 class="mb-3">Date : <?= $game->date_time ?></h6>
											<h6 class="mb-3">Pana : <?= $game->pana ?></h6>
											<h6 class="mb-3">Single : <?= $game->singel ?></h6>
											<h6 class="mb-3 red">Points : <?= $game->game_val ?></h6>
										</div>
									</div>
								</div>
							<?php }else{ ?> 
								<div class="card coupon-card mb-2 text-left">
									<div class="card-body">
										<div class="apply-coupon">
											<h6 class="mb-3 green">Game Type : <?= $game_name[0]->game_name ?> - <?= $game->gametype?></h6>
											<h6 class="mb-3">Type : <?= $game->gamename?> </h6>
											<h6 class="mb-3">Date : <?= $game->date_time ?></h6>
											<h6 class="mb-3">Number : <?= $game->game_no ?></h6>
											<h6 class="mb-3 red">Points : <?= $game->game_val ?></h6>
										</div>
									</div>
								</div>
							<?php } } } ?>
								<!-- <div class="card coupon-card mb-2 text-left">
									<div class="card-body">
										<div class="apply-coupon">
											<h6 class="mb-3 green">Game Type : SRIDEVI - close</h6>
											<h6 class="mb-3">Type : Single digit</h6>
											<h6 class="mb-3">Date : 2023-12-29 12:18:44</h6>
											<h6 class="mb-3">Number : 9</h6>
											<h6 class="mb-3 red">Points : 1000</h6>

										</div>
									</div>
								</div> -->

							</div>


							<div class="tab-pane fade" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab"
								tabindex="0">
							<?php 
							if(count($jodi_game) > 0){
								foreach($jodi_game as $jodi){ 
								$game_nam = $this->User->getBycolumntable('game_list', 'id' , $jodi->game_id);
							?>
								<div class="card coupon-card mb-2 text-left">
									<div class="card-body">
										<div class="apply-coupon">
											<h6 class="mb-3 green">Game Type : <?= $game_nam[0]->game_name ?> - <?= $jodi->gametype?></h6>
											<h6 class="mb-3">Type : <?= $jodi->gamename?> </h6>
											<h6 class="mb-3">Date : <?= $jodi->date_time ?></h6>
											<h6 class="mb-3">Number : <?= $jodi->game_no ?></h6>
											<h6 class="mb-3 red">Points : <?= $jodi->game_val ?></h6>
										</div>
									</div>
								</div>
							<?php } }  ?>
								<!-- <div class="card coupon-card mb-2 text-left">
									<div class="card-body">
										<div class="apply-coupon">
											<h6 class="mb-3 green">Game Type : SRIDEVI - close</h6>
											<h6 class="mb-3">Type : Single digit</h6>
											<h6 class="mb-3">Date : 2023-12-29 12:18:44</h6>
											<h6 class="mb-3">Number : 9</h6>
											<h6 class="mb-3 red">Points : 1000</h6>

										</div>
									</div>
								</div> -->

							</div>

						</div>


					</div>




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

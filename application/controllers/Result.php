<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Result extends CI_Controller {

	public function __construct(){

		parent::__construct();

		$acc = $this->session->userdata('admin');
		if(!$acc){
			echo "User Are Not Valid";
			$backlogin = (base_url('/login'));
			echo "<script> window.location = '$backlogin' </script>";
		}
	}

	public function openmoney($id, $date1, $open1, $opensingle, $closesingle, $close1)
	{
		$game_id = $id;
		$date = $date1;
		$open_single = $opensingle;
		$close_single = $closesingle;
		$open = $open1;
		$close = $close1;
		$dobuchek = $open_single . $close_single;

		
		// open game code 
		$dataopen = $this->Main->getwinnerlistmultipopen($date, $game_id);
		foreach($dataopen as $row){
			$game_list = $this->Main->getBycolumntable('game_list', 'id', $row->game_id);

			if($row->gamename == 'red family jodi'){
				
				$dec4 = json_decode($row->multi_game_no);
				foreach($dec4 as $d3){
					if($dobuchek == $d3){
						$bid_amount = $row->game_val * 300;

						$add['user_id'] = $row->user_id;
						$add['bal'] = $bid_amount;
						$add['add_by'] = "Credit";
						$add['debit_for'] = $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $d3 ." no bid";
						$update = $this->Main->add('balance', $add);
						echo "<br> red family jodi";
					}
				}
			}

			if($row->gamename == 'red jodi'){
				if($dobuchek == $row->game_no){
					$bid_amount = $row->game_val * 300;
 
					$add['user_id'] = $row->user_id;
					$add['bal'] = $bid_amount;
					$add['add_by'] = "Credit";
					$add['debit_for'] = $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $row->game_no ." no bid";
					$update = $this->Main->add('balance', $add);
					echo "<br> red jodi";
				}
			}

			if($row->gamename == 'family jodi'){
				
				$dec3 = json_decode($row->multi_game_no);
				foreach($dec3 as $d2){
					if($dobuchek == $d2){
						$bid_amount = $row->game_val * 300;

						$add['user_id'] = $row->user_id;
						$add['bal'] = $bid_amount;
						$add['add_by'] = "Credit";
						$add['debit_for'] = $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $d2 ." no bid";
						$update = $this->Main->add('balance', $add);
						echo "<br> family jodi";
					}
				}
			}

			if($row->gamename == 'dp'){
				$dec2 = json_decode($row->multi_game_no);
				foreach($dec2 as $d1){
					if($open == $d1){
						$bid_amount = $row->game_val * 300;

						$add['user_id'] = $row->user_id;
						$add['bal'] = $bid_amount;
						$add['add_by'] = "Credit";
						$add['debit_for'] = $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $d1 ." no bid";
						$update = $this->Main->add('balance', $add);
						echo "<br> dp";
					}
				}
			}

			if($row->gamename == 'sp'){
				$dec1 = json_decode($row->multi_game_no);
				foreach($dec1 as $d){
					if($open == $d){
						$bid_amount = $row->game_val * 150;

						$add['user_id'] = $row->user_id;
						$add['bal'] = $bid_amount;
						$add['add_by'] = "Credit";
						$add['debit_for'] = $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $d ." no bid";
						$update = $this->Main->add('balance', $add);
						echo "<br> sp";
					}
				}
			}

			if($row->gamename == 'full sangam'){
					if($open == $row->pana && $close == $row->singel){
						$bid_amount = $row->game_val * 12000;
	
						$add['user_id'] = $row->user_id;
						$add['bal'] = $bid_amount;
						$add['add_by'] = "Credit";
						$add['debit_for'] = $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $row->pana ."-".$row->singel ." no bid";
						$update = $this->Main->add('balance', $add);
						echo "<br> full sangam";
					}
			}

			if($row->gamename == 'half sangam'){
			 if($row->typepana == 'open pana'){
				if($open == $row->pana && $close_single == $row->singel){
					$bid_amount = $row->game_val * 1200;

					$add['user_id'] = $row->user_id;
					$add['bal'] = $bid_amount;
					$add['add_by'] = "Credit";
					$add['debit_for'] = $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $row->pana ."-".$row->singel ." no bid";
					$update = $this->Main->add('balance', $add);
					echo "<br> half sangam";
				}
			 }
			 if($row->typepana == 'close pana'){
				if($close == $row->pana && $open_single == $row->singel){
					$bid_amount = $row->game_val * 1200;

					$add['user_id'] = $row->user_id;
					$add['bal'] = $bid_amount;
					$add['add_by'] = "Credit";
					$add['debit_for'] = $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $row->pana ."-".$row->singel ." no bid";
					$update = $this->Main->add('balance', $add);
					echo "<br> half sangam";
				}
			 }
			}

			if($row->gamename == 'triple patti'){
				if($open == $row->game_no){
					$bid_amount = $row->game_val * 900;
 
					$add['user_id'] = $row->user_id;
					$add['bal'] = $bid_amount;
					$add['add_by'] = "Credit";
					$add['debit_for'] = $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $row->game_no ." no bid";
					$update = $this->Main->add('balance', $add);
					echo "<br> triple patti";
				}
			}

			if($row->gamename == 'double patti'){
				if($open == $row->game_no){
					$bid_amount = $row->game_val * 300;
 
					$add['user_id'] = $row->user_id;
					$add['bal'] = $bid_amount;
					$add['add_by'] = "Credit";
					$add['debit_for'] = $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $row->game_no ." no bid";
					$update = $this->Main->add('balance', $add);
					echo "<br> double patti";
				}
			}

			if($row->gamename == 'single patti'){
				if($open == $row->game_no){
					$bid_amount = $row->game_val * 150;

					$add['user_id'] = $row->user_id;
					$add['bal'] = $bid_amount;
					$add['add_by'] = "Credit";
					$add['debit_for'] = $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $row->game_no ." no bid";
					$update = $this->Main->add('balance', $add);
					echo "<br> single patti";
				}
			}

			if($row->gamename == 'double'){
				$dobuchek = $open_single . $close_single;
				if($dobuchek == $row->game_no){
					$bid_amount = $row->game_val * 10;
 
					$add['user_id'] = $row->user_id;
					$add['bal'] = $bid_amount;
					$add['add_by'] = "Credit";
					$add['debit_for'] = $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $row->game_no ." no bid";
					$update = $this->Main->add('balance', $add);
					echo "<br> double";
				}
			}

			if($row->gamename == 'single'){
				if($open_single == $row->game_no){
					$bid_amount = $row->game_val * 10;

					$add['user_id'] = $row->user_id;
					$add['bal'] = $bid_amount;
					$add['add_by'] = "Credit";
					$add['debit_for'] = $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $row->game_no ." no bid";
					$update = $this->Main->add('balance', $add);
					echo "<br> single";
				}
			}
			$upd['set'] = "set";
			$this->Main->upddata('play_game', $row->id, $upd);
		}
			

		$this->session->set_flashdata('msg', 'Thanks');

			
		redirect($_SERVER['HTTP_REFERER']);
	}


	public function closemoney($id, $date1, $open1, $opensingle, $closesingle, $close1)
	{

		$game_id = $id;
		$date = $date1;
		$open_single = $opensingle;
		$close_single = $closesingle;
		$open = $open1;
		$close = $close1;
		$dobuchek = $open_single . $close_single;

		// close game code 
		$dataclose = $this->Main->getwinnerlistmultipdata($date, $game_id);
		foreach($dataclose as $rows){
			$game_lis = $this->Main->getBycolumntable('game_list', 'id', $rows->game_id);

			if($rows->gamename == 'dp'){
				$dec2 = json_decode($rows->multi_game_no);
				foreach($dec2 as $d1){
					if($close == $d1){
						$bid_amounat = $rows->game_val * 300;

						$add['user_id'] = $rows->user_id;
						$add['bal'] = $bid_amounat;
						$add['add_by'] = "Credit";
						$add['debit_for'] = $game_lis[0]->game_name . " Game Win in ". $rows->gametype."-". $rows->gamename . " for " . $d1 ." no bid";
						$update = $this->Main->add('balance', $add);
						echo "<br> close dp";
					}
				}
			}

			if($rows->gamename == 'sp'){
				$dec1 = json_decode($rows->multi_game_no);
				foreach($dec1 as $d){
					if($close == $d){
						$bid_amounat = $rows->game_val * 150;

						$add['user_id'] = $rows->user_id;
						$add['bal'] = $bid_amounat;
						$add['add_by'] = "Credit";
						$add['debit_for'] = $game_lis[0]->game_name . " Game Win in ". $rows->gametype."-". $rows->gamename . " for " . $d ." no bid";
						$update = $this->Main->add('balance', $add);
						echo "<br> close sp";
					}
				}
			}

			if($rows->gamename == 'triple patti'){
				if($close == $rows->game_no){
					$bid_amounat = $rows->game_val * 900;
 
					$add['user_id'] = $rows->user_id;
					$add['bal'] = $bid_amounat;
					$add['add_by'] = "Credit";
					$add['debit_for'] = $game_lis[0]->game_name . " Game Win in ". $rows->gametype."-". $rows->gamename . " for " . $rows->game_no ." no bid";
					$update = $this->Main->add('balance', $add);
					echo "<br> close triple patti";
				}
			}

			if($rows->gamename == 'double patti'){
				if($close == $rows->game_no){
					$bid_amounat = $rows->game_val * 300;
 
					$add['user_id'] = $rows->user_id;
					$add['bal'] = $bid_amounat;
					$add['add_by'] = "Credit";
					$add['debit_for'] = $game_lis[0]->game_name . " Game Win in ". $rows->gametype."-". $rows->gamename . " for " . $rows->game_no ." no bid";
					$update = $this->Main->add('balance', $add);
					echo "<br> close double patti";
				}
			}

			if($rows->gamename == 'single patti'){
				if($close == $rows->game_no){
					$bid_amounat = $rows->game_val * 150;

					$add['user_id'] = $rows->user_id;
					$add['bal'] = $bid_amounat;
					$add['add_by'] = "Credit";
					$add['debit_for'] = $game_lis[0]->game_name . " Game Win in ". $rows->gametype."-". $rows->gamename . " for " . $rows->game_no ." no bid";
					$update = $this->Main->add('balance', $add);
					echo "<br> close single patti";
				}
			}

			if($rows->gamename == 'single'){
				if($close_single == $rows->game_no){
					$bid_amounat = $rows->game_val * 10;

					$add['user_id'] = $rows->user_id;
					$add['bal'] = $bid_amounat;
					$add['add_by'] = "Credit";
					$add['debit_for'] = $game_lis[0]->game_name . " Game Win in ". $rows->gametype."-". $rows->gamename . " for " . $rows->game_no ." no bid";
					$update = $this->Main->add('balance', $add);
					echo "<br> close single";
				}
			}
			$upd['set'] = "set";
			$this->Main->upddata('play_game', $rows->id, $upd);

		}
			

		$this->session->set_flashdata('msg', 'Thanks');

			
		redirect($_SERVER['HTTP_REFERER']);
	}
	
}

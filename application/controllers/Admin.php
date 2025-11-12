<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

	public function __construct(){

		parent::__construct();

		$acc = $this->session->userdata('admin');
		if(!$acc){
			echo "User Are Not Valid";
			$backlogin = (base_url('/login'));
			echo "<script> window.location = '$backlogin' </script>";
		}
	}
	
	public function index()
	{
		// $data['list'] = $this->Main->getlist('game_list');
		$this->load->view('admin/dashboard');
	}

	public function game()
	{
		// $acc = $this->session->userdata('admin');
		$data['game'] = $this->Main->getlist('game_list');
		$this->load->view('admin/game', $data);
	}

	public function update_game($id)
	{
		if(isset($_POST['add'])){
			$game_name = $this->input->post('game_name');
			$id = $this->input->post('id');
			$open_time = $this->input->post('open_time');
			$close_time = $this->input->post('close_time');
			$active = $this->input->post('active');

			$data['game_name'] = $game_name;
			$data['open_time'] = $open_time;
			$data['close_time'] = $close_time;
			$data['active'] = $active;

			$update = $this->Main->upddata('game_list', $id, $data);
			if($update){
				$backlogin = (base_url('admin/game'));
				echo "<script> window.location = '$backlogin' </script>";
			}
		}

		$data['game'] = $this->Main->getBycolumntable('game_list', 'id' , $id);
		$this->load->view('admin/update_game', $data);
	}


	public function delete_row($id)
	{
		$this->Main->did_delete_row('game_list', $id);
		echo "Delete";
	}

	public function addgame()
	{
		// $data['data'] = $val;
		// $data['gameid'] = $gameid;
		// $data['gamename'] = $this->Main->getByid('game_list', $gameid);
		$this->load->view('admin/addgame');
	}

	public function addgameajax()
	{
		$data['game_name'] = $this->input->post('game_name');
		$data['open_time'] = $this->input->post('open_time');
		$data['close_time'] = $this->input->post('close_time');
		$data['active'] = $this->input->post('active');
		$add = $this->Main->add('game_list', $data);

		if($add){
			echo "Request Accept Successfully!";
		}else{
			echo "Insufficient Amount";
		}
	}

	public function balance()
	{
		// $acc = $this->session->userdata('admin');
		$data['use'] = $this->Main->getlist('user');
		$data['bala'] = $this->Main->addblancebyadmin();
		$this->load->view('admin/balance', $data);
	}

	public function delete_balance($id)
	{
		$this->Main->did_delete_row('balance', $id);
		echo "Delete";
	}

	public function addamountajax()
	{
		$data['user_id'] = $this->input->post('user');
		$data['bal'] = $this->input->post('amount');
		$data['add_by'] = "Added by admin";
		$add = $this->Main->add('balance', $data);

		if($add){
			echo "Successfully";
		}else{
			echo "Insufficient";
		}
	}


	public function user()
	{
		$data['use'] = $this->Main->getlist('user');
		$this->load->view('admin/user', $data);
	}
	public function adduser()
	{
		$this->load->view('admin/adduser');
	}
	public function adduserbyajax()
	{
			$name = $this->input->post('name');
			$mobile = $this->input->post('mobile');
			$password = $this->input->post('password');
			$active = $this->input->post('status');

			$data['name'] = $name;
			$data['mobile'] = $mobile;
			$data['password'] = $password;
			$data['status'] = $active;

			$update = $this->Main->add('user', $data);
			if($update){
				echo "Add Successfully!";
			}else{ echo "Error"; }
	}
	public function update_user($id)
	{
		if(isset($_POST['add'])){
			$id = $this->input->post('id');
			$name = $this->input->post('name');
			$mobile = $this->input->post('mobile');
			$password = $this->input->post('password');
			$active = $this->input->post('status');

			$data['name'] = $name;
			$data['mobile'] = $mobile;
			$data['password'] = $password;
			$data['status'] = $active;

			$update = $this->Main->upddata('user', $id, $data);
			if($update){
				$backlogin = (base_url('admin/user'));
				echo "<script> window.location = '$backlogin' </script>";
			}
		}

		$data['user'] = $this->Main->getBycolumntable('user', 'id' , $id);
		$this->load->view('admin/update_user', $data);
	}
	public function delete_user($id)
	{
		$this->Main->did_delete_row('user', $id);
		echo "Delete";
	}

	public function withdraw()
	{
		$data['withdraw'] = $this->Main->getlist('withdraw');
		$this->load->view('admin/withdraw', $data);
	}

	public function paymentconf($id)
	{
		 $b = (base_url('admin/withdraw'));
		 $data['status'] = 1;
		 $this->Main->upddata('withdraw', $id, $data);
		 echo "<script> window.location = '$b' </script>";
	}

	public function paymentdecline($id)
	{
		$b = (base_url('admin/withdraw'));
		$with = $this->Main->getBycolumntable('withdraw', 'id' , $id);
		$bal = $with[0]->amount;
		$user_id = $with[0]->user_id;

		$data['user_id'] = $user_id;
		$data['bal'] = $bal;
		$data['add_by'] = "Credit";
		$data['debit_for'] = "Withdraw Request Cencel";

		$update = $this->Main->add('balance', $data);

		 $this->Main->did_delete_row('withdraw', $id);
		 echo "<script> window.location = '$b' </script>";
	}
	
	public function playgame()
	{
		if(isset($_POST['add'])){

			$selctgame = $this->input->post('game');
			$selctdat = $this->input->post('date');
			$selctdate = date('Y-m-d', strtotime($selctdat));
			// die();
			$dat['palying'] = $this->Main->gettwocoulmnwhere('play_game',$selctdate,$selctgame);
			$dat['game'] = $this->Main->getlist('game_list');
			$this->load->view('admin/playgame', $dat);
		}

		$data['game'] = $this->Main->getlist('game_list');
		$this->load->view('admin/playgame', $data);
	}
	public function playgameget()
	{
			$selctgame = $this->input->post('game');
			$selctdat = $this->input->post('date');
			$selctdate = date('Y-m-d', strtotime($selctdat));
			// die();

			$dat['gameid'] = $selctgame;
			$dat['date'] = $selctdat;
			$dat['palying'] = $this->Main->gettwocoulmnwhere('play_game',$selctdate,$selctgame);
			$dat['game'] = $this->Main->getlist('game_list');
			$this->load->view('admin/playgame', $dat);
	}
	public function delete_myself($id)
	{
		$return = $this->Main->getBycolumntable('play_game', 'id' , $id);
		$data['user_id'] = $return[0]->user_id;
		$data['bal'] = $return[0]->game_val;
		$data['add_by'] = "Credit";
		$data['debit_for'] = "Your Game Cencel Money Refound";

		$update = $this->Main->add('balance', $data);

		$this->Main->did_delete_row('play_game', $id);
		echo "Delete";
	}

	public function addresult()
	{
		$data['game_list'] = $this->Main->getlist('game_list');
		$this->load->view('admin/addresult', $data);
	}
	public function result()
	{
		$data['result'] = $this->Main->getlist('result');
		$this->load->view('admin/result', $data);
	}
	public function addresultajax()
	{
			$game = $this->input->post('game');
			$open = $this->input->post('open');
			$open_single = $this->input->post('open_single');
			$close_single = $this->input->post('close_single');
			$close = $this->input->post('close');
			$date = $this->input->post('date');

			$data['game_id'] = $game;
			$data['open'] = $open;
			$data['open_single'] = $open_single;
			$data['close_single'] = $close_single;
			$data['close'] = $close;
			$data['date'] = $date;

			$update = $this->Main->add('result', $data);
			if($update){
				echo "Add Successfully!";
			}else{ echo "Error"; }
	}
	public function resultdelete($id)
	{
		$this->Main->did_delete_row('result', $id);
		echo "Delete";
	}
	public function update_result($id)
	{
		if(isset($_POST['add'])){
			$id = $this->input->post('id');
			$open = $this->input->post('open');
			$open_single = $this->input->post('open_single');
			$close_single = $this->input->post('close_single');
			$close = $this->input->post('close');

			$data['open'] = $open;
			$data['open_single'] = $open_single;
			$data['close_single'] = $close_single;
			$data['close'] = $close;

			$update = $this->Main->upddata('result', $id, $data);
			if($update){
				$backlogin = (base_url('admin/result'));
				echo "<script> window.location = '$backlogin' </script>";
			}
		}

		$data['result'] = $this->Main->getBycolumntable('result', 'id' , $id);
		$this->load->view('admin/update_result', $data);
	}



	public function winnerlist()
	{
		// $add = array();
		$res = $this->Main->lastresultinfo('result');
		$game_id = $res[0]->game_id;
		$date = $res[0]->date;
		$open_single = $res[0]->open_single;
		$close_single = $res[0]->close_single;
		$open = $res[0]->open;
		$close = $res[0]->close;
		$dobuchek = $open_single . $close_single;

		$clos = [];
		$dataclose = $this->Main->getwinnerlistmultipdata($date, $game_id);
		foreach($dataclose as $rows){
			$game_lis = $this->Main->getBycolumntable('game_list', 'id', $rows->game_id);

			if($rows->gamename == 'dp'){
				$dec2 = json_decode($rows->multi_game_no);
				foreach($dec2 as $d1){
					if($close == $d1){
						$bid_amounat = $rows->game_val * 300;
						
						$cdp = [
							"id" => $rows->id,
							"user_id" => $rows->user_id,
							"game_id" => $rows->game_id,
							"game_val" => $rows->game_val,
							"bal" => $bid_amounat,
							"desc" => $game_lis[0]->game_name . " Game Win in ". $rows->gametype."-". $rows->gamename . " for " . $d1 ." no bid",
						];
						array_push($clos, $cdp);
					}
				}
			}

			if($rows->gamename == 'sp'){
				$dec1 = json_decode($rows->multi_game_no);
				foreach($dec1 as $d){
					if($close == $d){
						$bid_amounat = $rows->game_val * 150;
						
						$csp = [
							"id" => $rows->id,
							"user_id" => $rows->user_id,
							"game_id" => $rows->game_id,
							"game_val" => $rows->game_val,
							"bal" => $bid_amounat,
							"desc" => $game_lis[0]->game_name . " Game Win in ". $rows->gametype."-". $rows->gamename . " for " . $d ." no bid",
						];
						array_push($clos, $csp);
					}
				}
			}

			if($rows->gamename == 'triple patti'){
				if($close == $rows->game_no){
					$bid_amounat = $rows->game_val * 900;
 
					$ctp = [
						"id" => $rows->id,
						"user_id" => $rows->user_id,
						"game_id" => $rows->game_id,
						"game_val" => $rows->game_val,
						"bal" => $bid_amounat,
						"desc" => $game_lis[0]->game_name . " Game Win in ". $rows->gametype."-". $rows->gamename . " for " . $rows->game_no ." no bid",
					];
					array_push($clos, $ctp);
				}
			}

			if($rows->gamename == 'double patti'){
				if($close == $rows->game_no){
					$bid_amounat = $rows->game_val * 300;

					$cdpe = [
						"id" => $rows->id,
						"user_id" => $rows->user_id,
						"game_id" => $rows->game_id,
						"game_val" => $rows->game_val,
						"bal" => $bid_amounat,
						"desc" => $game_lis[0]->game_name . " Game Win in ". $rows->gametype."-". $rows->gamename . " for " . $rows->game_no ." no bid",
					];
					array_push($clos, $cdpe);
				}
			}

			if($rows->gamename == 'single patti'){
				if($close == $rows->game_no){
					$bid_amounat = $rows->game_val * 150;

					$cspe = [
						"id" => $rows->id,
						"user_id" => $rows->user_id,
						"game_id" => $rows->game_id,
						"game_val" => $rows->game_val,
						"bal" => $bid_amounat,
						"desc" => $game_lis[0]->game_name . " Game Win in ". $rows->gametype."-". $rows->gamename . " for " . $rows->game_no ." no bid",
					];
					array_push($clos, $cspe);
				}
			}

			if($rows->gamename == 'single'){
				if($close_single == $rows->game_no){
					$bid_amounat = $rows->game_val * 10;
					$cs = [
						"id" => $rows->id,
						"user_id" => $rows->user_id,
						"game_id" => $rows->game_id,
						"game_val" => $rows->game_val,
						"bal" => $bid_amounat,
						"desc" => $game_lis[0]->game_name . " Game Win in ". $rows->gametype."-". $rows->gamename . " for " . $rows->game_no ." no bid",
					];
					array_push($clos, $cs);
				}
			}
			
		}

		$add = [];
		// open game code 
		$dataopen = $this->Main->getwinnerlistmultipopen($date, $game_id);
		foreach($dataopen as $row){
			$game_list = $this->Main->getBycolumntable('game_list', 'id', $row->game_id);

			if($row->gamename == 'red family jodi'){
				
				$dec4 = json_decode($row->multi_game_no);
				foreach($dec4 as $d3){
					if($dobuchek == $d3){
						$bid_amount = $row->game_val * 300;

						$orfj = [
							"id" => $row->id,
							"user_id" => $row->user_id,
							"game_id" => $row->game_id,
							"game_val" => $row->game_val,
							"bal" => $bid_amount,
							"desc" => $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $d3 ." no bid",
						];
						array_push($add, $orfj);
						
					}
				}
			}

			if($row->gamename == 'red jodi'){
				if($dobuchek == $row->game_no){
					$bid_amount = $row->game_val * 300;
 
					$orj = [
						"id" => $row->id,
						"user_id" => $row->user_id,
						"game_id" => $row->game_id,
						"game_val" => $row->game_val,
						"bal" => $bid_amount,
						"desc" => $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $row->game_no ." no bid",
					];
					array_push($add, $orj);
					
				}
			}

			if($row->gamename == 'family jodi'){
				
				$dec3 = json_decode($row->multi_game_no);
				foreach($dec3 as $d2){
					if($dobuchek == $d2){
						$bid_amount = $row->game_val * 300;

						$ofj = [
							"id" => $row->id,
							"user_id" => $row->user_id,
							"game_id" => $row->game_id,
							"game_val" => $row->game_val,
							"bal" => $bid_amount,
							"desc" => $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $d2 ." no bid",
						];
						array_push($add, $ofj);
					}
				}
			}

			if($row->gamename == 'dp'){
				$dec2 = json_decode($row->multi_game_no);
				foreach($dec2 as $d1){
					if($open == $d1){
						$bid_amount = $row->game_val * 300;

						$odp = [
							"id" => $row->id,
							"user_id" => $row->user_id,
							"game_id" => $row->game_id,
							"game_val" => $row->game_val,
							"bal" => $bid_amount,
							"desc" => $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $d1 ." no bid",
						];
						array_push($add, $odp);
					}
				}
			}

			if($row->gamename == 'sp'){
				$dec1 = json_decode($row->multi_game_no);
				foreach($dec1 as $d){
					if($open == $d){
						$bid_amount = $row->game_val * 150;

						$osp = [
							"id" => $row->id,
							"user_id" => $row->user_id,
							"game_id" => $row->game_id,
							"game_val" => $row->game_val,
							"bal" => $bid_amount,
							"desc" => $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $d ." no bid",
						];
						array_push($add, $osp);
					}
				}
			}

			if($row->gamename == 'full sangam'){
					if($open == $row->pana && $close == $row->singel){
						$bid_amount = $row->game_val * 12000;
	
						$ofs = [
							"id" => $row->id,
							"user_id" => $row->user_id,
							"game_id" => $row->game_id,
							"game_val" => $row->game_val,
							"bal" => $bid_amount,
							"desc" => $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " .  $row->pana ."-".$row->singel  ." no bid",
						];
						array_push($add, $ofs);
					}
			}

			if($row->gamename == 'half sangam'){
				if($row->typepana == 'open pana'){
					if($open == $row->pana && $close_single == $row->singel){

						$bid_amount = $row->game_val * 1200;

						$ohs1 = [
							"id" => $row->id,
							"user_id" => $row->user_id,
							"game_id" => $row->game_id,
							"game_val" => $row->game_val,
							"bal" => $bid_amount,
							"desc" => $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for open pana " . $row->pana ."-".$row->singel ." no bid",
						];
						array_push($add, $ohs1);
					}
				}
				if($row->typepana == 'close pana'){
					if($close == $row->pana && $open_single == $row->singel){
						$bid_amount = $row->game_val * 1200;
	
						$ohs12 = [
							"id" => $row->id,
							"user_id" => $row->user_id,
							"game_id" => $row->game_id,
							"game_val" => $row->game_val,
							"bal" => $bid_amount,
							"desc" => $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for close pana " . $row->pana ."-".$row->singel ." no bid",
						];
						array_push($add, $ohs12);
					}
				 }
			}

			if($row->gamename == 'triple patti'){
				if($open == $row->game_no){
					$otp = [
						"id" => $row->id,
						"user_id" => $row->user_id,
						"game_id" => $row->game_id,
						"game_val" => $row->game_val,
						"bal" => $bid_amount,
						"desc" => $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $row->game_no ." no bid",
					];
					array_push($add, $otp);
				}
			}

			if($row->gamename == 'double patti'){
				if($open == $row->game_no){
					$bid_amount = $row->game_val * 300;
 
					$odpe = [
						"id" => $row->id,
						"user_id" => $row->user_id,
						"game_id" => $row->game_id,
						"game_val" => $row->game_val,
						"bal" => $bid_amount,
						"desc" => $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $row->game_no ." no bid",
					];
					array_push($add, $odpe);
				}
			}

			if($row->gamename == 'single patti'){
				if($open == $row->game_no){
					$bid_amount = $row->game_val * 150;

					$ospe = [
						"id" => $row->id,
						"user_id" => $row->user_id,
						"game_id" => $row->game_id,
						"game_val" => $row->game_val,
						"bal" => $bid_amount,
						"desc" => $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $row->game_no ." no bid",
					];
					array_push($add, $ospe);
				}
			}

			if($row->gamename == 'double'){
				$dobuchek = $open_single . $close_single;
				if($dobuchek == $row->game_no){
					$bid_amount = $row->game_val * 10;
 
					$ob = [
						"id" => $row->id,
						"user_id" => $row->user_id,
						"game_id" => $row->game_id,
						"game_val" => $row->game_val,
						"bal" => $bid_amount,
						"desc" => $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $row->game_no ." no bid",
					];
					array_push($add, $ob);
				}
			}

			if($row->gamename == 'single'){
				if($open_single == $row->game_no){
					$bid_amount = $row->game_val * 10;

					$os = [
						"id" => $row->id,
						"user_id" => $row->user_id,
						"game_id" => $row->game_id,
						"game_val" => $row->game_val,
						"bal" => $bid_amount,
						"desc" => $game_list[0]->game_name . " Game Win in ". $row->gametype."-". $row->gamename . " for " . $row->game_no ." no bid",
					];
					array_push($add, $os);

				}
			}
		}

		$data['open'] = $add;
		$data['close'] = $clos;
		// $data['open'] = $this->Main->getwinnerlistopen($date, $game_id, $open_single);
		// $data['close'] = $this->Main->getwinnerlistclose($date, $game_id, $close_single);

		$this->load->view('admin/winnerlist', $data);
	}

	public function sendwinnermoney()
	{
		$res = $this->Main->lastresultinfo('result');
		$game_id = $res[0]->game_id;
		$date = $res[0]->date;
		$open_single = $res[0]->open_single;
		$close_single = $res[0]->close_single;
		$open = $res[0]->open;
		$close = $res[0]->close;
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

	public function winnerdelete($id)
	{
		$this->Main->did_delete_row('result', $id);
		echo "Delete";
	}
	


	public function pagesetting()
	{
		$data['page'] = $this->Main->getlist('page');
		$this->load->view('admin/pagesetting', $data);
	}
	public function pageajax()
	{
			$about = $this->input->post('about');
			$notice = $this->input->post('notice');
			$share = $this->input->post('share');

			$data['about'] = $about;
			$data['notice'] = $notice;
			$data['share'] = $share;

			$update = $this->Main->upddatapage('page', $data);
			if($update){
				echo "Update Successfully!";
			}else{ echo "Error"; }
	}

	public function advancesetting()
	{
		$data['setting'] = $this->Main->getlist('setting');
		$this->load->view('admin/advancesetting', $data);
	}
	public function settingajax()
	{
			$about = $this->input->post('whatapp');
			$notice = $this->input->post('tel');
			// $share = $this->input->post('share');

			$data['whatsapp'] = $about;
			$data['tel'] = $notice;
			// $data['share'] = $share;

			$update = $this->Main->upddatapage('setting', $data);
			if($update){
				echo "Update Successfully!";
			}else{ echo "Error"; }
	}


	public function list($val)
	{
		// $result_array = [];
		$number = $this->Main->likebyname($val);
		foreach($number as $data){
			// array_push($result_array, $data);
			echo $data;
		}
	}
	

	public function logout()
	{
		// echo "Home Page";
		$this->session->unset_userdata('admin');
		$this->session->unset_userdata('type');
		$this->session->unset_userdata('active');
		$this->session->unset_userdata('email');
		
		redirect('/admin');

	}

}

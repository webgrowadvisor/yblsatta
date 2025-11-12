<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Game extends CI_Controller {

	public function __construct(){

		parent::__construct();

		$acc = $this->session->userdata('id');
		if(!$acc){
			$backlogin = (base_url('/login'));
			echo "<script> window.location = '$backlogin' </script>";
		}
	 }

	 public function index(){
        
        
        $deliveryData = [];
		$gameid = $this->input->post('gameid');
		$gametype = $this->input->post('gametype');
		$dob = $this->input->post('dob');
		$gamename = $this->input->post('gamename');
		$acc = $this->session->userdata('id');
		// current user bal 
		$game_name = $this->User->getBycolumntable('game_list', 'id' , $gameid);
		
		$bel = $this->User->sumbal($acc);
		if(empty($bel)){ 
		    $this->session->set_flashdata('message', '<span class="text-danger" >Please add money before placing a bid</span>');
		    redirect($_SERVER['HTTP_REFERER']);
		}

		if($gamename == "single"){
			$data = $this->input->post('single');
			foreach($data as $key => $game){
				$bel = $this->User->sumbal($acc);
				if($game <= $bel){
					if(!empty($game)){
						$add['user_id'] = $acc;
						$add['game_id'] = $gameid;
						$add['gametype'] = $gametype;
						$add['dob'] = $dob;
						$add['gamename'] = $gamename;
						$add['game_no'] = $key;
						$add['game_val'] = $game;
						$conf = $this->User->add('play_game', $add);
						
						$ubal['user_id'] = $acc;
						$ubal['bal'] = '-'.$game;
						$ubal['debit_for'] = $game_name[0]->game_name.' - ' .$gametype.' <br><br> '.$gamename.' digit ' . $key;
						$ubal['status'] = 0;
						$bal_id = $this->User->add('balance', $ubal);
                        
				// 		$this->session->set_flashdata('message', '<span class="text-success" >Game Bid Set Successfully.</span>');
						
						$dbset = [
                                    'id' => $conf,
                                    'bal_id' => $bal_id,
                                    'digit' => $key,
                                    'point' => $game
                                ];
                        array_push($deliveryData, $dbset);
					}

				}else{
				    $this->session->set_flashdata('message', '<span class="text-danger" >Bid Amount Big Not Accept.</span>');
				}
			}
			
		}

		if($gamename == "double"){

			$data = $this->input->post('double');
			foreach($data as $key => $game){
				$bel = $this->User->sumbal($acc);
				if($game <= $bel){	
					if(!empty($game)){
						$add['user_id'] = $acc;
						$add['game_id'] = $gameid;
						$add['gametype'] = $gametype;
						$add['dob'] = $dob;
						$add['gamename'] = $gamename;
						$add['game_no'] = $key;
						$add['game_val'] = $game;
						$conf = $this->User->add('play_game', $add);

						$ubal['user_id'] = $acc;
						$ubal['bal'] = '-'.$game;
						$ubal['debit_for'] = $game_name[0]->game_name.' - ' .$gametype.' <br><br> '.$gamename.' digit ' . $key;
						$ubal['status'] = 0;
						$bal_id = $this->User->add('balance', $ubal);

				// 		$this->session->set_flashdata('message', '<span class="text-success" >Game Bid Set Successfully.</span>');
						
						$dbset = [
                                    'id' => $conf,
                                    'bal_id' => $bal_id,
                                    'digit' => $key,
                                    'point' => $game
                                ];
                        array_push($deliveryData, $dbset);
					}
				}else{
				    $this->session->set_flashdata('message', '<span class="text-danger" >Bid Amount Big Not Accept.</span>');
				}
			}
			
		}

		if($gamename == "single patti"){

			$data = $this->input->post('singlepatti');
			// print_r($data);
			foreach($data as $key => $game){
				$bel = $this->User->sumbal($acc);
				if($game <= $bel){	
					if(!empty($game)){
						$add['user_id'] = $acc;
						$add['game_id'] = $gameid;
						$add['gametype'] = $gametype;
						$add['dob'] = $dob;
						$add['gamename'] = $gamename;
						$add['game_no'] = $key;
						$add['game_val'] = $game;
						$conf = $this->User->add('play_game', $add);

						$ubal['user_id'] = $acc;
						$ubal['bal'] = '-'.$game;
						$ubal['debit_for'] = $game_name[0]->game_name.' - ' .$gametype.' <br><br> '.$gamename.' digit ' . $key;
						$ubal['status'] = 0;
						$bal_id = $this->User->add('balance', $ubal);

				// 		$this->session->set_flashdata('message', '<span class="text-success" >Game Bid Set Successfully.</span>');
						
						$dbset = [
                                    'id' => $conf,
                                    'bal_id' => $bal_id,
                                    'digit' => $key,
                                    'point' => $game
                                ];
                        array_push($deliveryData, $dbset);
					}
				}else{
				    $this->session->set_flashdata('message', '<span class="text-danger" >Bid Amount Big Not Accept.</span>');
				}
			}
			
		}

		if($gamename == "double patti"){

			$data = $this->input->post('doubalpatti');
			// print_r($data);
			foreach($data as $key => $game){
				$bel = $this->User->sumbal($acc);
				if($game <= $bel){	
					if(!empty($game)){
						$add['user_id'] = $acc;
						$add['game_id'] = $gameid;
						$add['gametype'] = $gametype;
						$add['dob'] = $dob;
						$add['gamename'] = $gamename;
						$add['game_no'] = $key;
						$add['game_val'] = $game;
						$conf = $this->User->add('play_game', $add);

						$ubal['user_id'] = $acc;
						$ubal['bal'] = '-'.$game;
						$ubal['debit_for'] = $game_name[0]->game_name.' - ' .$gametype.' <br><br> '.$gamename.' digit ' . $key;
						$ubal['status'] = 0;
						$bal_id = $this->User->add('balance', $ubal);

				// 		$this->session->set_flashdata('message', '<span class="text-success" >Game Bid Set Successfully.</span>');
						
						$dbset = [
                                    'id' => $conf,
                                    'bal_id' => $bal_id,
                                    'digit' => $key,
                                    'point' => $game
                                ];
                        array_push($deliveryData, $dbset);
					}
				}else{
				    $this->session->set_flashdata('message', '<span class="text-danger" >Bid Amount Big Not Accept.</span>');
				}
			}
			
		}

		if($gamename == "triple patti"){

			$data = $this->input->post('triplepatti');
			foreach($data as $key => $game){
					$bel = $this->User->sumbal($acc);
					if($game <= $bel){
						if(!empty($game)){
							$add['user_id'] = $acc;
							$add['game_id'] = $gameid;
							$add['gametype'] = $gametype;
							$add['dob'] = $dob;
							$add['gamename'] = $gamename;
							$add['game_no'] = $key;
							$add['game_val'] = $game;
							$conf = $this->User->add('play_game', $add);

							$ubal['user_id'] = $acc;
							$ubal['bal'] = '-'.$game;
							$ubal['debit_for'] = $game_name[0]->game_name.' - ' .$gametype.' <br><br> '.$gamename.' digit ' . $key;
							$ubal['status'] = 0;
						    $bal_id = $this->User->add('balance', $ubal);

				// 			$this->session->set_flashdata('message', '<span class="text-success" >Game Bid Set Successfully.</span>');
							
							$dbset = [
                                    'id' => $conf,
                                    'bal_id' => $bal_id,
                                    'digit' => $key,
                                    'point' => $game
                                ];
                            array_push($deliveryData, $dbset);
                        
						}
					}else{
				        $this->session->set_flashdata('message', '<span class="text-danger" >Bid Amount Big Not Accept.</span>');
				    }
				}
			
		}

		if($gamename == "half sangam"){

			$pana = $this->input->post('pana');
			$singel = $this->input->post('singel');
			$points = $this->input->post('points');
			$typepana = $this->input->post('typepana');
			$bel = $this->User->sumbal($acc);
			if($points <= $bel){

					$add['user_id'] = $acc;
					$add['game_id'] = $gameid;
					$add['gametype'] = $gametype;
					$add['dob'] = $dob;
					$add['gamename'] = $gamename;
					$add['typepana'] = $typepana;
					$add['pana'] = $pana;
					$add['singel'] = $singel;
					$add['game_val'] = $points;
					$conf = $this->User->add('play_game', $add);

					$ubal['user_id'] = $acc;
					$ubal['bal'] = '-'.$points;
					$ubal['debit_for'] = $game_name[0]->game_name.' - ' .$gametype.' <br><br> '.$gamename.' digit ' . $pana.'-'.$singel;
					$ubal['status'] = 0;
					$bal_id = $this->User->add('balance', $ubal);

				// 	$this->session->set_flashdata('message', '<span class="text-success" >Game Bid Set Successfully.</span>');
					
					$dbset = [
                                    'id' => $conf,
                                    'bal_id' => $bal_id,
                                    'digit' => $pana .'-'. $singel,
                                    'point' => $points
                            ];
                    array_push($deliveryData, $dbset);
					
			}else{
				    $this->session->set_flashdata('message', '<span class="text-danger" >Bid Amount Big Not Accept.</span>');
				}
			
		}

		if($gamename == "full sangam"){

			$pana = $this->input->post('openpana');
			$singel = $this->input->post('closepana');
			$points = $this->input->post('points');
			$bel = $this->User->sumbal($acc);
			if($points <= $bel){
					$add['user_id'] = $acc;
					$add['game_id'] = $gameid;
					$add['gametype'] = $gametype;
					$add['dob'] = $dob;
					$add['gamename'] = $gamename;
					$add['typepana'] = "open pana";
					$add['pana'] = $pana;
					$add['singel'] = $singel;
					$add['game_val'] = $points;
					$conf = $this->User->add('play_game', $add);

					$ubal['user_id'] = $acc;
					$ubal['bal'] = '-'.$points;
					$ubal['debit_for'] = $game_name[0]->game_name.' - ' .$gametype.' <br><br> '.$gamename.' digit ' . $pana.'-'.$singel;
					$ubal['status'] = 0;
					$bal_id = $this->User->add('balance', $ubal);

				// 	$this->session->set_flashdata('message', '<span class="text-success" >Game Bid Set Successfully.</span>');
					
					$dbset = [
                                    'id' => $conf,
                                    'bal_id' => $bal_id,
                                    'digit' => $pana .'-'. $singel,
                                    'point' => $points
                            ];
                    array_push($deliveryData, $dbset);
					
			}else{
				    $this->session->set_flashdata('message', '<span class="text-danger" >Bid Amount Big Not Accept.</span>');
				}
			
		}
		
		if($gamename == "sp"){
			$data = $this->input->post('sp');
			$point = $this->input->post('point');
			$bel = $this->User->sumbal($acc);
			
			if($point <= $bel){
			// print_r($data);
			
					$add['user_id'] = $acc;
					$add['game_id'] = $gameid;
					$add['gametype'] = $gametype;
					$add['dob'] = $dob;
					$add['gamename'] = $gamename;
					$add['game_no'] = $this->input->post('game_no');
					$add['multi_game_no'] = json_encode($data);
					$add['game_val'] = $point;
					$conf = $this->User->add('play_game', $add);
					
					$tot = $point * 12;
					$ubal['user_id'] = $acc;
					$ubal['bal'] = '-'.$tot;
					$ubal['debit_for'] = $game_name[0]->game_name.' - ' .$gametype.' <br><br> '.$gamename.' digit ' . $this->input->post('game_no');
					$ubal['status'] = 0;
					$bal_id = $this->User->add('balance', $ubal);

				// 	$this->session->set_flashdata('message', '<span class="text-success" >Game Bid Set Successfully.</span>');
					
					$dbset = [
                                    'id' => $conf,
                                    'bal_id' => $bal_id,
                                    'digit' => $this->input->post('game_no'),
                                    'point' => $tot
                            ];
                    array_push($deliveryData, $dbset);
					
			}else{
				    $this->session->set_flashdata('message', '<span class="text-danger" >Bid Amount Big Not Accept.</span>');
				}
		}

		if($gamename == "dp"){

			$data = $this->input->post('dp');
			$point = $this->input->post('point');
			$bel = $this->User->sumbal($acc);
			if($point <= $bel){
			// print_r($data);
			// foreach($data as $key => $game){
			// 	if(!empty($game)){
					$add['user_id'] = $acc;
					$add['game_id'] = $gameid;
					$add['gametype'] = $gametype;
					$add['dob'] = $dob;
					$add['gamename'] = $gamename;
					$add['game_no'] = $this->input->post('game_no');
					$add['multi_game_no'] = json_encode($data);
					$add['game_val'] = $point;
					$conf = $this->User->add('play_game', $add);
			// 	}
			// }    
			        $tot = $point * 9;
					$ubal['user_id'] = $acc;
					$ubal['bal'] = '-'.$tot;
					$ubal['debit_for'] = $game_name[0]->game_name.' - ' .$gametype.' <br><br> '.$gamename.' digit ' . $this->input->post('game_no');
					$ubal['status'] = 0;
						$bal_id = $this->User->add('balance', $ubal);

				// 	$this->session->set_flashdata('message', '<span class="text-success" >Game Bid Set Successfully.</span>');
					
					$dbset = [
                                    'id' => $conf,
                                    'bal_id' => $bal_id,
                                    'digit' => $this->input->post('game_no'),
                                    'point' => $tot
                            ];
                    array_push($deliveryData, $dbset);
					
			}else{
				    $this->session->set_flashdata('message', '<span class="text-danger" >Bid Amount Big Not Accept.</span>');
				}
			
		}

		if($gamename == "family jodi"){

			$data = $this->input->post('familyjodi');
			$point = $this->input->post('point');
			$bel = $this->User->sumbal($acc);
			if($point <= $bel){
			// print_r($data);
					$add['user_id'] = $acc;
					$add['game_id'] = $gameid;
					$add['gametype'] = $gametype;
					$add['dob'] = $dob;
					$add['gamename'] = $gamename;
					$add['game_no'] = $this->input->post('game_no');
					$add['multi_game_no'] = json_encode($data);
					$add['game_val'] = $point;
					$conf = $this->User->add('play_game', $add);
                    
                    $tot = $point * 8;
					$ubal['user_id'] = $acc;
					$ubal['bal'] = '-'.$tot;
					$ubal['debit_for'] = $game_name[0]->game_name.' - ' .$gametype.' <br><br> '.$gamename.' digit ' . $this->input->post('game_no');
					$ubal['status'] = 0;
						$bal_id = $this->User->add('balance', $ubal);

				// 	$this->session->set_flashdata('message', '<span class="text-success" >Game Bid Set Successfully.</span>');
					
					$dbset = [
                                    'id' => $conf,
                                    'bal_id' => $bal_id,
                                    'digit' => $this->input->post('game_no'),
                                    'point' => $tot
                            ];
                    array_push($deliveryData, $dbset);
					
			}else{
				    $this->session->set_flashdata('message', '<span class="text-danger" >Bid Amount Big Not Accept.</span>');
				}
			
		}

		if($gamename == "red jodi"){

			$data = $this->input->post('redjodi');
			// print_r($data);
			foreach($data as $key => $game){
				$bel = $this->User->sumbal($acc);
				if($game <= $bel){
					if(!empty($game)){
						$add['user_id'] = $acc;
						$add['game_id'] = $gameid;
						$add['gametype'] = $gametype;
						$add['dob'] = $dob;
						$add['gamename'] = $gamename;
						$add['game_no'] = $key;
						$add['game_val'] = $game;
						$conf = $this->User->add('play_game', $add);
                        
						$ubal['user_id'] = $acc;
						$ubal['bal'] = '-'.$game;
						$ubal['debit_for'] = $game_name[0]->game_name.' - ' .$gametype.' <br><br> '.$gamename.' digit ' . $key;
						$ubal['status'] = 0;
						$bal_id = $this->User->add('balance', $ubal);

				// 		$this->session->set_flashdata('message', '<span class="text-success" >Game Bid Set Successfully.</span>');
						
						$dbset = [
                                    'id' => $conf,
                                    'bal_id' => $bal_id,
                                    'digit' => $key,
                                    'point' => $game
                                ];
                        array_push($deliveryData, $dbset);
					}
				}else{
				    $this->session->set_flashdata('message', '<span class="text-danger" >Bid Amount Big Not Accept.</span>');
				}
			}
			
		}


		if($gamename == "red family jodi"){

			$data = $this->input->post('redfamilyjodi');
			$point = $this->input->post('point');
			$bel = $this->User->sumbal($acc);
			if($point <= $bel){
			// print_r($data);
					$add['user_id'] = $acc;
					$add['game_id'] = $gameid;
					$add['gametype'] = $gametype;
					$add['dob'] = $dob;
					$add['gamename'] = $gamename;
					$add['game_no'] = $this->input->post('game_no');
					$add['multi_game_no'] = json_encode($data);
					$add['game_val'] = $point;
					$conf = $this->User->add('play_game', $add);

                    $tot = $point * 4;
					$ubal['user_id'] = $acc;
					$ubal['bal'] = '-'.$tot;
					$ubal['debit_for'] = $game_name[0]->game_name.' - ' .$gametype.' <br><br> '.$gamename.' digit ' . $this->input->post('game_no');
					$ubal['status'] = 0;
						$bal_id = $this->User->add('balance', $ubal);

				// 	$this->session->set_flashdata('message', '<span class="text-success" >Game Bid Set Successfully.</span>');
					
					$dbset = [
                                    'id' => $conf,
                                    'bal_id' => $bal_id,
                                    'digit' => $this->input->post('game_no'),
                                    'point' => $tot
                            ];
                    array_push($deliveryData, $dbset);
                    
			}else{
				    $this->session->set_flashdata('message', '<span class="text-danger" >Bid Amount Big Not Accept.</span>');
				}
			
		}
		
        $this->session->set_userdata('deliverdata', $deliveryData);
		
		redirect($_SERVER['HTTP_REFERER']);

	 }

	 
}

<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Main extends CI_Model {

  function getlist($table){
		$this->db->order_by('id', 'desc');
		$q = $this->db->get($table);
		return $q->result();
  }

	function get_count($table){
		$q = $this->db->get($table)->num_rows();
		return $q;
	}

	function get_count_date($table, $col){
		date_default_timezone_set('Asia/Calcutta');
		$cur_date = date('Y-m-d');
		$this->db->where($col, $cur_date);
		$q = $this->db->get($table)->num_rows();
		return $q;
	}

  	function addblancebyadmin(){
		$this->db->order_by('id', 'desc');
		$this->db->where('add_by', 'Added by admin');
		$q = $this->db->get('balance');
		return $q->result();
	}

	function sumbal($id) {
		$this->db->select_sum('bal');
		$this->db->where("user_id",$id);
		$this->db->from("balance");
		$query = $this->db->get();
		return $query->row()->bal;
		
	}

	public function upddata($table, $id, $data) {

		$this->db->where('id', $id);
		$this->db->update($table, $data);
	
		return true;
	}

	public function upddatapage($table, $data) {
		$this->db->where('id', 1);
		$this->db->update($table, $data);
		return true;
	}

	function did_delete_row($table, $id){
		$this -> db -> where('id', $id);
		$this -> db -> delete($table);
	}

  function login($m, $p){
    // Select record
	$this->db->where("mobile",$m);
	$this->db->where("password",$p);
	$this->db->where("active", '1');
    $p = $this->db->get("admin");
	return $p->result();
  }

  function add($table, $data){
    // Select record
    $data = $this->db->insert($table, $data);
		if($data){
			return true;
		}else{
    		return false;
		}
  }

  
  function getBycolumntable($table, $column, $id){
		$this->db->order_by('id', 'desc');
		$this->db->where($column,$id);
		$q = $this->db->get($table);
		return $q->result();
	}

  function likebyname($column){
			$this->db->like('number', $column);
			$q = $this->db->get('game_number');
			return $q->result();
	}
	// $this->db->where_not_in('gamename', 'half sangam');
 		// $this->db->where_not_in('gamename', 'full sangam');
	function bidhistorygame($table, $column, $id){
		$this->db->order_by('id', 'desc');
		$this->db->where($column,$id);
 		$this->db->where_not_in('gamename', 'family jodi');
 		$this->db->where_not_in('gamename', 'red jodi');
 		$this->db->where_not_in('gamename', 'red family jodi');
 		
		$q = $this->db->get($table);
		return $q->result();
	}

	function jodigamehistory($table, $column, $id){
		$this->db->order_by('id', 'desc');
		$this->db->where($column,$id);
 		$this->db->like('gamename', 'jodi');
 		
		$q = $this->db->get($table);
		return $q->result();
	}

	function gettwocoulmnwhere($table, $dob, $id){
		$this->db->order_by('id', 'desc');
		$this->db->where('dob',$dob);
		$this->db->where('game_id',$id);
		$q = $this->db->get($table);
		return $q->result();
	}

	function getwinnerlistopen($dob, $id, $ops){
		$this->db->order_by('id', 'desc');
		$this->db->where('set', 'not_set');
		$this->db->where('gametype', 'open');
		$this->db->where('dob',$dob);
		$this->db->where('game_no',$ops);
		$this->db->where('game_id',$id);
		$q = $this->db->get('play_game');
		return $q->result();
	}

	function getwinnerlistclose($dob, $id, $ops){
		$this->db->order_by('id', 'desc');
		$this->db->where('set', 'not_set');
		$this->db->where('gametype', 'close');
		$this->db->where('dob',$dob);
		$this->db->where('game_no',$ops);
		$this->db->where('game_id',$id);
		$q = $this->db->get('play_game');
		return $q->result();
	}

	function getwinnerlistmultipdata($dob, $id){
		$this->db->order_by('id', 'desc');
		$this->db->where('set', 'not_set');
		$this->db->where('gametype', 'close');
		$this->db->where('dob',$dob);
		$this->db->where('game_id',$id);
		$q = $this->db->get('play_game');
		return $q->result();
	}

	function getwinnerlistmultipopen($dob, $id){
		$this->db->order_by('id', 'desc');
		$this->db->where('set', 'not_set');
		$this->db->where('gametype', 'open');
		$this->db->where('dob',$dob);
		$this->db->where('game_id',$id);
		$q = $this->db->get('play_game');
		return $q->result();
	}

	function lastresultinfo($table){
		$this->db->order_by('id', 'desc');
		$this->db->limit('1');
		$q = $this->db->get($table);
		return $q->result();
	}


  function getByid($table, $id){
		$this->db->where("id",$id);
    	$q = $this->db->get($table);
    	return $q->result();
  }

}

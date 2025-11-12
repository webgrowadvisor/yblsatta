<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class User extends CI_Model {

  function getlist($table){
	// $this->db->order_by('id', 'desc');
    $q = $this->db->get($table);
    return $q->result();
  }

	function sumbal($id) {
		$this->db->select_sum('bal');
		$this->db->where("user_id",$id);
		$this->db->where("status", 1);
		$this->db->from("balance");
		$query = $this->db->get();
		return $query->row()->bal;
		
	}

	public function upddata($table, $id, $data) {

		$this->db->where('id', $id);
		$this->db->update($table, $data);
	
		return true;
	}

  function login($m, $p){
    // Select record
	$this->db->where("mobile",$m);
	$this->db->where("password",$p);
	$this->db->where("status", '1');
    $p = $this->db->get("user");
	return $p->result();
  }

  function add($table, $data){
    // Select record
    $data = $this->db->insert($table, $data);
    return $this->db->insert_id();
// 		if($data){
// 			return true;
// 		}else{
//     	return false;
// 		}
  }

  function getresultforindex($date, $id){
		$this->db->order_by('id', 'desc');
		$this->db->where('date',$date);
		$this->db->where('game_id',$id);
		$q = $this->db->get('result');
		return $q->result();
	}
	
	function deletewithtable($table, $id){
		$this->db->where('id',$id);
		$q = $this->db->delete($table);
		return $q;
	}
    
    
    function rolhero($id){
		$this->db->where('id',$id);
		$q = $this->db->delete('play_game');
		return $q;
	}
	
  
  function getBycolumntable($table, $column, $id){
		$this->db->order_by('id', 'desc');
		$this->db->where($column,$id);
			$q = $this->db->get($table);
			return $q->result();
	}

	function gettimeofgame($id){
		$this->db->where('id',$id);
		$q = $this->db->get('game_list');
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


  function getByid($table, $id){
		$this->db->where("id",$id);
    	$q = $this->db->get($table);
    	return $q->result();
  }

}

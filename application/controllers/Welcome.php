<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
		$this->load->view('first');
	}

	public function login()
	{
		$this->load->view('login');
	}

	public function loginaccess()
	{
		// echo "Hello World";
		$mobile = $this->input->post('username');
		$password = $this->input->post('password');

		$get = $this->User->login($mobile, $password);
		if($get){
			$id =  $get[0]->id;
			$name =  $get[0]->name;
			$mobile =  $get[0]->mobile;
			$this->session->set_userdata('id', $id);
			$this->session->set_userdata('name', $name);
			$this->session->set_userdata('mobile', $mobile);
			echo "User Valied";
		}else{
			echo "User Not Valied";
		}
	}

	public function register()
	{
		$this->load->view('register');
	}


	public function useradd()
	{
		// echo "Hello World";
		$mobile = $this->input->post('phone');
		$num = $this->User->getBycolumntable('user', 'mobile', $mobile);

		if(count($num) == 0){
			$data['name'] = $this->input->post('username');
			$data['mobile'] = $mobile;
			$data['password'] = $this->input->post('registerPassword');

			$add = $this->User->add('user', $data);
			if($add == true){
				echo "Add Successfully!";
			}else{
				echo "Not Add Successfully!";
			}
		}else{
			echo "Mobile Number Already Exits !";
		}
	}

	public function admin()
	{
		$this->load->view('admin/index');
	}

	public function adminaccess()
	{
		// echo "Hello World";
		$mobile = $this->input->post('username');
		$password = $this->input->post('password');

		$get = $this->Main->login($mobile, $password);
		if($get){
			$mobile =  $get[0]->mobile;
			$email =  $get[0]->email;
			$type =  $get[0]->type;
			$active =  $get[0]->active;
			$this->session->set_userdata('admin', $mobile);
			$this->session->set_userdata('type', $type);
			$this->session->set_userdata('active', $active);
			$this->session->set_userdata('email', $email);
			echo "Admin Valied";
		}else{
			echo "Admin Not Valied";
		}
	}


	public function forgetpassword()
	{
		$this->load->view('forget-password');
	}
}

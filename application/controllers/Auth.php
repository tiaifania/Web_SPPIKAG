<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('session');
		$this->load->database();
		$this->load->model('M_user');
	}

	public function index() {
		redirect('auth/login');
	}

	public function login() {
		// Jika sudah login, langsung arahkan ke beranda
		if ($this->session->userdata('logged_in')) {
			redirect('app/index');
		}

		$data['title'] = 'Login';
		$this->load->view('login', $data);
	}

	public function proses_login() {
		$username = trim($this->input->post('username'));
		$password = $this->input->post('password');

		if (empty($username) || empty($password)) {
			$this->session->set_flashdata('error', 'Username dan Password wajib diisi.');
			redirect('auth/login');
		}

		$user = $this->M_user->authenticate($username, $password);
		if ($user) {
			$this->session->set_userdata('logged_in', TRUE);
			$this->session->set_userdata('user_id', $user['id_user']);
			$this->session->set_userdata('username', $user['username']);
			redirect('app/index');
		} else {
			$this->session->set_flashdata('error', 'Username atau Password salah!');
			redirect('auth/login');
		}
	}

	public function logout() {
		$this->session->unset_userdata('logged_in');
		$this->session->unset_userdata('username');
		$this->session->sess_destroy();
		redirect('auth/login');
	}
}

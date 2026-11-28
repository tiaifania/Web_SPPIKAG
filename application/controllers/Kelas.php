<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelas extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('session');

		// Proteksi sesi: Jika belum login, arahkan ke Auth/login
		if (!$this->session->userdata('logged_in')) {
			redirect('auth/login');
		}

		$this->load->database();
		$this->load->model('M_kelas');
		$this->load->model('M_dosenpengampu');
		$this->load->model('M_detailriwayatjadwal');
	}

	public function index()
	{
		$data['title'] = 'Data Kelas/Kelompok Belajar';
		$data['active_menu'] = 'data_kelas';
		$data['columns'] = ['Kode Kelas', 'Kapasitas'];
		$db_data = $this->M_kelas->get_all();
		$formatted_data = [];
		foreach ($db_data as $row) {
			$formatted_data[] = [
				'id' => $row['id_grupBelajar'],
				'data' => [
					$row['kode_grupBelajar'],
					$row['kapasitas_grupBelajar']
				],
				'raw' => $row
			];
		}
		$data['data_list'] = $formatted_data;
		$data['form_fields'] = [
			['name' => 'kode_grupBelajar', 'label' => 'Kode Kelas', 'type' => 'text', 'required' => true],
			['name' => 'kapasitas_grupBelajar', 'label' => 'Kapasitas', 'type' => 'number', 'required' => true]
		];
		$data['submit_url'] = site_url('kelas/tambah');
		$data['edit_url'] = site_url('kelas/ubah');
		$data['delete_url'] = site_url('kelas/hapus');
		$this->load->view('layout/header', $data);
		$this->load->view('layout/sidebar', $data);
		$this->load->view('data_template', $data);
		$this->load->view('layout/footer');
	}

	public function tambah() {
		$kode = trim($this->input->post('kode_grupBelajar'));
		if ($this->M_kelas->check_duplicate($kode)) {
			echo json_encode(['status' => 'error', 'message' => 'Kode Kelas/Kelompok Belajar "' . $kode . '" sudah ada! Data tidak dapat disimpan.']);
			return;
		}
		$data = [
			'kode_grupBelajar' => $kode,
			'kapasitas_grupBelajar' => $this->input->post('kapasitas_grupBelajar')
		];
		$this->M_kelas->insert($data);
		echo json_encode(['status' => 'success']);
	}

	public function ubah() {
		$id = $this->input->post('id');
		$force = $this->input->post('force');
		$kode = trim($this->input->post('kode_grupBelajar'));

		if ($this->M_kelas->check_duplicate($kode, $id)) {
			echo json_encode(['status' => 'error', 'message' => 'Kode Kelas/Kelompok Belajar "' . $kode . '" sudah digunakan oleh data lain! Data tidak dapat disimpan.']);
			return;
		}

		$data = [
			'kode_grupBelajar' => $kode,
			'kapasitas_grupBelajar' => $this->input->post('kapasitas_grupBelajar')
		];
		
		$used = $this->M_dosenpengampu->get_where(['kode_Grup' => $id]);
		if (!empty($used) && $force == '0') {
			echo json_encode(['status' => 'warning', 'message' => 'Data Kelas ini sedang digunakan di tabel lain (Jadwal). Lanjutkan ubah data? Data pada Jadwal akan ikut menyesuaikan secara otomatis.']);
			return;
		}
		
		$this->M_kelas->update($id, $data);
		echo json_encode(['status' => 'success']);
	}

	public function hapus() {
		$id = $this->input->post('id');
		$used_in_schedule = $this->M_detailriwayatjadwal->get_where(['kode_Grup' => $id]);
		if (!empty($used_in_schedule)) {
			echo json_encode(['status' => 'error', 'message' => 'Data Kelas tidak dapat dihapus karena sedang digunakan di tabel lain (Jadwal).']);
			return;
		}
		$this->M_dosenpengampu->delete_where(['kode_Grup' => $id]);
		$this->M_kelas->delete($id);
		echo json_encode(['status' => 'success']);
	}
}

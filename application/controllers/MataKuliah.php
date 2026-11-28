<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MataKuliah extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('session');

		// Proteksi sesi: Jika belum login, arahkan ke Auth/login
		if (!$this->session->userdata('logged_in')) {
			redirect('auth/login');
		}

		$this->load->database();
		$this->load->model('M_matakuliah');
		$this->load->model('M_jeniskegiatan');
		$this->load->model('M_dosenpengampu');
		$this->load->model('M_detailriwayatjadwal');
	}

	public function index()
	{
		$data['title'] = 'Data Mata Kuliah';
		$data['active_menu'] = 'data_mata_kuliah';
		$data['columns'] = ['Kode Mata Kuliah', 'Nama', 'Jenis', 'SKS'];
		$db_data = $this->M_matakuliah->get_all();
		$jenis_options = [];
		$jenis_map = [];
		foreach ($this->M_jeniskegiatan->get_all() as $jk) {
			$jenis_options[] = ['value' => $jk['id_jenisKegiatan'], 'label' => $jk['nama_jenisKegiatan']];
			$jenis_map[$jk['id_jenisKegiatan']] = $jk['nama_jenisKegiatan'];
		}

		$formatted_data = [];
		foreach ($db_data as $row) {
			$jenis = isset($jenis_map[$row['jenis_mataKuliah']]) ? $jenis_map[$row['jenis_mataKuliah']] : '-';
			$formatted_data[] = [
				'id' => $row['id_mataKuliah'],
				'data' => [
					$row['kode_mataKuliah'],
					$row['nama_mataKuliah'],
					$jenis,
					$row['sks_mataKuliah']
				],
				'raw' => $row
			];
		}
		$data['data_list'] = $formatted_data;
		$data['form_fields'] = [
			['name' => 'kode_mataKuliah', 'label' => 'Kode Mata Kuliah', 'type' => 'text', 'required' => true],
			['name' => 'nama_mataKuliah', 'label' => 'Nama Mata Kuliah', 'type' => 'text', 'required' => true],
			['name' => 'jenis_mataKuliah', 'label' => 'Jenis', 'type' => 'select', 'options' => $jenis_options, 'required' => true],
			['name' => 'sks_mataKuliah', 'label' => 'SKS', 'type' => 'number', 'required' => true]
		];
		$data['submit_url'] = site_url('matakuliah/tambah');
		$data['edit_url'] = site_url('matakuliah/ubah');
		$data['delete_url'] = site_url('matakuliah/hapus');
		$this->load->view('layout/header', $data);
		$this->load->view('layout/sidebar', $data);
		$this->load->view('data_template', $data);
		$this->load->view('layout/footer');
	}

	public function tambah() {
		$kode = trim($this->input->post('kode_mataKuliah'));
		if ($this->M_matakuliah->check_duplicate($kode)) {
			echo json_encode(['status' => 'error', 'message' => 'Kode Mata Kuliah "' . $kode . '" sudah ada! Data tidak dapat disimpan.']);
			return;
		}
		$data = [
			'kode_mataKuliah' => $kode,
			'nama_mataKuliah' => $this->input->post('nama_mataKuliah'),
			'jenis_mataKuliah' => $this->input->post('jenis_mataKuliah'),
			'sks_mataKuliah' => $this->input->post('sks_mataKuliah')
		];
		$this->M_matakuliah->insert($data);
		echo json_encode(['status' => 'success']);
	}

	public function ubah() {
		$id = $this->input->post('id');
		$force = $this->input->post('force');
		$kode = trim($this->input->post('kode_mataKuliah'));

		if ($this->M_matakuliah->check_duplicate($kode, $id)) {
			echo json_encode(['status' => 'error', 'message' => 'Kode Mata Kuliah "' . $kode . '" sudah digunakan oleh data lain! Data tidak dapat disimpan.']);
			return;
		}

		$data = [
			'kode_mataKuliah' => $kode,
			'nama_mataKuliah' => $this->input->post('nama_mataKuliah'),
			'jenis_mataKuliah' => $this->input->post('jenis_mataKuliah'),
			'sks_mataKuliah' => $this->input->post('sks_mataKuliah')
		];
		
		$used = $this->M_dosenpengampu->get_where(['kode_mataKuliah' => $id]);
		if (!empty($used) && $force == '0') {
			echo json_encode(['status' => 'warning', 'message' => 'Data Mata Kuliah ini sedang digunakan di tabel lain (Jadwal). Lanjutkan ubah data? Data pada Jadwal akan ikut menyesuaikan secara otomatis.']);
			return;
		}
		
		$this->M_matakuliah->update($id, $data);
		echo json_encode(['status' => 'success']);
	}

	public function hapus() {
		$id = $this->input->post('id');
		$used_in_schedule = $this->M_detailriwayatjadwal->get_where(['kode_mataKuliah' => $id]);
		if (!empty($used_in_schedule)) {
			echo json_encode(['status' => 'error', 'message' => 'Data Mata Kuliah tidak dapat dihapus karena sedang digunakan di tabel lain (Jadwal).']);
			return;
		}
		$this->M_dosenpengampu->delete_where(['kode_mataKuliah' => $id]);
		$this->M_matakuliah->delete($id);
		echo json_encode(['status' => 'success']);
	}
}

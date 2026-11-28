<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DosenPengampu extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('session');

		// Proteksi sesi: Jika belum login, arahkan ke Auth/login
		if (!$this->session->userdata('logged_in')) {
			redirect('auth/login');
		}

		$this->load->database();
		$this->load->model('M_dosenpengampu');
		$this->load->model('M_dosen');
		$this->load->model('M_matakuliah');
		$this->load->model('M_kelas');
	}

	public function index()
	{
		$data['title'] = 'Data Dosen Pengampu';
		$data['active_menu'] = 'data_dosen_pengampu';
		$data['columns'] = ['Dosen', 'Mata Kuliah', 'Grup/Kelas', 'SKS', 'Jenis Semester'];
		$db_data = $this->M_dosenpengampu->get_all();
		
		$dosen_options = [];
		$dosen_map = [];
		foreach ($this->M_dosen->get_all() as $d) {
			$dosen_options[] = ['value' => $d['id_dosen'], 'label' => $d['kode_dosen'] . ' - ' . $d['nama_dosen']];
			$dosen_map[$d['id_dosen']] = $d['kode_dosen'] . ' - ' . $d['nama_dosen'];
		}
		
		$mk_options = [];
		$mk_map = [];
		$mk_sks = [];
		foreach ($this->M_matakuliah->get_all() as $mk) {
			$mk_options[] = ['value' => $mk['id_mataKuliah'], 'label' => $mk['kode_mataKuliah'] . ' - ' . $mk['nama_mataKuliah']];
			$mk_map[$mk['id_mataKuliah']] = $mk['kode_mataKuliah'] . ' - ' . $mk['nama_mataKuliah'];
			$mk_sks[$mk['id_mataKuliah']] = $mk['sks_mataKuliah'];
		}

		$kelas_options = [];
		$kelas_map = [];
		foreach ($this->M_kelas->get_all() as $k) {
			$kelas_options[] = ['value' => $k['id_grupBelajar'], 'label' => 'Kelas ' . $k['kode_grupBelajar']];
			$kelas_map[$k['id_grupBelajar']] = 'Kelas ' . $k['kode_grupBelajar'];
		}

		$formatted_data = [];
		foreach ($db_data as $row) {
			$nama_dosen = isset($dosen_map[$row['kode_dosen']]) ? $dosen_map[$row['kode_dosen']] : $row['kode_dosen'];
			$nama_mk = isset($mk_map[$row['kode_mataKuliah']]) ? $mk_map[$row['kode_mataKuliah']] : $row['kode_mataKuliah'];
			$nama_kelas = isset($kelas_map[$row['kode_Grup']]) ? $kelas_map[$row['kode_Grup']] : $row['kode_Grup'];
			$sks_mk = isset($mk_sks[$row['kode_mataKuliah']]) ? $mk_sks[$row['kode_mataKuliah']] : '-';
			$semester_mk = isset($row['jenis_semester']) ? $row['jenis_semester'] : '-';
			
			$formatted_data[] = [
				'id' => $row['id_dosenPengampu'],
				'data' => [
					$nama_dosen,
					$nama_mk,
					$nama_kelas,
					$sks_mk,
					$semester_mk
				],
				'raw' => $row
			];
		}
		$data['data_list'] = $formatted_data;
		$data['form_fields'] = [
			['name' => 'kode_dosen', 'label' => 'Dosen', 'type' => 'searchable-select', 'options' => $dosen_options, 'required' => true],
			['name' => 'kode_mataKuliah', 'label' => 'Mata Kuliah', 'type' => 'searchable-select', 'options' => $mk_options, 'required' => true],
			['name' => 'kode_Grup', 'label' => 'Grup/Kelas', 'type' => 'searchable-select', 'options' => $kelas_options, 'required' => true],
			['name' => 'jenis_semester', 'label' => 'Jenis Semester', 'type' => 'select', 'options' => [
				['value' => 'Ganjil', 'label' => 'Ganjil'],
				['value' => 'Genap', 'label' => 'Genap']
			], 'required' => true]
		];
		$data['submit_url'] = site_url('dosenpengampu/tambah');
		$data['edit_url'] = site_url('dosenpengampu/ubah');
		$data['delete_url'] = site_url('dosenpengampu/hapus');
		$this->load->view('layout/header', $data);
		$this->load->view('layout/sidebar', $data);
		$this->load->view('data_template', $data);
		$this->load->view('layout/footer');
	}

	public function tambah() {
		$kode_dosen = $this->input->post('kode_dosen');
		$kode_mataKuliah = $this->input->post('kode_mataKuliah');
		$kode_Grup = $this->input->post('kode_Grup');
		$jenis_semester = $this->input->post('jenis_semester');

		if (empty($kode_dosen) || empty($kode_mataKuliah) || empty($kode_Grup) || empty($jenis_semester)) {
			echo json_encode(['status' => 'error', 'message' => 'Semua kolom (Dosen, Mata Kuliah, Grup/Kelas, dan Jenis Semester) wajib diisi!']);
			return;
		}

		$existing = $this->M_dosenpengampu->get_where([
			'kode_mataKuliah' => $kode_mataKuliah,
			'kode_Grup' => $kode_Grup,
			'jenis_semester' => $jenis_semester
		]);

		if (!empty($existing)) {
			echo json_encode(['status' => 'error', 'message' => 'Kombinasi Mata Kuliah, Grup/Kelas, dan Jenis Semester ini sudah ada di database!']);
			return;
		}

		$data = [
			'kode_dosen' => $kode_dosen,
			'kode_mataKuliah' => $kode_mataKuliah,
			'kode_Grup' => $kode_Grup,
			'jenis_semester' => $jenis_semester
		];
		$this->M_dosenpengampu->insert($data);
		echo json_encode(['status' => 'success']);
	}

	public function ubah() {
		$id = $this->input->post('id');
		$kode_dosen = $this->input->post('kode_dosen');
		$kode_mataKuliah = $this->input->post('kode_mataKuliah');
		$kode_Grup = $this->input->post('kode_Grup');
		$jenis_semester = $this->input->post('jenis_semester');

		if (empty($kode_dosen) || empty($kode_mataKuliah) || empty($kode_Grup) || empty($jenis_semester)) {
			echo json_encode(['status' => 'error', 'message' => 'Semua kolom (Dosen, Mata Kuliah, Grup/Kelas, dan Jenis Semester) wajib diisi!']);
			return;
		}

		$existing = $this->M_dosenpengampu->get_where([
			'kode_mataKuliah' => $kode_mataKuliah,
			'kode_Grup' => $kode_Grup,
			'jenis_semester' => $jenis_semester,
			'id_dosenPengampu !=' => $id
		]);

		if (!empty($existing)) {
			echo json_encode(['status' => 'error', 'message' => 'Kombinasi Mata Kuliah, Grup/Kelas, dan Jenis Semester ini sudah ada di database!']);
			return;
		}

		$data = [
			'kode_dosen' => $kode_dosen,
			'kode_mataKuliah' => $kode_mataKuliah,
			'kode_Grup' => $kode_Grup,
			'jenis_semester' => $jenis_semester
		];
		$this->M_dosenpengampu->update($id, $data);
		echo json_encode(['status' => 'success']);
	}

	public function hapus() {
		$id = $this->input->post('id');
		$this->M_dosenpengampu->delete($id);
		echo json_encode(['status' => 'success']);
	}
}

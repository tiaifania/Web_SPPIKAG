<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class App extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('session');

		// Proteksi sesi: Jika belum login, arahkan ke Auth/login
		if (!$this->session->userdata('logged_in')) {
			redirect('auth/login');
		}

		$this->load->database();
		$this->load->model(['M_dosen', 'M_dosenpengampu', 'M_ruang', 'M_kelas', 'M_riwayatjadwal']);
	}

	public function index()
	{
		$data['title'] = 'Beranda';
		$data['active_menu'] = 'beranda';

		// Load active schedule info
		$active_jadwal = $this->M_riwayatjadwal->get_active();
		if (!empty($active_jadwal)) {
			$data['is_jadwal_aktif'] = true;
			$data['semester_aktif_name'] = $active_jadwal['semester'] . ' ' . $active_jadwal['tahun_akademik'];
			$data['semester_aktif_info'] = 'Semester aktif saat ini: ' . $active_jadwal['semester'] . ' ' . $active_jadwal['tahun_akademik'];
		} else {
			$data['is_jadwal_aktif'] = false;
			$data['semester_aktif_name'] = 'Belum ada jadwal aktif';
			$data['semester_aktif_info'] = 'Semester aktif saat ini: Belum ada jadwal aktif (Diarsipkan)';
		}

		// Get counts from models
		$data['jumlah_dosen'] = $this->M_dosen->count_all();
		$data['jumlah_mk_ganjil'] = $this->M_dosenpengampu->count_distinct_matakuliah('Ganjil');
		$data['jumlah_mk_genap'] = $this->M_dosenpengampu->count_distinct_matakuliah('Genap');
		$data['jumlah_ruang'] = $this->M_ruang->count_all();
		$data['jumlah_kelas'] = $this->M_kelas->count_all();
		$data['jumlah_penugasan_ganjil'] = $this->M_dosenpengampu->count_penugasan('Ganjil');
		$data['jumlah_penugasan_genap'] = $this->M_dosenpengampu->count_penugasan('Genap');

		$this->load->view('layout/header', $data);
		$this->load->view('layout/sidebar', $data);
		$this->load->view('beranda', $data);
		$this->load->view('layout/footer');
	}
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('session');

		// Proteksi sesi: Jika belum login, arahkan ke Auth/login
		if (!$this->session->userdata('logged_in')) {
			redirect('auth/login');
		}

		$this->load->database();
		$this->load->model('M_dosen');
		$this->load->model('M_dosenpengampu');
		$this->load->model('M_detailriwayatjadwal');
	}

	public function index()
	{
		$data['title'] = 'Data Dosen';
		$data['active_menu'] = 'data_dosen';
		$data['columns'] = ['NIP', 'Nama', 'Jabatan', 'Total SKS Dosen'];
		$db_data = $this->M_dosen->get_all();

		// Ambil jadwal terakhir dari session untuk menghitung total SKS yang diajar tiap dosen
		$jadwal_terakhir = $this->session->userdata('jadwal_terakhir') ?: [];
		$sks_dosen = [];
		foreach ($jadwal_terakhir as $j) {
			$nama_dosen = isset($j['dosen']) ? $j['dosen'] : '';
			if (!$nama_dosen) continue;

			$sks = 0;
			if (isset($j['sks'])) {
				$sks = (int)$j['sks'];
			} else {
				// Fallback: hitung dari waktu jika tidak ada field sks (untuk kecocokan jadwal lama)
				$waktu = isset($j['waktu']) ? $j['waktu'] : '';
				$parts = explode(' - ', $waktu);
				if (count($parts) == 2) {
					$start = $parts[0];
					$end = $parts[1];
					$start_hour = (int)substr($start, 0, 2);
					$start_min = (int)substr($start, 3, 2);
					$end_hour = (int)substr($end, 0, 2);
					$end_min = (int)substr($end, 3, 2);
					$dur_min = ($end_hour * 60 + $end_min) - ($start_hour * 60 + $start_min);
					$sks = (int)round($dur_min / 50);
				}
			}

			if (!isset($sks_dosen[$nama_dosen])) {
				$sks_dosen[$nama_dosen] = 0;
			}
			$sks_dosen[$nama_dosen] += $sks;
		}

		$formatted_data = [];
		foreach ($db_data as $row) {
			$nama_dosen = $row['nama_dosen'];
			$total_sks = isset($sks_dosen[$nama_dosen]) ? $sks_dosen[$nama_dosen] : 0;
			$formatted_data[] = [
				'id' => $row['id_dosen'],
				'data' => [
					$row['kode_dosen'],
					$row['nama_dosen'],
					$row['jabatan_dosen'],
					$total_sks
				],
				'raw' => $row
			];
		}
		$data['data_list'] = $formatted_data;
		$data['form_fields'] = [
			['name' => 'kode_dosen', 'label' => 'NIP', 'type' => 'text', 'required' => true],
			['name' => 'nama_dosen', 'label' => 'Nama Dosen', 'type' => 'text', 'required' => true],
			['name' => 'jabatan_dosen', 'label' => 'Jabatan', 'type' => 'text', 'required' => true]
		];
		$data['submit_url'] = site_url('dosen/tambah');
		$data['edit_url'] = site_url('dosen/ubah');
		$data['delete_url'] = site_url('dosen/hapus');
		$this->load->view('layout/header', $data);
		$this->load->view('layout/sidebar', $data);
		$this->load->view('data_template', $data);
		$this->load->view('layout/footer');
	}

	public function tambah() {
		$kode = trim($this->input->post('kode_dosen'));
		if ($this->M_dosen->check_duplicate($kode)) {
			echo json_encode(['status' => 'error', 'message' => 'Kode Dosen "' . $kode . '" sudah ada! Data tidak dapat disimpan.']);
			return;
		}
		$data = [
			'kode_dosen' => $kode,
			'nama_dosen' => $this->input->post('nama_dosen'),
			'jabatan_dosen' => $this->input->post('jabatan_dosen')
		];
		$this->M_dosen->insert($data);
		echo json_encode(['status' => 'success']);
	}

	public function ubah() {
		$id = $this->input->post('id');
		$force = $this->input->post('force');
		$kode = trim($this->input->post('kode_dosen'));

		if ($this->M_dosen->check_duplicate($kode, $id)) {
			echo json_encode(['status' => 'error', 'message' => 'Kode Dosen "' . $kode . '" sudah digunakan oleh data lain! Data tidak dapat disimpan.']);
			return;
		}

		$data = [
			'kode_dosen' => $kode,
			'nama_dosen' => $this->input->post('nama_dosen'),
			'jabatan_dosen' => $this->input->post('jabatan_dosen')
		];
		
		$used = $this->M_dosenpengampu->get_where(['kode_dosen' => $id]);
		if (!empty($used) && $force == '0') {
			echo json_encode(['status' => 'warning', 'message' => 'Data Dosen ini sedang digunakan di tabel lain (Jadwal). Lanjutkan ubah data? Data pada Jadwal akan ikut menyesuaikan secara otomatis.']);
			return;
		}
		
		$this->M_dosen->update($id, $data);
		echo json_encode(['status' => 'success']);
	}

	public function hapus() {
		$id = $this->input->post('id');
		$used_in_schedule = $this->M_detailriwayatjadwal->get_where(['kode_dosen' => $id]);
		if (!empty($used_in_schedule)) {
			echo json_encode(['status' => 'error', 'message' => 'Data Dosen tidak dapat dihapus karena sedang digunakan di tabel lain (Jadwal).']);
			return;
		}
		$this->M_dosenpengampu->delete_where(['kode_dosen' => $id]);
		$this->M_dosen->delete($id);
		echo json_encode(['status' => 'success']);
	}
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ruang extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('session');

		// Proteksi sesi: Jika belum login, arahkan ke Auth/login
		if (!$this->session->userdata('logged_in')) {
			redirect('auth/login');
		}

		$this->load->database();
		$this->load->model('M_ruang');
		$this->load->model('M_jeniskegiatan');
		$this->load->model('M_detailriwayatjadwal');
	}

	public function index()
	{
		$data['title'] = 'Data Ruang';
		$data['active_menu'] = 'data_ruang';
		$data['columns'] = ['Kode Ruang', 'Nama', 'Jenis', 'Kapasitas', 'Jatah Hari'];
		$db_data = $this->M_ruang->get_all();
		$jenis_options = [];
		$jenis_map = [];
		foreach ($this->M_jeniskegiatan->get_all() as $jk) {
			$jenis_options[] = ['value' => $jk['id_jenisKegiatan'], 'label' => $jk['nama_jenisKegiatan']];
			$jenis_map[$jk['id_jenisKegiatan']] = $jk['nama_jenisKegiatan'];
		}

		$formatted_data = [];
		foreach ($db_data as $row) {
			$jenis = isset($jenis_map[$row['jenis_ruang']]) ? $jenis_map[$row['jenis_ruang']] : '-';
			
			$jatah = isset($row['jatah_hari']) ? json_decode($row['jatah_hari'], true) : [];
			if (is_array($jatah)) {
				if (count($jatah) === 5) {
					$jatah_str = 'Setiap Hari';
				} elseif (empty($jatah)) {
					$jatah_str = 'Tidak Ada Hari';
				} else {
					$jatah_str = implode(', ', $jatah);
				}
			} else {
				$jatah_str = '-';
			}

			$formatted_data[] = [
				'id' => $row['id_ruang'],
				'data' => [
					$row['kode_ruang'],
					$row['nama_ruang'],
					$jenis,
					$row['kapasitas_ruang'],
					$jatah_str
				],
				'raw' => $row
			];
		}
		$data['data_list'] = $formatted_data;
		$data['form_fields'] = [
			['name' => 'kode_ruang', 'label' => 'Kode Ruang', 'type' => 'text', 'required' => true],
			['name' => 'nama_ruang', 'label' => 'Nama Ruang', 'type' => 'text', 'required' => true],
			['name' => 'jenis_ruang', 'label' => 'Jenis', 'type' => 'select', 'options' => $jenis_options, 'required' => true],
			['name' => 'kapasitas_ruang', 'label' => 'Kapasitas', 'type' => 'number', 'required' => true],
			['name' => 'jatah_hari', 'label' => 'Jatah Hari', 'type' => 'checkbox-group', 'options' => [
				['value' => 'Senin', 'label' => 'Senin'],
				['value' => 'Selasa', 'label' => 'Selasa'],
				['value' => 'Rabu', 'label' => 'Rabu'],
				['value' => 'Kamis', 'label' => 'Kamis'],
				['value' => 'Jumat', 'label' => 'Jumat']
			], 'required' => false]
		];
		$data['submit_url'] = site_url('ruang/tambah');
		$data['edit_url'] = site_url('ruang/ubah');
		$data['delete_url'] = site_url('ruang/hapus');
		$this->load->view('layout/header', $data);
		$this->load->view('layout/sidebar', $data);
		$this->load->view('data_template', $data);
		$this->load->view('layout/footer');
	}

	public function tambah() {
		$kode = trim($this->input->post('kode_ruang'));
		if ($this->M_ruang->check_duplicate($kode)) {
			echo json_encode(['status' => 'error', 'message' => 'Kode Ruang "' . $kode . '" sudah ada! Data tidak dapat disimpan.']);
			return;
		}
		$jatah_hari = $this->input->post('jatah_hari');
		$data = [
			'kode_ruang' => $kode,
			'nama_ruang' => $this->input->post('nama_ruang'),
			'jenis_ruang' => $this->input->post('jenis_ruang'),
			'kapasitas_ruang' => $this->input->post('kapasitas_ruang'),
			'jatah_hari' => json_encode($jatah_hari ?: [])
		];
		$this->M_ruang->insert($data);
		echo json_encode(['status' => 'success']);
	}

	public function ubah() {
		$id = $this->input->post('id');
		$kode = trim($this->input->post('kode_ruang'));
		if ($this->M_ruang->check_duplicate($kode, $id)) {
			echo json_encode(['status' => 'error', 'message' => 'Kode Ruang "' . $kode . '" sudah digunakan oleh data lain! Data tidak dapat disimpan.']);
			return;
		}
		$jatah_hari = $this->input->post('jatah_hari');
		$data = [
			'kode_ruang' => $kode,
			'nama_ruang' => $this->input->post('nama_ruang'),
			'jenis_ruang' => $this->input->post('jenis_ruang'),
			'kapasitas_ruang' => $this->input->post('kapasitas_ruang'),
			'jatah_hari' => json_encode($jatah_hari ?: [])
		];
		$this->M_ruang->update($id, $data);
		echo json_encode(['status' => 'success']);
	}

	public function hapus() {
		$id = $this->input->post('id');
		$used_in_schedule = $this->M_detailriwayatjadwal->get_where(['kode_ruangan' => $id]);
		if (!empty($used_in_schedule)) {
			echo json_encode(['status' => 'error', 'message' => 'Data Ruangan tidak dapat dihapus karena sedang digunakan di tabel lain (Jadwal).']);
			return;
		}
		$this->M_ruang->delete($id);
		echo json_encode(['status' => 'success']);
	}
}

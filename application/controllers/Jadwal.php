<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('session');

		// Proteksi sesi: Jika belum login, arahkan ke Auth/login
		if (!$this->session->userdata('logged_in')) {
			redirect('auth/login');
		}

		$this->load->database();
		$this->load->model('M_riwayatjadwal');
		$this->load->model('M_detailriwayatjadwal');
		$this->load->model('M_dosen');
		$this->load->model('M_matakuliah');
		$this->load->model('M_kelas');
		$this->load->model('M_ruang');
		$this->load->model('M_dosenpengampu');
	}

	public function index()
	{
		$data['title'] = 'Jadwal Kuliah';
		$data['active_menu'] = 'jadwal_kuliah';

		$active_riwayat = $this->M_riwayatjadwal->get_active();
		$jadwal = [];
		$id_riwayat = null;
		$tahun_akademik = null;
		$semester = null;
		$is_empty_state = true;

		if (!empty($active_riwayat)) {
			$is_empty_state = false;
			$id_riwayat = $active_riwayat['id_riwayatJadwal'];
			$tahun_akademik = $active_riwayat['tahun_akademik'];
			$semester = $active_riwayat['semester'];
			$details = $this->M_detailriwayatjadwal->get_by_riwayat_id($id_riwayat);

			foreach ($details as $row) {
				$waktu = substr($row['jam_mulai'], 0, 5) . ' - ' . substr($row['jam_selesai'], 0, 5);
				$jadwal[] = [
					'id_detail' => $row['id_detailRiwayatJadwal'],
					'hari' => $row['hari'],
					'waktu' => $waktu,
					'mata_kuliah' => $row['nama_mataKuliah'],
					'kelompok' => $row['kode_grupBelajar'],
					'dosen' => $row['nama_dosen'],
					'ruang' => $row['nama_ruang'],
					'sks' => $row['sks_mataKuliah'],
					'raw' => [
						'id_detail' => $row['id_detailRiwayatJadwal'],
						'kode_mataKuliah' => $row['kode_mataKuliah'],
						'kode_dosen' => $row['kode_dosen'],
						'kode_Grup' => $row['kode_Grup'],
						'kode_ruangan' => $row['kode_ruangan'],
						'hari' => $row['hari'],
						'jam_mulai' => substr($row['jam_mulai'], 0, 5)
					]
				];
			}

			// Sinkronisasi session jadwal_terakhir agar halaman Dosen tetap sinkron dalam penghitungan SKS
			$session_jadwal = [];
			foreach ($jadwal as $j) {
				$session_jadwal[] = [
					'hari' => $j['hari'],
					'waktu' => $j['waktu'],
					'mata_kuliah' => $j['mata_kuliah'],
					'kelompok' => $j['kelompok'],
					'dosen' => $j['dosen'],
					'ruang' => $j['ruang'],
					'sks' => $j['sks']
				];
			}
			$this->session->set_userdata('jadwal_terakhir', $session_jadwal);
		} else {
			$this->session->unset_userdata('jadwal_terakhir');
		}

		$data['id_riwayat'] = $id_riwayat;
		$data['tahun_akademik'] = $tahun_akademik;
		$data['semester'] = $semester;
		$data['jadwal_terakhir'] = $jadwal;
		$data['is_empty_state'] = $is_empty_state;

		$dosen_options = [];
		foreach ($this->M_dosen->get_all() as $d) {
			$dosen_options[] = ['value' => $d['id_dosen'], 'label' => $d['kode_dosen'] . ' - ' . $d['nama_dosen']];
		}
		$data['dosen_options'] = $dosen_options;
		
		$mk_options = [];
		$mks = $this->M_matakuliah->get_active_by_semester($semester);
		foreach ($mks as $mk) {
			$mk_options[] = ['value' => $mk['id_mataKuliah'], 'label' => $mk['kode_mataKuliah'] . ' - ' . $mk['nama_mataKuliah']];
		}
		$data['mk_options'] = $mk_options;

		$kelas_options = [];
		foreach ($this->M_kelas->get_all() as $k) {
			$kelas_options[] = ['value' => $k['id_grupBelajar'], 'label' => 'Kelas ' . $k['kode_grupBelajar']];
		}
		$data['kelas_options'] = $kelas_options;

		$ruang_options = [];
		foreach ($this->M_ruang->get_all() as $r) {
			$ruang_options[] = ['value' => $r['id_ruang'], 'label' => $r['nama_ruang']];
		}
		$data['ruang_options'] = $ruang_options;

		// Fetch dosen pengampu options for the active semester
		$dp_rows = $this->M_dosenpengampu->get_options_by_semester($semester);

		$dosen_pengampu_options = [];
		foreach ($dp_rows as $row) {
			$dosen_pengampu_options[] = [
				'value' => $row['id_dosenPengampu'],
				'label' => "{$row['kode_mataKuliah']} - {$row['nama_mataKuliah']} ({$row['kode_dosen']} - {$row['nama_dosen']}) [Kelas {$row['kode_grupBelajar']}]"
			];
		}
		$data['dosen_pengampu_options'] = $dosen_pengampu_options;

		$this->load->view('layout/header', $data);
		$this->load->view('layout/sidebar', $data);
		$this->load->view('jadwal_kuliah', $data);
		$this->load->view('layout/footer');
	}

	public function generate()
	{
		$data['title'] = 'Generate Jadwal';
		$data['active_menu'] = 'generate_jadwal';
		
		// Load ga_lib — initialize() hanya dijalankan saat GET request.
		// Saat POST generate, initialize() dipanggil di dalam blok try dengan
		// $jenis_semester dari input user (menghindari double query database).
		$this->load->library('ga_lib');
		if (!$this->input->post('generate')) {
			$jenis_semester_val = $this->session->userdata('jenis_semester_sementara') ?: 'Ganjil';
			$this->ga_lib->initialize($jenis_semester_val);
		}

		// Ambil parameter dari input POST, jika tidak ada cari di session, jika tidak ada gunakan default
		$jenis_semester = $this->input->post('jenis_semester') ?: ($this->session->userdata('jenis_semester_sementara') ?: 'Ganjil');
		$tahun_akademis = $this->input->post('tahun_akademis') ?: ($this->session->userdata('tahun_akademis_sementara') ?: '2024/2025');
		$pop_size = $this->input->post('pop_size') !== NULL ? (int)$this->input->post('pop_size') : ($this->session->userdata('pop_size_sementara') !== NULL ? (int)$this->session->userdata('pop_size_sementara') : 150);
		$max_gen = $this->input->post('max_gen') !== NULL ? (int)$this->input->post('max_gen') : ($this->session->userdata('max_gen_sementara') !== NULL ? (int)$this->session->userdata('max_gen_sementara') : 50);
		$crossover_rate = $this->input->post('crossover_rate') !== NULL ? (float)$this->input->post('crossover_rate') : ($this->session->userdata('crossover_rate_sementara') !== NULL ? (float)$this->session->userdata('crossover_rate_sementara') : 0.8);
		$mutation_rate = $this->input->post('mutation_rate') !== NULL ? (float)$this->input->post('mutation_rate') : ($this->session->userdata('mutation_rate_sementara') !== NULL ? (float)$this->session->userdata('mutation_rate_sementara') : 0.1);

		if ($this->input->post('generate')) {
			$pop_size_raw = $this->input->post('pop_size');
			$max_gen_raw = $this->input->post('max_gen');
			$crossover_raw = $this->input->post('crossover_rate');
			$mutation_raw = $this->input->post('mutation_rate');
			$tahun_raw = $this->input->post('tahun_akademis');
			$jenis_raw = $this->input->post('jenis_semester');

			if ($pop_size_raw === NULL || trim((string)$pop_size_raw) === '' ||
				$max_gen_raw === NULL || trim((string)$max_gen_raw) === '' ||
				$crossover_raw === NULL || trim((string)$crossover_raw) === '' ||
				$mutation_raw === NULL || trim((string)$mutation_raw) === '' ||
				$tahun_raw === NULL || trim((string)$tahun_raw) === '' ||
				$jenis_raw === NULL || trim((string)$jenis_raw) === '') {
				$this->session->set_flashdata('error', 'Semua field parameter generate jadwal wajib diisi!');
				redirect('jadwal/generate');
				return;
			}

			if (!is_numeric($pop_size_raw) || !is_numeric($max_gen_raw) || !is_numeric($crossover_raw) || !is_numeric($mutation_raw) || (int)$pop_size_raw <= 0 || (int)$max_gen_raw <= 0) {
				$this->session->set_flashdata('error', 'Nilai parameter harus berupa angka yang valid (Jumlah Populasi & Generasi > 0)!');
				redirect('jadwal/generate');
				return;
			}

			try {
				@set_time_limit(300);
				@ini_set('memory_limit', '512M');
				$this->ga_lib->initialize($jenis_semester);
				
				$start_time = microtime(true);
				$result = $this->ga_lib->generate($pop_size, $max_gen, $crossover_rate, $mutation_rate);
				$end_time = microtime(true);
				$waktu_generate = round($end_time - $start_time, 2);

				$candidates = isset($result['candidates']) ? $result['candidates'] : [];

				$data['candidates'] = $candidates;
				$data['hasil_ga'] = $result['hasil'];
				$data['fitness'] = $result['fitness'];
				$data['iterasi'] = $result['iterasi'];
				$data['waktu_generate'] = $waktu_generate;
				$data['detail_pelanggaran'] = isset($result['conflicts']) ? $result['conflicts'] : [];
				$data['detail_soft_violations'] = isset($result['soft_violations']) ? $result['soft_violations'] : [];
				$data['pelanggaran_jenis_ruang'] = isset($result['mismatch_ruang_count']) ? $result['mismatch_ruang_count'] : 0;
				$data['pelanggaran_jatah_ruang'] = isset($result['luar_jatah_count']) ? $result['luar_jatah_count'] : 0;
				$data['fitness_history'] = isset($result['fitness_history']) ? $result['fitness_history'] : [];
			} catch (Throwable $e) {
				log_message('error', 'Generate Jadwal Error: ' . $e->getMessage());
				$this->session->set_flashdata('error', 'Terjadi kesalahan saat memproses generate jadwal: ' . $e->getMessage());
				redirect('jadwal/generate');
				return;
			}

			// Simpan ke session sementara
			$this->session->set_userdata('candidates_sementara', $candidates);
			$this->session->set_userdata('jadwal_sementara', $data['hasil_ga']);
			$this->session->set_userdata('fitness_sementara', $data['fitness']);
			$this->session->set_userdata('tahun_akademis_sementara', $tahun_akademis);
			$this->session->set_userdata('jenis_semester_sementara', $jenis_semester);
			$this->session->set_userdata('iterasi_sementara', $result['iterasi']);
			$this->session->set_userdata('waktu_generate_sementara', $waktu_generate);
			$this->session->set_userdata('detail_pelanggaran_sementara', $data['detail_pelanggaran']);
			$this->session->set_userdata('detail_soft_violations_sementara', $data['detail_soft_violations']);
			$this->session->set_userdata('pelanggaran_jenis_ruang_sementara', $data['pelanggaran_jenis_ruang']);
			$this->session->set_userdata('pelanggaran_jatah_ruang_sementara', $data['pelanggaran_jatah_ruang']);
			$this->session->set_userdata('fitness_history_sementara', $data['fitness_history']);
			$this->session->set_userdata('pop_size_sementara', $pop_size);
			$this->session->set_userdata('max_gen_sementara', $max_gen);
			$this->session->set_userdata('crossover_rate_sementara', $crossover_rate);
			$this->session->set_userdata('mutation_rate_sementara', $mutation_rate);

			if (isset($candidates[0]['raw_details'])) {
				$this->session->set_userdata('raw_details_sementara', $candidates[0]['raw_details']);
			}
		} else {
			if ($this->session->userdata('jadwal_sementara')) {
				$data['candidates'] = $this->session->userdata('candidates_sementara') ?: [];
				$data['hasil_ga'] = $this->session->userdata('jadwal_sementara');
				$data['fitness'] = $this->session->userdata('fitness_sementara');
				$data['iterasi'] = $this->session->userdata('iterasi_sementara') ?: 0;
				$data['waktu_generate'] = $this->session->userdata('waktu_generate_sementara');
				$data['detail_pelanggaran'] = $this->session->userdata('detail_pelanggaran_sementara') ?: [];
				$data['detail_soft_violations'] = $this->session->userdata('detail_soft_violations_sementara') ?: [];
				$data['pelanggaran_jenis_ruang'] = $this->session->userdata('pelanggaran_jenis_ruang_sementara') ?: 0;
				$data['pelanggaran_jatah_ruang'] = $this->session->userdata('pelanggaran_jatah_ruang_sementara') ?: 0;
				$data['fitness_history'] = $this->session->userdata('fitness_history_sementara') ?: [];
			}
		}

		// Kirim nilai parameter ke view agar tidak hilang
		$data['jenis_semester'] = $jenis_semester;
		$data['tahun_akademis'] = $tahun_akademis;
		$data['pop_size'] = $pop_size;
		$data['max_gen'] = $max_gen;
		$data['crossover_rate'] = $crossover_rate;
		$data['mutation_rate'] = $mutation_rate;

		$this->load->view('layout/header', $data);
		$this->load->view('layout/sidebar', $data);
		$this->load->view('generate_jadwal', $data);
		$this->load->view('layout/footer');
	}

	public function ajax_check_beban_dosen()
	{
		$semester = $this->input->get('semester') ?: 'Ganjil';
		
		$beban_dosen = $this->M_dosen->get_beban_dosen($semester);

		$semua_terpenuhi = true;
		$kurang_count = 0;
		
		foreach ($beban_dosen as &$d) {
			$d['total_sks'] = (int)$d['total_sks'];
			$d['terpenuhi'] = ($d['total_sks'] >= 12);
			if (!$d['terpenuhi']) {
				$semua_terpenuhi = false;
				$kurang_count++;
			}
		}

		echo json_encode([
			'status' => 'success',
			'semester' => $semester,
			'semua_terpenuhi' => $semua_terpenuhi,
			'total_dosen' => count($beban_dosen),
			'dosen_kurang_sks' => $kurang_count,
			'data' => $beban_dosen
		]);
	}

	public function simpan()
	{
		$candidate_index = $this->input->post('candidate_index') !== NULL ? (int)$this->input->post('candidate_index') : ($this->input->get('candidate_index') !== NULL ? (int)$this->input->get('candidate_index') : 0);

		$candidates = $this->session->userdata('candidates_sementara');
		$tahun_akademik = $this->session->userdata('tahun_akademis_sementara') ?: '2024/2025';
		$semester = $this->session->userdata('jenis_semester_sementara') ?: 'Ganjil';

		if (!empty($candidates) && isset($candidates[$candidate_index])) {
			$chosen = $candidates[$candidate_index];
			$hasil = $chosen['hasil'];
			$fitness = $chosen['fitness'];
			$raw_details = $chosen['raw_details'];
		} else {
			$hasil = $this->session->userdata('jadwal_sementara');
			$fitness = $this->session->userdata('fitness_sementara');
			$raw_details = $this->session->userdata('raw_details_sementara');
		}

		if ($hasil) {
			$this->session->set_userdata('jadwal_terakhir', $hasil);

			$id_riwayat = $this->M_riwayatjadwal->insert([
				'tahun_akademik'    => $tahun_akademik,
				'semester'          => $semester,
				'tanggal_pembuatan' => date('Y-m-d H:i:s'),
				'fitness'           => $fitness
			]);

			if ($id_riwayat && !empty($raw_details)) {
				foreach ($raw_details as $detail) {
					$detail['id_riwayatJadwal'] = $id_riwayat;
					$this->M_detailriwayatjadwal->insert($detail);
				}
			}
			$this->session->set_flashdata('success', 'Jadwal Opsi ' . ($candidate_index + 1) . ' berhasil disimpan dan diaktifkan!');
		}
		redirect('jadwal');
	}

	public function arsipkan()
	{
		$this->M_riwayatjadwal->archive_active();
		$this->session->unset_userdata('jadwal_terakhir');
		$this->session->set_flashdata('success', 'Jadwal kuliah berhasil diarsipkan.');
		redirect('jadwal');
	}

	public function riwayat()
	{
		$data['title'] = 'Riwayat Jadwal';
		$data['active_menu'] = 'riwayat_jadwal';

		$data['riwayat'] = $this->M_riwayatjadwal->get_all();

		$this->load->view('layout/header', $data);
		$this->load->view('layout/sidebar', $data);
		$this->load->view('riwayat_jadwal', $data);
		$this->load->view('layout/footer');
	}

	public function detail($id)
	{
		$riwayat = $this->M_riwayatjadwal->get_by_id($id);
		if (!$riwayat) {
			show_404();
		}

		$details = $this->M_detailriwayatjadwal->get_by_riwayat_id($id);

		$jadwal = [];
		foreach ($details as $row) {
			$waktu = substr($row['jam_mulai'], 0, 5) . ' - ' . substr($row['jam_selesai'], 0, 5);
			$jadwal[] = [
				'hari' => $row['hari'],
				'waktu' => $waktu,
				'mata_kuliah' => $row['nama_mataKuliah'],
				'kelompok' => $row['kode_grupBelajar'],
				'dosen' => $row['nama_dosen'],
				'ruang' => $row['nama_ruang'],
				'sks' => $row['sks_mataKuliah']
			];
		}

		$data['title'] = 'Detail Riwayat Jadwal';
		$data['active_menu'] = 'riwayat_jadwal';
		$data['riwayat'] = $riwayat;
		$data['jadwal_terakhir'] = $jadwal;

		$this->load->view('layout/header', $data);
		$this->load->view('layout/sidebar', $data);
		$this->load->view('detail_riwayat', $data);
		$this->load->view('layout/footer');
	}

	public function hapus_riwayat($id)
	{
		// Hapus detail terlebih dahulu
		$this->M_detailriwayatjadwal->delete_by_riwayat_id($id);

		// Hapus riwayat utama
		$this->M_riwayatjadwal->delete($id);

		$this->session->set_flashdata('success', 'Riwayat jadwal berhasil dihapus selamanya.');
		redirect('jadwal/riwayat');
	}

	public function tambah_detail() {
		$id_riwayat = $this->input->post('id_riwayat');
		if (!$id_riwayat) {
			echo json_encode(['status' => 'error', 'message' => 'Jadwal belum disimpan di database. Silakan generate dan simpan terlebih dahulu.']);
			return;
		}

		$id_dosenPengampu = $this->input->post('id_dosenPengampu');
		if (!$id_dosenPengampu) {
			echo json_encode(['status' => 'error', 'message' => 'Pilihan Dosen Pengampu tidak valid.']);
			return;
		}

		// Retrieve details from dosenpengampu table
		$dp = $this->M_dosenpengampu->get_by_id($id_dosenPengampu);
		if (!$dp) {
			echo json_encode(['status' => 'error', 'message' => 'Data Dosen Pengampu tidak ditemukan.']);
			return;
		}
		$kode_mataKuliah = $dp['kode_mataKuliah'];
		$kode_dosen = $dp['kode_dosen'];
		$kode_Grup = $dp['kode_Grup'];
		$kode_ruangan = $this->input->post('kode_ruangan');
		$hari = $this->input->post('hari');
		$jam_mulai = $this->input->post('jam_mulai');

		$mk = $this->M_matakuliah->get_by_id($kode_mataKuliah);
		$sks = isset($mk['sks_mataKuliah']) ? (int)$mk['sks_mataKuliah'] : 2;

		$slot_starts = ['07:00','07:50','08:40','09:30','10:20','11:10','13:00','13:50','14:40','15:30','16:20','17:10'];
		$slot_ends = [
			'07:00' => '07:50', '07:50' => '08:40', '08:40' => '09:30', '09:30' => '10:20',
			'10:20' => '11:10', '11:10' => '12:00', '13:00' => '13:50', '13:50' => '14:40',
			'14:40' => '15:30', '15:30' => '16:20', '16:20' => '17:10', '17:10' => '18:00'
		];

		$start_idx = array_search($jam_mulai, $slot_starts);
		if ($start_idx !== false) {
			$end_idx = $start_idx + $sks - 1;
			if ($end_idx >= count($slot_starts)) {
				$end_idx = count($slot_starts) - 1;
			}
			$jam_selesai = $slot_ends[$slot_starts[$end_idx]] . ':00';
		} else {
			$jam_selesai = '08:00:00';
		}

		// Pengecekan batas istirahat siang (12:00 - 13:00) dan akhir perkuliahan (18:00)
		if ($start_idx === false) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Jam mulai tidak valid.'
			]);
			return;
		}

		if ($start_idx < 6 && $start_idx + $sks > 6) {
			echo json_encode([
				'status' => 'error',
				'message' => "Mata kuliah dengan {$sks} SKS tidak dapat ditempatkan di jam {$jam_mulai} karena akan melewati waktu istirahat siang (12:00 - 13:00)."
			]);
			return;
		}

		if ($start_idx + $sks > 12) {
			echo json_encode([
				'status' => 'error',
				'message' => "Mata kuliah dengan {$sks} SKS tidak dapat ditempatkan di jam {$jam_mulai} karena akan melewati batas akhir perkuliahan harian (18:00)."
			]);
			return;
		}
		// Validasi Semester Mata Kuliah
		$riwayat_query = $this->M_riwayatjadwal->get_by_id($id_riwayat);
		$riwayat_semester = isset($riwayat_query['semester']) ? $riwayat_query['semester'] : null;

		if ($riwayat_semester && isset($dp['jenis_semester'])) {
			$mk_semester = $dp['jenis_semester'];

			if ($mk_semester !== $riwayat_semester) {
				echo json_encode([
					'status' => 'error',
					'message' => "Mata kuliah ini berjenis semester {$mk_semester}, sedangkan jadwal ini berjenis semester {$riwayat_semester}."
				]);
				return;
			}
		}

		// Pengecekan Overlap Tabrakan Jadwal
		$new_jam_mulai = $jam_mulai . ':00';
		
		$conflicts = $this->M_detailriwayatjadwal->get_conflicts(
			$id_riwayat,
			$hari,
			$kode_dosen,
			$kode_Grup,
			$kode_ruangan,
			$new_jam_mulai,
			$jam_selesai
		);

		if (!empty($conflicts)) {
			$conflict_messages = [];
			foreach ($conflicts as $c) {
				if ($c['kode_dosen'] == $kode_dosen) {
					$conflict_messages[] = "Dosen {$c['nama_dosen']} sudah memiliki jadwal mengajar '{$c['nama_mataKuliah']}' pada hari {$c['hari']} jam " . substr($c['jam_mulai'], 0, 5) . "-" . substr($c['jam_selesai'], 0, 5) . " di Ruang {$c['nama_ruang']}.";
				}
				if ($c['kode_Grup'] == $kode_Grup) {
					$conflict_messages[] = "Kelas {$c['kode_grupBelajar']} sudah memiliki jadwal kuliah '{$c['nama_mataKuliah']}' pada hari {$c['hari']} jam " . substr($c['jam_mulai'], 0, 5) . "-" . substr($c['jam_selesai'], 0, 5) . ".";
				}
				if ($c['kode_ruangan'] == $kode_ruangan) {
					$conflict_messages[] = "Ruangan {$c['nama_ruang']} sudah digunakan oleh Kelas {$c['kode_grupBelajar']} untuk mata kuliah '{$c['nama_mataKuliah']}' pada hari {$c['hari']} jam " . substr($c['jam_mulai'], 0, 5) . "-" . substr($c['jam_selesai'], 0, 5) . ".";
				}
			}
			echo json_encode([
				'status' => 'error',
				'message' => 'Terjadi tabrakan jadwal:<br>' . implode('<br>', array_unique($conflict_messages))
			]);
			return;
		}

		$data = [
			'id_riwayatJadwal' => $id_riwayat,
			'kode_mataKuliah'  => $kode_mataKuliah,
			'kode_dosen'       => $kode_dosen,
			'kode_Grup'        => $kode_Grup,
			'kode_ruangan'     => $kode_ruangan,
			'hari'             => $hari,
			'jam_mulai'        => $jam_mulai . ':00',
			'jam_selesai'      => $jam_selesai
		];

		$this->M_detailriwayatjadwal->insert($data);

		echo json_encode(['status' => 'success']);
	}

	public function ubah_detail() {
		$id_detail = $this->input->post('id_detail');
		if (!$id_detail) {
			echo json_encode(['status' => 'error', 'message' => 'ID detail tidak valid.']);
			return;
		}

		// Dapatkan id_riwayatJadwal dari data detail yang lama
		$existing = $this->M_detailriwayatjadwal->get_by_id($id_detail);
		if (!$existing) {
			echo json_encode(['status' => 'error', 'message' => 'Detail jadwal tidak ditemukan.']);
			return;
		}
		$id_riwayat = $existing['id_riwayatJadwal'];

		// Enforce course, dosen, and grup from existing DB data
		$kode_mataKuliah = $existing['kode_mataKuliah'];
		$kode_dosen = $existing['kode_dosen'];
		$kode_Grup = $existing['kode_Grup'];

		$kode_ruangan = $this->input->post('kode_ruangan');
		$hari = $this->input->post('hari');
		$jam_mulai = $this->input->post('jam_mulai');

		$mk = $this->M_matakuliah->get_by_id($kode_mataKuliah);
		$sks = isset($mk['sks_mataKuliah']) ? (int)$mk['sks_mataKuliah'] : 2;

		$slot_starts = ['07:00','07:50','08:40','09:30','10:20','11:10','13:00','13:50','14:40','15:30','16:20','17:10'];
		$slot_ends = [
			'07:00' => '07:50', '07:50' => '08:40', '08:40' => '09:30', '09:30' => '10:20',
			'10:20' => '11:10', '11:10' => '12:00', '13:00' => '13:50', '13:50' => '14:40',
			'14:40' => '15:30', '15:30' => '16:20', '16:20' => '17:10', '17:10' => '18:00'
		];

		$start_idx = array_search($jam_mulai, $slot_starts);
		if ($start_idx !== false) {
			$end_idx = $start_idx + $sks - 1;
			if ($end_idx >= count($slot_starts)) {
				$end_idx = count($slot_starts) - 1;
			}
			$jam_selesai = $slot_ends[$slot_starts[$end_idx]] . ':00';
		} else {
			$jam_selesai = '08:00:00';
		}

		// Pengecekan batas istirahat siang (12:00 - 13:00) dan akhir perkuliahan (18:00)
		if ($start_idx === false) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Jam mulai tidak valid.'
			]);
			return;
		}

		if ($start_idx < 6 && $start_idx + $sks > 6) {
			echo json_encode([
				'status' => 'error',
				'message' => "Mata kuliah dengan {$sks} SKS tidak dapat ditempatkan di jam {$jam_mulai} karena akan melewati waktu istirahat siang (12:00 - 13:00)."
			]);
			return;
		}

		if ($start_idx + $sks > 12) {
			echo json_encode([
				'status' => 'error',
				'message' => "Mata kuliah dengan {$sks} SKS tidak dapat ditempatkan di jam {$jam_mulai} karena akan melewati batas akhir perkuliahan harian (18:00)."
			]);
			return;
		}

		// Validasi Semester Mata Kuliah
		$riwayat_query = $this->M_riwayatjadwal->get_by_id($id_riwayat);
		$riwayat_semester = isset($riwayat_query['semester']) ? $riwayat_query['semester'] : null;

		if ($riwayat_semester) {
			$dp_query = $this->M_dosenpengampu->get_by_relations($kode_mataKuliah, $kode_dosen, $kode_Grup);
			$dp_semester = isset($dp_query['jenis_semester']) ? $dp_query['jenis_semester'] : null;

			if ($dp_semester && $dp_semester !== $riwayat_semester) {
				echo json_encode([
					'status' => 'error',
					'message' => "Mata kuliah ini berjenis semester {$dp_semester}, sedangkan jadwal ini berjenis semester {$riwayat_semester}."
				]);
				return;
			}
		}

		// Pengecekan Overlap Tabrakan Jadwal
		$new_jam_mulai = $jam_mulai . ':00';
		
		$conflicts = $this->M_detailriwayatjadwal->get_conflicts(
			$id_riwayat,
			$hari,
			$kode_dosen,
			$kode_Grup,
			$kode_ruangan,
			$new_jam_mulai,
			$jam_selesai,
			$id_detail
		);

		if (!empty($conflicts)) {
			$conflict_messages = [];
			foreach ($conflicts as $c) {
				if ($c['kode_dosen'] == $kode_dosen) {
					$conflict_messages[] = "Dosen {$c['nama_dosen']} sudah memiliki jadwal mengajar '{$c['nama_mataKuliah']}' pada hari {$c['hari']} jam " . substr($c['jam_mulai'], 0, 5) . "-" . substr($c['jam_selesai'], 0, 5) . " di Ruang {$c['nama_ruang']}.";
				}
				if ($c['kode_Grup'] == $kode_Grup) {
					$conflict_messages[] = "Kelas {$c['kode_grupBelajar']} sudah memiliki jadwal kuliah '{$c['nama_mataKuliah']}' pada hari {$c['hari']} jam " . substr($c['jam_mulai'], 0, 5) . "-" . substr($c['jam_selesai'], 0, 5) . ".";
				}
				if ($c['kode_ruangan'] == $kode_ruangan) {
					$conflict_messages[] = "Ruangan {$c['nama_ruang']} sudah digunakan oleh Kelas {$c['kode_grupBelajar']} untuk mata kuliah '{$c['nama_mataKuliah']}' pada hari {$c['hari']} jam " . substr($c['jam_mulai'], 0, 5) . "-" . substr($c['jam_selesai'], 0, 5) . ".";
				}
			}
			echo json_encode([
				'status' => 'error',
				'message' => 'Terjadi tabrakan jadwal:<br>' . implode('<br>', array_unique($conflict_messages))
			]);
			return;
		}

		$data = [
			'kode_mataKuliah' => $kode_mataKuliah,
			'kode_dosen'      => $kode_dosen,
			'kode_Grup'       => $kode_Grup,
			'kode_ruangan'    => $kode_ruangan,
			'hari'            => $hari,
			'jam_mulai'       => $jam_mulai . ':00',
			'jam_selesai'     => $jam_selesai
		];

		$this->M_detailriwayatjadwal->update($id_detail, $data);

		echo json_encode(['status' => 'success']);
	}

	public function hapus_detail() {
		$id_detail = $this->input->post('id_detail');
		if (!$id_detail) {
			echo json_encode(['status' => 'error', 'message' => 'ID detail tidak valid.']);
			return;
		}

		$this->M_detailriwayatjadwal->delete($id_detail);

		echo json_encode(['status' => 'success']);
	}

	private function sort_raw_details(&$details) {
		$hari_order = ['Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4, 'Jumat' => 5];
		usort($details, function($a, $b) use ($hari_order) {
			$ha = isset($hari_order[$a['hari']]) ? $hari_order[$a['hari']] : 99;
			$hb = isset($hari_order[$b['hari']]) ? $hari_order[$b['hari']] : 99;
			if ($ha !== $hb) {
				return $ha - $hb;
			}
			return strcmp($a['jam_mulai'], $b['jam_mulai']);
		});
	}

	private function rebuild_jadwal_sementara() {
		$raw = $this->session->userdata('raw_details_sementara') ?: [];

		$dosen_map = [];
		foreach ($this->M_dosen->get_all() as $d) {
			$dosen_map[$d['id_dosen']] = $d['nama_dosen'];
		}

		$mk_map = [];
		$mk_sks_map = [];
		foreach ($this->M_matakuliah->get_all() as $mk) {
			$mk_map[$mk['id_mataKuliah']] = $mk['nama_mataKuliah'];
			$mk_sks_map[$mk['id_mataKuliah']] = $mk['sks_mataKuliah'];
		}

		$kelas_map = [];
		foreach ($this->M_kelas->get_all() as $k) {
			$kelas_map[$k['id_grupBelajar']] = $k['kode_grupBelajar'];
		}

		$ruang_map = [];
		foreach ($this->M_ruang->get_all() as $r) {
			$ruang_map[$r['id_ruang']] = $r['nama_ruang'];
		}

		$jadwal = [];
		foreach ($raw as $row) {
			$waktu = substr($row['jam_mulai'], 0, 5) . ' - ' . substr($row['jam_selesai'], 0, 5);
			$id_mk = $row['kode_mataKuliah'];
			$id_dosen = $row['kode_dosen'];
			$id_grup = $row['kode_Grup'];
			$id_ruangan = $row['kode_ruangan'];

			$jadwal[] = [
				'hari' => $row['hari'],
				'waktu' => $waktu,
				'mata_kuliah' => isset($mk_map[$id_mk]) ? $mk_map[$id_mk] : '',
				'kelompok' => isset($kelas_map[$id_grup]) ? 'Kelas ' . $kelas_map[$id_grup] : '',
				'dosen' => isset($dosen_map[$id_dosen]) ? $dosen_map[$id_dosen] : '',
				'ruang' => isset($ruang_map[$id_ruangan]) ? $ruang_map[$id_ruangan] : '',
				'sks' => isset($mk_sks_map[$id_mk]) ? $mk_sks_map[$id_mk] : 2
			];
		}
		$this->session->set_userdata('jadwal_sementara', $jadwal);
	}

	public function ajax_check_bentrokan($id_riwayat)
	{
		$details = $this->M_detailriwayatjadwal->get_by_riwayat_id($id_riwayat);

		$conflicts = [];
		$num_details = count($details);

		for ($i = 0; $i < $num_details; $i++) {
			$d1 = $details[$i];
			$start1 = substr($d1['jam_mulai'], 0, 5);
			$end1 = substr($d1['jam_selesai'], 0, 5);

			for ($j = $i + 1; $j < $num_details; $j++) {
				$d2 = $details[$j];
				$start2 = substr($d2['jam_mulai'], 0, 5);
				$end2 = substr($d2['jam_selesai'], 0, 5);

				// Cek apakah di hari yang sama
				if ($d1['hari'] === $d2['hari']) {
					// Cek apakah ada irisan waktu (Overlap)
					if ($start1 < $end2 && $start2 < $end1) {
						$w1 = $start1 . ' - ' . $end1;
						$w2 = $start2 . ' - ' . $end2;

						$mk1 = $d1['nama_mataKuliah'];
						$mk2 = $d2['nama_mataKuliah'];
						$dsn1 = $d1['nama_dosen'];
						$dsn2 = $d2['nama_dosen'];
						$klp1 = $d1['kode_grupBelajar'];
						$klp2 = $d2['kode_grupBelajar'];
						$rng1 = $d1['nama_ruang'];
						$rng2 = $d2['nama_ruang'];

						// 1. Ruang Bentrok
						if ($d1['kode_ruangan'] === $d2['kode_ruangan']) {
							$conflicts[] = [
								'type' => 'Ruang Bentrok',
								'description' => "Ruang <strong>$rng1</strong> digunakan bersamaan pada hari <strong>" . $d1['hari'] . "</strong>:<br>" .
												 "- Pukul <strong>$w1</strong>: \"$mk1\" ($klp1)<br>" .
												 "- Pukul <strong>$w2</strong>: \"$mk2\" ($klp2)"
							];
						}

						// 2. Dosen Bentrok
						if ($d1['kode_dosen'] === $d2['kode_dosen']) {
							$conflicts[] = [
								'type' => 'Dosen Bentrok',
								'description' => "Dosen <strong>$dsn1</strong> mengajar pada waktu bersamaan pada hari <strong>" . $d1['hari'] . "</strong>:<br>" .
												 "- Pukul <strong>$w1</strong> di Ruang $rng1: \"$mk1\" ($klp1)<br>" .
												 "- Pukul <strong>$w2</strong> di Ruang $rng2: \"$mk2\" ($klp2)"
							];
						}

						// 3. Kelas Bentrok
						if ($d1['kode_Grup'] === $d2['kode_Grup']) {
							$conflicts[] = [
								'type' => 'Kelas Bentrok',
								'description' => "Kelas <strong>$klp1</strong> memiliki jadwal kuliah bersamaan pada hari <strong>" . $d1['hari'] . "</strong>:<br>" .
												 "- Pukul <strong>$w1</strong>: \"$mk1\" (Dosen: $dsn1, Ruang: $rng1)<br>" .
												 "- Pukul <strong>$w2</strong>: \"$mk2\" (Dosen: $dsn2, Ruang: $rng2)"
							];
						}
					}
				}
			}
		}

		echo json_encode([
			'status' => 'success',
			'total_conflicts' => count($conflicts),
			'conflicts' => $conflicts
		]);
	}

	public function ajax_get_available_slots()
	{
		$id_riwayat = $this->input->post('id_riwayat') ?: $this->input->get('id_riwayat');
		$id_dosenPengampu = $this->input->post('id_dosenPengampu') ?: $this->input->get('id_dosenPengampu');
		$id_detail = $this->input->post('id_detail') ?: $this->input->get('id_detail');

		$kode_mataKuliah = null;
		$kode_dosen = null;
		$kode_Grup = null;
		$exclude_id = null;

		if ($id_detail) {
			$existing = $this->M_detailriwayatjadwal->get_by_id($id_detail);
			if (!$existing) {
				echo json_encode(['status' => 'error', 'message' => 'Detail jadwal tidak ditemukan.']);
				return;
			}
			$id_riwayat = $existing['id_riwayatJadwal'];
			$kode_mataKuliah = $existing['kode_mataKuliah'];
			$kode_dosen = $existing['kode_dosen'];
			$kode_Grup = $existing['kode_Grup'];
			$exclude_id = (int)$id_detail;
		} else if ($id_dosenPengampu) {
			$dp = $this->M_dosenpengampu->get_by_id($id_dosenPengampu);
			if (!$dp) {
				echo json_encode(['status' => 'error', 'message' => 'Data Dosen Pengampu tidak ditemukan.']);
				return;
			}
			$kode_mataKuliah = $dp['kode_mataKuliah'];
			$kode_dosen = $dp['kode_dosen'];
			$kode_Grup = $dp['kode_Grup'];
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Parameter tidak lengkap.']);
			return;
		}

		if (!$id_riwayat) {
			echo json_encode(['status' => 'error', 'message' => 'ID Riwayat tidak valid.']);
			return;
		}

		$mk = $this->M_matakuliah->get_by_id($kode_mataKuliah);
		$sks = isset($mk['sks_mataKuliah']) ? (int)$mk['sks_mataKuliah'] : 2;

		// Ambil seluruh detail riwayat jadwal yang ada di database untuk id_riwayat
		$existing_details = $this->M_detailriwayatjadwal->get_where(['id_riwayatJadwal' => $id_riwayat]);
		if ($exclude_id !== null) {
			$existing_details = array_filter($existing_details, function($d) use ($exclude_id) {
				return (int)$d['id_detailRiwayatJadwal'] !== $exclude_id;
			});
		}

		$all_ruang = $this->M_ruang->get_all();
		$hari_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
		$slot_starts = ['07:00','07:50','08:40','09:30','10:20','11:10','13:00','13:50','14:40','15:30','16:20','17:10'];
		$slot_ends = [
			'07:00' => '07:50', '07:50' => '08:40', '08:40' => '09:30', '09:30' => '10:20',
			'10:20' => '11:10', '11:10' => '12:00', '13:00' => '13:50', '13:50' => '14:40',
			'14:40' => '15:30', '15:30' => '16:20', '16:20' => '17:10', '17:10' => '18:00'
		];

		$available_slots = [];

		foreach ($hari_list as $h) {
			foreach ($all_ruang as $r) {
				// Cek jatah hari ruangan jika diset
				$allowed_days = [];
				if (!empty($r['jatah_hari'])) {
					$json = json_decode($r['jatah_hari'], true);
					if (is_array($json)) {
						$allowed_days = $json;
					} else {
						$allowed_days = array_map('trim', explode(',', $r['jatah_hari']));
					}
				}

				if (!empty($allowed_days) && !in_array($h, $allowed_days)) {
					continue;
				}

				foreach ($slot_starts as $start_idx => $jam_mulai) {
					// Batas jam istirahat (12:00-13:00)
					if ($start_idx < 6 && $start_idx + $sks > 6) {
						continue;
					}
					// Batas jam 18:00
					if ($start_idx + $sks > 12) {
						continue;
					}

					$end_idx = $start_idx + $sks - 1;
					$jam_selesai_time = $slot_ends[$slot_starts[$end_idx]] . ':00';
					$jam_mulai_time = $jam_mulai . ':00';

					// Cek bentrok dengan existing details
					$has_conflict = false;
					foreach ($existing_details as $e) {
						if ($e['hari'] === $h) {
							if ($e['kode_dosen'] == $kode_dosen || $e['kode_Grup'] == $kode_Grup || $e['kode_ruangan'] == $r['id_ruang']) {
								if ($e['jam_mulai'] < $jam_selesai_time && $e['jam_selesai'] > $jam_mulai_time) {
									$has_conflict = true;
									break;
								}
							}
						}
					}

					if (!$has_conflict) {
						$jam_selesai_display = substr($jam_selesai_time, 0, 5);
						$available_slots[] = [
							'hari'          => $h,
							'kode_ruangan'  => $r['id_ruang'],
							'nama_ruang'    => $r['nama_ruang'],
							'jam_mulai'     => $jam_mulai,
							'jam_selesai'   => $jam_selesai_display,
							'waktu_label'   => $jam_mulai . ' - ' . $jam_selesai_display,
							'label'         => "{$h} | {$jam_mulai} - {$jam_selesai_display} | Ruang {$r['nama_ruang']}"
						];
					}
				}
			}
		}

		echo json_encode([
			'status'          => 'success',
			'sks'             => $sks,
			'total_available' => count($available_slots),
			'slots'           => $available_slots
		]);
	}
}

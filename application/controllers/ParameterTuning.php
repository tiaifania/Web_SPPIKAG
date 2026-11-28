<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ParameterTuning extends CI_Controller {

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
        $this->load->model('M_matakuliah');
        $this->load->model('M_kelas');
        $this->load->model('M_ruang');
        $this->load->model('M_dosenpengampu');
        $this->load->library('ga_lib');
    }

    public function index()
    {
        $data['title']       = 'Parameter Tuning';
        $data['active_menu'] = 'parameter_tuning';

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('parameter_tuning', $data);
        $this->load->view('layout/footer');
    }

    /**
     * AJAX endpoint: jalankan SATU kali generate GA dengan parameter yang diberikan.
     * Frontend memanggil ini berulang kali (10x) per nilai parameter yang diuji.
     *
     * POST params:
     *   - pop_size        (int)
     *   - max_gen         (int)
     *   - crossover_rate  (float)
     *   - mutation_rate   (float)
     *   - jenis_semester  (string) 'Ganjil' | 'Genap'
     */
    public function ajax_run_test()
    {
        header('Content-Type: application/json');

        $pop_size       = (int)   $this->input->post('pop_size');
        $max_gen        = (int)   $this->input->post('max_gen');
        $crossover_rate = (float) $this->input->post('crossover_rate');
        $mutation_rate  = (float) $this->input->post('mutation_rate');
        $jenis_semester = $this->input->post('jenis_semester') ?: 'Ganjil';

        // Validasi dasar
        if ($pop_size <= 0 || $max_gen <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Parameter tidak valid.']);
            return;
        }

        try {
            @set_time_limit(600);
            @ini_set('memory_limit', '512M');

            // Inisialisasi data GA
            $this->ga_lib->initialize($jenis_semester);

            // Jalankan GA dan ukur waktu
            $start_time = microtime(true);
            $result     = $this->ga_lib->generate($pop_size, $max_gen, $crossover_rate, $mutation_rate);
            $end_time   = microtime(true);

            $waktu_ms = round(($end_time - $start_time) * 1000, 2); // dalam milidetik

            // Ambil statistik dari hasil terbaik (kandidat pertama)
            $fitness         = isset($result['fitness'])              ? (float) $result['fitness']              : 0;
            $hard_violations = isset($result['conflicts'])            ? count($result['conflicts'])             : 0;
            $soft_violations = isset($result['soft_violations'])      ? count($result['soft_violations'])       : 0;
            $iterasi         = isset($result['iterasi'])              ? (int)   $result['iterasi']              : $max_gen;

            // Hitung hard_violations dari hard_conflicts di kandidat pertama jika tersedia
            if (!empty($result['candidates']) && isset($result['candidates'][0]['hard_conflicts'])) {
                $hard_violations = (int) $result['candidates'][0]['hard_conflicts'];
            }

            // Hitung soft violations: mismatch_ruang + luar_jatah + gap penalties (dari detail soft_violations)
            $soft_count = 0;
            if (!empty($result['candidates']) && isset($result['candidates'][0]['soft_violations'])) {
                $soft_count = count($result['candidates'][0]['soft_violations']);
            }
            // Tambahkan mismatch ruang dan luar jatah dari candidates[0]
            if (!empty($result['candidates'])) {
                $c0 = $result['candidates'][0];
                $soft_count += isset($c0['mismatch_ruang_count']) ? (int)$c0['mismatch_ruang_count'] : 0;
                $soft_count += isset($c0['luar_jatah_count'])     ? (int)$c0['luar_jatah_count']     : 0;
            }

            echo json_encode([
                'status'          => 'success',
                'fitness'         => $fitness,
                'waktu_ms'        => $waktu_ms,
                'hard_violations' => $hard_violations,
                'soft_violations' => $soft_count,
                'iterasi'         => $iterasi,
            ]);

        } catch (Throwable $e) {
            log_message('error', 'ParameterTuning::ajax_run_test Error: ' . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}

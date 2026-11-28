<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gene {
    public $tugas;
    public $sks;
    public $hari;
    public $id_ruang;
    public $start_block;

    public function __construct($tugas) {
        $this->tugas = $tugas;
        $this->sks = (int)$tugas['sks'];
        $ruang = Ga_lib::getRandomRuang();
        $this->id_ruang = $ruang['id_ruang'];
        $this->hari = Ga_lib::getRandomHariForRuang($this->id_ruang);
        $this->start_block = Ga_lib::getRandomStartBlock($this->sks);
    }
}

class ScheduleChromosome {
    public $genes = [];
    public $fitness = null;
    public $hard_conflicts = null;

    public function __clone() {
        $cloned_genes = [];
        foreach ($this->genes as $gene) {
            $cloned_genes[] = clone $gene;
        }
        $this->genes = $cloned_genes;
    }

    public function __construct($penugasan_list = null, $generate_random = true) {
        if ($generate_random && $penugasan_list !== null) {
            foreach ($penugasan_list as $t) {
                $this->genes[] = new Gene($t);
            }
        }
    }

    public function get_fitness() {
        if ($this->fitness !== null) {
            return $this->fitness;
        }

        $hard_conflicts = 0;
        $soft_penalties = 0;
        $num_genes = count($this->genes);
        
        for ($i = 0; $i < $num_genes; $i++) {
            $g1 = $this->genes[$i];
            
            // Soft constraint: Room type mismatch
            if (Ga_lib::get_kebutuhan_mk($g1->tugas['id_mk']) != Ga_lib::get_jenis_ruang($g1->id_ruang)) {
                $soft_penalties += 200.0;
            }

            // Hard constraint: Use room only on its allocated days (jatah_hari)
            $jatah_hari = Ga_lib::get_jatah_hari_ruang($g1->id_ruang);
            if (!in_array($g1->hari, $jatah_hari)) {
                $hard_conflicts++;
            }
            
            for ($j = $i + 1; $j < $num_genes; $j++) {
                $g2 = $this->genes[$j];
                
                // Hard constraint: Overlap on same day
                if ($g1->hari == $g2->hari) {
                    $end1 = $g1->start_block + $g1->sks - 1;
                    $end2 = $g2->start_block + $g2->sks - 1;
                    
                    if (($g1->start_block <= $end2) && ($g2->start_block <= $end1)) { // Overlap
                        if ($g1->id_ruang == $g2->id_ruang) $hard_conflicts++;
                        if ($g1->tugas['id_dosen'] == $g2->tugas['id_dosen']) $hard_conflicts++;
                        if ($g1->tugas['id_kelompok'] == $g2->tugas['id_kelompok']) $hard_conflicts++;
                    }
                }
            }
        }

        // Hitung penalti gap untuk kelompok belajar (mahasiswa) dan dosen
        $kelompok_days = [];
        $dosen_days = [];
        $ruang_days = [];
        
        foreach ($this->genes as $g) {
            $kelompok_days[$g->hari][$g->tugas['id_kelompok']][] = [
                'start' => $g->start_block,
                'end' => $g->start_block + $g->sks
            ];
            $dosen_days[$g->hari][$g->tugas['id_dosen']][] = [
                'start' => $g->start_block,
                'end' => $g->start_block + $g->sks
            ];
            $ruang_days[$g->hari][$g->id_ruang][] = [
                'start' => $g->start_block,
                'end' => $g->start_block + $g->sks
            ];
        }

        // Penalti fragmentasi ruangan (celah 1-blok pada jadwal ruang)
        foreach ($ruang_days as $hari => $ruangs) {
            foreach ($ruangs as $id_ruang => $intervals) {
                usort($intervals, function($a, $b) {
                    return $a['start'] <=> $b['start'];
                });

                if ($intervals[0]['start'] == 1) {
                    $soft_penalties += 120.0;
                }
                if ($intervals[0]['start'] == 7) {
                    $soft_penalties += 120.0;
                }

                for ($k = 0; $k < count($intervals) - 1; $k++) {
                    $end_current = $intervals[$k]['end'];
                    $start_next = $intervals[$k+1]['start'];

                    if ($start_next > $end_current) {
                        $gap = $start_next - $end_current;

                        if ($end_current == 5 && $start_next == 6) {
                            continue;
                        }

                        if ($gap == 1) {
                            $soft_penalties += 250.0;
                        } else {
                            $soft_penalties += ($gap * $gap) * 2.0;
                        }
                    }
                }
            }
        }

        // Penalti gap kelompok belajar (sangat mengganggu bagi mahasiswa jika jeda lama)
        foreach ($kelompok_days as $hari => $kelompoks) {
            foreach ($kelompoks as $id_kelompok => $intervals) {
                if (count($intervals) <= 1) continue;
                
                // Urutkan kelas berdasarkan blok mulai
                usort($intervals, function($a, $b) {
                    return $a['start'] <=> $b['start'];
                });
                
                for ($k = 0; $k < count($intervals) - 1; $k++) {
                    $end_current = $intervals[$k]['end'];
                    $start_next = $intervals[$k+1]['start'];
                    
                    if ($start_next > $end_current) {
                        $gap = $start_next - $end_current;
                        
                        // Abaikan jeda istirahat normal (selesai jam 12:00 di blok 5, mulai jam 13:00 di blok 6)
                        if ($end_current == 5 && $start_next == 6) {
                            continue;
                        }
                        
                        // Penalti kuadratik agar gap besar sangat tidak disukai
                        $soft_penalties += ($gap * $gap) * 3.0;
                    }
                }
            }
        }

        // Penalti gap dosen
        foreach ($dosen_days as $hari => $dosens) {
            foreach ($dosens as $id_dosen => $intervals) {
                if (count($intervals) <= 1) continue;
                
                usort($intervals, function($a, $b) {
                    return $a['start'] <=> $b['start'];
                });
                
                for ($k = 0; $k < count($intervals) - 1; $k++) {
                    $end_current = $intervals[$k]['end'];
                    $start_next = $intervals[$k+1]['start'];
                    
                    if ($start_next > $end_current) {
                        $gap = $start_next - $end_current;
                        
                        if ($end_current == 5 && $start_next == 6) {
                            continue;
                        }
                        
                        $soft_penalties += ($gap * $gap) * 1.5;
                    }
                }
            }
        }

        // Penalti hari di akhir minggu untuk memadatkan jadwal ke awal minggu (Senin, Selasa, dll)
        $hari_weights = ['Senin' => 0, 'Selasa' => 1, 'Rabu' => 2, 'Kamis' => 3, 'Jumat' => 4];
        foreach ($this->genes as $g) {
            $hari_nama = $g->hari;
            $day_idx = isset($hari_weights[$hari_nama]) ? $hari_weights[$hari_nama] : 0;
            $soft_penalties += $day_idx * 15.0;
        }

        $this->hard_conflicts = $hard_conflicts;
        $this->fitness = ($hard_conflicts * 1000) + $soft_penalties;
        return $this->fitness;
    }

    private function format_waktu($start_block, $sks) {
        $start_hour = 7 + intdiv(($start_block * 50), 60);
        $start_min = ($start_block * 50) % 60;
        if ($start_block >= 6) {
            $start_hour += 1;
        }

        $end_block = $start_block + $sks;
        $end_hour = 7 + intdiv(($end_block * 50), 60);
        $end_min = ($end_block * 50) % 60;
        if ($end_block > 6) {
            $end_hour += 1;
        }

        return sprintf('%02d:%02d', $start_hour, $start_min) . ' - ' . sprintf('%02d:%02d', $end_hour, $end_min);
    }

    public function get_conflicts_details() {
        $conflicts = [];
        $num_genes = count($this->genes);
        
        for ($i = 0; $i < $num_genes; $i++) {
            $g1 = $this->genes[$i];
            
            // Hard constraint: Luar jatah hari ruang
            $jatah_hari = Ga_lib::get_jatah_hari_ruang($g1->id_ruang);
            if (!in_array($g1->hari, $jatah_hari)) {
                $mk1 = Ga_lib::get_nama(Ga_lib::$mata_kuliah, 'id_mk', $g1->tugas['id_mk'], 'nama');
                $klp1 = Ga_lib::get_nama(Ga_lib::$kelompok_belajar, 'id_kelompok', $g1->tugas['id_kelompok'], 'nama');
                $rng1 = Ga_lib::get_nama(Ga_lib::$ruang_kelas, 'id_ruang', $g1->id_ruang, 'nama');
                $jatah_str = !empty($jatah_hari) ? implode(', ', $jatah_hari) : 'Tidak ada jatah hari';

                $conflicts[] = [
                    'type' => 'Luar Jatah Hari Ruang',
                    'description' => "Mata kuliah <strong>$mk1</strong> ($klp1) pada hari <strong>$g1->hari</strong> ditempatkan di Ruang <strong>$rng1</strong> (hanya dapat digunakan pada: <strong>$jatah_str</strong>)."
                ];
            }
            
            for ($j = $i + 1; $j < $num_genes; $j++) {
                $g2 = $this->genes[$j];
                
                if ($g1->hari == $g2->hari) {
                    $end1 = $g1->start_block + $g1->sks - 1;
                    $end2 = $g2->start_block + $g2->sks - 1;
                    
                    if (($g1->start_block <= $end2) && ($g2->start_block <= $end1)) { // Overlap
                        $w1 = $this->format_waktu($g1->start_block, $g1->sks);
                        $w2 = $this->format_waktu($g2->start_block, $g2->sks);
                        
                        $mk1 = Ga_lib::get_nama(Ga_lib::$mata_kuliah, 'id_mk', $g1->tugas['id_mk'], 'nama');
                        $mk2 = Ga_lib::get_nama(Ga_lib::$mata_kuliah, 'id_mk', $g2->tugas['id_mk'], 'nama');
                        $dsn1 = Ga_lib::get_nama(Ga_lib::$dosen, 'id_dosen', $g1->tugas['id_dosen'], 'nama');
                        $dsn2 = Ga_lib::get_nama(Ga_lib::$dosen, 'id_dosen', $g2->tugas['id_dosen'], 'nama');
                        $klp1 = Ga_lib::get_nama(Ga_lib::$kelompok_belajar, 'id_kelompok', $g1->tugas['id_kelompok'], 'nama');
                        $klp2 = Ga_lib::get_nama(Ga_lib::$kelompok_belajar, 'id_kelompok', $g2->tugas['id_kelompok'], 'nama');
                        $rng1 = Ga_lib::get_nama(Ga_lib::$ruang_kelas, 'id_ruang', $g1->id_ruang, 'nama');
                        $rng2 = Ga_lib::get_nama(Ga_lib::$ruang_kelas, 'id_ruang', $g2->id_ruang, 'nama');
 
                        // Room clash
                        if ($g1->id_ruang == $g2->id_ruang) {
                            $conflicts[] = [
                                'type' => 'Ruang Bentrok',
                                'description' => "Ruang <strong>$rng1</strong> digunakan bersamaan pada hari <strong>$g1->hari</strong>:<br>" .
                                                 "- Pukul <strong>$w1</strong>: \"$mk1\" ($klp1)<br>" .
                                                 "- Pukul <strong>$w2</strong>: \"$mk2\" ($klp2)"
                            ];
                        }
                        // Lecturer clash
                        if ($g1->tugas['id_dosen'] == $g2->tugas['id_dosen']) {
                            $conflicts[] = [
                                'type' => 'Dosen Bentrok',
                                'description' => "Dosen <strong>$dsn1</strong> mengajar pada waktu bersamaan pada hari <strong>$g1->hari</strong>:<br>" .
                                                 "- Pukul <strong>$w1</strong> di Ruang $rng1: \"$mk1\" ($klp1)<br>" .
                                                 "- Pukul <strong>$w2</strong> di Ruang $rng2: \"$mk2\" ($klp2)"
                            ];
                        }
                        // Group/class clash
                        if ($g1->tugas['id_kelompok'] == $g2->tugas['id_kelompok']) {
                            $conflicts[] = [
                                'type' => 'Kelas Bentrok',
                                'description' => "Kelas <strong>$klp1</strong> memiliki jadwal kuliah bersamaan pada hari <strong>$g1->hari</strong>:<br>" .
                                                 "- Pukul <strong>$w1</strong>: \"$mk1\" (Dosen: $dsn1, Ruang: $rng1)<br>" .
                                                 "- Pukul <strong>$w2</strong>: \"$mk2\" (Dosen: $dsn2, Ruang: $rng2)"
                            ];
                        }
                    }
                }
            }
        }
        return $conflicts;
    }

    public function get_soft_violations_count() {
        $mismatch_ruang = 0;
        $luar_jatah = 0;
        foreach ($this->genes as $g) {
            // Mismatch jenis ruang
            if (Ga_lib::get_kebutuhan_mk($g->tugas['id_mk']) != Ga_lib::get_jenis_ruang($g->id_ruang)) {
                $mismatch_ruang++;
            }
            // Luar jatah hari ruang
            $jatah_hari = Ga_lib::get_jatah_hari_ruang($g->id_ruang);
            if (!in_array($g->hari, $jatah_hari)) {
                $luar_jatah++;
            }
        }
        return [
            'mismatch_ruang' => $mismatch_ruang,
            'luar_jatah' => $luar_jatah
        ];
    }

    public function get_soft_violations_details() {
        $details = [];
        foreach ($this->genes as $g) {
            // Mismatch jenis ruang
            $kebutuhan = Ga_lib::get_kebutuhan_mk($g->tugas['id_mk']);
            $jenis_ruang = Ga_lib::get_jenis_ruang($g->id_ruang);
            if ($kebutuhan != $jenis_ruang) {
                $mk_name = Ga_lib::get_nama(Ga_lib::$mata_kuliah, 'id_mk', $g->tugas['id_mk'], 'nama');
                $ruang_name = Ga_lib::get_nama(Ga_lib::$ruang_kelas, 'id_ruang', $g->id_ruang, 'nama');
                
                $details[] = [
                    'type' => 'Jenis Ruang Tidak Sesuai',
                    'description' => "Mata kuliah <strong>$mk_name</strong> (Jenis: $kebutuhan) ditempatkan di ruang <strong>$ruang_name</strong> yang berjenis <strong>$jenis_ruang</strong>."
                ];
            }
        }
        return $details;
    }
}

class Ga_lib {

    public static $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

    public static $ruang_kelas = [];
    public static $dosen = [];
    public static $mata_kuliah = [];
    public static $kelompok_belajar = [];
    public static $penugasan = [];

    public static $mk_kebutuhan_map = [];
    public static $mk_sks_map = [];
    public static $ruang_jenis_map = [];
    public static $ruang_jatah_map = [];
    public static $nama_map = [];
    public static $initialized_semester = false;

    public static function initialize($jenis_semester = null) {
        if (self::$initialized_semester === $jenis_semester && !empty(self::$penugasan)) {
            return;
        }
        self::$initialized_semester = $jenis_semester;
        $CI =& get_instance();
        $CI->load->model('M_ruang');
        $CI->load->model('M_dosen');
        $CI->load->model('M_matakuliah');
        $CI->load->model('M_kelas');
        $CI->load->model('M_dosenpengampu');

        $ruang = $CI->M_ruang->get_all();
        self::$ruang_kelas = [];
        self::$ruang_jenis_map = [];
        self::$ruang_jatah_map = [];
        foreach ($ruang as $r) {
            $jatah_hari = [];
            if (!empty($r['jatah_hari'])) {
                $decoded = json_decode($r['jatah_hari'], true);
                if (is_array($decoded)) {
                    $jatah_hari = $decoded;
                }
            }
            self::$ruang_kelas[] = [
                'id_ruang' => $r['id_ruang'],
                'nama' => $r['nama_ruang'],
                'jenis' => $r['jenis_ruang'],
                'jatah_hari' => $jatah_hari
            ];
            self::$ruang_jenis_map[$r['id_ruang']] = $r['jenis_ruang'];
            self::$ruang_jatah_map[$r['id_ruang']] = $jatah_hari;
            self::$nama_map['ruang'][$r['id_ruang']] = $r['nama_ruang'];
        }

        $dosen = $CI->M_dosen->get_all();
        self::$dosen = [];
        foreach ($dosen as $d) {
            self::$dosen[] = [
                'id_dosen' => $d['id_dosen'],
                'nama' => $d['nama_dosen']
            ];
            self::$nama_map['dosen'][$d['id_dosen']] = $d['nama_dosen'];
        }

        $mk = $CI->M_matakuliah->get_all();
        self::$mata_kuliah = [];
        self::$mk_kebutuhan_map = [];
        self::$mk_sks_map = [];
        foreach ($mk as $m) {
            self::$mata_kuliah[] = [
                'id_mk' => $m['id_mataKuliah'],
                'nama' => $m['nama_mataKuliah'],
                'sks' => $m['sks_mataKuliah'],
                'kebutuhan' => $m['jenis_mataKuliah']
            ];
            self::$mk_kebutuhan_map[$m['id_mataKuliah']] = $m['jenis_mataKuliah'];
            self::$mk_sks_map[$m['id_mataKuliah']] = $m['sks_mataKuliah'];
            self::$nama_map['mk'][$m['id_mataKuliah']] = $m['nama_mataKuliah'];
        }

        $kelas = $CI->M_kelas->get_all();
        self::$kelompok_belajar = [];
        foreach ($kelas as $k) {
            self::$kelompok_belajar[] = [
                'id_kelompok' => $k['id_grupBelajar'],
                'nama' => $k['kode_grupBelajar']
            ];
            self::$nama_map['kelompok'][$k['id_grupBelajar']] = $k['kode_grupBelajar'];
        }

        $pengampu = $CI->M_dosenpengampu->get_all();
        $mata_kuliah = $CI->M_matakuliah->get_all();
        $mk_sks_map = [];
        foreach ($mata_kuliah as $item) {
            $mk_sks_map[$item['id_mataKuliah']] = $item['sks_mataKuliah'];
        }
        self::$penugasan = [];
        foreach ($pengampu as $p) {
            // hanya masukkan penugasan yang valid
            if (!empty($p['kode_mataKuliah']) && !empty($p['kode_dosen']) && !empty($p['kode_Grup'])) {
                // Saring berdasarkan jenis semester penugasan jika ditentukan
                $course_semester = isset($p['jenis_semester']) ? $p['jenis_semester'] : null;
                if ($jenis_semester !== null && $course_semester !== null && strcasecmp($course_semester, $jenis_semester) !== 0) {
                    continue;
                }

                self::$penugasan[] = [
                    'id_tugas' => $p['id_dosenPengampu'],
                    'id_mk' => $p['kode_mataKuliah'],
                    'id_dosen' => $p['kode_dosen'],
                    'id_kelompok' => $p['kode_Grup'],
                    'sks' => isset($mk_sks_map[$p['kode_mataKuliah']]) ? $mk_sks_map[$p['kode_mataKuliah']] : 0
                ];
            }
        }
    }

    public static function get_nama($data_list, $key_id, $val_id, $key_nama) {
        $type_map = [
            'id_mk' => 'mk',
            'id_dosen' => 'dosen',
            'id_ruang' => 'ruang',
            'id_kelompok' => 'kelompok'
        ];
        if (isset($type_map[$key_id]) && isset(self::$nama_map[$type_map[$key_id]][$val_id])) {
            return self::$nama_map[$type_map[$key_id]][$val_id];
        }
        foreach ($data_list as $item) {
            if ($item[$key_id] == $val_id) return $item[$key_nama];
        }
        return $val_id;
    }

    public static function get_sks($id_mk) {
        if (isset(self::$mk_sks_map[$id_mk])) return self::$mk_sks_map[$id_mk];
        foreach (self::$mata_kuliah as $mk) {
            if ($mk['id_mk'] == $id_mk) return $mk['sks'];
        }
        return 0;
    }

    public static function get_kebutuhan_mk($id_mk) {
        if (isset(self::$mk_kebutuhan_map[$id_mk])) return self::$mk_kebutuhan_map[$id_mk];
        foreach (self::$mata_kuliah as $mk) {
            if ($mk['id_mk'] == $id_mk) return $mk['kebutuhan'];
        }
        return null;
    }

    public static function get_jenis_ruang($id_ruang) {
        if (isset(self::$ruang_jenis_map[$id_ruang])) return self::$ruang_jenis_map[$id_ruang];
        foreach (self::$ruang_kelas as $r) {
            if ($r['id_ruang'] == $id_ruang) return $r['jenis'];
        }
        return null;
    }

    public static function get_jatah_hari_ruang($id_ruang) {
        if (isset(self::$ruang_jatah_map[$id_ruang])) return self::$ruang_jatah_map[$id_ruang];
        foreach (self::$ruang_kelas as $r) {
            if ($r['id_ruang'] == $id_ruang) return isset($r['jatah_hari']) ? $r['jatah_hari'] : [];
        }
        return [];
    }

    public static function get_valid_start_blocks($sks) {
        $valid_blocks = [];
        for ($i = 0; $i < 6; $i++) {
            if ($i + $sks <= 6) {
                $valid_blocks[] = $i;
            }
        }
        for ($i = 6; $i < 12; $i++) {
            if ($i + $sks <= 12) {
                $valid_blocks[] = $i;
            }
        }
        return $valid_blocks;
    }

    public static function get_preferred_start_blocks($sks) {
        if ($sks == 2) {
            return [0, 2, 4, 6, 8, 10];
        } elseif ($sks == 3) {
            return [0, 3, 6, 9];
        } elseif ($sks == 4) {
            return [0, 2, 6, 8];
        } else {
            return self::get_valid_start_blocks($sks);
        }
    }

    public static function getRandomStartBlock($sks) {
        $valid = self::get_valid_start_blocks($sks);
        $preferred = self::get_preferred_start_blocks($sks);
        $preferred = array_values(array_intersect($preferred, $valid));
        
        // 85% kecenderungan memilih blok awal terstruktur agar tidak menciptakan celah terisolasi 1-blok
        if (!empty($preferred) && (mt_rand(1, 100) <= 85)) {
            return $preferred[array_rand($preferred)];
        }
        return $valid[array_rand($valid)];
    }

    public static function getRandomHari() {
        return self::$hari[array_rand(self::$hari)];
    }

    public static function getRandomHariForRuang($id_ruang) {
        $jatah_hari = self::get_jatah_hari_ruang($id_ruang);
        if (!empty($jatah_hari)) {
            return $jatah_hari[array_rand($jatah_hari)];
        }
        return self::getRandomHari();
    }

    public static function getRandomRuang() {
        return self::$ruang_kelas[array_rand(self::$ruang_kelas)];
    }

    public static function crossover($parent1, $parent2) {
        $child1 = new ScheduleChromosome(null, false);
        $child2 = new ScheduleChromosome(null, false);
        
        foreach ($parent1->genes as $index => $gene1) {
            $gene2 = $parent2->genes[$index];
            if (mt_rand(0, 1) === 0) {
                $child1->genes[] = clone $gene1;
                $child2->genes[] = clone $gene2;
            } else {
                $child1->genes[] = clone $gene2;
                $child2->genes[] = clone $gene1;
            }
        }
        
        return [$child1, $child2];
    }

    public static function mutate($chromosome, $mutation_rate) {
        foreach ($chromosome->genes as $gene) {
            if ((mt_rand() / mt_getrandmax()) < $mutation_rate) {
                // Mutasi mikro: hanya mengubah salah satu atribut gen secara acak
                $mutation_type = mt_rand(0, 2);
                if ($mutation_type === 0) {
                    $gene->hari = self::getRandomHariForRuang($gene->id_ruang);
                } elseif ($mutation_type === 1) {
                    $new_ruang = self::getRandomRuang()['id_ruang'];
                    $gene->id_ruang = $new_ruang;
                    $jatah = self::get_jatah_hari_ruang($new_ruang);
                    if (!empty($jatah) && !in_array($gene->hari, $jatah)) {
                        $gene->hari = $jatah[array_rand($jatah)];
                    }
                } else {
                    $gene->start_block = self::getRandomStartBlock($gene->sks);
                }
            }
        }
        // Reset fitness since it was mutated
        $chromosome->fitness = null;
        $chromosome->hard_conflicts = null;
        return $chromosome;
    }

    public static function get_chromosome_signature($chromosome) {
        if ($chromosome === null || empty($chromosome->genes)) return '';
        $parts = [];
        foreach ($chromosome->genes as $g) {
            $parts[] = $g->tugas['id_mk'] . '-' . $g->tugas['id_kelompok'] . '-' . $g->tugas['id_dosen'] . ':' . $g->hari . ':' . $g->id_ruang . ':' . $g->start_block;
        }
        return implode('|', $parts);
    }

    private function extract_raw_details($chromosome) {
        $raw_details = [];
        if ($chromosome !== null && !empty($chromosome->genes)) {
            foreach ($chromosome->genes as $g) {
                $start_hour = 7 + intdiv(($g->start_block * 50), 60);
                $start_min = ($g->start_block * 50) % 60;
                if ($g->start_block >= 6) {
                    $start_hour += 1;
                }
                $end_block = $g->start_block + $g->sks;
                $end_hour = 7 + intdiv(($end_block * 50), 60);
                $end_min = ($end_block * 50) % 60;
                if ($end_block > 6) {
                    $end_hour += 1;
                }
                $jam_mulai = sprintf('%02d:%02d:00', $start_hour, $start_min);
                $jam_selesai = sprintf('%02d:%02d:00', $end_hour, $end_min);

                $raw_details[] = [
                    'kode_mataKuliah' => $g->tugas['id_mk'],
                    'kode_dosen'      => $g->tugas['id_dosen'],
                    'kode_Grup'       => $g->tugas['id_kelompok'],
                    'kode_ruangan'    => $g->id_ruang,
                    'hari'            => $g->hari,
                    'jam_mulai'       => $jam_mulai,
                    'jam_selesai'     => $jam_selesai
                ];
            }
        }
        $hari_order = ['Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4, 'Jumat' => 5];
        usort($raw_details, function($a, $b) use ($hari_order) {
            $ha = isset($hari_order[$a['hari']]) ? $hari_order[$a['hari']] : 99;
            $hb = isset($hari_order[$b['hari']]) ? $hari_order[$b['hari']] : 99;
            if ($ha !== $hb) {
                return $ha - $hb;
            }
            return strcmp($a['jam_mulai'], $b['jam_mulai']);
        });
        return $raw_details;
    }

    private function process_candidates($chromosome_pool) {
        $unique_chromosomes = [];
        $seen = [];

        foreach ($chromosome_pool as $chr) {
            if ($chr === null || empty($chr->genes)) continue;
            $sig = self::get_chromosome_signature($chr);
            if (!isset($seen[$sig])) {
                $seen[$sig] = true;
                $unique_chromosomes[] = $chr;
            }
        }

        // Compact ALL unique candidates first, then sort by their final fitness
        $compacted_all = [];
        foreach ($unique_chromosomes as $chr) {
            $compacted = self::compact_schedule(clone $chr);
            $compacted->get_fitness(); // ensure fitness recalculated after compaction
            $compacted_all[] = $compacted;
        }

        $zero_conflict = [];
        $has_conflict = [];

        foreach ($compacted_all as $compacted) {
            if ($compacted->hard_conflicts === 0) {
                $zero_conflict[] = $compacted;
            } else {
                $has_conflict[] = $compacted;
            }
        }

        // Sort by final (post-compaction) fitness
        usort($zero_conflict, function($a, $b) {
            return $a->get_fitness() <=> $b->get_fitness();
        });

        usort($has_conflict, function($a, $b) {
            if ($a->hard_conflicts === $b->hard_conflicts) {
                return $a->get_fitness() <=> $b->get_fitness();
            }
            return $a->hard_conflicts <=> $b->hard_conflicts;
        });

        if (count($zero_conflict) >= 3) {
            $selected = array_slice($zero_conflict, 0, 3);
        } elseif (count($zero_conflict) > 0) {
            // Tampilkan hanya yang ada (1 atau 2 jadwal) jika tidak melanggar hard constraint
            $selected = $zero_conflict;
        } else {
            // Tidak ada jadwal yang tidak melanggar hard constraint -> tampilkan 3 jadwal dengan fitness terbaik
            $selected = array_slice($has_conflict, 0, 3);
        }

        $formatted_candidates = [];
        foreach ($selected as $idx => $compacted) {
            $formatted_candidates[] = [
                'fitness'              => $compacted->get_fitness(),
                'hard_conflicts'       => $compacted->hard_conflicts,
                'hasil'                => $this->parse_result($compacted),
                'conflicts'            => $compacted->get_conflicts_details(),
                'soft_violations'      => $compacted->get_soft_violations_details(),
                'mismatch_ruang_count' => $compacted->get_soft_violations_count()['mismatch_ruang'],
                'luar_jatah_count'     => $compacted->get_soft_violations_count()['luar_jatah'],
                'raw_details'          => $this->extract_raw_details($compacted)
            ];
        }

        return $formatted_candidates;
    }

    public function generate($pop_size, $max_gen, $crossover_rate, $mutation_rate) {
        if (empty(self::$penugasan) || empty(self::$ruang_kelas)) {
            return [
                'candidates' => [],
                'best_schedule' => null, 
                'iterasi' => 0,
                'fitness' => 0,
                'hasil' => [],
                'conflicts' => [],
                'soft_violations' => [],
                'mismatch_ruang_count' => 0,
                'luar_jatah_count' => 0,
                'fitness_history' => []
            ];
        }

        $population = [];
        for ($i = 0; $i < $pop_size; $i++) {
            $population[] = new ScheduleChromosome(self::$penugasan);
        }

        $hall_of_fame = [];
        $hall_of_fame_signatures = [];
        $fitness_history = [];
        $stagnant_generations = 0;
        $last_best_fitness = null;

        for ($generation = 0; $generation < $max_gen; $generation++) {
            usort($population, function($a, $b) {
                return $a->get_fitness() <=> $b->get_fitness();
            });

            $current_best_fitness = $population[0]->get_fitness();
            $fitness_history[] = $current_best_fitness;

            // Simpan top kromosom unik ke hall of fame (maksimal 15 kandidat)
            if (count($hall_of_fame) < 15) {
                for ($k = 0; $k < min(2, count($population)); $k++) {
                    $sig = self::get_chromosome_signature($population[$k]);
                    if (!isset($hall_of_fame_signatures[$sig])) {
                        $hall_of_fame_signatures[$sig] = true;
                        $hall_of_fame[] = clone $population[$k];
                        if (count($hall_of_fame) >= 15) break;
                    }
                }
            }

            // Track stagnant generations to detect local optima / premature convergence
            if ($last_best_fitness !== null && $current_best_fitness === $last_best_fitness) {
                $stagnant_generations++;
            } else {
                $stagnant_generations = 0;
                $last_best_fitness = $current_best_fitness;
            }

            // If stagnant for 5+ generations, replace the worst 30% of the population with brand new random chromosomes
            if ($stagnant_generations >= 5) {
                $replace_count = intval($pop_size * 0.3);
                for ($k = $pop_size - $replace_count; $k < $pop_size; $k++) {
                    $population[$k] = new ScheduleChromosome(self::$penugasan);
                }
                
                // Re-sort population since we introduced new individuals
                usort($population, function($a, $b) {
                    return $a->get_fitness() <=> $b->get_fitness();
                });
            }

            // Adaptive mutation rate: double the mutation rate if stuck for 5+ generations (capped at 0.5)
            $current_mutation_rate = ($stagnant_generations >= 5) ? min(0.5, $mutation_rate * 2) : $mutation_rate;

            if ($population[0]->get_fitness() === 0.0 || $population[0]->get_fitness() === 0) {
                $top_pop = array_slice($population, 0, 10);
                $pool = array_merge($hall_of_fame, $top_pop);
                $candidates = $this->process_candidates($pool);
                $first = isset($candidates[0]) ? $candidates[0] : null;

                if ($first !== null && !empty($fitness_history)) {
                    $fitness_history[count($fitness_history) - 1] = $first['fitness'];
                }

                return [
                    'candidates'           => $candidates,
                    'best_schedule'        => null, 
                    'iterasi'              => $generation + 1,
                    'fitness'              => $first ? $first['fitness'] : 0,
                    'hasil'                => $first ? $first['hasil'] : [],
                    'conflicts'            => $first ? $first['conflicts'] : [],
                    'soft_violations'      => $first ? $first['soft_violations'] : [],
                    'mismatch_ruang_count' => $first ? $first['mismatch_ruang_count'] : 0,
                    'luar_jatah_count'     => $first ? $first['luar_jatah_count'] : 0,
                    'fitness_history'      => $fitness_history
                ];
            }

            // 1. Elitism: Keep the top 2 best chromosomes, but ensure they are unique
            $new_population = [];
            $new_population[] = clone $population[0];
            
            if (count($population) > 1) {
                // If the second elite has the exact same fitness, mutate it heavily (0.3 rate) to maintain diversity
                if ($population[1]->get_fitness() === $population[0]->get_fitness()) {
                    $new_population[] = self::mutate(clone $population[1], 0.3);
                } else {
                    $new_population[] = clone $population[1];
                }
            }

            // 2. Tournament Selection
            // Choose K random individuals and select the best one (lowest fitness)
            // Reduced tournament size to 3 to decrease selection pressure and maintain diversity
            $tournament_size = 3;
            $select_parent = function() use ($population, $tournament_size) {
                $best = null;
                for ($t = 0; $t < $tournament_size; $t++) {
                    $ind = $population[array_rand($population)];
                    if ($best === null || $ind->get_fitness() < $best->get_fitness()) {
                        $best = $ind;
                    }
                }
                return $best;
            };

            // 3. Selection, Crossover, and Mutation
            while (count($new_population) < $pop_size) {
                $p1 = $select_parent();
                $p2 = $select_parent();

                if ((mt_rand() / mt_getrandmax()) < $crossover_rate) {
                    list($c1, $c2) = self::crossover($p1, $p2);
                } else {
                    $c1 = clone $p1;
                    $c2 = clone $p2;
                }

                $new_population[] = self::mutate($c1, $current_mutation_rate);
                if (count($new_population) < $pop_size) {
                    $new_population[] = self::mutate($c2, $current_mutation_rate);
                }
            }
            $population = $new_population;
        }

        usort($population, function($a, $b) {
            return $a->get_fitness() <=> $b->get_fitness();
        });

        $top_pop = array_slice($population, 0, 10);
        $pool = array_merge($hall_of_fame, $top_pop);
        $candidates = $this->process_candidates($pool);
        $first = isset($candidates[0]) ? $candidates[0] : null;

        if ($first !== null && !empty($fitness_history)) {
            $fitness_history[count($fitness_history) - 1] = $first['fitness'];
        }

        return [
            'candidates'           => $candidates,
            'best_schedule'        => null, 
            'iterasi'              => $max_gen,
            'fitness'              => $first ? $first['fitness'] : 0,
            'hasil'                => $first ? $first['hasil'] : [],
            'conflicts'            => $first ? $first['conflicts'] : [],
            'soft_violations'      => $first ? $first['soft_violations'] : [],
            'mismatch_ruang_count' => $first ? $first['mismatch_ruang_count'] : 0,
            'luar_jatah_count'     => $first ? $first['luar_jatah_count'] : 0,
            'fitness_history'      => $fitness_history
        ];
    }

    public static function compact_schedule($chromosome) {
        if ($chromosome === null || empty($chromosome->genes)) return $chromosome;

        $improved = true;
        $max_passes = 5;
        $pass = 0;

        while ($improved && $pass < $max_passes) {
            $improved = false;
            $pass++;

            foreach ($chromosome->genes as $gene) {
                $current_block = $gene->start_block;
                $sks = $gene->sks;

                for ($shift = 1; $shift <= 2; $shift++) {
                    $target_block = $current_block - $shift;
                    if ($target_block < 0) continue;

                    // Cek jika pergeseran menyeberangi waktu istirahat (blok 5 ke 6)
                    if ($current_block >= 6 && $target_block < 6) continue;

                    $valid_blocks = self::get_valid_start_blocks($sks);
                    if (!in_array($target_block, $valid_blocks)) continue;

                    $has_conflict = false;
                    $target_end = $target_block + $sks - 1;

                    foreach ($chromosome->genes as $other) {
                        if ($other === $gene) continue;
                        if ($other->hari != $gene->hari) continue;

                        $other_end = $other->start_block + $other->sks - 1;
                        if (($target_block <= $other_end) && ($other->start_block <= $target_end)) {
                            if ($other->id_ruang == $gene->id_ruang ||
                                $other->tugas['id_dosen'] == $gene->tugas['id_dosen'] ||
                                $other->tugas['id_kelompok'] == $gene->tugas['id_kelompok']) {
                                $has_conflict = true;
                                break;
                            }
                        }
                    }

                    if (!$has_conflict) {
                        $gene->start_block = $target_block;
                        $chromosome->fitness = null;
                        $chromosome->hard_conflicts = null;
                        $improved = true;
                        break;
                    }
                }
            }
        }

        $chromosome->get_fitness();
        return $chromosome;
    }

    private function parse_result($best_schedule) {
        $resultData = [];

        foreach (self::$hari as $hari) {
            $jadwal_hari_ini = array_filter($best_schedule->genes, function($g) use ($hari) {
                return $g->hari == $hari;
            });

            usort($jadwal_hari_ini, function($a, $b) {
                return $a->start_block <=> $b->start_block;
            });

            foreach ($jadwal_hari_ini as $g) {
                $start_hour = 7 + intdiv(($g->start_block * 50), 60);
                $start_min = ($g->start_block * 50) % 60;
                if ($g->start_block >= 6) {
                    $start_hour += 1; // istirahat
                }

                $end_block = $g->start_block + $g->sks;
                $end_hour = 7 + intdiv(($end_block * 50), 60);
                $end_min = ($end_block * 50) % 60;
                if ($end_block > 6) {
                    $end_hour += 1;
                }

                $waktu = sprintf('%02d:%02d', $start_hour, $start_min) . ' - ' . sprintf('%02d:%02d', $end_hour, $end_min);

                $resultData[] = [
                    'hari' => $hari,
                    'waktu' => $waktu,
                    'mata_kuliah' => self::get_nama(self::$mata_kuliah, 'id_mk', $g->tugas['id_mk'], 'nama'),
                    'dosen' => self::get_nama(self::$dosen, 'id_dosen', $g->tugas['id_dosen'], 'nama'),
                    'ruang' => self::get_nama(self::$ruang_kelas, 'id_ruang', $g->id_ruang, 'nama'),
                    'kelompok' => self::get_nama(self::$kelompok_belajar, 'id_kelompok', $g->tugas['id_kelompok'], 'nama'),
                    'sks' => $g->sks
                ];
            }
        }
        return $resultData;
    }
}

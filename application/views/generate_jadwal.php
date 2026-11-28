<main class="main-content">
    <h1 class="page-title">Generate Jadwal</h1>
    
    <?php if ($this->session->flashdata('error')): ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Peringatan',
                text: <?= json_encode($this->session->flashdata('error')) ?>,
                icon: 'warning',
                confirmButtonColor: '#6c5ce7'
            });
        } else {
            alert(<?= json_encode($this->session->flashdata('error')) ?>);
        }
    });
    </script>
    <?php endif; ?>

    <!-- Indikator Beban Mengajar Dosen (Min 12 SKS) -->
    <div id="dosen-sks-indicator-container"></div>
    
    <form method="post" action="<?= site_url('jadwal/generate') ?>" id="form-generate-jadwal">
    <div class="form-grid">
        <div class="form-group">
            <label class="form-label">Jenis Semester</label>
            <?php $sel_semester = isset($jenis_semester) ? $jenis_semester : 'Ganjil'; ?>
            <select class="form-input" name="jenis_semester" style="padding: 0.5rem; background: white; border: 1px solid #cbd5e1; border-radius: 6px; width: 100%; height: 40px;">
                <option value="Ganjil" <?= ($sel_semester == 'Ganjil') ? 'selected' : '' ?>>Ganjil</option>
                <option value="Genap" <?= ($sel_semester == 'Genap') ? 'selected' : '' ?>>Genap</option>
            </select>
        </div>
        
        <div class="form-group">
            <label class="form-label">Probabilitas Crossover</label>
            <?php $val_crossover = isset($crossover_rate) ? $crossover_rate : '0.8'; ?>
            <input type="text" class="form-input" name="crossover_rate" value="<?= htmlspecialchars($val_crossover) ?>" placeholder="Saran: 0.6 - 0.9">
        </div>
        
        <div class="form-group">
            <label class="form-label">Tahun Akademis</label>
            <?php $val_tahun = isset($tahun_akademis) ? $tahun_akademis : '2024/2025'; ?>
            <input type="text" class="form-input" name="tahun_akademis" value="<?= htmlspecialchars($val_tahun) ?>">
        </div>
        
        <div class="form-group">
            <label class="form-label">Probabilitas Mutasi</label>
            <?php $val_mutation = isset($mutation_rate) ? $mutation_rate : '0.1'; ?>
            <input type="text" class="form-input" name="mutation_rate" value="<?= htmlspecialchars($val_mutation) ?>" placeholder="Saran: 0.01 - 0.2">
        </div>
        
        <div class="form-group">
            <label class="form-label">Jumlah Populasi</label>
            <?php $val_pop = isset($pop_size) ? $pop_size : '150'; ?>
            <input type="text" class="form-input" name="pop_size" value="<?= htmlspecialchars($val_pop) ?>" placeholder="Saran: 50 - 200">
        </div>
        
        <div class="form-group">
            <label class="form-label">Jumlah Generasi</label>
            <?php $val_gen = isset($max_gen) ? $max_gen : '50'; ?>
            <input type="text" class="form-input" name="max_gen" value="<?= htmlspecialchars($val_gen) ?>" placeholder="Saran: 10 - 100">
        </div>
    </div>
    
    <button type="submit" name="generate" value="1" class="btn-primary" style="margin-bottom: 2rem;">Generate</button>
    </form>
    
    <?php if(isset($hasil_ga)): 
        $candidate_list = (!empty($candidates)) ? $candidates : [
            [
                'fitness' => $fitness,
                'hard_conflicts' => count(isset($detail_pelanggaran) ? $detail_pelanggaran : []),
                'hasil' => $hasil_ga,
                'conflicts' => isset($detail_pelanggaran) ? $detail_pelanggaran : [],
                'soft_violations' => isset($detail_soft_violations) ? $detail_soft_violations : [],
                'mismatch_ruang_count' => isset($pelanggaran_jenis_ruang) ? $pelanggaran_jenis_ruang : 0,
                'luar_jatah_count' => isset($pelanggaran_jatah_ruang) ? $pelanggaran_jatah_ruang : 0
            ]
        ];
    ?>
    <div style="margin-bottom: 1.5rem; padding: 1.25rem; background: #eef2ff; border: 1px solid #c7d2fe; border-radius: 8px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
        <div>
            <strong style="font-size: 1.1rem; color: #3730a3;"><i class="fa-solid fa-list-check"></i> Hasil Pengujian Algoritma Genetika</strong>
            <div style="margin-top: 0.25rem; font-size: 0.9rem; color: #4338ca;">
                Iterasi Tercapai: <strong><?= $iterasi ?></strong> | Waktu Eksekusi: <strong><?= isset($waktu_generate) ? $waktu_generate : '-' ?></strong> detik | Ditampilkan: <strong><?= count($candidate_list) ?> Jadwal Terbaik</strong>
            </div>
        </div>
        <div>
            <span style="display: inline-block; padding: 0.4rem 0.8rem; background: #4338ca; color: white; border-radius: 6px; font-weight: 600; font-size: 0.85rem;">
                <i class="fa-solid fa-trophy"></i> Total Candidate: <?= count($candidate_list) ?> Opsi
            </span>
        </div>
    </div>

    <!-- Grafik Perkembangan Fitness per Generasi -->
    <?php if(!empty($fitness_history)): ?>
    <div style="margin-bottom: 2rem; padding: 1.5rem; background: white; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);">
        <strong style="font-size: 1.1rem; color: #0f172a; display: block; margin-bottom: 1rem;">
            <i class="fa-solid fa-chart-line" style="color: #3b82f6;"></i> Grafik Perkembangan Fitness Terkecil Per Generasi
        </strong>
        <div style="position: relative; height: 320px; width: 100%;">
            <canvas id="fitnessChart"></canvas>
        </div>
        <small style="display: block; margin-top: 0.5rem; color: #64748b; line-height: 1.4;">
            * Grafik ini menampilkan evolusi penurunan nilai fitness terbaik populasi dari generasi ke generasi. Titik akhir grafik (Generasi ke-<?= $iterasi ?>) disinkronkan dengan nilai fitness Opsi Jadwal 1 (Rekomendasi Utama: <strong><?= number_format($candidate_list[0]['fitness'], 1) ?></strong>). Opsi 2 dan 3 merupakan variasi jadwal terbaik lainnya dari hall of fame/populasi (Nilai Fitness: <strong><?= implode(', ', array_map(function($c, $idx){ return 'Opsi ' . ($idx+1) . ': ' . number_format($c['fitness'], 1); }, $candidate_list, array_keys($candidate_list))) ?></strong>).
        </small>
    </div>
    
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    const candidateFitnessList = <?= json_encode(array_column($candidate_list, 'fitness')) ?>;
    let fitnessChart = null;

    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('fitnessChart').getContext('2d');
        const baseHistory = <?= json_encode($fitness_history) ?>;
        const labels = baseHistory.map((_, idx) => `Gen ${idx + 1}`);

        function getHistoryForOption(optIdx) {
            const historyCopy = [...baseHistory];
            if (historyCopy.length > 0 && candidateFitnessList[optIdx] !== undefined) {
                historyCopy[historyCopy.length - 1] = candidateFitnessList[optIdx];
            }
            return historyCopy;
        }

        fitnessChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nilai Fitness (Opsi 1)',
                    data: getHistoryForOption(0),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.08)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.15,
                    pointRadius: baseHistory.length > 50 ? 0 : 3,
                    pointHoverRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Generasi (Sumbu X)'
                        },
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Nilai Fitness (Sumbu Y)'
                        },
                        beginAtZero: false,
                        grid: {
                            color: '#e2e8f0'
                        }
                    }
                }
            }
        });
    });
    </script>
    <?php endif; ?>
    <!-- Navigasi Tab Pilih Opsi Jadwal Terbaik -->
    <div style="margin-bottom: 1.5rem; display: flex; gap: 0.75rem; flex-wrap: wrap;" id="candidate-tabs-container">
        <?php foreach($candidate_list as $c_idx => $cand): ?>
            <?php 
                $is_zero = ($cand['hard_conflicts'] === 0); 
                $is_best = ($c_idx === 0);
            ?>
            <button type="button" class="candidate-tab-btn <?= $is_best ? 'active' : '' ?>" data-index="<?= $c_idx ?>" onclick="switchCandidateTab(<?= $c_idx ?>)" style="flex: 1; min-width: 220px; padding: 1rem; border-radius: 8px; border: 2px solid <?= $is_best ? '#6c5ce7' : '#e2e8f0' ?>; background: <?= $is_best ? '#f3f0ff' : '#ffffff' ?>; text-align: left; cursor: pointer; transition: all 0.2s ease; position: relative;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.35rem;">
                    <span style="font-weight: 700; font-size: 1rem; color: #1e293b;">
                        Opsi Jadwal <?= $c_idx + 1 ?>
                    </span>
                    <?php if($c_idx === 0): ?>
                        <span style="background: #6c5ce7; color: white; font-size: 0.7rem; font-weight: 700; padding: 0.15rem 0.45rem; border-radius: 12px; text-transform: uppercase;">Rekomendasi</span>
                    <?php endif; ?>
                </div>
                <div style="font-size: 0.85rem; color: #64748b; margin-bottom: 0.35rem;">
                    Nilai Fitness: <strong style="color: #0f172a;"><?= number_format($cand['fitness'], 1) ?></strong>
                </div>
                <div>
                    <?php if($is_zero): ?>
                        <span style="display: inline-block; background: #dcfce7; color: #15803d; font-size: 0.75rem; font-weight: 700; padding: 0.2rem 0.5rem; border-radius: 4px;">
                            <i class="fa-solid fa-circle-check"></i> Bebas Bentrok (Hard)
                        </span>
                    <?php else: ?>
                        <span style="display: inline-block; background: #fee2e2; color: #b91c1c; font-size: 0.75rem; font-weight: 700; padding: 0.2rem 0.5rem; border-radius: 4px;">
                            <i class="fa-solid fa-triangle-exclamation"></i> <?= $cand['hard_conflicts'] ?> Pelanggaran Hard
                        </span>
                    <?php endif; ?>
                </div>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- Candidate Schedule Panels -->
    <?php foreach($candidate_list as $c_idx => $cand): ?>
    <div class="candidate-panel" id="candidate-panel-<?= $c_idx ?>" style="display: <?= $c_idx === 0 ? 'block' : 'none' ?>;">
        
        <!-- Summary Info Box -->
        <div style="margin-bottom: 1.25rem; padding: 1rem 1.25rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.95rem; color: #334155;">
            <strong>Ringkasan Kualitas Opsi <?= $c_idx + 1 ?>:</strong><br>
            <div style="display: flex; gap: 1.5rem; flex-wrap: wrap; margin-top: 0.4rem;">
                <span><i class="fa-solid fa-bullseye" style="color: #6c5ce7; width: 18px;"></i> Fitness: <strong><?= number_format($cand['fitness'], 1) ?></strong> (0 = Sempurna)</span>
                <span><i class="fa-solid fa-triangle-exclamation" style="color: <?= $cand['hard_conflicts'] === 0 ? '#22c55e' : '#ef4444' ?>; width: 18px;"></i> Bentrok Hard Constraint: <strong><?= $cand['hard_conflicts'] ?></strong></span>
                <span><i class="fa-solid fa-calendar-day" style="color: #d97706; width: 18px;"></i> Luar Jatah Hari: <strong><?= isset($cand['luar_jatah_count']) ? $cand['luar_jatah_count'] : 0 ?></strong></span>
                <span><i class="fa-solid fa-door-open" style="color: #d97706; width: 18px;"></i> Mismatch Jenis Ruang: <strong><?= isset($cand['mismatch_ruang_count']) ? $cand['mismatch_ruang_count'] : 0 ?></strong></span>
            </div>
        </div>

        <?php if(!empty($cand['conflicts'])): ?>
        <div style="margin-bottom: 1.5rem; padding: 1.25rem; background: #fff5f5; border: 1px solid #fed7d7; border-left: 5px solid #ef4444; border-radius: 8px; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);">
            <div style="display: flex; align-items: flex-start; gap: 0.75rem; color: #991b1b; margin-bottom: 0.75rem;">
                <i class="fa-solid fa-circle-exclamation" style="font-size: 1.35rem; margin-top: 0.1rem;"></i>
                <div>
                    <strong style="font-size: 1.05rem;">Rincian Konflik Jadwal (Hard Constraint):</strong>
                    <p style="margin: 0.25rem 0 0 0; font-size: 0.9rem; color: #b91c1c;">Berikut adalah rincian bentrok waktu/ruang/dosen yang ditemukan pada opsi ini:</p>
                </div>
            </div>
            <div style="max-height: 220px; overflow-y: auto; background: white; border: 1px solid #fee2e2; border-radius: 6px; padding: 0.5rem 1rem;">
                <ul style="margin: 0; padding-left: 0; font-size: 0.9rem; color: #374151; line-height: 1.6; list-style-type: none;">
                    <?php foreach($cand['conflicts'] as $p): ?>
                        <li style="margin-bottom: 0.75rem; padding-bottom: 0.75rem; border-bottom: 1px solid #fecaca; list-style: none;">
                            <span style="display: inline-block; background: #fee2e2; color: #b91c1c; font-size: 0.75rem; font-weight: 700; padding: 0.15rem 0.4rem; border-radius: 4px; margin-bottom: 0.25rem; text-transform: uppercase;"><?= htmlspecialchars($p['type']) ?></span>
                            <div style="color: #4b5563; font-size: 0.875rem;"><?= $p['description'] ?></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <?php if(!empty($cand['soft_violations'])): ?>
        <div style="margin-bottom: 1.5rem; padding: 1.25rem; background: #fffbeb; border: 1px solid #fef3c7; border-left: 5px solid #d97706; border-radius: 8px; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);">
            <div style="display: flex; align-items: flex-start; gap: 0.75rem; color: #92400e; margin-bottom: 0.75rem;">
                <i class="fa-solid fa-circle-info" style="font-size: 1.35rem; margin-top: 0.1rem;"></i>
                <div>
                    <strong style="font-size: 1.05rem;">Rincian Ketidaksesuaian Preferensi (Soft Constraint):</strong>
                    <p style="margin: 0.25rem 0 0 0; font-size: 0.9rem; color: #b45309;">Berikut adalah rincian ketidaksesuaian preferensi ruang/hari pada opsi ini:</p>
                </div>
            </div>
            <div style="max-height: 220px; overflow-y: auto; background: white; border: 1px solid #fef3c7; border-radius: 6px; padding: 0.5rem 1rem;">
                <ul style="margin: 0; padding-left: 0; font-size: 0.9rem; color: #374151; line-height: 1.6; list-style-type: none;">
                    <?php foreach($cand['soft_violations'] as $sv): ?>
                        <li style="margin-bottom: 0.75rem; padding-bottom: 0.75rem; border-bottom: 1px solid #fef3c7; list-style: none;">
                            <span style="display: inline-block; background: #fffbeb; color: #b45309; font-size: 0.75rem; font-weight: 700; padding: 0.15rem 0.4rem; border-radius: 4px; margin-bottom: 0.25rem; text-transform: uppercase;"><?= htmlspecialchars($sv['type']) ?></span>
                            <div style="color: #4b5563; font-size: 0.875rem;"><?= $sv['description'] ?></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <div class="table-container" style="margin-bottom: 1.5rem;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Mata Kuliah / Kelompok</th>
                        <th>Dosen</th>
                        <th>Ruang</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($cand['hasil'] as $row): ?>
                    <tr>
                        <td><?= $row['hari'] ?></td>
                        <td><?= $row['waktu'] ?></td>
                        <td><?= $row['mata_kuliah'] ?><br><small>(<?= $row['kelompok'] ?>)</small></td>
                        <td><?= $row['dosen'] ?></td>
                        <td><?= $row['ruang'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <form method="post" action="<?= site_url('jadwal/simpan') ?>" style="display: inline-block;">
            <input type="hidden" name="candidate_index" value="<?= $c_idx ?>">
            <button type="submit" class="btn-save"><i class="fa-solid fa-floppy-disk"></i> Simpan Opsi <?= $c_idx + 1 ?> & Tampilkan ke Jadwal</button>
        </form>
    </div>
    <?php endforeach; ?>

    <script>
    function switchCandidateTab(index) {
        document.querySelectorAll('.candidate-tab-btn').forEach((btn, idx) => {
            if (idx === index) {
                btn.classList.add('active');
                btn.style.borderColor = '#6c5ce7';
                btn.style.background = '#f3f0ff';
            } else {
                btn.classList.remove('active');
                btn.style.borderColor = '#e2e8f0';
                btn.style.background = '#ffffff';
            }
        });
        document.querySelectorAll('.candidate-panel').forEach((panel, idx) => {
            panel.style.display = (idx === index) ? 'block' : 'none';
        });

        if (fitnessChart && candidateFitnessList[index] !== undefined) {
            const baseHistory = <?= json_encode($fitness_history) ?>;
            const newHistory = [...baseHistory];
            if (newHistory.length > 0) {
                newHistory[newHistory.length - 1] = candidateFitnessList[index];
            }
            fitnessChart.data.datasets[0].label = `Nilai Fitness (Opsi ${index + 1})`;
            fitnessChart.data.datasets[0].data = newHistory;
            fitnessChart.update();
        }
    }
    </script>
    <?php else: ?>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Mata Kuliah</th>
                    <th>Dosen</th>
                    <th>Ruang</th>
                </tr>
            </thead>
            <tbody>
                <tr><td colspan="5" style="text-align: center;">Belum Ada Data Hasil Generate</td></tr>
            </tbody>
        </table>
    </div>
    <button class="btn-save">Simpan</button>
    <?php endif; ?>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectSemester = document.querySelector('select[name="jenis_semester"]');
        const container = document.getElementById('dosen-sks-indicator-container');

        function updateIndicator(semester) {
            container.innerHTML = `
                <div style="padding: 1.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; display: flex; align-items: center; justify-content: center; gap: 0.5rem; color: #64748b; margin-bottom: 1.5rem;">
                    <i class="fa-solid fa-circle-notch fa-spin"></i>
                    <span>Memuat status beban mengajar dosen...</span>
                </div>
            `;
            
            fetch(`<?= site_url('jadwal/ajax_check_beban_dosen') ?>?semester=${semester}`)
                .then(response => response.json())
                .then(res => {
                    if (res.status === 'success') {
                        renderIndicator(res);
                    } else {
                        container.innerHTML = `<div style="padding: 1rem; margin-bottom: 1.5rem; background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; border-radius: 8px;">Gagal memuat status beban dosen.</div>`;
                    }
                })
                .catch(err => {
                    console.error(err);
                    container.innerHTML = `<div style="padding: 1rem; margin-bottom: 1.5rem; background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; border-radius: 8px;">Terjadi kesalahan saat memuat status beban dosen.</div>`;
                });
        }

        function renderIndicator(res) {
            const met = res.semua_terpenuhi;
            const bgColor = met ? '#f0fdf4' : '#fff5f5';
            const borderColor = met ? '#bbf7d0' : '#fed7d7';
            const accentColor = met ? '#22c55e' : '#ef4444';
            const icon = met ? 'fa-circle-check' : 'fa-circle-exclamation';
            const textColor = met ? '#15803d' : '#991b1b';
            const subtitleColor = met ? '#166534' : '#991b1b';

            let detailsHtml = '';
            res.data.forEach((d, idx) => {
                const rowBg = d.total_sks < 12 ? 'rgba(239, 68, 68, 0.05)' : 'transparent';
                const badgeBg = d.total_sks >= 12 ? '#dcfce7' : '#fee2e2';
                const badgeColor = d.total_sks >= 12 ? '#15803d' : '#991b1b';
                const badgeText = d.total_sks >= 12 ? 'Terpenuhi' : `Kurang ${12 - d.total_sks} SKS`;
                
                detailsHtml += `
                    <tr style="background: ${rowBg}; border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 0.75rem; text-align: center; border: 1px solid #e2e8f0;">${idx + 1}</td>
                        <td style="padding: 0.75rem; font-weight: 500; border: 1px solid #e2e8f0;">${d.kode_dosen}</td>
                        <td style="padding: 0.75rem; border: 1px solid #e2e8f0;">${d.nama_dosen}</td>
                        <td style="padding: 0.75rem; text-align: center; font-weight: 600; border: 1px solid #e2e8f0;">${d.total_sks} SKS</td>
                        <td style="padding: 0.75rem; text-align: center; border: 1px solid #e2e8f0;">
                            <span style="display: inline-block; padding: 0.25rem 0.6rem; border-radius: 9999px; font-size: 0.8rem; font-weight: 600; background: ${badgeBg}; color: ${badgeColor};">
                                ${badgeText}
                            </span>
                        </td>
                    </tr>
                `;
            });

            const detailsTable = `
                <div id="dosen-sks-details" style="display: none; margin-top: 1.25rem; border-top: 1px solid ${borderColor}; padding-top: 1.25rem;">
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem; background: white; border: 1px solid #e2e8f0; border-radius: 6px;">
                            <thead>
                                <tr style="background: #f8fafc; border-bottom: 2px solid #cbd5e1;">
                                    <th style="padding: 0.75rem; text-align: center; border: 1px solid #e2e8f0; width: 50px;">No</th>
                                    <th style="padding: 0.75rem; text-align: left; border: 1px solid #e2e8f0; width: 100px;">Kode</th>
                                    <th style="padding: 0.75rem; text-align: left; border: 1px solid #e2e8f0;">Nama Dosen</th>
                                    <th style="padding: 0.75rem; text-align: center; border: 1px solid #e2e8f0; width: 120px;">Beban SKS</th>
                                    <th style="padding: 0.75rem; text-align: center; border: 1px solid #e2e8f0; width: 150px;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${detailsHtml}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;

            const statusTitle = met 
                ? `<strong>Beban Kerja Dosen Terpenuhi</strong>`
                : `<strong>Beban Kerja Dosen Belum Terpenuhi</strong>`;
            const statusDesc = met
                ? `Semua dosen telah mengampu minimal 12 SKS pada semester ${res.semester}.`
                : `Terdapat ${res.dosen_kurang_sks} dari ${res.total_dosen} dosen yang mengampu kurang dari 12 SKS pada semester ${res.semester}.`;

            container.innerHTML = `
                <div style="margin-bottom: 1.5rem; padding: 1.25rem; background: ${bgColor}; border: 1px solid ${borderColor}; border-left: 5px solid ${accentColor}; border-radius: 8px; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); transition: all 0.3s ease;">
                    <div style="display: flex; align-items: flex-start; gap: 0.85rem;">
                        <div style="color: ${accentColor}; font-size: 1.6rem; margin-top: 0.1rem;">
                            <i class="fa-solid ${icon}"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="color: ${textColor}; font-size: 1.1rem; margin-bottom: 0.25rem; line-height: 1.3;">
                                ${statusTitle}
                            </div>
                            <div style="color: ${subtitleColor}; font-size: 0.95rem; margin-bottom: 0.65rem; line-height: 1.4;">
                                ${statusDesc}
                            </div>
                            <button type="button" id="btn-toggle-dosen-sks" style="background: none; border: none; padding: 0; color: ${accentColor}; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 0.35rem; font-family: inherit;">
                                <span>Lihat Rincian SKS Dosen</span>
                                <i class="fa-solid fa-chevron-down" id="toggle-icon-dosen-sks" style="transition: transform 0.25s; font-size: 0.8rem;"></i>
                            </button>
                        </div>
                    </div>
                    ${detailsTable}
                </div>
            `;

            document.getElementById('btn-toggle-dosen-sks').addEventListener('click', function() {
                const detailsDiv = document.getElementById('dosen-sks-details');
                const toggleIcon = document.getElementById('toggle-icon-dosen-sks');
                if (detailsDiv.style.display === 'none') {
                    detailsDiv.style.display = 'block';
                    toggleIcon.style.transform = 'rotate(180deg)';
                } else {
                    detailsDiv.style.display = 'none';
                    toggleIcon.style.transform = 'rotate(0deg)';
                }
            });
        }

        // Initial load
        if (selectSemester) {
            updateIndicator(selectSemester.value);

            // On change
            selectSemester.addEventListener('change', function() {
                updateIndicator(this.value);
            });
        }

        // Tampilkan loading overlay & validasi form ketika di-submit
        const generateForm = document.getElementById('form-generate-jadwal');
        if (generateForm) {
            generateForm.addEventListener('submit', function(e) {
                const jenisSemester = (generateForm.querySelector('[name="jenis_semester"]')?.value || '').trim();
                const crossoverRate = (generateForm.querySelector('[name="crossover_rate"]')?.value || '').trim();
                const tahunAkademis = (generateForm.querySelector('[name="tahun_akademis"]')?.value || '').trim();
                const mutationRate = (generateForm.querySelector('[name="mutation_rate"]')?.value || '').trim();
                const popSize = (generateForm.querySelector('[name="pop_size"]')?.value || '').trim();
                const maxGen = (generateForm.querySelector('[name="max_gen"]')?.value || '').trim();

                let emptyFields = [];
                if (!jenisSemester) emptyFields.push('Jenis Semester');
                if (!crossoverRate) emptyFields.push('Probabilitas Crossover');
                if (!tahunAkademis) emptyFields.push('Tahun Akademis');
                if (!mutationRate) emptyFields.push('Probabilitas Mutasi');
                if (!popSize) emptyFields.push('Jumlah Populasi');
                if (!maxGen) emptyFields.push('Jumlah Generasi');

                if (emptyFields.length > 0) {
                    e.preventDefault();
                    const htmlMsg = emptyFields.length === 1
                        ? `Field <b>${emptyFields[0]}</b> tidak boleh kosong! Harap isi terlebih dahulu.`
                        : `Field berikut tidak boleh kosong:<br><ul style="text-align: left; margin-top: 0.5rem; display: inline-block;">${emptyFields.map(f => `<li><b>${f}</b></li>`).join('')}</ul>`;

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Peringatan',
                            html: htmlMsg,
                            icon: 'warning',
                            confirmButtonColor: '#6c5ce7',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        alert('Harap isi semua field parameter generate jadwal!');
                    }
                    return false;
                }

                const pop = parseInt(popSize, 10);
                const gen = parseInt(maxGen, 10);
                const cross = parseFloat(crossoverRate);
                const mut = parseFloat(mutationRate);

                if (isNaN(pop) || pop <= 0 || isNaN(gen) || gen <= 0 || isNaN(cross) || cross < 0 || isNaN(mut) || mut < 0) {
                    e.preventDefault();
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Peringatan',
                            text: 'Nilai parameter harus berupa angka yang valid (Jumlah Populasi & Generasi harus > 0)!',
                            icon: 'warning',
                            confirmButtonColor: '#6c5ce7',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        alert('Nilai parameter harus berupa angka yang valid!');
                    }
                    return false;
                }

                document.getElementById('loading-overlay').style.display = 'flex';
            });
        }
    });
    </script>

    <!-- Loading Overlay (Modern Glassmorphism) -->
    <div id="loading-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 9999; justify-content: center; align-items: center; flex-direction: column;">
        <div style="background: white; padding: 2.5rem; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); text-align: center; max-width: 400px; border: 1px solid #e2e8f0; display: flex; flex-direction: column; align-items: center; gap: 1.25rem;">
            <div style="position: relative; width: 80px; height: 80px; display: flex; justify-content: center; align-items: center;">
                <!-- Outer spinning ring -->
                <div style="position: absolute; width: 100%; height: 100%; border: 4px solid #e2e8f0; border-top-color: #3b82f6; border-radius: 50%; animation: spin-loading 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;"></div>
                <!-- Inner reverse spinning ring -->
                <div style="position: absolute; width: 70%; height: 70%; border: 4px solid transparent; border-bottom-color: #60a5fa; border-radius: 50%; animation: spin-loading-reverse 1s linear infinite;"></div>
                <!-- Center icon -->
                <i class="fa-solid fa-dna" style="font-size: 1.75rem; color: #3b82f6; animation: pulse-loading 1.5s ease-in-out infinite;"></i>
            </div>
            <div style="margin-top: 0.5rem;">
                <h3 style="font-size: 1.25rem; font-weight: 600; color: #0f172a; margin-bottom: 0.5rem;">Mengoptimalkan Jadwal</h3>
                <p style="font-size: 0.9rem; color: #64748b; line-height: 1.5; margin: 0;">Proses pencarian jadwal terbaik sedang berjalan menggunakan Algoritma Genetika...</p>
            </div>
        </div>
    </div>

    <style>
    @keyframes spin-loading {
        to { transform: rotate(360deg); }
    }
    @keyframes spin-loading-reverse {
        to { transform: rotate(-360deg); }
    }
    @keyframes pulse-loading {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.15); opacity: 0.75; }
    }
    </style>
</main>


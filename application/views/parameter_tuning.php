<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- ===================== PARAMETER TUNING PAGE ===================== -->
<main class="main-content">
    <div class="pt-page">

        <!-- ── Page Header ── -->
        <div class="pt-header">
            <div class="pt-header-left">
                <div class="pt-header-icon">
                    <i class="fa-solid fa-flask-vial"></i>
                </div>
                <div>
                    <h1 class="pt-title">Parameter Tuning</h1>
                    <p class="pt-subtitle">Uji sensitivitas parameter Algoritma Genetika terhadap kualitas penjadwalan</p>
                </div>
            </div>
            <div class="pt-header-badge">
                <i class="fa-solid fa-dna"></i> Algoritma Genetika
            </div>
        </div>

        <!-- ══════════════════════════════════════════════════════════ -->
        <!-- CONFIGURATION PANEL                                        -->
        <!-- ══════════════════════════════════════════════════════════ -->
        <div class="pt-grid-2">

            <!-- ── Konfigurasi Parameter Konstan ── -->
            <div class="pt-card" id="card-konstan">
                <div class="pt-card-header">
                    <i class="fa-solid fa-lock"></i>
                    <span>Parameter Konstan</span>
                    <span class="pt-badge-info">Nilai tetap saat parameter lain diuji</span>
                </div>
                <div class="pt-card-body">

                    <div class="pt-form-group">
                        <label class="pt-label" for="const_jenis_semester">Jenis Semester</label>
                        <select id="const_jenis_semester" class="pt-select">
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>

                    <div class="pt-form-row">
                        <div class="pt-form-group">
                            <label class="pt-label" for="const_pop_size">
                                Jumlah Populasi
                                <span class="pt-param-tag" id="tag_pop">250</span>
                            </label>
                            <input type="number" id="const_pop_size" class="pt-input" value="250" min="10" max="1000"
                                   oninput="document.getElementById('tag_pop').textContent=this.value">
                        </div>
                        <div class="pt-form-group">
                            <label class="pt-label" for="const_max_gen">
                                Jumlah Generasi
                                <span class="pt-param-tag" id="tag_gen">150</span>
                            </label>
                            <input type="number" id="const_max_gen" class="pt-input" value="150" min="10" max="1000"
                                   oninput="document.getElementById('tag_gen').textContent=this.value">
                        </div>
                    </div>

                    <div class="pt-form-row">
                        <div class="pt-form-group">
                            <label class="pt-label" for="const_crossover">
                                Prob. Crossover
                                <span class="pt-param-tag" id="tag_cr">0.6</span>
                            </label>
                            <input type="number" id="const_crossover" class="pt-input" value="0.6" min="0.1" max="1.0" step="0.01"
                                   oninput="document.getElementById('tag_cr').textContent=parseFloat(this.value).toFixed(2)">
                        </div>
                        <div class="pt-form-group">
                            <label class="pt-label" for="const_mutation">
                                Prob. Mutasi
                                <span class="pt-param-tag" id="tag_mr">0.03</span>
                            </label>
                            <input type="number" id="const_mutation" class="pt-input" value="0.03" min="0.001" max="1.0" step="0.001"
                                   oninput="document.getElementById('tag_mr').textContent=parseFloat(this.value).toFixed(3)">
                        </div>
                    </div>

                </div>
            </div>

            <!-- ── Pilih Parameter yang Diuji ── -->
            <div class="pt-card" id="card-variabel">
                <div class="pt-card-header">
                    <i class="fa-solid fa-sliders"></i>
                    <span>Parameter yang Diuji</span>
                    <span class="pt-badge-warn">Satu parameter berubah per sesi</span>
                </div>
                <div class="pt-card-body">

                    <div class="pt-form-group">
                        <label class="pt-label">Pilih Parameter</label>
                        <div class="pt-param-selector">
                            <label class="pt-param-option" data-param="pop_size">
                                <input type="radio" name="test_param" value="pop_size" checked>
                                <div class="pt-param-option-inner">
                                    <i class="fa-solid fa-users"></i>
                                    <span>Jumlah Populasi</span>
                                </div>
                            </label>
                            <label class="pt-param-option" data-param="max_gen">
                                <input type="radio" name="test_param" value="max_gen">
                                <div class="pt-param-option-inner">
                                    <i class="fa-solid fa-rotate"></i>
                                    <span>Jumlah Generasi</span>
                                </div>
                            </label>
                            <label class="pt-param-option" data-param="crossover_rate">
                                <input type="radio" name="test_param" value="crossover_rate">
                                <div class="pt-param-option-inner">
                                    <i class="fa-solid fa-code-merge"></i>
                                    <span>Prob. Crossover</span>
                                </div>
                            </label>
                            <label class="pt-param-option" data-param="mutation_rate">
                                <input type="radio" name="test_param" value="mutation_rate">
                                <div class="pt-param-option-inner">
                                    <i class="fa-solid fa-dna"></i>
                                    <span>Prob. Mutasi</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="pt-form-group">
                        <label class="pt-label">Nilai yang Diuji</label>
                        <div id="test-values-container">
                            <!-- Nilai default untuk pop_size -->
                        </div>
                        <div class="pt-add-value-row">
                            <input type="number" id="new-value-input" class="pt-input pt-input-sm" placeholder="Tambah nilai..." step="any">
                            <button class="pt-btn pt-btn-add" onclick="addTestValue()">
                                <i class="fa-solid fa-plus"></i> Tambah
                            </button>
                        </div>
                        <p class="pt-hint">Setiap nilai akan diuji <strong>10 kali</strong> run. Tambahkan minimal 2 nilai untuk perbandingan yang bermakna.</p>
                    </div>

                </div>

                <!-- Action Button -->
                <div class="pt-card-footer">
                    <button id="btn-start-test" class="pt-btn pt-btn-primary" onclick="startTesting()">
                        <i class="fa-solid fa-play"></i> Mulai Pengujian
                    </button>
                    <button id="btn-stop-test" class="pt-btn pt-btn-danger" onclick="stopTesting()" style="display:none;">
                        <i class="fa-solid fa-stop"></i> Hentikan
                    </button>
                    <button class="pt-btn pt-btn-ghost" onclick="resetAll()">
                        <i class="fa-solid fa-trash-can"></i> Reset
                    </button>
                </div>
            </div>

        </div><!-- /pt-grid-2 -->

        <!-- ══════════════════════════════════════════════════════════ -->
        <!-- PROGRESS PANEL                                             -->
        <!-- ══════════════════════════════════════════════════════════ -->
        <div class="pt-card" id="card-progress" style="display:none;">
            <div class="pt-card-header">
                <i class="fa-solid fa-spinner fa-spin" id="progress-icon"></i>
                <span id="progress-title">Pengujian Berlangsung...</span>
            </div>
            <div class="pt-card-body">
                <div class="pt-progress-meta" id="progress-meta">Memulai...</div>
                <div class="pt-progress-bar-wrap">
                    <div class="pt-progress-bar" id="progress-bar" style="width:0%"></div>
                </div>
                <div class="pt-progress-stats" id="progress-stats"></div>
                <div class="pt-progress-log" id="progress-log"></div>
            </div>
        </div>

        <!-- ══════════════════════════════════════════════════════════ -->
        <!-- RESULTS PANEL                                              -->
        <!-- ══════════════════════════════════════════════════════════ -->
        <div id="results-section" style="display:none;">

            <!-- Summary Cards -->
            <div class="pt-result-summary" id="result-summary-cards">
                <!-- Diisi secara dinamis -->
            </div>

            <!-- Tabel Hasil -->
            <div class="pt-card">
                <div class="pt-card-header">
                    <i class="fa-solid fa-table"></i>
                    <span>Tabel Hasil Pengujian</span>
                    <button class="pt-btn pt-btn-ghost pt-btn-xs" onclick="exportResults()" style="margin-left:auto;">
                        <i class="fa-solid fa-file-csv"></i> Export CSV
                    </button>
                </div>
                <div class="pt-card-body pt-no-pad">
                    <div class="pt-table-wrap">
                        <table class="pt-table" id="results-table">
                            <thead>
                                <tr>
                                    <th>Nilai Parameter</th>
                                    <th>Rata-rata Fitness</th>
                                    <th>Rata-rata Waktu (ms)</th>
                                    <th>Rata-rata Hard Constraint</th>
                                    <th>Rata-rata Soft Constraint</th>
                                    <th>Min Fitness</th>
                                    <th>Max Fitness</th>
                                    <th>Std Dev Fitness</th>
                                </tr>
                            </thead>
                            <tbody id="results-tbody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="pt-grid-2">
                <div class="pt-card">
                    <div class="pt-card-header">
                        <i class="fa-solid fa-chart-line"></i>
                        <span>Rata-rata Fitness</span>
                    </div>
                    <div class="pt-card-body">
                        <canvas id="chart-fitness" height="220"></canvas>
                    </div>
                </div>
                <div class="pt-card">
                    <div class="pt-card-header">
                        <i class="fa-solid fa-clock"></i>
                        <span>Waktu Komputasi (ms)</span>
                    </div>
                    <div class="pt-card-body">
                        <canvas id="chart-waktu" height="220"></canvas>
                    </div>
                </div>
            </div>
            <div class="pt-grid-2">
                <div class="pt-card">
                    <div class="pt-card-header">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>Rata-rata Pelanggaran Hard Constraint</span>
                    </div>
                    <div class="pt-card-body">
                        <canvas id="chart-hard" height="220"></canvas>
                    </div>
                </div>
                <div class="pt-card">
                    <div class="pt-card-header">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span>Rata-rata Pelanggaran Soft Constraint</span>
                    </div>
                    <div class="pt-card-body">
                        <canvas id="chart-soft" height="220"></canvas>
                    </div>
                </div>
            </div>

        </div><!-- /results-section -->

        <!-- ══════════════════════════════════════════════════════════ -->
        <!-- PENGUJIAN 20x RUN KONSTAN                                  -->
        <!-- ══════════════════════════════════════════════════════════ -->
        <div class="pt-section-divider">
            <div class="pt-divider-line"></div>
            <div class="pt-divider-text">
                <i class="fa-solid fa-vial-circle-check"></i>
                Pengujian Konsistensi
            </div>
            <div class="pt-divider-line"></div>
        </div>

        <div class="pt-card" id="card-20run">
            <div class="pt-card-header">
                <i class="fa-solid fa-repeat"></i>
                <span>Pengujian 20x Run &mdash; Parameter Konstan</span>
                <span class="pt-badge-accent">Semua parameter tetap</span>
            </div>
            <div class="pt-card-body">
                <div class="pt-20run-info">
                    <div class="pt-20run-info-icon">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <div class="pt-20run-info-text">
                        <strong>Mode Pengujian Konsistensi:</strong> Algoritma Genetika akan dijalankan <strong>20 kali</strong>
                        menggunakan <strong>parameter konstan</strong> yang sudah Anda atur di atas (Populasi, Generasi, Crossover, Mutasi).
                        Hasil dari setiap run akan dicatat untuk menganalisis konsistensi dan stabilitas algoritma.
                    </div>
                </div>

                <!-- Ringkasan parameter yang akan digunakan -->
                <div class="pt-20run-params" id="params-preview-20run">
                    <!-- Diisi secara dinamis -->
                </div>
            </div>
            <div class="pt-card-footer">
                <button id="btn-start-20run" class="pt-btn pt-btn-primary-alt" onclick="start20RunTest()">
                    <i class="fa-solid fa-play"></i> Mulai 20x Run
                </button>
                <button id="btn-stop-20run" class="pt-btn pt-btn-danger" onclick="stop20RunTest()" style="display:none;">
                    <i class="fa-solid fa-stop"></i> Hentikan
                </button>
                <button class="pt-btn pt-btn-ghost" onclick="reset20Run()">
                    <i class="fa-solid fa-trash-can"></i> Reset Hasil
                </button>
            </div>
        </div>

        <!-- Progress Panel 20 Run -->
        <div class="pt-card" id="card-progress-20run" style="display:none;">
            <div class="pt-card-header">
                <i class="fa-solid fa-spinner fa-spin" id="progress-icon-20run"></i>
                <span id="progress-title-20run">Pengujian 20x Run Berlangsung...</span>
            </div>
            <div class="pt-card-body">
                <div class="pt-progress-meta" id="progress-meta-20run">Memulai...</div>
                <div class="pt-progress-bar-wrap">
                    <div class="pt-progress-bar pt-progress-bar-alt" id="progress-bar-20run" style="width:0%"></div>
                </div>
                <div class="pt-progress-stats" id="progress-stats-20run"></div>
                <div class="pt-progress-log" id="progress-log-20run"></div>
            </div>
        </div>

        <!-- Results 20 Run -->
        <div id="results-section-20run" style="display:none;">

            <!-- Summary Cards 20 Run -->
            <div class="pt-result-summary" id="result-summary-20run">
                <!-- Diisi secara dinamis -->
            </div>

            <!-- Tabel Detail Per Run -->
            <div class="pt-card">
                <div class="pt-card-header">
                    <i class="fa-solid fa-table-list"></i>
                    <span>Detail Hasil 20 Run</span>
                    <button class="pt-btn pt-btn-ghost pt-btn-xs" onclick="export20RunResults()" style="margin-left:auto;">
                        <i class="fa-solid fa-file-csv"></i> Export CSV
                    </button>
                </div>
                <div class="pt-card-body pt-no-pad">
                    <div class="pt-table-wrap">
                        <table class="pt-table" id="results-table-20run">
                            <thead>
                                <tr>
                                    <th>Run Ke-</th>
                                    <th>Fitness</th>
                                    <th>Waktu (ms)</th>
                                    <th>Hard Constraint</th>
                                    <th>Soft Constraint</th>
                                    <th>Iterasi</th>
                                </tr>
                            </thead>
                            <tbody id="results-tbody-20run">
                            </tbody>
                            <tfoot id="results-tfoot-20run">
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Charts 20 Run -->
            <div class="pt-grid-2">
                <div class="pt-card">
                    <div class="pt-card-header">
                        <i class="fa-solid fa-chart-line"></i>
                        <span>Fitness per Run</span>
                    </div>
                    <div class="pt-card-body">
                        <canvas id="chart-20run-fitness" height="260"></canvas>
                    </div>
                </div>
                <div class="pt-card">
                    <div class="pt-card-header">
                        <i class="fa-solid fa-chart-bar"></i>
                        <span>Waktu Komputasi per Run (ms)</span>
                    </div>
                    <div class="pt-card-body">
                        <canvas id="chart-20run-waktu" height="260"></canvas>
                    </div>
                </div>
            </div>
            <div class="pt-grid-2">
                <div class="pt-card">
                    <div class="pt-card-header">
                        <i class="fa-solid fa-chart-area"></i>
                        <span>Hard & Soft Constraint per Run</span>
                    </div>
                    <div class="pt-card-body">
                        <canvas id="chart-20run-violations" height="260"></canvas>
                    </div>
                </div>
                <div class="pt-card">
                    <div class="pt-card-header">
                        <i class="fa-solid fa-chart-pie"></i>
                        <span>Distribusi Fitness (Box Plot)</span>
                    </div>
                    <div class="pt-card-body">
                        <div class="pt-boxplot" id="boxplot-20run">
                            <!-- Diisi secara dinamis -->
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /results-section-20run -->

    </div><!-- /pt-page -->
</main>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<style>
/* ══════════════════════════════════════════════════
   PARAMETER TUNING – PAGE STYLES
══════════════════════════════════════════════════ */
:root {
    --pt-primary:     #6c5ce7;
    --pt-primary-dim: rgba(108,92,231,0.12);
    --pt-accent:      #00cec9;
    --pt-danger:      #e17055;
    --pt-warn:        #fdcb6e;
    --pt-success:     #00b894;
    --pt-text:        #2d3436;
    --pt-text-muted:  #636e72;
    --pt-border:      #dfe6e9;
    --pt-bg:          #f8f9fa;
    --pt-card-bg:     #ffffff;
    --pt-radius:      14px;
    --pt-shadow:      0 2px 16px rgba(0,0,0,0.07);
    --pt-shadow-hover:0 6px 28px rgba(108,92,231,0.18);
}

.pt-page { padding: 28px 32px; max-width: 1400px; margin: 0 auto; }

/* ── Header ── */
.pt-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 28px; flex-wrap: wrap; gap: 16px;
}
.pt-header-left { display: flex; align-items: center; gap: 18px; }
.pt-header-icon {
    width: 60px; height: 60px; border-radius: 16px;
    background: linear-gradient(135deg, #6c5ce7, #a29bfe);
    display: flex; align-items: center; justify-content: center;
    font-size: 26px; color: #fff;
    box-shadow: 0 6px 20px rgba(108,92,231,0.35);
}
.pt-title { font-size: 24px; font-weight: 700; color: var(--pt-text); margin: 0; }
.pt-subtitle { font-size: 14px; color: var(--pt-text-muted); margin: 4px 0 0; }
.pt-header-badge {
    background: linear-gradient(135deg, #6c5ce7, #a29bfe);
    color: #fff; padding: 8px 18px; border-radius: 30px;
    font-size: 13px; font-weight: 600; letter-spacing: 0.5px;
}

/* ── Grid ── */
.pt-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }

/* ── Cards ── */
.pt-card {
    background: var(--pt-card-bg); border-radius: var(--pt-radius);
    box-shadow: var(--pt-shadow); overflow: hidden; margin-bottom: 20px;
    border: 1px solid var(--pt-border);
    transition: box-shadow 0.2s;
}
.pt-card:hover { box-shadow: var(--pt-shadow-hover); }
.pt-card-header {
    display: flex; align-items: center; gap: 10px;
    padding: 16px 22px; border-bottom: 1px solid var(--pt-border);
    font-weight: 600; color: var(--pt-text); font-size: 15px;
    background: linear-gradient(135deg, #fafbff 0%, #f0f0fa 100%);
}
.pt-card-header i { color: var(--pt-primary); font-size: 16px; }
.pt-card-body { padding: 22px; }
.pt-card-body.pt-no-pad { padding: 0; }
.pt-card-footer {
    padding: 16px 22px; border-top: 1px solid var(--pt-border);
    display: flex; gap: 10px; align-items: center;
    background: #fafbff;
}

/* ── Badges ── */
.pt-badge-info {
    margin-left: auto; font-size: 11px; font-weight: 500;
    color: var(--pt-primary); background: var(--pt-primary-dim);
    padding: 3px 10px; border-radius: 20px;
}
.pt-badge-warn {
    margin-left: auto; font-size: 11px; font-weight: 500;
    color: #b7950b; background: rgba(253,203,110,0.2);
    padding: 3px 10px; border-radius: 20px;
}

/* ── Form Elements ── */
.pt-form-group { margin-bottom: 18px; }
.pt-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.pt-label {
    display: flex; align-items: center; gap: 8px;
    font-size: 13px; font-weight: 600; color: var(--pt-text); margin-bottom: 7px;
}
.pt-param-tag {
    font-size: 11px; background: var(--pt-primary-dim);
    color: var(--pt-primary); padding: 2px 8px; border-radius: 10px; font-weight: 700;
    transition: all 0.2s;
}
.pt-input, .pt-select {
    width: 100%; padding: 10px 14px; border: 1.5px solid var(--pt-border);
    border-radius: 9px; font-size: 14px; color: var(--pt-text);
    background: #fff; transition: border-color 0.2s, box-shadow 0.2s;
    outline: none; font-family: inherit; box-sizing: border-box;
}
.pt-input:focus, .pt-select:focus {
    border-color: var(--pt-primary);
    box-shadow: 0 0 0 3px rgba(108,92,231,0.12);
}
.pt-input-sm { width: auto; flex: 1; }

/* ── Parameter Selector ── */
.pt-param-selector { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 18px; }
.pt-param-option { cursor: pointer; }
.pt-param-option input[type="radio"] { display: none; }
.pt-param-option-inner {
    display: flex; align-items: center; gap: 10px;
    padding: 12px 16px; border: 2px solid var(--pt-border);
    border-radius: 10px; font-size: 13px; font-weight: 500;
    color: var(--pt-text-muted); transition: all 0.2s; background: #fafbff;
}
.pt-param-option-inner i { font-size: 15px; color: var(--pt-text-muted); }
.pt-param-option input[type="radio"]:checked + .pt-param-option-inner {
    border-color: var(--pt-primary); color: var(--pt-primary);
    background: var(--pt-primary-dim);
    box-shadow: 0 2px 10px rgba(108,92,231,0.15);
}
.pt-param-option input[type="radio"]:checked + .pt-param-option-inner i { color: var(--pt-primary); }

/* ── Test Values List ── */
#test-values-container { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 12px; min-height: 40px; }
.pt-value-chip {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--pt-primary-dim); color: var(--pt-primary);
    border: 1.5px solid rgba(108,92,231,0.3);
    padding: 6px 12px; border-radius: 20px; font-size: 13px; font-weight: 600;
}
.pt-value-chip .remove-btn {
    background: none; border: none; cursor: pointer; padding: 0; margin: 0;
    color: #a29bfe; font-size: 11px; line-height: 1;
    transition: color 0.15s;
}
.pt-value-chip .remove-btn:hover { color: var(--pt-danger); }

.pt-add-value-row { display: flex; gap: 8px; align-items: center; }
.pt-hint { font-size: 12px; color: var(--pt-text-muted); margin-top: 10px; line-height: 1.5; }

/* ── Buttons ── */
.pt-btn {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 10px 20px; border-radius: 9px; border: none;
    font-size: 13px; font-weight: 600; cursor: pointer;
    transition: all 0.2s; font-family: inherit;
}
.pt-btn:disabled { opacity: 0.5; cursor: not-allowed; }
.pt-btn-primary {
    background: linear-gradient(135deg, #6c5ce7, #a29bfe);
    color: #fff; box-shadow: 0 4px 14px rgba(108,92,231,0.35);
}
.pt-btn-primary:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(108,92,231,0.45); }
.pt-btn-danger { background: var(--pt-danger); color: #fff; }
.pt-btn-danger:hover:not(:disabled) { background: #c0392b; }
.pt-btn-add { background: var(--pt-success); color: #fff; }
.pt-btn-add:hover:not(:disabled) { background: #00a381; }
.pt-btn-ghost {
    background: transparent; color: var(--pt-text-muted);
    border: 1.5px solid var(--pt-border);
}
.pt-btn-ghost:hover { background: #f0f0f8; border-color: var(--pt-primary); color: var(--pt-primary); }
.pt-btn-xs { padding: 6px 12px; font-size: 12px; }

/* ── Progress ── */
.pt-progress-meta { font-size: 14px; color: var(--pt-text); font-weight: 600; margin-bottom: 10px; }
.pt-progress-bar-wrap {
    width: 100%; height: 10px; background: #e8e8f0;
    border-radius: 10px; overflow: hidden; margin-bottom: 12px;
}
.pt-progress-bar {
    height: 100%; background: linear-gradient(90deg, #6c5ce7, #a29bfe);
    border-radius: 10px; transition: width 0.4s ease;
}
.pt-progress-stats { font-size: 13px; color: var(--pt-text-muted); margin-bottom: 10px; }
.pt-progress-log {
    max-height: 160px; overflow-y: auto;
    font-size: 12px; color: var(--pt-text-muted);
    line-height: 1.8; background: #f8f9fa;
    border-radius: 8px; padding: 10px 14px;
    border: 1px solid var(--pt-border);
}
.pt-log-line { display: flex; gap: 10px; }
.pt-log-line .log-tag { color: var(--pt-primary); font-weight: 700; }
.pt-log-line .log-ok  { color: var(--pt-success); }
.pt-log-line .log-err { color: var(--pt-danger); }

/* ── Result Summary Cards ── */
.pt-result-summary { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px; }
.pt-summary-card {
    background: #fff; border-radius: 12px; padding: 20px;
    border: 1px solid var(--pt-border); box-shadow: var(--pt-shadow);
    text-align: center;
}
.pt-summary-card .sc-icon { font-size: 26px; margin-bottom: 8px; }
.pt-summary-card .sc-val { font-size: 22px; font-weight: 700; color: var(--pt-text); }
.pt-summary-card .sc-label { font-size: 12px; color: var(--pt-text-muted); margin-top: 4px; }
.sc-icon-fitness { color: var(--pt-primary); }
.sc-icon-time    { color: var(--pt-accent); }
.sc-icon-hard    { color: var(--pt-danger); }
.sc-icon-soft    { color: var(--pt-warn); }

/* ── Table ── */
.pt-table-wrap { overflow-x: auto; }
.pt-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
.pt-table thead tr { background: linear-gradient(135deg, #6c5ce7, #a29bfe); color: #fff; }
.pt-table thead th { padding: 14px 16px; text-align: center; font-weight: 600; white-space: nowrap; }
.pt-table tbody tr { border-bottom: 1px solid var(--pt-border); transition: background 0.15s; }
.pt-table tbody tr:hover { background: #f7f5ff; }
.pt-table tbody td { padding: 13px 16px; text-align: center; color: var(--pt-text); }
.pt-table .cell-param { font-weight: 700; color: var(--pt-primary); text-align: left; }
.pt-table .cell-best { background: rgba(0,184,148,0.1); color: var(--pt-success); font-weight: 700; }

/* ── Section Divider ── */
.pt-section-divider {
    display: flex; align-items: center; gap: 16px;
    margin: 40px 0 28px; padding: 0 8px;
}
.pt-divider-line {
    flex: 1; height: 2px;
    background: linear-gradient(90deg, transparent, var(--pt-border), transparent);
}
.pt-divider-text {
    display: flex; align-items: center; gap: 8px;
    font-size: 15px; font-weight: 700; color: var(--pt-primary);
    white-space: nowrap; padding: 6px 18px;
    background: var(--pt-primary-dim); border-radius: 20px;
}
.pt-divider-text i { font-size: 14px; }

/* ── Badge Accent ── */
.pt-badge-accent {
    margin-left: auto; font-size: 11px; font-weight: 500;
    color: #00b894; background: rgba(0,184,148,0.12);
    padding: 3px 10px; border-radius: 20px;
}

/* ── 20 Run Info Box ── */
.pt-20run-info {
    display: flex; align-items: flex-start; gap: 14px;
    background: linear-gradient(135deg, #edf2ff, #f0e6ff);
    border: 1.5px solid rgba(108,92,231,0.2);
    border-radius: 12px; padding: 18px 20px; margin-bottom: 20px;
}
.pt-20run-info-icon {
    font-size: 22px; color: var(--pt-primary);
    flex-shrink: 0; margin-top: 2px;
}
.pt-20run-info-text {
    font-size: 13.5px; color: var(--pt-text); line-height: 1.7;
}

/* ── 20 Run Params Preview ── */
.pt-20run-params {
    display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 12px;
}
.pt-20run-param-chip {
    display: flex; flex-direction: column; align-items: center;
    gap: 4px; padding: 14px 12px;
    background: #fff; border: 1.5px solid var(--pt-border);
    border-radius: 10px; text-align: center;
    transition: all 0.2s;
}
.pt-20run-param-chip:hover {
    border-color: var(--pt-primary);
    box-shadow: 0 2px 12px rgba(108,92,231,0.12);
}
.pt-20run-param-chip .chip-label {
    font-size: 11px; font-weight: 600; color: var(--pt-text-muted);
    text-transform: uppercase; letter-spacing: 0.5px;
}
.pt-20run-param-chip .chip-value {
    font-size: 20px; font-weight: 800; color: var(--pt-primary);
}
.pt-20run-param-chip .chip-icon {
    font-size: 16px; color: var(--pt-accent); margin-bottom: 2px;
}

/* ── Alt Primary Button ── */
.pt-btn-primary-alt {
    background: linear-gradient(135deg, #00b894, #00cec9);
    color: #fff; box-shadow: 0 4px 14px rgba(0,184,148,0.35);
}
.pt-btn-primary-alt:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(0,184,148,0.45);
}

/* ── Alt Progress Bar ── */
.pt-progress-bar-alt {
    background: linear-gradient(90deg, #00b894, #00cec9) !important;
}

/* ── Table Footer (stats row) ── */
.pt-table tfoot tr {
    background: linear-gradient(135deg, #f8f9fa, #f0f0fa);
    border-top: 2px solid var(--pt-primary);
}
.pt-table tfoot td {
    padding: 13px 16px; text-align: center;
    font-weight: 700; color: var(--pt-text); font-size: 13.5px;
}
.pt-table .cell-run { font-weight: 700; color: var(--pt-accent); }
.pt-table .cell-best-run {
    background: rgba(0,184,148,0.08);
}
.pt-table .cell-worst-run {
    background: rgba(225,112,85,0.08);
}

/* ── Box Plot Visual ── */
.pt-boxplot {
    padding: 20px 10px; min-height: 180px;
    display: flex; flex-direction: column; gap: 12px;
}
.pt-boxplot-row {
    display: flex; align-items: center; gap: 14px;
    font-size: 13px;
}
.pt-boxplot-label {
    width: 100px; font-weight: 600; color: var(--pt-text-muted);
    text-align: right; flex-shrink: 0;
}
.pt-boxplot-val {
    font-size: 18px; font-weight: 800; color: var(--pt-primary);
}
.pt-boxplot-bar-wrap {
    flex: 1; height: 28px; background: #f0f0f8;
    border-radius: 8px; position: relative; overflow: hidden;
}
.pt-boxplot-bar {
    position: absolute; top: 4px; bottom: 4px;
    background: linear-gradient(90deg, #6c5ce7, #a29bfe);
    border-radius: 6px; transition: all 0.5s ease;
}
.pt-boxplot-median {
    position: absolute; top: 0; bottom: 0; width: 3px;
    background: #e17055; border-radius: 2px;
}

@media (max-width: 900px) {
    .pt-grid-2 { grid-template-columns: 1fr; }
    .pt-result-summary { grid-template-columns: 1fr 1fr; }
    .pt-page { padding: 16px; }
    .pt-20run-params { grid-template-columns: 1fr 1fr; }
}
</style>

<script>
/* ══════════════════════════════════════════════════
   PARAMETER TUNING – JAVASCRIPT LOGIC
══════════════════════════════════════════════════ */

const BASE_URL  = '<?= base_url() ?>';
const RUNS_PER_VALUE = 10;

// ── Default test values per parameter ──
const DEFAULT_TEST_VALUES = {
    pop_size:       [25, 50, 100, 150, 200, 250, 300],
    max_gen:        [20, 50, 75, 100, 150, 200],
    crossover_rate: [0.4, 0.5, 0.6, 0.7, 0.8, 0.9],
    mutation_rate:  [0.01, 0.03, 0.05, 0.1, 0.2, 0.3]
};

let testValues    = [];   // nilai-nilai yang akan diuji
let isTesting     = false;
let shouldStop    = false;
let resultsData   = [];   // [{param_val, runs:[{fitness,waktu_ms,hard,soft}]}]
let charts        = {};
let currentParam  = 'pop_size';

// ── Init ──
document.addEventListener('DOMContentLoaded', function () {
    // Radio change handler
    document.querySelectorAll('input[name="test_param"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            currentParam = this.value;
            setDefaultTestValues(currentParam);
        });
    });
    setDefaultTestValues('pop_size');
});

function setDefaultTestValues(param) {
    testValues = [...DEFAULT_TEST_VALUES[param]];
    renderTestValues();
}

function renderTestValues() {
    const container = document.getElementById('test-values-container');
    container.innerHTML = '';
    testValues.forEach(function(val, idx) {
        const chip = document.createElement('div');
        chip.className = 'pt-value-chip';
        chip.innerHTML = `<span>${val}</span><button class="remove-btn" onclick="removeValue(${idx})"><i class="fa-solid fa-xmark"></i></button>`;
        container.appendChild(chip);
    });
}

function addTestValue() {
    const input = document.getElementById('new-value-input');
    const val   = parseFloat(input.value);
    if (isNaN(val)) { Swal.fire({ icon: 'warning', title: 'Nilai Tidak Valid', text: 'Masukkan angka yang valid.' }); return; }
    if (testValues.includes(val)) { Swal.fire({ icon: 'info', title: 'Duplikat', text: 'Nilai sudah ada dalam daftar.' }); return; }
    testValues.push(val);
    testValues.sort(function(a, b) { return a - b; });
    renderTestValues();
    input.value = '';
}

function removeValue(idx) {
    testValues.splice(idx, 1);
    renderTestValues();
}

function resetAll() {
    if (isTesting) { Swal.fire({ icon: 'warning', title: 'Pengujian Berjalan', text: 'Hentikan pengujian terlebih dahulu.' }); return; }
    resultsData = [];
    document.getElementById('results-section').style.display = 'none';
    document.getElementById('card-progress').style.display   = 'none';
    setDefaultTestValues(currentParam);
    Swal.fire({ icon: 'success', title: 'Reset', text: 'Semua hasil telah dihapus.', timer: 1200, showConfirmButton: false });
}

/* ════════════════════════════════════════════
   TESTING ENGINE
════════════════════════════════════════════ */
async function startTesting() {
    if (isTesting) return;

    // Validasi
    if (testValues.length === 0) {
        Swal.fire({ icon: 'warning', title: 'Nilai Kosong', text: 'Tambahkan minimal 1 nilai untuk diuji.' });
        return;
    }

    // Baca parameter konstan
    const jenis_semester = document.getElementById('const_jenis_semester').value;
    const pop_size       = parseFloat(document.getElementById('const_pop_size').value);
    const max_gen        = parseFloat(document.getElementById('const_max_gen').value);
    const crossover_rate = parseFloat(document.getElementById('const_crossover').value);
    const mutation_rate  = parseFloat(document.getElementById('const_mutation').value);

    // Baca parameter yang diuji
    const testedParam    = document.querySelector('input[name="test_param"]:checked').value;
    const paramLabels    = {
        pop_size:       'Jumlah Populasi',
        max_gen:        'Jumlah Generasi',
        crossover_rate: 'Probabilitas Crossover',
        mutation_rate:  'Probabilitas Mutasi'
    };

    isTesting   = true;
    shouldStop  = false;
    resultsData = [];

    // Tampilkan progress panel
    showProgressPanel(paramLabels[testedParam]);
    document.getElementById('btn-start-test').style.display = 'none';
    document.getElementById('btn-stop-test').style.display  = '';

    const totalRuns = testValues.length * RUNS_PER_VALUE;
    let completedRuns = 0;

    // Loop setiap nilai parameter
    for (let vi = 0; vi < testValues.length; vi++) {
        if (shouldStop) break;

        const paramVal = testValues[vi];
        const runs     = [];

        logProgress(`<span class="log-tag">[NILAI=${paramVal}]</span> Memulai ${RUNS_PER_VALUE} run...`);

        // Build params untuk run ini
        const params = buildParams(jenis_semester, pop_size, max_gen, crossover_rate, mutation_rate, testedParam, paramVal);

        // Loop 10 run per nilai
        for (let run = 1; run <= RUNS_PER_VALUE; run++) {
            if (shouldStop) break;

            updateProgressUI(
                completedRuns, totalRuns,
                `Nilai = <strong>${paramVal}</strong> &nbsp;|&nbsp; Run <strong>${run}</strong> / ${RUNS_PER_VALUE}`,
                `Pengujian ${vi + 1} dari ${testValues.length} nilai parameter`
            );

            try {
                const result = await runGA(params);
                if (result.status === 'success') {
                    runs.push({
                        fitness:         result.fitness,
                        waktu_ms:        result.waktu_ms,
                        hard_violations: result.hard_violations,
                        soft_violations: result.soft_violations,
                    });
                    logProgress(`<span class="log-tag">[${paramVal} | Run ${run}]</span> <span class="log-ok">✓</span> Fitness: ${result.fitness.toFixed(2)}, Waktu: ${result.waktu_ms.toFixed(0)}ms, HC: ${result.hard_violations}, SC: ${result.soft_violations}`);
                } else {
                    logProgress(`<span class="log-tag">[${paramVal} | Run ${run}]</span> <span class="log-err">✗</span> Error: ${result.message}`);
                }
            } catch (err) {
                logProgress(`<span class="log-tag">[${paramVal} | Run ${run}]</span> <span class="log-err">✗</span> Network error: ${err.message}`);
            }

            completedRuns++;
            updateProgressUI(completedRuns, totalRuns,
                `Nilai = <strong>${paramVal}</strong> &nbsp;|&nbsp; Run <strong>${run}</strong> / ${RUNS_PER_VALUE}`,
                `Pengujian ${vi + 1} dari ${testValues.length} nilai parameter`
            );
        }

        if (runs.length > 0) {
            resultsData.push({ param_val: paramVal, runs: runs });
        }
    }

    // Selesai
    isTesting = false;
    document.getElementById('btn-start-test').style.display = '';
    document.getElementById('btn-stop-test').style.display  = 'none';
    document.getElementById('progress-icon').className      = 'fa-solid fa-check-circle';
    document.getElementById('progress-icon').style.color    = '#00b894';
    document.getElementById('progress-title').textContent   = shouldStop
        ? 'Pengujian Dihentikan'
        : 'Pengujian Selesai!';

    if (resultsData.length > 0) {
        renderResults(paramLabels[testedParam]);
    }
}

function stopTesting() {
    shouldStop = true;
    document.getElementById('btn-stop-test').disabled = true;
}

function buildParams(jenis, pop, gen, cr, mr, testedParam, paramVal) {
    const p = { jenis_semester: jenis, pop_size: pop, max_gen: gen, crossover_rate: cr, mutation_rate: mr };
    p[testedParam] = paramVal;
    return p;
}

async function runGA(params) {
    const formData = new FormData();
    Object.keys(params).forEach(k => formData.append(k, params[k]));

    const resp = await fetch(BASE_URL + 'parametertuning/ajax_run_test', {
        method: 'POST',
        body:   formData
    });
    return await resp.json();
}

/* ════════════════════════════════════════════
   PROGRESS UI
════════════════════════════════════════════ */
function showProgressPanel(paramName) {
    const panel = document.getElementById('card-progress');
    panel.style.display = '';
    document.getElementById('progress-icon').className = 'fa-solid fa-spinner fa-spin';
    document.getElementById('progress-icon').style.color = '';
    document.getElementById('progress-title').textContent = `Menguji Parameter: ${paramName}`;
    document.getElementById('progress-bar').style.width  = '0%';
    document.getElementById('progress-log').innerHTML    = '';
    document.getElementById('progress-meta').innerHTML   = 'Memulai pengujian...';
    document.getElementById('progress-stats').textContent = '';
    panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function updateProgressUI(completed, total, metaHTML, statsText) {
    const pct = total > 0 ? Math.round((completed / total) * 100) : 0;
    document.getElementById('progress-bar').style.width   = pct + '%';
    document.getElementById('progress-meta').innerHTML    = metaHTML + ` &nbsp;<strong>${pct}%</strong>`;
    document.getElementById('progress-stats').textContent = statsText + ` — Total ${completed} / ${total} run selesai`;
}

function logProgress(html) {
    const log  = document.getElementById('progress-log');
    const line = document.createElement('div');
    line.className    = 'pt-log-line';
    line.innerHTML    = html;
    log.appendChild(line);
    log.scrollTop = log.scrollHeight;
}

/* ════════════════════════════════════════════
   RENDER RESULTS
════════════════════════════════════════════ */
function renderResults(paramLabel) {
    document.getElementById('results-section').style.display = '';
    document.getElementById('results-section').scrollIntoView({ behavior: 'smooth', block: 'start' });

    // Hitung statistik
    const stats = resultsData.map(function(d) {
        const fitnesses = d.runs.map(r => r.fitness);
        const times     = d.runs.map(r => r.waktu_ms);
        const hards     = d.runs.map(r => r.hard_violations);
        const softs     = d.runs.map(r => r.soft_violations);
        return {
            param_val:    d.param_val,
            avg_fitness:  avg(fitnesses),
            avg_time:     avg(times),
            avg_hard:     avg(hards),
            avg_soft:     avg(softs),
            min_fitness:  Math.min(...fitnesses),
            max_fitness:  Math.max(...fitnesses),
            std_fitness:  stdDev(fitnesses),
        };
    });

    // Summary cards (berdasarkan nilai param dengan fitness terbaik / terendah)
    const best = stats.reduce((a,b) => a.avg_fitness < b.avg_fitness ? a : b);
    renderSummaryCards(best, paramLabel, stats);

    // Tabel
    renderTable(stats, paramLabel);

    // Charts
    renderCharts(stats, paramLabel);
}

function renderSummaryCards(best, paramLabel, stats) {
    const avgFit  = avg(stats.map(s => s.avg_fitness));
    const avgTime = avg(stats.map(s => s.avg_time));
    const avgHard = avg(stats.map(s => s.avg_hard));
    const avgSoft = avg(stats.map(s => s.avg_soft));

    document.getElementById('result-summary-cards').innerHTML = `
        <div class="pt-summary-card">
            <div class="sc-icon sc-icon-fitness"><i class="fa-solid fa-trophy"></i></div>
            <div class="sc-val">${best.param_val}</div>
            <div class="sc-label">Nilai Terbaik (${paramLabel})</div>
        </div>
        <div class="pt-summary-card">
            <div class="sc-icon sc-icon-fitness"><i class="fa-solid fa-star"></i></div>
            <div class="sc-val">${best.avg_fitness.toFixed(2)}</div>
            <div class="sc-label">Fitness Terbaik (rata-rata)</div>
        </div>
        <div class="pt-summary-card">
            <div class="sc-icon sc-icon-time"><i class="fa-solid fa-clock"></i></div>
            <div class="sc-val">${avgTime.toFixed(0)} ms</div>
            <div class="sc-label">Rata-rata Waktu Komputasi</div>
        </div>
        <div class="pt-summary-card">
            <div class="sc-icon sc-icon-hard"><i class="fa-solid fa-circle-exclamation"></i></div>
            <div class="sc-val">${avgHard.toFixed(2)}</div>
            <div class="sc-label">Rata-rata Pelanggaran Hard</div>
        </div>
    `;
}

function renderTable(stats, paramLabel) {
    const minFit = Math.min(...stats.map(s => s.avg_fitness));
    let html = '';
    stats.forEach(function(s) {
        const isBest = (s.avg_fitness === minFit);
        html += `<tr>
            <td class="cell-param">${s.param_val}</td>
            <td class="${isBest ? 'cell-best' : ''}">${s.avg_fitness.toFixed(4)}</td>
            <td>${s.avg_time.toFixed(2)}</td>
            <td>${s.avg_hard.toFixed(2)}</td>
            <td>${s.avg_soft.toFixed(2)}</td>
            <td>${s.min_fitness.toFixed(4)}</td>
            <td>${s.max_fitness.toFixed(4)}</td>
            <td>${s.std_fitness.toFixed(4)}</td>
        </tr>`;
    });
    document.getElementById('results-tbody').innerHTML = html;
}

function renderCharts(stats, paramLabel) {
    const labels   = stats.map(s => String(s.param_val));
    const colorSet = generateColors(stats.length);

    destroyCharts();

    charts.fitness = buildChart('chart-fitness', 'bar', labels,
        stats.map(s => s.avg_fitness), 'Rata-rata Fitness', colorSet, paramLabel);

    charts.waktu = buildChart('chart-waktu', 'bar', labels,
        stats.map(s => s.avg_time), 'Waktu (ms)', colorSet, paramLabel);

    charts.hard = buildChart('chart-hard', 'bar', labels,
        stats.map(s => s.avg_hard), 'Pelanggaran Hard Constraint', colorSet, paramLabel);

    charts.soft = buildChart('chart-soft', 'bar', labels,
        stats.map(s => s.avg_soft), 'Pelanggaran Soft Constraint', colorSet, paramLabel);
}

function buildChart(id, type, labels, data, dataLabel, colors, xLabel) {
    const ctx = document.getElementById(id).getContext('2d');
    return new Chart(ctx, {
        type: type,
        data: {
            labels: labels,
            datasets: [{
                label: dataLabel,
                data: data,
                backgroundColor: colors.bg,
                borderColor: colors.border,
                borderWidth: 2,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: {
                    label: ctx => `${ctx.dataset.label}: ${parseFloat(ctx.raw).toFixed(4)}`
                }}
            },
            scales: {
                x: { title: { display: true, text: xLabel, font: { weight: 600 } } },
                y: { beginAtZero: true, title: { display: true, text: dataLabel } }
            }
        }
    });
}

function destroyCharts() {
    ['fitness','waktu','hard','soft'].forEach(function(k) {
        if (charts[k]) { charts[k].destroy(); delete charts[k]; }
    });
}

function generateColors(n) {
    const palette = [
        '#6c5ce7','#a29bfe','#00cec9','#00b894','#fdcb6e','#e17055','#fd79a8','#74b9ff','#55efc4','#ffeaa7'
    ];
    const bg     = [];
    const border = [];
    for (let i = 0; i < n; i++) {
        const c = palette[i % palette.length];
        bg.push(c + '33');
        border.push(c);
    }
    return { bg, border };
}

/* ════════════════════════════════════════════
   HELPERS
════════════════════════════════════════════ */
function avg(arr) {
    if (!arr.length) return 0;
    return arr.reduce(function(a, b) { return a + b; }, 0) / arr.length;
}

function stdDev(arr) {
    if (arr.length < 2) return 0;
    const mean = avg(arr);
    const sq   = arr.map(x => Math.pow(x - mean, 2));
    return Math.sqrt(avg(sq));
}

/* ── Export CSV ── */
function exportResults() {
    if (!resultsData.length) return;
    const testedParam = document.querySelector('input[name="test_param"]:checked').value;
    let csv = 'Nilai Parameter,Rata-rata Fitness,Rata-rata Waktu (ms),Rata-rata Hard Constraint,Rata-rata Soft Constraint,Min Fitness,Max Fitness,Std Dev Fitness\n';

    resultsData.forEach(function(d) {
        const fitnesses = d.runs.map(r => r.fitness);
        const times     = d.runs.map(r => r.waktu_ms);
        const hards     = d.runs.map(r => r.hard_violations);
        const softs     = d.runs.map(r => r.soft_violations);
        csv += [
            d.param_val,
            avg(fitnesses).toFixed(4),
            avg(times).toFixed(2),
            avg(hards).toFixed(2),
            avg(softs).toFixed(2),
            Math.min(...fitnesses).toFixed(4),
            Math.max(...fitnesses).toFixed(4),
            stdDev(fitnesses).toFixed(4)
        ].join(',') + '\n';
    });

    // Tambahkan detail per run di bawahnya
    csv += '\n\nDetail Run Per Nilai\n';
    csv += 'Nilai Parameter,Run,Fitness,Waktu (ms),Hard Violations,Soft Violations\n';
    resultsData.forEach(function(d) {
        d.runs.forEach(function(r, i) {
            csv += [d.param_val, i+1, r.fitness.toFixed(4), r.waktu_ms.toFixed(2), r.hard_violations, r.soft_violations].join(',') + '\n';
        });
    });

    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url  = URL.createObjectURL(blob);
    const a    = document.createElement('a');
    a.href     = url;
    a.download = `parameter_tuning_${testedParam}_${new Date().toISOString().slice(0,10)}.csv`;
    a.click();
    URL.revokeObjectURL(url);
}

// Enter key untuk tambah nilai
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('new-value-input').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') addTestValue();
    });
    update20RunParamsPreview();
    // Update preview saat parameter konstan berubah
    ['const_pop_size','const_max_gen','const_crossover','const_mutation','const_jenis_semester'].forEach(function(id) {
        document.getElementById(id).addEventListener('change', update20RunParamsPreview);
        document.getElementById(id).addEventListener('input', update20RunParamsPreview);
    });
});

/* ════════════════════════════════════════════
   PENGUJIAN 20x RUN KONSTAN
════════════════════════════════════════════ */

const RUNS_20X = 20;
let is20RunTesting  = false;
let should20RunStop = false;
let runs20Data      = []; // [{run, fitness, waktu_ms, hard_violations, soft_violations, iterasi}]
let charts20Run     = {};

function update20RunParamsPreview() {
    const pop  = document.getElementById('const_pop_size').value;
    const gen  = document.getElementById('const_max_gen').value;
    const cr   = parseFloat(document.getElementById('const_crossover').value).toFixed(2);
    const mr   = parseFloat(document.getElementById('const_mutation').value).toFixed(3);
    const sem  = document.getElementById('const_jenis_semester').value;

    document.getElementById('params-preview-20run').innerHTML = `
        <div class="pt-20run-param-chip">
            <span class="chip-icon"><i class="fa-solid fa-calendar-alt"></i></span>
            <span class="chip-label">Semester</span>
            <span class="chip-value">${sem}</span>
        </div>
        <div class="pt-20run-param-chip">
            <span class="chip-icon"><i class="fa-solid fa-users"></i></span>
            <span class="chip-label">Populasi</span>
            <span class="chip-value">${pop}</span>
        </div>
        <div class="pt-20run-param-chip">
            <span class="chip-icon"><i class="fa-solid fa-rotate"></i></span>
            <span class="chip-label">Generasi</span>
            <span class="chip-value">${gen}</span>
        </div>
        <div class="pt-20run-param-chip">
            <span class="chip-icon"><i class="fa-solid fa-code-merge"></i></span>
            <span class="chip-label">Crossover</span>
            <span class="chip-value">${cr}</span>
        </div>
        <div class="pt-20run-param-chip">
            <span class="chip-icon"><i class="fa-solid fa-dna"></i></span>
            <span class="chip-label">Mutasi</span>
            <span class="chip-value">${mr}</span>
        </div>
    `;
}

async function start20RunTest() {
    if (is20RunTesting) return;

    // Baca parameter konstan
    const jenis_semester = document.getElementById('const_jenis_semester').value;
    const pop_size       = parseInt(document.getElementById('const_pop_size').value);
    const max_gen        = parseInt(document.getElementById('const_max_gen').value);
    const crossover_rate = parseFloat(document.getElementById('const_crossover').value);
    const mutation_rate  = parseFloat(document.getElementById('const_mutation').value);

    // Validasi
    if (pop_size <= 0 || max_gen <= 0) {
        Swal.fire({ icon: 'warning', title: 'Parameter Tidak Valid', text: 'Jumlah Populasi dan Generasi harus lebih dari 0.' });
        return;
    }
    if (crossover_rate <= 0 || crossover_rate > 1) {
        Swal.fire({ icon: 'warning', title: 'Parameter Tidak Valid', text: 'Prob. Crossover harus antara 0 dan 1.' });
        return;
    }
    if (mutation_rate <= 0 || mutation_rate > 1) {
        Swal.fire({ icon: 'warning', title: 'Parameter Tidak Valid', text: 'Prob. Mutasi harus antara 0 dan 1.' });
        return;
    }

    is20RunTesting  = true;
    should20RunStop = false;
    runs20Data      = [];

    // UI
    document.getElementById('btn-start-20run').style.display = 'none';
    document.getElementById('btn-stop-20run').style.display  = '';
    document.getElementById('btn-stop-20run').disabled       = false;
    document.getElementById('results-section-20run').style.display = 'none';
    show20RunProgress();

    const params = {
        jenis_semester: jenis_semester,
        pop_size:       pop_size,
        max_gen:        max_gen,
        crossover_rate: crossover_rate,
        mutation_rate:  mutation_rate
    };

    for (let run = 1; run <= RUNS_20X; run++) {
        if (should20RunStop) break;

        update20RunProgressUI(
            run - 1, RUNS_20X,
            `Run <strong>${run}</strong> / ${RUNS_20X}`,
            `Pop=${pop_size}, Gen=${max_gen}, CR=${crossover_rate}, MR=${mutation_rate}`
        );

        log20RunProgress(`<span class="log-tag">[Run ${run}/${RUNS_20X}]</span> Menjalankan GA...`);

        try {
            const result = await runGA(params);
            if (result.status === 'success') {
                runs20Data.push({
                    run:             run,
                    fitness:         result.fitness,
                    waktu_ms:        result.waktu_ms,
                    hard_violations: result.hard_violations,
                    soft_violations: result.soft_violations,
                    iterasi:         result.iterasi || max_gen,
                });
                log20RunProgress(`<span class="log-tag">[Run ${run}]</span> <span class="log-ok">✓</span> Fitness: ${result.fitness.toFixed(4)}, Waktu: ${result.waktu_ms.toFixed(0)}ms, HC: ${result.hard_violations}, SC: ${result.soft_violations}`);
            } else {
                log20RunProgress(`<span class="log-tag">[Run ${run}]</span> <span class="log-err">✗</span> Error: ${result.message}`);
            }
        } catch (err) {
            log20RunProgress(`<span class="log-tag">[Run ${run}]</span> <span class="log-err">✗</span> Network error: ${err.message}`);
        }

        update20RunProgressUI(
            run, RUNS_20X,
            `Run <strong>${run}</strong> / ${RUNS_20X} selesai`,
            `Pop=${pop_size}, Gen=${max_gen}, CR=${crossover_rate}, MR=${mutation_rate}`
        );
    }

    // Selesai
    is20RunTesting = false;
    document.getElementById('btn-start-20run').style.display = '';
    document.getElementById('btn-stop-20run').style.display  = 'none';
    document.getElementById('progress-icon-20run').className = 'fa-solid fa-check-circle';
    document.getElementById('progress-icon-20run').style.color = '#00b894';
    document.getElementById('progress-title-20run').textContent = should20RunStop
        ? 'Pengujian 20x Run Dihentikan'
        : 'Pengujian 20x Run Selesai!';

    if (runs20Data.length > 0) {
        render20RunResults();
    }
}

function stop20RunTest() {
    should20RunStop = true;
    document.getElementById('btn-stop-20run').disabled = true;
}

function reset20Run() {
    if (is20RunTesting) {
        Swal.fire({ icon: 'warning', title: 'Pengujian Berjalan', text: 'Hentikan pengujian terlebih dahulu.' });
        return;
    }
    runs20Data = [];
    document.getElementById('results-section-20run').style.display = 'none';
    document.getElementById('card-progress-20run').style.display   = 'none';
    destroy20RunCharts();
    Swal.fire({ icon: 'success', title: 'Reset', text: 'Hasil 20x Run telah dihapus.', timer: 1200, showConfirmButton: false });
}

/* ── 20 Run Progress UI ── */
function show20RunProgress() {
    const panel = document.getElementById('card-progress-20run');
    panel.style.display = '';
    document.getElementById('progress-icon-20run').className    = 'fa-solid fa-spinner fa-spin';
    document.getElementById('progress-icon-20run').style.color  = '';
    document.getElementById('progress-title-20run').textContent = 'Pengujian 20x Run Berlangsung...';
    document.getElementById('progress-bar-20run').style.width   = '0%';
    document.getElementById('progress-log-20run').innerHTML     = '';
    document.getElementById('progress-meta-20run').innerHTML    = 'Memulai pengujian...';
    document.getElementById('progress-stats-20run').textContent = '';
    panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function update20RunProgressUI(completed, total, metaHTML, statsText) {
    const pct = total > 0 ? Math.round((completed / total) * 100) : 0;
    document.getElementById('progress-bar-20run').style.width   = pct + '%';
    document.getElementById('progress-meta-20run').innerHTML    = metaHTML + ` &nbsp;<strong>${pct}%</strong>`;
    document.getElementById('progress-stats-20run').textContent = statsText + ` — ${completed} / ${total} run selesai`;
}

function log20RunProgress(html) {
    const log  = document.getElementById('progress-log-20run');
    const line = document.createElement('div');
    line.className = 'pt-log-line';
    line.innerHTML = html;
    log.appendChild(line);
    log.scrollTop = log.scrollHeight;
}

/* ── 20 Run Render Results ── */
function render20RunResults() {
    document.getElementById('results-section-20run').style.display = '';
    document.getElementById('results-section-20run').scrollIntoView({ behavior: 'smooth', block: 'start' });

    const fitnesses = runs20Data.map(r => r.fitness);
    const times     = runs20Data.map(r => r.waktu_ms);
    const hards     = runs20Data.map(r => r.hard_violations);
    const softs     = runs20Data.map(r => r.soft_violations);

    const stats20 = {
        avg_fitness:  avg(fitnesses),
        min_fitness:  Math.min(...fitnesses),
        max_fitness:  Math.max(...fitnesses),
        std_fitness:  stdDev(fitnesses),
        avg_time:     avg(times),
        min_time:     Math.min(...times),
        max_time:     Math.max(...times),
        avg_hard:     avg(hards),
        avg_soft:     avg(softs),
        total_runs:   runs20Data.length,
    };

    // Summary cards
    render20RunSummary(stats20);

    // Tabel detail
    render20RunTable(stats20);

    // Charts
    render20RunCharts(stats20);

    // Boxplot visual
    render20RunBoxplot(stats20);
}

function render20RunSummary(stats) {
    document.getElementById('result-summary-20run').innerHTML = `
        <div class="pt-summary-card">
            <div class="sc-icon sc-icon-fitness"><i class="fa-solid fa-star"></i></div>
            <div class="sc-val">${stats.avg_fitness.toFixed(4)}</div>
            <div class="sc-label">Rata-rata Fitness (${stats.total_runs} run)</div>
        </div>
        <div class="pt-summary-card">
            <div class="sc-icon sc-icon-time"><i class="fa-solid fa-clock"></i></div>
            <div class="sc-val">${stats.avg_time.toFixed(0)} ms</div>
            <div class="sc-label">Rata-rata Waktu Komputasi</div>
        </div>
        <div class="pt-summary-card">
            <div class="sc-icon sc-icon-hard"><i class="fa-solid fa-shield-halved"></i></div>
            <div class="sc-val">${stats.std_fitness.toFixed(4)}</div>
            <div class="sc-label">Std Dev Fitness (Stabilitas)</div>
        </div>
        <div class="pt-summary-card">
            <div class="sc-icon sc-icon-soft"><i class="fa-solid fa-arrows-up-down"></i></div>
            <div class="sc-val">${stats.min_fitness.toFixed(4)} – ${stats.max_fitness.toFixed(4)}</div>
            <div class="sc-label">Rentang Fitness (Min – Max)</div>
        </div>
    `;
}

function render20RunTable(stats) {
    const bestFitness  = stats.min_fitness;
    const worstFitness = stats.max_fitness;

    let tbody = '';
    runs20Data.forEach(function(r) {
        const isBest  = (r.fitness === bestFitness);
        const isWorst = (r.fitness === worstFitness);
        const rowClass = isBest ? 'cell-best-run' : (isWorst ? 'cell-worst-run' : '');
        tbody += `<tr class="${rowClass}">
            <td class="cell-run">${r.run}</td>
            <td>${r.fitness.toFixed(4)} ${isBest ? '<i class="fa-solid fa-trophy" style="color:#00b894;font-size:11px;"></i>' : ''} ${isWorst ? '<i class="fa-solid fa-arrow-down" style="color:#e17055;font-size:11px;"></i>' : ''}</td>
            <td>${r.waktu_ms.toFixed(2)}</td>
            <td>${r.hard_violations}</td>
            <td>${r.soft_violations}</td>
            <td>${r.iterasi}</td>
        </tr>`;
    });
    document.getElementById('results-tbody-20run').innerHTML = tbody;

    // Footer: statistik
    document.getElementById('results-tfoot-20run').innerHTML = `
        <tr>
            <td><strong>Rata-rata</strong></td>
            <td><strong>${stats.avg_fitness.toFixed(4)}</strong></td>
            <td><strong>${stats.avg_time.toFixed(2)}</strong></td>
            <td><strong>${stats.avg_hard.toFixed(2)}</strong></td>
            <td><strong>${stats.avg_soft.toFixed(2)}</strong></td>
            <td>—</td>
        </tr>
        <tr>
            <td><strong>Min</strong></td>
            <td>${stats.min_fitness.toFixed(4)}</td>
            <td>${stats.min_time.toFixed(2)}</td>
            <td>${Math.min(...runs20Data.map(r=>r.hard_violations))}</td>
            <td>${Math.min(...runs20Data.map(r=>r.soft_violations))}</td>
            <td>—</td>
        </tr>
        <tr>
            <td><strong>Max</strong></td>
            <td>${stats.max_fitness.toFixed(4)}</td>
            <td>${stats.max_time.toFixed(2)}</td>
            <td>${Math.max(...runs20Data.map(r=>r.hard_violations))}</td>
            <td>${Math.max(...runs20Data.map(r=>r.soft_violations))}</td>
            <td>—</td>
        </tr>
        <tr>
            <td><strong>Std Dev</strong></td>
            <td>${stats.std_fitness.toFixed(4)}</td>
            <td>${stdDev(runs20Data.map(r=>r.waktu_ms)).toFixed(2)}</td>
            <td>${stdDev(runs20Data.map(r=>r.hard_violations)).toFixed(2)}</td>
            <td>${stdDev(runs20Data.map(r=>r.soft_violations)).toFixed(2)}</td>
            <td>—</td>
        </tr>
    `;
}

function render20RunCharts(stats) {
    const labels = runs20Data.map(r => 'Run ' + r.run);
    destroy20RunCharts();

    // Fitness per run – line chart
    const ctxF = document.getElementById('chart-20run-fitness').getContext('2d');
    charts20Run.fitness = new Chart(ctxF, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Fitness',
                data: runs20Data.map(r => r.fitness),
                borderColor: '#6c5ce7',
                backgroundColor: 'rgba(108,92,231,0.1)',
                fill: true,
                tension: 0.3,
                pointBackgroundColor: runs20Data.map(r =>
                    r.fitness === stats.min_fitness ? '#00b894' :
                    r.fitness === stats.max_fitness ? '#e17055' : '#6c5ce7'
                ),
                pointRadius: 5,
                pointHoverRadius: 8,
                borderWidth: 2.5,
            }, {
                label: 'Rata-rata',
                data: Array(runs20Data.length).fill(stats.avg_fitness),
                borderColor: '#fdcb6e',
                borderDash: [8, 4],
                borderWidth: 2,
                pointRadius: 0,
                fill: false,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top', labels: { font: { size: 12 } } },
                tooltip: { callbacks: {
                    label: ctx => `${ctx.dataset.label}: ${parseFloat(ctx.raw).toFixed(4)}`
                }}
            },
            scales: {
                x: { title: { display: true, text: 'Run Ke-', font: { weight: 600 } } },
                y: { title: { display: true, text: 'Fitness' } }
            }
        }
    });

    // Waktu per run – bar chart
    const ctxW = document.getElementById('chart-20run-waktu').getContext('2d');
    charts20Run.waktu = new Chart(ctxW, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Waktu (ms)',
                data: runs20Data.map(r => r.waktu_ms),
                backgroundColor: runs20Data.map((r, i) => {
                    const hue = 170 + (i * 5);
                    return `hsla(${hue}, 70%, 50%, 0.6)`;
                }),
                borderColor: runs20Data.map((r, i) => {
                    const hue = 170 + (i * 5);
                    return `hsl(${hue}, 70%, 45%)`;
                }),
                borderWidth: 1.5,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: {
                    label: ctx => `Waktu: ${parseFloat(ctx.raw).toFixed(2)} ms`
                }}
            },
            scales: {
                x: { title: { display: true, text: 'Run Ke-', font: { weight: 600 } } },
                y: { beginAtZero: true, title: { display: true, text: 'Waktu (ms)' } }
            }
        }
    });

    // Hard & Soft violations – stacked bar
    const ctxV = document.getElementById('chart-20run-violations').getContext('2d');
    charts20Run.violations = new Chart(ctxV, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Hard Constraint',
                    data: runs20Data.map(r => r.hard_violations),
                    backgroundColor: 'rgba(225,112,85,0.6)',
                    borderColor: '#e17055',
                    borderWidth: 1.5,
                    borderRadius: 4,
                },
                {
                    label: 'Soft Constraint',
                    data: runs20Data.map(r => r.soft_violations),
                    backgroundColor: 'rgba(253,203,110,0.6)',
                    borderColor: '#fdcb6e',
                    borderWidth: 1.5,
                    borderRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top', labels: { font: { size: 12 } } },
            },
            scales: {
                x: { stacked: true, title: { display: true, text: 'Run Ke-', font: { weight: 600 } } },
                y: { stacked: true, beginAtZero: true, title: { display: true, text: 'Jumlah Pelanggaran' } }
            }
        }
    });
}

function render20RunBoxplot(stats) {
    const fitnesses = runs20Data.map(r => r.fitness).sort((a,b) => a-b);
    const q1   = percentile(fitnesses, 25);
    const med  = percentile(fitnesses, 50);
    const q3   = percentile(fitnesses, 75);
    const minF = stats.min_fitness;
    const maxF = stats.max_fitness;

    // Scale all values relative to the range
    const range = maxF - minF || 1;

    const container = document.getElementById('boxplot-20run');
    container.innerHTML = `
        <div class="pt-boxplot-row">
            <span class="pt-boxplot-label">Minimum</span>
            <span class="pt-boxplot-val">${minF.toFixed(4)}</span>
        </div>
        <div class="pt-boxplot-row">
            <span class="pt-boxplot-label">Q1 (25%)</span>
            <span class="pt-boxplot-val">${q1.toFixed(4)}</span>
        </div>
        <div class="pt-boxplot-row">
            <span class="pt-boxplot-label">Median</span>
            <span class="pt-boxplot-val" style="color:#e17055;">${med.toFixed(4)}</span>
        </div>
        <div class="pt-boxplot-row">
            <span class="pt-boxplot-label">Q3 (75%)</span>
            <span class="pt-boxplot-val">${q3.toFixed(4)}</span>
        </div>
        <div class="pt-boxplot-row">
            <span class="pt-boxplot-label">Maximum</span>
            <span class="pt-boxplot-val">${maxF.toFixed(4)}</span>
        </div>
        <div class="pt-boxplot-row">
            <span class="pt-boxplot-label">Rata-rata</span>
            <span class="pt-boxplot-val" style="color:#00b894;">${stats.avg_fitness.toFixed(4)}</span>
        </div>
        <div class="pt-boxplot-row">
            <span class="pt-boxplot-label">Std Dev</span>
            <span class="pt-boxplot-val" style="color:#fdcb6e;">${stats.std_fitness.toFixed(4)}</span>
        </div>
        <div style="margin-top:8px;">
            <div class="pt-boxplot-bar-wrap">
                <div class="pt-boxplot-bar" style="left:${((q1-minF)/range)*100}%;width:${((q3-q1)/range)*100}%;"></div>
                <div class="pt-boxplot-median" style="left:${((med-minF)/range)*100}%;"></div>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--pt-text-muted);margin-top:4px;">
                <span>${minF.toFixed(4)}</span>
                <span>${maxF.toFixed(4)}</span>
            </div>
        </div>
    `;
}

function percentile(sortedArr, p) {
    if (sortedArr.length === 0) return 0;
    const idx = (p / 100) * (sortedArr.length - 1);
    const lo  = Math.floor(idx);
    const hi  = Math.ceil(idx);
    if (lo === hi) return sortedArr[lo];
    return sortedArr[lo] + (sortedArr[hi] - sortedArr[lo]) * (idx - lo);
}

function destroy20RunCharts() {
    ['fitness','waktu','violations'].forEach(function(k) {
        if (charts20Run[k]) { charts20Run[k].destroy(); delete charts20Run[k]; }
    });
}

/* ── Export CSV 20 Run ── */
function export20RunResults() {
    if (!runs20Data.length) return;

    const pop  = document.getElementById('const_pop_size').value;
    const gen  = document.getElementById('const_max_gen').value;
    const cr   = document.getElementById('const_crossover').value;
    const mr   = document.getElementById('const_mutation').value;
    const sem  = document.getElementById('const_jenis_semester').value;

    let csv = 'Pengujian 20x Run - Parameter Konstan\n';
    csv += `Semester,${sem}\n`;
    csv += `Populasi,${pop}\n`;
    csv += `Generasi,${gen}\n`;
    csv += `Crossover Rate,${cr}\n`;
    csv += `Mutation Rate,${mr}\n`;
    csv += `Jumlah Run,${runs20Data.length}\n\n`;

    csv += 'Run Ke-,Fitness,Waktu (ms),Hard Violations,Soft Violations,Iterasi\n';
    runs20Data.forEach(function(r) {
        csv += [r.run, r.fitness.toFixed(4), r.waktu_ms.toFixed(2), r.hard_violations, r.soft_violations, r.iterasi].join(',') + '\n';
    });

    // Statistik
    const fitnesses = runs20Data.map(r => r.fitness);
    const times     = runs20Data.map(r => r.waktu_ms);
    csv += '\nStatistik\n';
    csv += `Rata-rata Fitness,${avg(fitnesses).toFixed(4)}\n`;
    csv += `Min Fitness,${Math.min(...fitnesses).toFixed(4)}\n`;
    csv += `Max Fitness,${Math.max(...fitnesses).toFixed(4)}\n`;
    csv += `Std Dev Fitness,${stdDev(fitnesses).toFixed(4)}\n`;
    csv += `Rata-rata Waktu (ms),${avg(times).toFixed(2)}\n`;
    csv += `Min Waktu (ms),${Math.min(...times).toFixed(2)}\n`;
    csv += `Max Waktu (ms),${Math.max(...times).toFixed(2)}\n`;

    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url  = URL.createObjectURL(blob);
    const a    = document.createElement('a');
    a.href     = url;
    a.download = `pengujian_20run_konstan_${new Date().toISOString().slice(0,10)}.csv`;
    a.click();
    URL.revokeObjectURL(url);
}
</script>

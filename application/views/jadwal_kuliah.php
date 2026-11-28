<main class="main-content">
    <h1 class="page-title">Jadwal Kuliah</h1>
    
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success" style="background-color: #d1e7dd; color: #0f5132; padding: 12px 16px; border-radius: var(--radius-md); margin-top: 15px; margin-bottom: 15px; border: 1px solid #badbcc; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($this->session->flashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($is_empty_state)): ?>
        <div class="empty-state-container" style="background: var(--surface-color); border: 1px dashed #cbd5e1; border-radius: var(--radius-lg); padding: 4rem 2rem; text-align: center; margin-top: 1.5rem; box-shadow: var(--shadow-sm);">
            <div class="empty-state-icon" style="width: 5rem; height: 5rem; background: #eff6ff; color: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.25rem; margin: 0 auto 1.5rem auto;">
                <i class="fa-solid fa-calendar-xmark"></i>
            </div>
            <h2 style="font-size: 1.35rem; font-weight: 700; color: #1e293b; margin-bottom: 0.75rem;">Jadwal Belum Dibangkitkan</h2>
            <p style="font-size: 0.975rem; color: #64748b; max-width: 540px; margin: 0 auto 2rem auto; line-height: 1.6;">
                Jadwal kuliah untuk semester ini belum dibangkitkan. Silakan menuju halaman Generate Jadwal untuk menyusun jadwal baru.
            </p>
            <a href="<?= site_url('jadwal/generate') ?>" class="btn-primary" style="text-decoration: none; padding: 10px 24px; font-size: 14px; font-weight: 600; border-radius: 8px; display: inline-flex; align-items: center; gap: 8px; background-color: #4f46e5; color: white; box-shadow: 0 2px 4px rgba(79, 70, 229, 0.25);">
                <i class="fa-solid fa-wand-magic-sparkles"></i> Ke Halaman Generate Jadwal
            </a>
        </div>
    <?php else: ?>
    
    <div class="action-bar" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <div class="btn-group">
            <button class="btn-action" id="btn-copy">Copy</button>
            <button class="btn-action" id="btn-csv">CSV</button>
            <button class="btn-action" id="btn-excel">Excel</button>
            <button class="btn-action" id="btn-pdf">PDF</button>
            <button class="btn-action" id="btn-print">Print</button>
        </div>
        <button class="btn-action" id="btn-arsipkan" style="background-color: #ef4444; color: white; border-color: #ef4444; display: inline-flex; align-items: center; gap: 6px; font-weight: 600; padding: 8px 16px; border-radius: var(--radius-md); cursor: pointer; transition: background-color 0.2s;">
            <i class="fa-solid fa-box-archive"></i> Arsipkan Jadwal
        </button>
    </div>
    
    <div class="flex-between" style="align-items: center;">
        <div>
            <div>Jenis Semester : <?= isset($semester) ? htmlspecialchars($semester) : 'Ganjil' ?></div>
            <div>Tahun Ajar &nbsp;&nbsp;&nbsp;&nbsp;: <?= isset($tahun_akademik) ? htmlspecialchars($tahun_akademik) : '2024/2025' ?></div>
        </div>
        
        <div class="search-box">
            <label class="form-label" style="margin-bottom: 0;">Search :</label>
            <input type="text" class="search-input" id="search-input" placeholder="Cari jadwal...">
        </div>
    </div>

    <div class="flex-between" style="margin-top: 20px; align-items: center; flex-wrap: wrap;">
        <div class="btn-group" style="margin-bottom: 15px;">
            <button class="btn-action active" id="btn-list-view" style="background-color: #6c5ce7; color: white;">Tabel List</button>
            <button class="btn-action" id="btn-matrix-view">Tabel Matriks</button>
            <button class="btn-action" id="btn-room-view">Matriks Ruangan</button>
        </div>

        <div id="matrix-size-control" style="display: none; align-items: center; gap: 8px; margin-bottom: 15px;">
            <label style="font-weight: 600; color: #475569; font-size: 14px;">Ukuran:</label>
            <select id="matrix-size-selector" class="form-control" style="width: 120px; height: 38px; padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background-color: #fff; font-family: inherit;">
                <option value="compact">Ringkas</option>
                <option value="medium" selected>Sedang</option>
                <option value="large">Lebar</option>
            </select>
        </div>
    </div>

    <?php
    if (!function_exists('get_course_style')) {
        function get_course_style($course_name) {
            $num = crc32($course_name);
            $hue = abs($num) % 360;
            return [
                'bg' => "hsl($hue, 85%, 96%)",
                'border' => "hsl($hue, 70%, 45%)",
                'text' => "hsl($hue, 85%, 15%)"
            ];
        }
    }

    $hari_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    $slot_starts = ['07:00','07:50','08:40','09:30','10:20','11:10','13:00','13:50','14:40','15:30','16:20','17:10'];
    $times = [
        '07:00' => '07:00 - 07:50',
        '07:50' => '07:50 - 08:40',
        '08:40' => '08:40 - 09:30',
        '09:30' => '09:30 - 10:20',
        '10:20' => '10:20 - 11:10',
        '11:10' => '11:10 - 12:00',
        '13:00' => '13:00 - 13:50',
        '13:50' => '13:50 - 14:40',
        '14:40' => '14:40 - 15:30',
        '15:30' => '15:30 - 16:20',
        '16:20' => '16:20 - 17:10',
        '17:10' => '17:10 - 18:00'
    ];
    $matrix = [];
    foreach ($slot_starts as $t) {
        foreach ($hari_list as $h) {
            $matrix[$t][$h] = [];
        }
    }

    // Inisialisasi matriks ketersediaan ruangan
    $room_matrix = [];
    foreach ($hari_list as $h) {
        foreach ($ruang_options as $r) {
            foreach ($slot_starts as $t) {
                $room_matrix[$h][$r['value']][$t] = null;
            }
        }
    }

    if (!empty($jadwal_terakhir)) {
        foreach ($jadwal_terakhir as $row) {
            $waktu = $row['waktu'];
            $parts = explode(' - ', $waktu);
            if (count($parts) == 2) {
                $start = $parts[0];
                $end = $parts[1];
                
                $start_hour = (int)substr($start, 0, 2);
                $start_min = (int)substr($start, 3, 2);
                $end_hour = (int)substr($end, 0, 2);
                $end_min = (int)substr($end, 3, 2);
                
                $dur_min = ($end_hour * 60 + $end_min) - ($start_hour * 60 + $start_min);
                $sks = round($dur_min / 50);
                
                $start_idx = array_search($start, $slot_starts);
                if ($start_idx !== false) {
                    for ($step = 0; $step < $sks; $step++) {
                        if (isset($slot_starts[$start_idx + $step])) {
                            $slot_time = $slot_starts[$start_idx + $step];
                            $matrix[$slot_time][$row['hari']][] = $row;
                            
                            // Isi matriks ketersediaan ruangan
                            $id_ruang = isset($row['raw']['kode_ruangan']) ? $row['raw']['kode_ruangan'] : null;
                            if ($id_ruang) {
                                $room_matrix[$row['hari']][$id_ruang][$slot_time] = $row;
                            }
                        }
                    }
                }
            }
        }
    }
    ?>
    
    <div class="table-container" style="background:#fff; padding:15px; border-radius:10px;">
        <div id="list-view">
            <?php if (!empty($jadwal_terakhir)): ?>
            <div style="margin-bottom: 15px; text-align: left; display: flex; gap: 10px; flex-wrap: wrap;">
                <?php if (!empty($id_riwayat)): ?>
                <button class="btn-soft-primary" id="btnTambahJadwalManual">Tambah Jadwal Manual</button>
                <?php endif; ?>
                <button class="btn-soft-danger" id="btnCekBentrokan" style="background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; font-weight: 500; border-radius: 6px; padding: 8px 16px; font-size: 14px; cursor: pointer; transition: all 0.2s;">
                    <i class="fa-solid fa-triangle-exclamation"></i> Cek Bentrokan Jadwal
                </button>
            </div>
            <?php endif; ?>

            <table class="data-table" id="jadwal-table">
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Mata Kuliah</th>
                        <th>Dosen</th>
                        <th>Ruang</th>
                        <?php if (!empty($id_riwayat)): ?>
                        <th style="width: 150px; text-align: center;">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($jadwal_terakhir)): ?>
                        <?php foreach($jadwal_terakhir as $row): ?>
                        <tr>
                            <td><?= $row['hari'] ?></td>
                            <td><?= $row['waktu'] ?></td>
                            <td><?= $row['mata_kuliah'] ?><br><small>(<?= $row['kelompok'] ?>)</small></td>
                            <td><?= $row['dosen'] ?></td>
                            <td><?= $row['ruang'] ?></td>
                            <?php if (!empty($id_riwayat)): ?>
                            <td>
                                <div style="display: flex; justify-content: center; gap: 8px; align-items: center; width: 100%;">
                                    <button class="btn-soft-warning btn-edit" data-id="<?= isset($row['id_detail']) ? $row['id_detail'] : '' ?>" data-raw='<?= htmlspecialchars(json_encode(isset($row['raw']) ? $row['raw'] : []), ENT_QUOTES, 'UTF-8') ?>' style="margin: 0;">Ubah</button>
                                    <button class="btn-soft-danger btn-delete" data-id="<?= isset($row['id_detail']) ? $row['id_detail'] : '' ?>">Hapus</button>
                                </div>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= !empty($id_riwayat) ? '6' : '5' ?>" style="text-align: center;">Belum ada jadwal yang disimpan. Silakan generate jadwal terlebih dahulu.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div id="matrix-view" style="display:none; overflow-x: auto;">
            <table class="data-table matrix-medium" id="jadwal-matrix-table" style="min-width: 800px; text-align:center;">
                <thead>
                    <tr>
                        <th>Jam</th>
                        <?php foreach($hari_list as $h): ?>
                        <th><?= $h ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($jadwal_terakhir)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">Belum ada jadwal yang disimpan. Silakan generate jadwal terlebih dahulu.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($slot_starts as $idx => $t): ?>
                        <tr>
                            <td style="font-weight:bold; white-space:nowrap;"><?= $times[$t] ?></td>
                            <?php foreach($hari_list as $h): ?>
                                <?php $cell_items = $matrix[$t][$h]; ?>
                                <td style="vertical-align: top; padding: 8px; background-color: <?= !empty($cell_items) ? '#f8fafc' : 'transparent' ?>; border: 1px solid #cbd5e1;">
                                    <?php if (!empty($cell_items)): ?>
                                        <?php foreach ($cell_items as $item): ?>
                                            <?php $c_style = get_course_style($item['mata_kuliah']); ?>
                                            <div class="matrix-card" style="padding: 6px; margin-bottom: 6px; background: <?= $c_style['bg'] ?>; border-radius: 6px; border-left: 4px solid <?= $c_style['border'] ?>; box-shadow: 0 1px 3px rgba(0,0,0,0.05); text-align: left;">
                                                <strong class="matrix-card-title" style="font-size: 0.85rem; color: <?= $c_style['text'] ?>; display: block; line-height: 1.2;"><?= htmlspecialchars($item['mata_kuliah']) ?></strong>
                                                <div class="matrix-card-detail" style="font-size: 0.75rem; color: #475569; margin-top: 3px; line-height: 1.2;">
                                                    <strong><?= htmlspecialchars($item['kelompok']) ?></strong> | <span style="color:#ef4444; font-weight: 500;"><i class="fas fa-map-marker-alt" style="font-size:0.7rem;"></i> <?= htmlspecialchars($item['ruang']) ?></span>
                                                </div>
                                                <div class="matrix-card-detail" style="font-size: 0.75rem; color: #64748b; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($item['dosen']) ?>">
                                                    <?= htmlspecialchars($item['dosen']) ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div id="room-view" style="display:none;">
            <div style="margin-bottom: 20px; display: flex; align-items: center; gap: 10px; justify-content: flex-start;">
                <label style="font-weight: 600; color: #475569;">Pilih Hari:</label>
                <select id="room-day-selector" class="form-control" style="width: 150px; height: 38px; padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background-color: #fff; display: inline-block;">
                    <option value="Senin">Senin</option>
                    <option value="Selasa">Selasa</option>
                    <option value="Rabu">Rabu</option>
                    <option value="Kamis">Kamis</option>
                    <option value="Jumat">Jumat</option>
                </select>
            </div>

            <?php if (empty($jadwal_terakhir)): ?>
                <div style="text-align: center; padding: 20px; color: #64748b;">
                    Belum ada jadwal yang disimpan. Silakan generate jadwal terlebih dahulu.
                </div>
            <?php else: ?>
                <?php foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $day): ?>
                <div class="room-matrix-table-wrapper" id="room-matrix-<?= $day ?>" style="display: <?= $day === 'Senin' ? 'block' : 'none' ?>; overflow-x: auto;">
                    <table class="data-table" id="room-matrix-table-<?= $day ?>" style="min-width: 800px; text-align:center; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th style="width: 150px; text-align: left;">Nama Ruangan</th>
                                <?php foreach($slot_starts as $t): ?>
                                <th style="font-size: 0.8rem; padding: 10px 4px; white-space: nowrap;"><?= $t ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($ruang_options as $r): ?>
                            <tr>
                                <td style="font-weight:bold; text-align:left; white-space: nowrap;"><?= htmlspecialchars($r['label']) ?></td>
                                <?php foreach($slot_starts as $t): ?>
                                    <?php 
                                    $item = $room_matrix[$day][$r['value']][$t];
                                    if ($item !== null): 
                                    ?>
                                        <td style="background-color: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 8px 4px; cursor: help;" title="<?= htmlspecialchars($item['mata_kuliah']) ?> (<?= htmlspecialchars($item['kelompok']) ?>)&#10;Dosen: <?= htmlspecialchars($item['dosen']) ?>&#10;Waktu: <?= htmlspecialchars($item['waktu']) ?>">
                                            <div style="font-size: 0.75rem; font-weight: 700;">TERPAKAI</div>
                                        </td>
                                    <?php else: ?>
                                        <td style="background-color: #dcfce7; border: 1px solid #bbf7d0; color: #166534; padding: 8px 4px;">
                                            <div style="font-size: 0.75rem; font-weight: 700;">KOSONG</div>
                                        </td>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal Hasil Cek Bentrokan -->
    <div id="bentrokanModal" class="modal" style="display: none;">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h2 id="bentrokanModalTitle" style="font-size: 1.25rem; font-weight: 600; display: flex; align-items: center; gap: 0.5rem; margin: 0; color: #0f172a;">
                    <i class="fa-solid fa-circle-exclamation" style="color: #ef4444;"></i> Hasil Cek Bentrokan Jadwal
                </h2>
                <span class="close-modal" id="closeBentrokanModal">&times;</span>
            </div>
            <div class="modal-body" style="padding-top: 10px;">
                <div id="bentrokanModalStatus" style="padding: 1rem; border-radius: 8px; margin-bottom: 1rem; font-weight: 600;"></div>
                
                <div id="bentrokanListContainer" style="max-height: 300px; overflow-y: auto; display: none; border: 1px solid #fee2e2; border-radius: 6px; padding: 0.5rem 1rem; background: #fff5f5;">
                    <ul id="bentrokanList" style="margin: 0; padding-left: 0; font-size: 0.9rem; color: #374151; line-height: 1.6; list-style-type: none;">
                        <!-- Items inserted via JS -->
                    </ul>
                </div>
            </div>
            <div class="modal-footer" style="margin-top: 20px; text-align: right; border-top: 1px solid #eee; padding-top: 15px;">
                <button type="button" class="btn-action btn-confirm" id="btnTutupBentrokanModal" style="background-color: #4b5563; border-color: #374151;">Tutup</button>
            </div>
        </div>
    </div>
    <?php endif; ?>
</main>

<style>
/* Matrix Table Size Variants */
.matrix-compact td, .matrix-compact th {
    padding: 4px !important;
    font-size: 11px !important;
}
.matrix-compact .matrix-card {
    padding: 4px !important;
    margin-bottom: 4px !important;
    border-left-width: 3px !important;
}
.matrix-compact .matrix-card-title {
    font-size: 0.75rem !important;
}
.matrix-compact .matrix-card-detail {
    font-size: 0.68rem !important;
}

.matrix-medium td, .matrix-medium th {
    padding: 8px !important;
    font-size: 13px !important;
}
.matrix-medium .matrix-card {
    padding: 6px !important;
    margin-bottom: 6px !important;
    border-left-width: 4px !important;
}
.matrix-medium .matrix-card-title {
    font-size: 0.85rem !important;
}
.matrix-medium .matrix-card-detail {
    font-size: 0.75rem !important;
}

.matrix-large td, .matrix-large th {
    padding: 12px !important;
    font-size: 15px !important;
}
.matrix-large .matrix-card {
    padding: 10px !important;
    margin-bottom: 8px !important;
    border-left-width: 5px !important;
}
.matrix-large .matrix-card-title {
    font-size: 0.95rem !important;
}
.matrix-large .matrix-card-detail {
    font-size: 0.85rem !important;
}
</style>

<!-- Export Libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnListView = document.getElementById('btn-list-view');
    const btnMatrixView = document.getElementById('btn-matrix-view');
    const btnRoomView = document.getElementById('btn-room-view');
    const listView = document.getElementById('list-view');
    const matrixView = document.getElementById('matrix-view');
    const roomView = document.getElementById('room-view');
    const searchBox = document.querySelector('.search-box');
    const roomDaySelector = document.getElementById('room-day-selector');

    let currentTableId = 'jadwal-table';

    function updateExportTableForRoomView() {
        const selectedDay = roomDaySelector ? roomDaySelector.value : 'Senin';
        currentTableId = 'room-matrix-table-' + selectedDay;
    }

    const matrixSizeControl = document.getElementById('matrix-size-control');

    if (btnListView && btnMatrixView && btnRoomView) {
        btnListView.addEventListener('click', function() {
            listView.style.display = 'block';
            matrixView.style.display = 'none';
            roomView.style.display = 'none';
            btnListView.style.backgroundColor = '#6c5ce7';
            btnListView.style.color = 'white';
            btnMatrixView.style.backgroundColor = '';
            btnMatrixView.style.color = '';
            btnRoomView.style.backgroundColor = '';
            btnRoomView.style.color = '';
            if (searchBox) searchBox.style.display = 'block';
            if (matrixSizeControl) matrixSizeControl.style.display = 'none';
            currentTableId = 'jadwal-table';
        });

        btnMatrixView.addEventListener('click', function() {
            listView.style.display = 'none';
            matrixView.style.display = 'block';
            roomView.style.display = 'none';
            btnMatrixView.style.backgroundColor = '#6c5ce7';
            btnMatrixView.style.color = 'white';
            btnListView.style.backgroundColor = '';
            btnListView.style.color = '';
            btnRoomView.style.backgroundColor = '';
            btnRoomView.style.color = '';
            if (searchBox) searchBox.style.display = 'none';
            if (matrixSizeControl) matrixSizeControl.style.display = 'flex';
            currentTableId = 'jadwal-matrix-table';
        });

        btnRoomView.addEventListener('click', function() {
            listView.style.display = 'none';
            matrixView.style.display = 'none';
            roomView.style.display = 'block';
            btnRoomView.style.backgroundColor = '#6c5ce7';
            btnRoomView.style.color = 'white';
            btnListView.style.backgroundColor = '';
            btnListView.style.color = '';
            btnMatrixView.style.backgroundColor = '';
            btnMatrixView.style.color = '';
            if (searchBox) searchBox.style.display = 'none';
            if (matrixSizeControl) matrixSizeControl.style.display = 'flex';
            updateExportTableForRoomView();
        });
    }

    if (roomDaySelector) {
        roomDaySelector.addEventListener('change', function() {
            const selectedDay = this.value;
            document.querySelectorAll('.room-matrix-table-wrapper').forEach(wrapper => {
                if (wrapper.id === 'room-matrix-' + selectedDay) {
                    wrapper.style.display = 'block';
                } else {
                    wrapper.style.display = 'none';
                }
            });
            if (roomView && roomView.style.display === 'block') {
                updateExportTableForRoomView();
            }
        });
    }

    // 1. Print
    document.getElementById('btn-print').addEventListener('click', function() {
        window.print();
    });

    // 2. PDF
    document.getElementById('btn-pdf').addEventListener('click', function() {
        const printElement = document.getElementById('print-only-layout');
        const originalStyle = printElement.style.display;
        printElement.style.display = 'block';

        const opt = {
            margin:       5,
            filename:     'jadwal_kuliah.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2, useCORS: true },
            jsPDF:        { unit: 'mm', format: 'a4', orientation: 'landscape' }
        };

        html2pdf().set(opt).from(printElement).save().then(function() {
            printElement.style.display = originalStyle;
        });
    });

    function tableToSheetCustom(table) {
        const rows = table.querySelectorAll('tr');
        const aoa = [];
        
        // Find the index of the "Aksi" column if it exists
        let aksiColumnIndex = -1;
        const firstRowHeader = rows[0]?.querySelectorAll('th');
        if (firstRowHeader) {
            firstRowHeader.forEach((th, idx) => {
                if (th.innerText.trim().toLowerCase() === 'aksi') {
                    aksiColumnIndex = idx;
                }
            });
        }
        
        rows.forEach(row => {
            const rowData = [];
            const cells = row.querySelectorAll('th, td');
            cells.forEach((cell, idx) => {
                // Skip the "Aksi" column
                if (idx === aksiColumnIndex) {
                    return;
                }
                
                // Check if cell contains matrix cards (Tabel Matriks)
                const cards = cell.querySelectorAll('.matrix-card');
                if (cards.length > 0) {
                    const formattedCards = [];
                    cards.forEach(card => {
                        const titleText = card.querySelector('.matrix-card-title')?.innerText.trim() || '';
                        
                        // Detail lines
                        const details = card.querySelectorAll('.matrix-card-detail');
                        let detailStr1 = '';
                        let detailStr2 = '';
                        if (details.length > 0) {
                            detailStr1 = details[0].innerText.trim(); // "Kelas X | Ruang Y"
                        }
                        if (details.length > 1) {
                            detailStr2 = details[1].innerText.trim(); // "Nama Dosen"
                        }
                        
                        formattedCards.push(`${titleText}\n(${detailStr1})\n${detailStr2}`);
                    });
                    rowData.push(formattedCards.join('\n--------------------------------\n'));
                } else if (cell.hasAttribute('title') && cell.innerText.trim() === 'TERPAKAI') {
                    // If it is Room Matrix and it's TERPAKAI, get details from title attribute
                    const titleAttr = cell.getAttribute('title');
                    rowData.push(titleAttr);
                } else {
                    // Standard text
                    rowData.push(cell.innerText.trim());
                }
            });
            aoa.push(rowData);
        });
        
        return XLSX.utils.aoa_to_sheet(aoa);
    }

    // 3. Excel
    document.getElementById('btn-excel').addEventListener('click', function() {
        const table = document.getElementById(currentTableId);
        const ws = tableToSheetCustom(table);
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "Jadwal");
        XLSX.writeFile(wb, 'jadwal_kuliah.xlsx');
    });

    // 4. CSV
    document.getElementById('btn-csv').addEventListener('click', function() {
        const table = document.getElementById(currentTableId);
        const ws = tableToSheetCustom(table);
        const csv = XLSX.utils.sheet_to_csv(ws);
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        if (link.download !== undefined) {
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', 'jadwal_kuliah.csv');
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    });

    // 5. Copy
    document.getElementById('btn-copy').addEventListener('click', function() {
        const table = document.getElementById(currentTableId);
        let textToCopy = '';
        const rows = table.querySelectorAll('tr');
        rows.forEach((row, i) => {
            const cells = row.querySelectorAll('th, td');
            let rowText = [];
            cells.forEach(cell => {
                let cellText = cell.innerText.trim().replace(/\n/g, ' '); 
                rowText.push(cellText);
            });
            textToCopy += rowText.join('\t') + '\n';
        });

        navigator.clipboard.writeText(textToCopy).then(() => {
            alert('Tabel berhasil di-copy ke clipboard!');
        }).catch(err => {
            console.error('Failed to copy: ', err);
            alert('Gagal menyalin text');
        });
    });

    // 6. Search Filter
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const table = document.getElementById('jadwal-table'); // only list table supports search naturally since matrix spans
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                // Skip the "Belum ada jadwal" row
                if (row.cells.length === 1) return;
                
                const text = row.textContent.toLowerCase();
                if (text.includes(filter)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // --- Manual Scheduling Modals & Actions ---
    const addModal = document.getElementById("addJadwalModal");
    const editModal = document.getElementById("editJadwalModal");
    const btnTambah = document.getElementById("btnTambahJadwalManual");
    const closeSpans = document.querySelectorAll(".close-modal");
    const closeBtns = document.querySelectorAll(".close-modal-btn");

    if (btnTambah) {
        btnTambah.addEventListener('click', function() {
            if (addModal) addModal.style.display = "flex";
        });
    }

    closeSpans.forEach(function(span) {
        span.addEventListener('click', function() {
            if (addModal) addModal.style.display = "none";
            if (editModal) editModal.style.display = "none";
        });
    });

    closeBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            if (addModal) addModal.style.display = "none";
            if (editModal) editModal.style.display = "none";
        });
    });

    window.addEventListener('click', function(event) {
        if (event.target == addModal) {
            addModal.style.display = "none";
        }
        if (event.target == editModal) {
            editModal.style.display = "none";
        }
    });

    // Robust JSON parsing helper to strip pre-pended PHP startup warnings or notices
    function parseJsonResponse(res) {
        return res.text().then(text => {
            const startIdx = text.indexOf('{');
            const endIdx = text.lastIndexOf('}');
            if (startIdx !== -1 && endIdx !== -1) {
                const jsonStr = text.substring(startIdx, endIdx + 1);
                return JSON.parse(jsonStr);
            }
            throw new SyntaxError("Invalid JSON structure in response: " + text);
        });
    }

    // --- Tambah Jadwal Submit ---
    const formTambah = document.getElementById("formTambahJadwal");
    if (formTambah) {
        formTambah.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('<?= site_url("jadwal/tambah_detail") ?>', {
                method: 'POST',
                body: formData
            })
            .then(parseJsonResponse)
            .then(data => {
                if (data.status === 'success') {
                    window.location.reload();
                } else {
                    alert('Gagal menambah jadwal:\n' + (data.message || ''));
                }
            })
            .catch(err => {
                console.error(err);
                alert('Kesalahan jaringan saat menambah jadwal.');
            });
        });
    }

    // --- Automatic Available Slot Handlers (Tambah & Ubah) ---
    const addDosenPengampuVal = document.getElementById('id_dosenPengampu_value');
    if (addDosenPengampuVal) {
        addDosenPengampuVal.addEventListener('change', function() {
            if (this.value) {
                loadAvailableSlotsForAdd(this.value);
            }
        });
    }

    function loadAvailableSlotsForAdd(idDosenPengampu) {
        const selectSlot = document.getElementById('add_select_slot_tersedia');
        const infoDiv = document.getElementById('add_slot_info');
        if (!selectSlot) return;

        selectSlot.innerHTML = '<option value="">-- Memuat slot kosong bebas bentrok... --</option>';
        selectSlot.disabled = true;
        if (infoDiv) infoDiv.innerHTML = '<span style="color: #6366f1;"><i class="fa-solid fa-spinner fa-spin"></i> Mencari slot bebas bentrok...</span>';

        const formData = new FormData();
        formData.append('id_riwayat', '<?= isset($id_riwayat) ? $id_riwayat : "" ?>');
        formData.append('id_dosenPengampu', idDosenPengampu);

        fetch('<?= site_url("jadwal/ajax_get_available_slots") ?>', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            selectSlot.disabled = false;
            if (data.status === 'success' && data.slots.length > 0) {
                selectSlot.innerHTML = '<option value="">-- Pilih Slot Kosong (' + data.slots.length + ' slot tersedia) --</option>';
                data.slots.forEach(slot => {
                    const opt = document.createElement('option');
                    opt.value = JSON.stringify(slot);
                    opt.textContent = slot.label;
                    selectSlot.appendChild(opt);
                });
                if (infoDiv) infoDiv.innerHTML = '<span style="color: #15803d; font-weight: 600;"><i class="fa-solid fa-circle-check"></i> Ditemukan ' + data.slots.length + ' slot kosong bebas bentrok (' + data.sks + ' SKS).</span>';
            } else {
                selectSlot.innerHTML = '<option value="">-- Tidak ada slot kosong yang tersedia --</option>';
                if (infoDiv) infoDiv.innerHTML = '<span style="color: #b91c1c; font-weight: 600;"><i class="fa-solid fa-triangle-exclamation"></i> Tidak ada slot kosong bebas bentrok.</span>';
            }
        })
        .catch(err => {
            console.error(err);
            selectSlot.disabled = false;
            selectSlot.innerHTML = '<option value="">-- Gagal memuat slot --</option>';
            if (infoDiv) infoDiv.innerHTML = '<span style="color: #b91c1c;">Gagal memuat slot.</span>';
        });
    }

    const addSelectSlot = document.getElementById('add_select_slot_tersedia');
    if (addSelectSlot) {
        addSelectSlot.addEventListener('change', function() {
            if (!this.value) return;
            try {
                const slot = JSON.parse(this.value);
                const addForm = document.getElementById('formTambahJadwal');
                if (addForm) {
                    addForm.querySelector('select[name="kode_ruangan"]').value = slot.kode_ruangan;
                    addForm.querySelector('select[name="hari"]').value = slot.hari;
                    addForm.querySelector('select[name="jam_mulai"]').value = slot.jam_mulai;
                }
            } catch(e) {
                console.error(e);
            }
        });
    }

    function loadAvailableSlotsForEdit(idDetail, rawData) {
        const selectSlot = document.getElementById('edit_select_slot_tersedia');
        const infoDiv = document.getElementById('edit_slot_info');
        if (!selectSlot) return;

        selectSlot.innerHTML = '<option value="">-- Memuat slot bebas bentrok... --</option>';
        selectSlot.disabled = true;
        if (infoDiv) infoDiv.innerHTML = '<span style="color: #6366f1;"><i class="fa-solid fa-spinner fa-spin"></i> Mencari slot tersedia...</span>';

        const formData = new FormData();
        formData.append('id_detail', idDetail);

        fetch('<?= site_url("jadwal/ajax_get_available_slots") ?>', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            selectSlot.disabled = false;
            if (data.status === 'success' && data.slots.length > 0) {
                selectSlot.innerHTML = '<option value="">-- Pilih Slot Kosong (' + data.slots.length + ' slot tersedia) --</option>';
                let currentSelectedOpt = null;
                data.slots.forEach(slot => {
                    const opt = document.createElement('option');
                    opt.value = JSON.stringify(slot);
                    const isCurrent = (slot.hari === rawData.hari && String(slot.kode_ruangan) === String(rawData.kode_ruangan) && slot.jam_mulai === rawData.jam_mulai);
                    if (isCurrent) {
                        opt.textContent = '★ ' + slot.label + ' (Slot Saat Ini)';
                        currentSelectedOpt = opt;
                    } else {
                        opt.textContent = slot.label;
                    }
                    selectSlot.appendChild(opt);
                });
                if (currentSelectedOpt) {
                    currentSelectedOpt.selected = true;
                }
                if (infoDiv) infoDiv.innerHTML = '<span style="color: #15803d; font-weight: 600;"><i class="fa-solid fa-circle-check"></i> Ditemukan ' + data.slots.length + ' slot bebas bentrok (' + data.sks + ' SKS).</span>';
            } else {
                selectSlot.innerHTML = '<option value="">-- Tidak ada slot alternatif yang tersedia --</option>';
                if (infoDiv) infoDiv.innerHTML = '<span style="color: #b91c1c; font-weight: 600;"><i class="fa-solid fa-triangle-exclamation"></i> Tidak ditemukan slot alternatif.</span>';
            }
        })
        .catch(err => {
            console.error(err);
            selectSlot.disabled = false;
            selectSlot.innerHTML = '<option value="">-- Gagal memuat slot --</option>';
            if (infoDiv) infoDiv.innerHTML = '<span style="color: #b91c1c;">Gagal memuat slot.</span>';
        });
    }

    const editSelectSlot = document.getElementById('edit_select_slot_tersedia');
    if (editSelectSlot) {
        editSelectSlot.addEventListener('change', function() {
            if (!this.value) return;
            try {
                const slot = JSON.parse(this.value);
                document.getElementById('edit_kode_ruangan').value = slot.kode_ruangan;
                document.getElementById('edit_hari').value = slot.hari;
                document.getElementById('edit_jam_mulai').value = slot.jam_mulai;
            } catch(e) {
                console.error(e);
            }
        });
    }

    // --- Edit Button Action ---
    document.querySelectorAll('.btn-edit').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const rawData = JSON.parse(this.getAttribute('data-raw'));
            
            document.getElementById("edit_id_detail").value = id;
            document.getElementById("edit_kode_mataKuliah").value = rawData.kode_mataKuliah;
            document.getElementById("edit_kode_dosen").value = rawData.kode_dosen;
            document.getElementById("edit_kode_Grup").value = rawData.kode_Grup;
            document.getElementById("edit_kode_ruangan").value = rawData.kode_ruangan;
            document.getElementById("edit_hari").value = rawData.hari;
            document.getElementById("edit_jam_mulai").value = rawData.jam_mulai;

            loadAvailableSlotsForEdit(id, rawData);
            
            if (editModal) editModal.style.display = "flex";
        });
    });

    // --- Edit Jadwal Submit ---
    const formEdit = document.getElementById("formEditJadwal");
    if (formEdit) {
        formEdit.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('<?= site_url("jadwal/ubah_detail") ?>', {
                method: 'POST',
                body: formData
            })
            .then(parseJsonResponse)
            .then(data => {
                if (data.status === 'success') {
                    window.location.reload();
                } else {
                    alert('Gagal mengubah jadwal:\n' + (data.message || ''));
                }
            })
            .catch(err => {
                console.error(err);
                alert('Kesalahan jaringan saat mengubah jadwal.');
            });
        });
    }

    // --- Delete Jadwal Action ---
    document.querySelectorAll('.btn-delete').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            Swal.fire({
                title: 'SPPIK-AG',
                text: "Apakah Anda yakin ingin menghapus data jadwal ini secara permanen?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('id_detail', id);
                    fetch('<?= site_url("jadwal/hapus_detail") ?>', {
                        method: 'POST',
                        body: formData
                    })
                    .then(parseJsonResponse)
                    .then(data => {
                        if (data.status === 'success') {
                            window.location.reload();
                        } else {
                            Swal.fire({
                                title: 'SPPIK-AG',
                                text: 'Gagal menghapus jadwal:\n' + (data.message || ''),
                                icon: 'error',
                                confirmButtonColor: '#6c5ce7'
                            });
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        Swal.fire({
                            title: 'SPPIK-AG',
                            text: 'Kesalahan jaringan saat menghapus jadwal.',
                            icon: 'error',
                            confirmButtonColor: '#6c5ce7'
                        });
                    });
                }
            });
        });
    });

    // --- Cek Bentrokan Action ---
    const btnCekBentrokan = document.getElementById('btnCekBentrokan');
    const bentrokanModal = document.getElementById('bentrokanModal');
    const closeBentrokanModal = document.getElementById('closeBentrokanModal');
    const btnTutupBentrokanModal = document.getElementById('btnTutupBentrokanModal');
    const bentrokanModalStatus = document.getElementById('bentrokanModalStatus');
    const bentrokanListContainer = document.getElementById('bentrokanListContainer');
    const bentrokanList = document.getElementById('bentrokanList');

    if (btnCekBentrokan) {
        btnCekBentrokan.addEventListener('click', function() {
            const originalText = btnCekBentrokan.innerHTML;
            btnCekBentrokan.disabled = true;
            btnCekBentrokan.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Mengecek...';

            const idRiwayat = '<?= isset($id_riwayat) ? $id_riwayat : "" ?>';
            
            fetch('<?= site_url("jadwal/ajax_check_bentrokan") ?>/' + idRiwayat)
                .then(res => res.json())
                .then(data => {
                    btnCekBentrokan.disabled = false;
                    btnCekBentrokan.innerHTML = originalText;

                    if (data.status === 'success') {
                        if (data.total_conflicts === 0) {
                            bentrokanModalStatus.style.backgroundColor = '#dcfce7';
                            bentrokanModalStatus.style.color = '#15803d';
                            bentrokanModalStatus.innerHTML = '<i class="fa-solid fa-circle-check"></i> Tidak ditemukan bentrokan pada jadwal ini. Jadwal aman!';
                            bentrokanListContainer.style.display = 'none';
                        } else {
                            bentrokanModalStatus.style.backgroundColor = '#fee2e2';
                            bentrokanModalStatus.style.color = '#991b1b';
                            bentrokanModalStatus.innerHTML = `<i class="fa-solid fa-triangle-exclamation"></i> Ditemukan <strong>${data.total_conflicts}</strong> bentrokan pada jadwal ini. Silakan perbaiki bentrokan berikut secara manual:`;
                            
                            bentrokanList.innerHTML = '';
                            data.conflicts.forEach(c => {
                                const li = document.createElement('li');
                                li.style.marginBottom = '0.75rem';
                                li.style.paddingBottom = '0.75rem';
                                li.style.borderBottom = '1px solid #fecaca';
                                li.innerHTML = `
                                    <span style="display: inline-block; background: #fee2e2; color: #b91c1c; font-size: 0.75rem; font-weight: 700; padding: 0.15rem 0.4rem; border-radius: 4px; margin-bottom: 0.25rem; text-transform: uppercase;">${c.type}</span>
                                    <div style="color: #4b5563; font-size: 0.875rem;">${c.description}</div>
                                `;
                                bentrokanList.appendChild(li);
                            });
                            bentrokanListContainer.style.display = 'block';
                        }
                        bentrokanModal.style.display = 'flex';
                    } else {
                        alert('Gagal mengecek bentrokan: ' + (data.message || ''));
                    }
                })
                .catch(err => {
                    btnCekBentrokan.disabled = false;
                    btnCekBentrokan.innerHTML = originalText;
                    console.error(err);
                    alert('Terjadi kesalahan jaringan saat mengecek bentrokan.');
                });
        });
    }

    if (closeBentrokanModal) {
        closeBentrokanModal.addEventListener('click', function() {
            bentrokanModal.style.display = 'none';
        });
    }
    if (btnTutupBentrokanModal) {
        btnTutupBentrokanModal.addEventListener('click', function() {
            bentrokanModal.style.display = 'none';
        });
    }

    // --- Matrix Size Selector Handler ---
    const matrixSizeSelector = document.getElementById('matrix-size-selector');
    
    function applyMatrixSize() {
        if (!matrixSizeSelector) return;
        const size = matrixSizeSelector.value;
        const matrixTable = document.getElementById('jadwal-matrix-table');
        
        if (matrixTable) {
            matrixTable.classList.remove('matrix-compact', 'matrix-medium', 'matrix-large');
            matrixTable.classList.add('matrix-' + size);
        }
        
        document.querySelectorAll('[id^="room-matrix-table-"]').forEach(table => {
            table.classList.remove('matrix-compact', 'matrix-medium', 'matrix-large');
            table.classList.add('matrix-' + size);
        });
    }

    if (matrixSizeSelector) {
        matrixSizeSelector.addEventListener('change', applyMatrixSize);
        // Apply initial size
        applyMatrixSize();
    }

    window.addEventListener('click', function(event) {
        if (event.target == bentrokanModal) {
            bentrokanModal.style.display = "none";
        }
    });

    // --- Searchable Select JS Initialization ---
    function closeAllSearchableDropdowns() {
        document.querySelectorAll('.custom-select-dropdown').forEach(function(dropdown) {
            dropdown.style.display = 'none';
        });
    }

    function initSearchableSelects(container) {
        var base = container || document;
        base.querySelectorAll('.searchable-select-input').forEach(function(input) {
            var wrapper = input.closest('.custom-searchable-select');
            if (!wrapper) return;

            var hidden = wrapper.querySelector('input[type="hidden"]');
            var dropdown = wrapper.querySelector('.custom-select-dropdown');
            var options = [];
            try {
                options = JSON.parse(input.dataset.options || '[]');
            } catch (e) {
                options = [];
            }
            options = options.map(function(opt) {
                return { label: opt.label, value: opt.value };
            });

            function renderDropdown(filterText) {
                var search = String(filterText || '').toLowerCase();
                var filtered = options.filter(function(opt) {
                    return opt.label.toLowerCase().includes(search);
                });
                dropdown.innerHTML = '';
                if (filtered.length === 0) {
                    var empty = document.createElement('div');
                    empty.className = 'custom-select-no-options';
                    empty.textContent = 'Tidak ditemukan';
                    dropdown.appendChild(empty);
                } else {
                    filtered.forEach(function(opt) {
                        var item = document.createElement('div');
                        item.className = 'custom-select-option';
                        item.textContent = opt.label;
                        item.tabIndex = 0;
                        item.addEventListener('mousedown', function(event) {
                            event.preventDefault();
                            hidden.value = opt.value;
                            input.value = opt.label;
                            dropdown.style.display = 'none';
                            hidden.dispatchEvent(new Event('change'));
                        });
                        item.addEventListener('keydown', function(event) {
                            if (event.key === 'Enter') {
                                event.preventDefault();
                                hidden.value = opt.value;
                                input.value = opt.label;
                                dropdown.style.display = 'none';
                                hidden.dispatchEvent(new Event('change'));
                            }
                        });
                        dropdown.appendChild(item);
                    });
                }
                dropdown.style.display = 'block';
            }

            input.addEventListener('input', function() {
                hidden.value = '';
                renderDropdown(input.value);
            });

            input.addEventListener('focus', function() {
                renderDropdown(input.value);
            });

            input.addEventListener('blur', function() {
                setTimeout(function() {
                    if (!wrapper.contains(document.activeElement)) {
                        dropdown.style.display = 'none';
                    }
                    var exact = options.find(function(opt) {
                        return opt.label === input.value;
                    });
                    if (!exact) {
                        hidden.value = '';
                    } else {
                        hidden.value = exact.value;
                    }
                }, 120);
            });

            wrapper.addEventListener('click', function() {
                input.focus();
            });

            if (hidden.value && !input.value) {
                var selected = options.find(function(opt) {
                    return opt.value === hidden.value;
                });
                if (selected) {
                    input.value = selected.label;
                }
            }
        });
    }

    if (!window.__customSearchableSelectHandlerAttached) {
        window.__customSearchableSelectHandlerAttached = true;
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.custom-searchable-select')) {
                closeAllSearchableDropdowns();
            }
        });
    }

    initSearchableSelects(document);

    // --- Arsipkan Jadwal Handler ---
    const btnArsipkan = document.getElementById('btn-arsipkan');
    if (btnArsipkan) {
        btnArsipkan.addEventListener('click', function() {
            Swal.fire({
                title: 'Arsipkan Jadwal?',
                text: "Apakah Anda yakin ingin mengarsipkan jadwal kuliah saat ini? Halaman Jadwal Kuliah akan dikosongkan untuk semester baru.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Arsipkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= site_url("jadwal/arsipkan") ?>';
                }
            });
        });
    }
});
</script>

<?php if (!empty($id_riwayat)): ?>
<!-- Modal Tambah Jadwal -->
<div id="addJadwalModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Tambah Jadwal Manual</h2>
            <span class="close-modal">&times;</span>
        </div>
        <form id="formTambahJadwal" method="post">
            <input type="hidden" name="id_riwayat" value="<?= $id_riwayat ?>">
            <div class="modal-body">
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">Pilih Dosen Pengampu (Mata Kuliah - Dosen - Kelas)</label>
                    <?php $optionsJson = isset($dosen_pengampu_options) ? htmlspecialchars(json_encode($dosen_pengampu_options), ENT_QUOTES, 'UTF-8') : '[]'; ?>
                    <div class="custom-searchable-select">
                        <input type="hidden" name="id_dosenPengampu" id="id_dosenPengampu_value" required />
                        <div class="custom-select-control">
                            <input type="text" id="id_dosenPengampu_label" class="form-control searchable-select-input" placeholder="Cari atau pilih dosen pengampu..." autocomplete="off" data-options='<?= $optionsJson ?>' />
                            <span class="custom-select-arrow"></span>
                        </div>
                        <div class="custom-select-dropdown" id="id_dosenPengampu_dropdown"></div>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 15px; background: #f0fdf4; padding: 12px; border-radius: 8px; border: 1px solid #bbf7d0;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #166534;">
                        <i class="fa-solid fa-wand-magic-sparkles" style="color: #16a34a;"></i> Pilih Slot Kosong Bebas Bentrok (Hari - Waktu - Ruang)
                    </label>
                    <select id="add_select_slot_tersedia" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #86efac; border-radius: 6px; background-color: #ffffff; font-weight: 500;">
                        <option value="">-- Pilih Dosen Pengampu Terlebih Dahulu --</option>
                    </select>
                    <div id="add_slot_info" style="font-size: 12px; margin-top: 5px;"></div>
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">Ruangan</label>
                    <select name="kode_ruangan" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                        <option value="">-- Pilih Ruangan --</option>
                        <?php foreach($ruang_options as $opt): ?>
                            <option value="<?= $opt['value'] ?>"><?= htmlspecialchars($opt['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">Hari</label>
                    <select name="hari" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                        <option value="">-- Pilih Hari --</option>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">Jam Mulai</label>
                    <select name="jam_mulai" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                        <option value="">-- Pilih Jam Mulai --</option>
                        <?php foreach($slot_starts as $t): ?>
                            <option value="<?= $t ?>"><?= $t ?> (<?= $times[$t] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer" style="margin-top: 20px; text-align: right;">
                <button type="button" class="btn-action btn-cancel close-modal-btn">Batal</button>
                <button type="submit" class="btn-action btn-confirm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ubah Jadwal -->
<div id="editJadwalModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Ubah Jadwal Manual</h2>
            <span class="close-modal">&times;</span>
        </div>
        <form id="formEditJadwal" method="post">
            <input type="hidden" name="id_detail" id="edit_id_detail">
            <div class="modal-body">
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">Mata Kuliah</label>
                    <select name="kode_mataKuliah" id="edit_kode_mataKuliah" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" disabled>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        <?php foreach($mk_options as $opt): ?>
                            <option value="<?= $opt['value'] ?>"><?= htmlspecialchars($opt['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">Dosen</label>
                    <select name="kode_dosen" id="edit_kode_dosen" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" disabled>
                        <option value="">-- Pilih Dosen --</option>
                        <?php foreach($dosen_options as $opt): ?>
                            <option value="<?= $opt['value'] ?>"><?= htmlspecialchars($opt['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">Kelas</label>
                    <select name="kode_Grup" id="edit_kode_Grup" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" disabled>
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach($kelas_options as $opt): ?>
                            <option value="<?= $opt['value'] ?>"><?= htmlspecialchars($opt['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 15px; background: #f0fdf4; padding: 12px; border-radius: 8px; border: 1px solid #bbf7d0;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #166534;">
                        <i class="fa-solid fa-wand-magic-sparkles" style="color: #16a34a;"></i> Pilih Slot Kosong Bebas Bentrok (Hari - Waktu - Ruang)
                    </label>
                    <select id="edit_select_slot_tersedia" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #86efac; border-radius: 6px; background-color: #ffffff; font-weight: 500;">
                        <option value="">-- Memuat slot tersedia... --</option>
                    </select>
                    <div id="edit_slot_info" style="font-size: 12px; margin-top: 5px;"></div>
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">Ruangan</label>
                    <select name="kode_ruangan" id="edit_kode_ruangan" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                        <option value="">-- Pilih Ruangan --</option>
                        <?php foreach($ruang_options as $opt): ?>
                            <option value="<?= $opt['value'] ?>"><?= htmlspecialchars($opt['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">Hari</label>
                    <select name="hari" id="edit_hari" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                        <option value="">-- Pilih Hari --</option>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px;">Jam Mulai</label>
                    <select name="jam_mulai" id="edit_jam_mulai" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                        <option value="">-- Pilih Jam Mulai --</option>
                        <?php foreach($slot_starts as $t): ?>
                            <option value="<?= $t ?>"><?= $t ?> (<?= $times[$t] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer" style="margin-top: 20px; text-align: right;">
                <button type="button" class="btn-action btn-cancel close-modal-btn">Batal</button>
                <button type="submit" class="btn-action btn-confirm">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<style>
/* Soft Button Styles */
.btn-soft-primary { background-color: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; font-weight: 500; border-radius: 6px; padding: 8px 16px; font-size: 14px; cursor: pointer; transition: all 0.2s; }
.btn-soft-primary:hover { background-color: #bfdbfe; }
.btn-soft-warning { background-color: #fef08a; color: #854d0e; border: 1px solid #fde047; font-weight: 500; border-radius: 4px; padding: 4px 8px; font-size: 12px; cursor: pointer; transition: all 0.2s; margin-right: 4px; }
.btn-soft-warning:hover { background-color: #fde047; }
.btn-soft-danger { background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; font-weight: 500; border-radius: 4px; padding: 4px 8px; font-size: 12px; cursor: pointer; transition: all 0.2s; }
.btn-soft-danger:hover { background-color: #fecaca; }

/* Modal Styles */
.modal {
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.5);
    display: flex;
    justify-content: center;
    align-items: center;
}
.modal-content {
    background-color: #fefefe;
    margin: auto;
    padding: 20px;
    border: 1px solid #888;
    width: 50%;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    text-align: left;
}
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
    margin-bottom: 20px;
}
.close-modal {
    color: #aaa;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}
.close-modal:hover,
.close-modal:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
}
select.form-control {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 20 20' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M5 7L10 12L15 7' stroke='%236b7280' stroke-width='1.7' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 12px;
    padding-right: 36px;
}
select.form-control:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.25);
}
.btn-cancel { background-color: #dc2626; color: white; border: 1px solid #b91c1c; border-radius: 4px; padding: 8px 16px; cursor: pointer; transition: all 0.2s; margin-right: 10px; }
.btn-cancel:hover { background-color: #b91c1c; }
.btn-confirm { background-color: #16a34a; color: white; border: 1px solid #15803d; border-radius: 4px; padding: 8px 16px; cursor: pointer; transition: all 0.2s; }
.btn-confirm:hover { background-color: #15803d; }
</style>

<?php
$print_grouped = [];
foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $h) {
    $print_grouped[$h] = [];
}
if (!empty($jadwal_terakhir)) {
    foreach ($jadwal_terakhir as $row) {
        $print_grouped[$row['hari']][] = $row;
    }
}
foreach ($print_grouped as $h => &$items) {
    usort($items, function($a, $b) {
        return strcmp(substr($a['waktu'], 0, 5), substr($b['waktu'], 0, 5));
    });
}
unset($items);
?>
<div id="print-only-layout" style="display: none;">
    <div style="text-align: center; margin-bottom: 10px; border-bottom: 2px solid #000; padding-bottom: 5px;">
        <h2 style="font-size: 16px; font-weight: bold; margin: 0; text-transform: uppercase;">Daftar Jadwal Kuliah</h2>
        <div style="font-size: 11px; margin-top: 3px; font-weight: 500;">
            Semester: <?= isset($semester) ? htmlspecialchars($semester) : 'Ganjil' ?> &nbsp;|&nbsp; 
            Tahun Akademik: <?= isset($tahun_akademik) ? htmlspecialchars($tahun_akademik) : '2024/2025' ?>
        </div>
    </div>

    <div class="print-grid">
        <?php foreach (['Senin', 'Selasa', 'Rabu'] as $h): ?>
            <div class="print-day-col">
                <div class="print-day-header"><?= $h ?></div>
                <table class="print-day-table">
                    <thead>
                        <tr>
                            <th style="width: 25%;">Jam</th>
                            <th style="width: 45%;">Mata Kuliah (Kelas)</th>
                            <th style="width: 20%;">Dosen</th>
                            <th style="width: 10%;">Ruang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($print_grouped[$h])): ?>
                            <tr><td colspan="4" class="print-empty">Tidak ada kelas</td></tr>
                        <?php else: ?>
                            <?php foreach ($print_grouped[$h] as $item): ?>
                                <tr>
                                    <td style="font-weight: bold; font-size: 7.5px; white-space: nowrap;"><?= $item['waktu'] ?></td>
                                    <td>
                                        <div style="font-weight: bold; font-size: 8px;"><?= htmlspecialchars($item['mata_kuliah']) ?></div>
                                        <div style="font-size: 7px; color: #444;">Kel. <?= htmlspecialchars($item['kelompok']) ?></div>
                                    </td>
                                    <td style="font-size: 7.5px;"><?= htmlspecialchars($item['dosen']) ?></td>
                                    <td style="font-weight: bold; text-align: center; font-size: 8px;"><?= htmlspecialchars($item['ruang']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="print-grid" style="margin-top: 10px;">
        <?php foreach (['Kamis', 'Jumat'] as $h): ?>
            <div class="print-day-col" style="width: 32%;">
                <div class="print-day-header"><?= $h ?></div>
                <table class="print-day-table">
                    <thead>
                        <tr>
                            <th style="width: 25%;">Jam</th>
                            <th style="width: 45%;">Mata Kuliah (Kelas)</th>
                            <th style="width: 20%;">Dosen</th>
                            <th style="width: 10%;">Ruang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($print_grouped[$h])): ?>
                            <tr><td colspan="4" class="print-empty">Tidak ada kelas</td></tr>
                        <?php else: ?>
                            <?php foreach ($print_grouped[$h] as $item): ?>
                                <tr>
                                    <td style="font-weight: bold; font-size: 7.5px; white-space: nowrap;"><?= $item['waktu'] ?></td>
                                    <td>
                                        <div style="font-weight: bold; font-size: 8px;"><?= htmlspecialchars($item['mata_kuliah']) ?></div>
                                        <div style="font-size: 7px; color: #444;">Kel. <?= htmlspecialchars($item['kelompok']) ?></div>
                                    </td>
                                    <td style="font-size: 7.5px;"><?= htmlspecialchars($item['dosen']) ?></td>
                                    <td style="font-weight: bold; text-align: center; font-size: 8px;"><?= htmlspecialchars($item['ruang']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
        <div class="print-day-col" style="width: 32%; border: none; background: transparent;"></div>
    </div>
</div>


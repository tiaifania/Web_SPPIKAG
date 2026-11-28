<main class="main-content">
    <h1 class="page-title">Detail Riwayat Jadwal</h1>
    
    <div class="action-bar" style="justify-content: center;">
        <div class="btn-group">
            <button class="btn-action" id="btn-copy">Copy</button>
            <button class="btn-action" id="btn-csv">CSV</button>
            <button class="btn-action" id="btn-excel">Excel</button>
            <button class="btn-action" id="btn-pdf">PDF</button>
            <button class="btn-action" id="btn-print">Print</button>
        </div>
    </div>
    
    <div class="flex-between" style="align-items: center;">
        <div>
            <div>Tahun Akademik : <strong><?= htmlspecialchars($riwayat['tahun_akademik']) ?></strong></div>
            <div>Semester &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <strong><?= htmlspecialchars($riwayat['semester']) ?></strong></div>
            <div>Tanggal Dibuat : <?= date('d-m-Y H:i', strtotime($riwayat['tanggal_pembuatan'])) ?></div>
            <div>Fitness &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?= htmlspecialchars(number_format($riwayat['fitness'], 2)) ?></div>
        </div>
        
        <div class="search-box">
            <label class="form-label" style="margin-bottom: 0;">Search :</label>
            <input type="text" class="search-input" id="search-input" placeholder="Cari jadwal...">
        </div>
    </div>

    <div class="flex-between" style="margin-top: 20px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 15px; align-items: center;">
            <div class="btn-group" style="margin-bottom: 0;">
                <button class="btn-action active" id="btn-list-view" style="background-color: #6c5ce7; color: white;">Tabel List</button>
                <button class="btn-action" id="btn-matrix-view">Tabel Matriks</button>
            </div>
            
            <div id="matrix-size-control" style="display: none; align-items: center; gap: 8px;">
                <label style="font-weight: 600; color: #475569; font-size: 14px;">Ukuran:</label>
                <select id="matrix-size-selector" class="form-control" style="width: 120px; height: 38px; padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background-color: #fff; font-family: inherit;">
                    <option value="compact">Ringkas</option>
                    <option value="medium" selected>Sedang</option>
                    <option value="large">Lebar</option>
                </select>
            </div>
            
            <?php if (!empty($jadwal_terakhir)): ?>
            <button class="btn-soft-danger" id="btnCekBentrokan" style="background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; font-weight: 500; border-radius: 6px; padding: 6px 16px; font-size: 13px; cursor: pointer; transition: all 0.2s; height: 38px;">
                <i class="fa-solid fa-triangle-exclamation"></i> Cek Bentrokan Jadwal
            </button>
            <?php endif; ?>
        </div>
        
        <div style="margin-bottom: 15px;">
            <a href="<?= site_url('jadwal/riwayat') ?>" class="btn-primary" style="text-decoration: none; padding: 8px 16px; font-weight: 500; border-radius: 6px; display: inline-block;"><i class="fa-solid fa-arrow-left"></i> Kembali ke Riwayat</a>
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
                            $matrix[$slot_starts[$start_idx + $step]][$row['hari']][] = $row;
                        }
                    }
                }
            }
        }
    }
    ?>
    
    <div class="table-container" style="background:#fff; padding:15px; border-radius:10px;">
        <div id="list-view">
            <table class="data-table" id="jadwal-table">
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
                    <?php if(!empty($jadwal_terakhir)): ?>
                        <?php foreach($jadwal_terakhir as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['hari']) ?></td>
                            <td><?= htmlspecialchars($row['waktu']) ?></td>
                            <td><?= htmlspecialchars($row['mata_kuliah']) ?><br><small>(<?= htmlspecialchars($row['kelompok']) ?>)</small></td>
                            <td><?= htmlspecialchars($row['dosen']) ?></td>
                            <td><?= htmlspecialchars($row['ruang']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">Belum ada jadwal yang disimpan.</td>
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
                            <td colspan="6" style="text-align: center;">Belum ada jadwal yang disimpan.</td>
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
.btn-action {
    font-weight: 500;
    border-radius: 4px;
    padding: 8px 16px;
    cursor: pointer;
    transition: all 0.2s;
}
.btn-confirm { background-color: #16a34a; color: white; border: 1px solid #15803d; }
.btn-confirm:hover { background-color: #15803d; }
.btn-soft-danger { background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
.btn-soft-danger:hover { background-color: #fecaca; }
</style>

<!-- Export Libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnListView = document.getElementById('btn-list-view');
    const btnMatrixView = document.getElementById('btn-matrix-view');
    const listView = document.getElementById('list-view');
    const matrixView = document.getElementById('matrix-view');
    const searchBox = document.querySelector('.search-box');

    let currentTableId = 'jadwal-table';

    const matrixSizeControl = document.getElementById('matrix-size-control');

    if (btnListView && btnMatrixView) {
        btnListView.addEventListener('click', function() {
            listView.style.display = 'block';
            matrixView.style.display = 'none';
            btnListView.style.backgroundColor = '#6c5ce7';
            btnListView.style.color = 'white';
            btnMatrixView.style.backgroundColor = '';
            btnMatrixView.style.color = '';
            if (searchBox) searchBox.style.display = 'block';
            if (matrixSizeControl) matrixSizeControl.style.display = 'none';
            currentTableId = 'jadwal-table';
        });

        btnMatrixView.addEventListener('click', function() {
            listView.style.display = 'none';
            matrixView.style.display = 'block';
            btnMatrixView.style.backgroundColor = '#6c5ce7';
            btnMatrixView.style.color = 'white';
            btnListView.style.backgroundColor = '';
            btnListView.style.color = '';
            if (searchBox) searchBox.style.display = 'none';
            if (matrixSizeControl) matrixSizeControl.style.display = 'flex';
            currentTableId = 'jadwal-matrix-table';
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
            filename:     'jadwal_riwayat_<?= htmlspecialchars($riwayat['id_riwayatJadwal']) ?>.pdf',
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
        XLSX.writeFile(wb, 'jadwal_riwayat_<?= htmlspecialchars($riwayat['id_riwayatJadwal']) ?>.xlsx');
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
            link.setAttribute('download', 'jadwal_riwayat_<?= htmlspecialchars($riwayat['id_riwayatJadwal']) ?>.csv');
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
            const table = document.getElementById('jadwal-table'); 
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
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

            const idRiwayat = '<?= isset($riwayat["id_riwayatJadwal"]) ? $riwayat["id_riwayatJadwal"] : "" ?>';
            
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
});
</script>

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
            Semester: <?= isset($riwayat['semester']) ? htmlspecialchars($riwayat['semester']) : 'Ganjil' ?> &nbsp;|&nbsp; 
            Tahun Akademik: <?= isset($riwayat['tahun_akademik']) ? htmlspecialchars($riwayat['tahun_akademik']) : '2024/2025' ?>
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

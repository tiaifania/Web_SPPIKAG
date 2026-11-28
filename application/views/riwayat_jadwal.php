<style>
.btn-danger {
    background-color: #ef4444;
    color: white;
    border: none;
    border-radius: var(--radius-md);
    padding: 6px 12px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    transition: var(--transition);
}
.btn-danger:hover {
    background-color: #dc2626;
}
</style>

<main class="main-content">
    <h1 class="page-title">Riwayat Jadwal Kuliah</h1>
    
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success" style="background-color: #d1e7dd; color: #0f5132; padding: 12px; border-radius: var(--radius-md); margin-top: 15px; margin-bottom: 15px; border: 1px solid #badbcc;">
            <i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($this->session->flashdata('success')) ?>
        </div>
    <?php endif; ?>

    <div class="table-container" style="background: #fff; padding: 15px; border-radius: 10px; margin-top: 20px;">
        <table class="data-table" id="riwayat-table">
            <thead>
                <tr>
                    <th>Tahun Akademik</th>
                    <th>Semester</th>
                    <th>Tanggal Pembuatan</th>
                    <th>Fitness</th>
                    <th style="width: 180px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($riwayat)): ?>
                    <?php foreach($riwayat as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['tahun_akademik']) ?></td>
                            <td><?= htmlspecialchars($row['semester']) ?></td>
                            <td><?= date('d-m-Y H:i', strtotime($row['tanggal_pembuatan'])) ?></td>
                            <td><?= htmlspecialchars(number_format($row['fitness'], 2)) ?></td>
                            <td style="text-align: center;">
                                <a href="<?= site_url('jadwal/detail/' . $row['id_riwayatJadwal']) ?>" class="btn-primary" style="text-decoration: none; padding: 6px 12px; font-size: 13px; display: inline-block;">Lihat</a>
                                <a href="<?= site_url('jadwal/hapus_riwayat/' . $row['id_riwayatJadwal']) ?>" onclick="confirmDelete(event, this);" class="btn-danger" style="text-decoration: none; padding: 6px 12px; font-size: 13px; display: inline-block; margin-left: 5px;">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">Belum ada riwayat jadwal yang disimpan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<script>
function confirmDelete(e, el) {
    e.preventDefault();
    const url = el.getAttribute('href');
    Swal.fire({
        title: 'SPPIK-AG',
        text: "Apakah Anda yakin ingin menghapus riwayat jadwal ini? Jadwal yang terhapus akan hilang selamanya dan tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}
</script>

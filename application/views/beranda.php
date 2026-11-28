<main class="main-content">
    <h1 class="page-title">Beranda</h1>
    
    <p class="subtitle" style="margin-bottom: 1.5rem;">Selamat datang di Sistem Penjadwalan Prodi Ilmu Komputer – Algoritma Genetika</p>
    
    <!-- Banner Semester Aktif -->
    <div class="active-semester-banner" style="margin-bottom: 1.75rem; padding: 1.1rem 1.4rem; border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; background: var(--surface-color); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div style="width: 2.75rem; height: 2.75rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.35rem; background: <?= !empty($is_jadwal_aktif) ? '#ecfdf5' : '#fff1f2' ?>; color: <?= !empty($is_jadwal_aktif) ? '#059669' : '#e11d48' ?>;">
                <i class="fa-solid <?= !empty($is_jadwal_aktif) ? 'fa-calendar-check' : 'fa-calendar-xmark' ?>"></i>
            </div>
            <div>
                <div style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; color: var(--text-muted);">Status Penjadwalan</div>
                <div style="font-size: 1.05rem; font-weight: 700; color: var(--text-main);">
                    Semester aktif saat ini: <span style="color: <?= !empty($is_jadwal_aktif) ? '#2563eb' : '#dc2626' ?>;"><?= htmlspecialchars($semester_aktif_name ?? 'Belum ada jadwal aktif') ?></span>
                </div>
            </div>
        </div>
        <div>
            <?php if (!empty($is_jadwal_aktif)): ?>
                <a href="<?= site_url('jadwal') ?>" class="btn-primary" style="text-decoration: none; padding: 8px 16px; font-size: 13.5px; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-calendar-days"></i> Lihat Jadwal
                </a>
            <?php else: ?>
                <a href="<?= site_url('jadwal/generate') ?>" class="btn-primary" style="text-decoration: none; padding: 8px 16px; font-size: 13.5px; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; background-color: #4f46e5;">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> Generate Jadwal Baru
                </a>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="dashboard-grid">
        <!-- Card 1: Jumlah Dosen -->
        <div class="stat-card">
            <div class="stat-icon color-dosen">
                <i class="fa-solid fa-chalkboard-user"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?= htmlspecialchars($jumlah_dosen) ?></div>
                <div class="stat-label">Jumlah Dosen</div>
            </div>
        </div>

        <!-- Card 2: Mata Kuliah Ganjil -->
        <div class="stat-card">
            <div class="stat-icon color-ganjil">
                <i class="fa-solid fa-book"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?= htmlspecialchars($jumlah_mk_ganjil) ?></div>
                <div class="stat-label">Mata Kuliah (Ganjil)</div>
            </div>
        </div>

        <!-- Card 3: Mata Kuliah Genap -->
        <div class="stat-card">
            <div class="stat-icon color-genap">
                <i class="fa-solid fa-book-open"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?= htmlspecialchars($jumlah_mk_genap) ?></div>
                <div class="stat-label">Mata Kuliah (Genap)</div>
            </div>
        </div>

        <!-- Card 4: Ruang -->
        <div class="stat-card">
            <div class="stat-icon color-ruang">
                <i class="fa-solid fa-school"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?= htmlspecialchars($jumlah_ruang) ?></div>
                <div class="stat-label">Jumlah Ruangan</div>
            </div>
        </div>

        <!-- Card 5: Kelompok Belajar -->
        <div class="stat-card">
            <div class="stat-icon color-kelas">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?= htmlspecialchars($jumlah_kelas) ?></div>
                <div class="stat-label">Kelompok Belajar</div>
            </div>
        </div>

        <!-- Card 6: Penugasan Semester Ganjil -->
        <div class="stat-card">
            <div class="stat-icon color-penugasan-ganjil">
                <i class="fa-solid fa-clipboard-list"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?= htmlspecialchars($jumlah_penugasan_ganjil) ?></div>
                <div class="stat-label">Penugasan (Ganjil)</div>
            </div>
        </div>

        <!-- Card 7: Penugasan Semester Genap -->
        <div class="stat-card">
            <div class="stat-icon color-penugasan-genap">
                <i class="fa-solid fa-file-signature"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value"><?= htmlspecialchars($jumlah_penugasan_genap) ?></div>
                <div class="stat-label">Penugasan (Genap)</div>
            </div>
        </div>
    </div>

    <!-- Section: Informasi Algoritma Genetika -->
    <div class="info-section">
        <h2 class="section-title">
            <i class="fa-solid fa-dna"></i> Pemahaman Parameter Algoritma Genetika
        </h2>
        <p class="ga-description">
            Algoritma Genetika (AG) adalah metode pencarian heuristik yang meniru proses evolusi alamiah untuk menemukan solusi optimal pada masalah yang kompleks, seperti penjadwalan kuliah. Dalam proses pembangkitan jadwal otomatis, algoritma ini dikendalikan oleh beberapa parameter utama berikut untuk mencapai jadwal dengan bentrokan minimum (fitness terbaik):
        </p>

        <div class="parameters-grid">
            <!-- Parameter 1: Jumlah Populasi -->
            <div class="param-card">
                <div class="param-header">
                    <div class="param-icon color-dosen">
                        <i class="fa-solid fa-users-gear"></i>
                    </div>
                    <div class="param-name">Jumlah Populasi</div>
                </div>
                <div class="param-desc">
                    Menentukan banyaknya kandidat jadwal dalam satu generasi. Populasi yang lebih besar menjaga keragaman solusi agar tidak cepat terjebak dalam solusi lokal optimal (local optima), namun memerlukan waktu komputasi yang lebih lama.
                </div>
            </div>

            <!-- Parameter 2: Probabilitas Crossover -->
            <div class="param-card">
                <div class="param-header">
                    <div class="param-icon color-ganjil">
                        <i class="fa-solid fa-shuffle"></i>
                    </div>
                    <div class="param-name">Probabilitas Crossover</div>
                </div>
                <div class="param-desc">
                    Mengontrol seberapa sering pertukaran gen (kombinasi jadwal) dilakukan di antara individu-individu terpilih. Nilai yang tinggi (misal: 0.6 - 0.9) mempercepat pencarian solusi dengan menggabungkan karakteristik baik dari jadwal induk.
                </div>
            </div>

            <!-- Parameter 3: Probabilitas Mutasi -->
            <div class="param-card">
                <div class="param-header">
                    <div class="param-icon color-genap">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div class="param-name">Probabilitas Mutasi</div>
                </div>
                <div class="param-desc">
                    Menentukan peluang terjadinya perubahan acak (misalnya perpindahan ruang atau jam kuliah secara tidak terduga). Mutasi penting untuk menjaga keragaman genetik dan mencegah konvergensi dini, umumnya diatur bernilai kecil (misal: 0.01 - 0.1).
                </div>
            </div>

            <!-- Parameter 4: Jumlah Generasi -->
            <div class="param-card">
                <div class="param-header">
                    <div class="param-icon color-ruang">
                        <i class="fa-solid fa-arrows-spin"></i>
                    </div>
                    <div class="param-name">Jumlah Generasi</div>
                </div>
                <div class="param-desc">
                    Merupakan batas maksimum siklus iterasi (evolusi) yang dilakukan oleh algoritma. Proses evolusi pencarian jadwal akan terus berjalan hingga mencapai jumlah generasi maksimum yang telah ditetapkan atau hingga solusi terbaik ditemukan.
                </div>
            </div>
        </div>
    </div>
</main>

<style>
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-top: 1rem;
}
.stat-card {
    background: var(--surface-color);
    border: 1px solid var(--border-color);
    border-radius: var(--radius-lg);
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1.25rem;
    box-shadow: var(--shadow-sm);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}
.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
    border-color: var(--primary-color);
}
.stat-card::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color), #3b82f6);
    opacity: 0;
    transition: opacity 0.3s;
}
.stat-card:hover::after {
    opacity: 1;
}
.stat-icon {
    width: 3.5rem;
    height: 3.5rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    transition: var(--transition);
}
/* Card Icon Color Accents */
.color-dosen { background: #eff6ff; color: #2563eb; }
.color-ganjil { background: #ecfdf5; color: #059669; }
.color-genap { background: #fdf2f8; color: #db2777; }
.color-ruang { background: #fef3c7; color: #d97706; }
.color-kelas { background: #faf5ff; color: #7c3aed; }
.color-penugasan-ganjil { background: #f0fdf4; color: #16a34a; }
.color-penugasan-genap { background: #fff1f2; color: #e11d48; }

.stat-info {
    flex: 1;
}
.stat-value {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-main);
    line-height: 1.2;
}
.stat-label {
    font-size: 0.9rem;
    font-weight: 500;
    color: var(--text-muted);
    margin-top: 0.25rem;
}

/* Info Section style for Genetic Algorithm info */
.info-section {
    margin-top: 2.5rem;
    background: var(--surface-color);
    border: 1px solid var(--border-color);
    border-radius: var(--radius-lg);
    padding: 2rem;
    box-shadow: var(--shadow-sm);
}
.section-title {
    font-size: 1.4rem;
    font-weight: 600;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: var(--text-main);
    border-bottom: 2px solid var(--bg-color);
    padding-bottom: 0.75rem;
}
.section-title i {
    color: var(--primary-color);
}
.ga-description {
    color: var(--text-muted);
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}
.parameters-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 1.25rem;
}
.param-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: var(--radius-md);
    padding: 1.25rem;
    transition: var(--transition);
}
.param-card:hover {
    background: #ffffff;
    box-shadow: var(--shadow-md);
    border-color: var(--primary-color);
}
.param-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
}
.param-icon {
    width: 2.25rem;
    height: 2.25rem;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
}
.param-name {
    font-weight: 600;
    font-size: 1rem;
    color: var(--text-main);
}
.param-desc {
    font-size: 0.875rem;
    color: var(--text-muted);
    line-height: 1.5;
}
</style>

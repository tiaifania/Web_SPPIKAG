<!-- Sidebar -->
<aside class="sidebar">
    <ul class="sidebar-menu">
        <li class="sidebar-item <?= ($active_menu == 'beranda') ? 'active' : '' ?>">
            <a href="<?= base_url('app/index') ?>" class="sidebar-link">
                <i class="fa-solid fa-house"></i> Beranda
            </a>
        </li>
        <li class="sidebar-item <?= (in_array($active_menu, ['data_dosen', 'data_mata_kuliah', 'data_dosen_pengampu', 'data_ruang', 'data_kelas'])) ? 'active' : '' ?>">
            <a href="#" class="sidebar-link has-submenu <?= (in_array($active_menu, ['data_dosen', 'data_mata_kuliah', 'data_dosen_pengampu', 'data_ruang', 'data_kelas'])) ? 'open' : '' ?>">
                <i class="fa-solid fa-floppy-disk"></i> Data
                <i class="fa-solid fa-chevron-right toggle-icon"></i>
            </a>
            <ul class="submenu <?= (in_array($active_menu, ['data_dosen', 'data_mata_kuliah', 'data_dosen_pengampu', 'data_ruang', 'data_kelas'])) ? 'open' : '' ?>">
                <li class="submenu-item <?= ($active_menu == 'data_dosen') ? 'active' : '' ?>">
                    <a href="<?= base_url('dosen') ?>" class="submenu-link">
                        <i class="fa-solid fa-user-tie"></i>&ensp; Dosen
                    </a>
                </li>
                <li class="submenu-item <?= ($active_menu == 'data_mata_kuliah') ? 'active' : '' ?>">
                    <a href="<?= base_url('matakuliah') ?>" class="submenu-link">
                        <i class="fa-solid fa-file-lines"></i>&ensp; Mata Kuliah
                    </a>
                </li>
                <li class="submenu-item <?= ($active_menu == 'data_dosen_pengampu') ? 'active' : '' ?>">
                    <a href="<?= base_url('dosenpengampu') ?>" class="submenu-link">
                        <i class="fa-solid fa-list"></i>&ensp; Dosen Pengampu
                    </a>
                </li>
                <li class="submenu-item <?= ($active_menu == 'data_ruang') ? 'active' : '' ?>">
                    <a href="<?= base_url('ruang') ?>" class="submenu-link">
                        <i class="fa-solid fa-house-chimney"></i>&ensp; Ruang
                    </a>
                </li>
                <li class="submenu-item <?= ($active_menu == 'data_kelas') ? 'active' : '' ?>">
                    <a href="<?= base_url('kelas') ?>" class="submenu-link">
                        <i class="fa-solid fa-users"></i>&ensp; Kelas
                    </a>
                </li>
            </ul>
        </li>
        <li class="sidebar-item <?= ($active_menu == 'jadwal_kuliah') ? 'active' : '' ?>">
            <a href="<?= base_url('jadwal') ?>" class="sidebar-link">
                <i class="fa-regular fa-calendar-days"></i> Jadwal Kuliah
            </a>
        </li>
        <li class="sidebar-item <?= ($active_menu == 'riwayat_jadwal') ? 'active' : '' ?>">
            <a href="<?= base_url('jadwal/riwayat') ?>" class="sidebar-link">
                <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Jadwal
            </a>
        </li>
        <li class="sidebar-item <?= ($active_menu == 'generate_jadwal') ? 'active' : '' ?>">
            <a href="<?= base_url('jadwal/generate') ?>" class="sidebar-link">
                <i class="fa-solid fa-file-export"></i> Generate Jadwal
            </a>
        </li>
        <li class="sidebar-item <?= ($active_menu == 'parameter_tuning') ? 'active' : '' ?>">
            <a href="<?= base_url('parametertuning') ?>" class="sidebar-link">
                <i class="fa-solid fa-flask-vial"></i> Parameter Tuning
            </a>
        </li>
    </ul>
    
    <div class="logout-btn-comp">
        <a href="<?= base_url('auth/logout') ?>" class="btn-logout">Keluar</a>
    </div>
</aside>

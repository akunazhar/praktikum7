<?php
/**
 * Sidebar Navigation Include
 */

// Get current page for active state
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$currentDir = basename(dirname($_SERVER['PHP_SELF']));

// Menu structure
$menuItems = [
    [
        'title' => 'Menu Utama',
        'items' => [
            [
                'id' => 'dashboard',
                'label' => 'Dashboard',
                'icon' => 'layout-dashboard',
                'url' => url('pages/dashboard.php'),
                'active' => $currentPage === 'dashboard'
            ]
        ]
    ],
    [
        'title' => 'Data Master',
        'items' => [
            [
                'id' => 'siswa',
                'label' => 'Manajemen Siswa',
                'icon' => 'users',
                'url' => url('pages/siswa/'),
                'active' => $currentDir === 'siswa'
            ],
            [
                'id' => 'guru',
                'label' => 'Manajemen Guru',
                'icon' => 'user-check',
                'url' => url('pages/guru/'),
                'active' => $currentDir === 'guru'
            ],
            [
                'id' => 'kelas',
                'label' => 'Manajemen Kelas',
                'icon' => 'school',
                'url' => url('pages/kelas/'),
                'active' => $currentDir === 'kelas'
            ],
            [
                'id' => 'mapel',
                'label' => 'Mata Pelajaran',
                'icon' => 'book-open',
                'url' => url('pages/mapel/'),
                'active' => $currentDir === 'mapel'
            ]
        ]
    ],
    [
        'title' => 'Penjadwalan',
        'items' => [
            [
                'id' => 'jam',
                'label' => 'Pengaturan Jam',
                'icon' => 'clock',
                'url' => url('pages/jadwal/jam.php'),
                'active' => $currentPage === 'jam'
            ],
            [
                'id' => 'jadwal',
                'label' => 'Jadwal Kelas',
                'icon' => 'calendar',
                'url' => url('pages/jadwal/'),
                'active' => $currentDir === 'jadwal' && $currentPage !== 'jam'
            ]
        ]
    ],
    [
        'title' => 'Operasional',
        'items' => [
            [
                'id' => 'absensi',
                'label' => 'Absensi',
                'icon' => 'clipboard-check',
                'url' => url('pages/absensi/'),
                'active' => $currentDir === 'absensi'
            ],
            [
                'id' => 'poin',
                'label' => 'Poin & Pelanggaran',
                'icon' => 'award',
                'url' => url('pages/poin/'),
                'active' => $currentDir === 'poin'
            ]
        ]
    ],
    [
        'title' => 'Laporan',
        'items' => [
            [
                'id' => 'laporan',
                'label' => 'Dashboard Laporan',
                'icon' => 'layout-dashboard',
                'url' => url('pages/laporan/'),
                'active' => $currentDir === 'laporan' && $currentPage === 'index'
            ],
            [
                'id' => 'laporan-siswa',
                'label' => 'Laporan Siswa',
                'icon' => 'users',
                'url' => url('pages/laporan/siswa.php'),
                'active' => $currentDir === 'laporan' && $currentPage === 'siswa'
            ],
            [
                'id' => 'laporan-kehadiran',
                'label' => 'Laporan Kehadiran',
                'icon' => 'clipboard-check',
                'url' => url('pages/laporan/kehadiran.php'),
                'active' => $currentDir === 'laporan' && $currentPage === 'kehadiran'
            ],
            [
                'id' => 'laporan-rekap-absensi',
                'label' => 'Rekap Absensi',
                'icon' => 'calendar-check',
                'url' => url('pages/laporan/rekap-absensi.php'),
                'active' => $currentDir === 'laporan' && $currentPage === 'rekap-absensi'
            ],
            [
                'id' => 'laporan-prestasi',
                'label' => 'Laporan Prestasi',
                'icon' => 'trophy',
                'url' => url('pages/laporan/prestasi.php'),
                'active' => $currentDir === 'laporan' && $currentPage === 'prestasi'
            ],
            [
                'id' => 'laporan-pelanggaran',
                'label' => 'Laporan Pelanggaran',
                'icon' => 'alert-triangle',
                'url' => url('pages/laporan/pelanggaran.php'),
                'active' => $currentDir === 'laporan' && $currentPage === 'pelanggaran'
            ],
            [
                'id' => 'laporan-poin',
                'label' => 'Laporan Poin Siswa',
                'icon' => 'award',
                'url' => url('pages/laporan/poin.php'),
                'active' => $currentDir === 'laporan' && $currentPage === 'poin'
            ],
            [
                'id' => 'laporan-guru',
                'label' => 'Laporan Data Guru',
                'icon' => 'user-check',
                'url' => url('pages/laporan/guru.php'),
                'active' => $currentDir === 'laporan' && $currentPage === 'guru'
            ],
            [
                'id' => 'laporan-kelas',
                'label' => 'Laporan Data Kelas',
                'icon' => 'school',
                'url' => url('pages/laporan/kelas.php'),
                'active' => $currentDir === 'laporan' && $currentPage === 'kelas'
            ],
            [
                'id' => 'laporan-jadwal',
                'label' => 'Laporan Jadwal',
                'icon' => 'calendar',
                'url' => url('pages/laporan/jadwal.php'),
                'active' => $currentDir === 'laporan' && $currentPage === 'jadwal'
            ],
            [
                'id' => 'laporan-statistik',
                'label' => 'Statistik Umum',
                'icon' => 'bar-chart-2',
                'url' => url('pages/laporan/statistik.php'),
                'active' => $currentDir === 'laporan' && $currentPage === 'statistik'
            ]
        ]
    ]
];
?>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <!-- Sidebar Header -->
    <div class="sidebar-header">
        <div class="sidebar-logo">🏫</div>
        <div class="sidebar-brand">
            <h1><?php echo e(SCHOOL_NAME); ?></h1>
            <span>Dashboard Admin</span>
        </div>
    </div>
    
    <!-- Sidebar Navigation -->
    <nav class="sidebar-nav">
        <?php foreach ($menuItems as $section): ?>
            <div class="nav-section">
                <div class="nav-section-title"><?php echo e($section['title']); ?></div>
                
                <?php foreach ($section['items'] as $item): ?>
                    <div class="nav-item">
                        <a href="<?php echo $item['url']; ?>" class="nav-link <?php echo $item['active'] ? 'active' : ''; ?>">
                            <span class="icon"><i data-lucide="<?php echo $item['icon']; ?>" width="20" height="20"></i></span>
                            <span class="label"><?php echo e($item['label']); ?></span>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
        
        <!-- Logout -->
        <div class="nav-section nav-section-logout">
            <div class="nav-item">
                <a href="<?php echo url('pages/auth/logout.php'); ?>" class="nav-link nav-link-logout">
                    <span class="icon"><i data-lucide="log-out" width="20" height="20"></i></span>
                    <span class="label">Keluar</span>
                </a>
            </div>
        </div>
    </nav>
</aside>

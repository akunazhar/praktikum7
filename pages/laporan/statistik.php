<?php
/**
 * Laporan Statistik Umum
 */
$pageTitle = 'Laporan Statistik';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Siswa.php';
require_once __DIR__ . '/../../models/Guru.php';
require_once __DIR__ . '/../../models/Kelas.php';
require_once __DIR__ . '/../../models/Absensi.php';
require_once __DIR__ . '/../../models/Poin.php';

$siswaModel = new Siswa();
$guruModel = new Guru();
$kelasModel = new Kelas();
$absensiModel = new Absensi();
$poinModel = new Poin();

// Get statistics
$totalSiswa = count($siswaModel->all(['status' => 'Aktif']));
$totalGuru = count($guruModel->all(['status' => 'Aktif']));
$totalKelas = count($kelasModel->getList());

// Absensi stats today
$todayStats = $absensiModel->getStats(date('Y-m-d'));
$hadirToday = 0;
foreach ($todayStats as $stat) {
    if ($stat['status'] == 'H') $hadirToday = $stat['total'];
}

// Poin summary this month
$poinSummary = $poinModel->getSummary(date('Y'), date('m'));

// Student per class
$siswaPerKelas = [];
$kelasList = $kelasModel->getList();
foreach ($kelasList as $kelas) {
    $count = count($siswaModel->all(['kelas_id' => $kelas['id'], 'status' => 'Aktif']));
    $siswaPerKelas[] = ['kelas' => $kelas['nama'], 'jumlah' => $count];
}

// Monthly absensi trend
$monthlyTrend = [];
for ($i = 5; $i >= 0; $i--) {
    $month = date('m', strtotime("-$i month"));
    $year = date('Y', strtotime("-$i month"));
    $stats = $absensiModel->getMonthlyStats($year, $month);
    $total = array_sum(array_column($stats, 'total'));
    $hadir = 0;
    foreach ($stats as $s) {
        if ($s['status'] == 'H') $hadir = $s['total'];
    }
    $percentage = $total > 0 ? round(($hadir / $total) * 100, 1) : 0;
    $monthlyTrend[] = [
        'bulan' => date('M', strtotime("-$i month")),
        'persentase' => $percentage
    ];
}
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Laporan</span>
        <span class="separator">/</span>
        <span>Statistik</span>
    </div>
    <div class="page-title">
        <h1>📈 Laporan Statistik Umum</h1>
        <button class="btn btn-primary" onclick="window.print()">
            <i data-lucide="printer" width="18" height="18"></i>
            Cetak Laporan
        </button>
    </div>
</div>

<!-- Overview Cards -->
<div class="stat-cards">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i data-lucide="users" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $totalSiswa; ?></div>
            <div class="stat-label">Total Siswa Aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon success">
            <i data-lucide="user-check" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $totalGuru; ?></div>
            <div class="stat-label">Total Guru Aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon info">
            <i data-lucide="school" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $totalKelas; ?></div>
            <div class="stat-label">Total Kelas</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning">
            <i data-lucide="clipboard-check" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $hadirToday; ?></div>
            <div class="stat-label">Hadir Hari Ini</div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Distribusi Siswa Per Kelas</h3>
        </div>
        <div class="card-body">
            <canvas id="chartSiswaPerKelas" height="250"></canvas>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Tren Kehadiran 6 Bulan Terakhir</h3>
        </div>
        <div class="card-body">
            <canvas id="chartKehadiranTrend" height="250"></canvas>
        </div>
    </div>
</div>

<!-- Poin Summary -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Ringkasan Poin Bulan Ini</h3>
    </div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
            <div style="text-align: center; padding: 20px; background: var(--success-light); border-radius: 8px;">
                <div style="font-size: 32px; font-weight: 700; color: var(--success);">
                    <?php echo $poinSummary['total_prestasi'] ?? 0; ?>
                </div>
                <div style="color: var(--text-secondary);">Total Prestasi</div>
            </div>
            <div style="text-align: center; padding: 20px; background: var(--danger-light); border-radius: 8px;">
                <div style="font-size: 32px; font-weight: 700; color: var(--danger);">
                    <?php echo $poinSummary['total_pelanggaran'] ?? 0; ?>
                </div>
                <div style="color: var(--text-secondary);">Total Pelanggaran</div>
            </div>
            <div style="text-align: center; padding: 20px; background: var(--primary-light); border-radius: 8px;">
                <div style="font-size: 32px; font-weight: 700; color: var(--primary);">
                    +<?php echo $poinSummary['poin_prestasi'] ?? 0; ?>
                </div>
                <div style="color: var(--text-secondary);">Poin Prestasi</div>
            </div>
            <div style="text-align: center; padding: 20px; background: var(--warning-light); border-radius: 8px;">
                <div style="font-size: 32px; font-weight: 700; color: var(--warning);">
                    <?php echo $poinSummary['poin_pelanggaran'] ?? 0; ?>
                </div>
                <div style="color: var(--text-secondary);">Poin Pelanggaran</div>
            </div>
        </div>
    </div>
</div>

<script>
// Chart Siswa Per Kelas
new Chart(document.getElementById('chartSiswaPerKelas').getContext('2d'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($siswaPerKelas, 'kelas')); ?>,
        datasets: [{
            label: 'Jumlah Siswa',
            data: <?php echo json_encode(array_column($siswaPerKelas, 'jumlah')); ?>,
            backgroundColor: '#6366F1',
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 5 }
            }
        }
    }
});

// Chart Kehadiran Trend
new Chart(document.getElementById('chartKehadiranTrend').getContext('2d'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_column($monthlyTrend, 'bulan')); ?>,
        datasets: [{
            label: 'Persentase Kehadiran',
            data: <?php echo json_encode(array_column($monthlyTrend, 'persentase')); ?>,
            borderColor: '#22C55E',
            backgroundColor: 'rgba(34, 197, 94, 0.1)',
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointBackgroundColor: '#22C55E'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                min: 0,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        }
    }
});

lucide.createIcons();
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

<?php
/**
 * Laporan - Dashboard Laporan
 */
$pageTitle = 'Laporan';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Absensi.php';
require_once __DIR__ . '/../../models/Poin.php';
require_once __DIR__ . '/../../models/Kelas.php';
require_once __DIR__ . '/../../models/Siswa.php';

// Initialize models
$absensiModel = new Absensi();
$poinModel = new Poin();
$kelasModel = new Kelas();
$siswaModel = new Siswa();

// Get filter params  
$selectedBulan = $_GET['bulan'] ?? date('m');
$selectedTahun = $_GET['tahun'] ?? date('Y');
$selectedKelas = $_GET['kelas_id'] ?? '';

// Build periode date range
$startDate = "$selectedTahun-$selectedBulan-01";
$endDate = date('Y-m-t', strtotime($startDate));

// Get kehadiran stats
$absensiStats = $absensiModel->getMonthlyStats($selectedTahun, $selectedBulan, $selectedKelas);
$totalRecords = max(1, array_sum(array_column($absensiStats, 'total')));

$statsKehadiran = ['H' => 0, 'S' => 0, 'I' => 0, 'A' => 0];
foreach ($absensiStats as $stat) {
    $statsKehadiran[$stat['status']] = round(($stat['total'] / $totalRecords) * 100, 1);
}

// Get poin summary
$poinSummary = $poinModel->getSummary($selectedTahun, $selectedBulan);

// Get top students
$topStudents = $poinModel->getTopStudents(5, 'Prestasi');

// Get kelas list for filter
$kelasList = $kelasModel->getList();

// Bulan options
$bulanList = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];
?>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Laporan</span>
    </div>
    <div class="page-title">
        <h1>📊 Laporan & Statistik</h1>
    </div>
</div>

<!-- Filter Bar -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="padding: 16px;">
        <form id="formFilterLaporan" method="GET" style="display: flex; gap: 16px; flex-wrap: wrap; align-items: end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" style="margin-bottom: 4px;">Periode</label>
                <div style="display: flex; gap: 8px;">
                    <select class="form-control form-select" name="bulan" style="width: 140px;">
                        <?php foreach ($bulanList as $key => $nama): ?>
                            <option value="<?php echo $key; ?>" <?php echo $key == $selectedBulan ? 'selected' : ''; ?>><?php echo $nama; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select class="form-control form-select" name="tahun" style="width: 100px;">
                        <?php for ($y = date('Y'); $y >= date('Y') - 2; $y--): ?>
                            <option value="<?php echo $y; ?>" <?php echo $y == $selectedTahun ? 'selected' : ''; ?>><?php echo $y; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" style="margin-bottom: 4px;">Kelas</label>
                <select class="form-control form-select" name="kelas_id" style="width: 140px;">
                    <option value="">Semua Kelas</option>
                    <?php foreach ($kelasList as $kelas): ?>
                        <option value="<?php echo $kelas['id']; ?>" <?php echo $kelas['id'] == $selectedKelas ? 'selected' : ''; ?>>
                            <?php echo e($kelas['nama']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">
                <i data-lucide="filter" width="18" height="18"></i>
                Terapkan Filter
            </button>
            <div style="flex: 1;"></div>
            <button type="button" class="btn btn-secondary" onclick="exportToPDF('reportContent', 'Laporan <?php echo $bulanList[$selectedBulan]; ?> <?php echo $selectedTahun; ?>')">
                <i data-lucide="download" width="18" height="18"></i>
                Export PDF
            </button>
            <button type="button" class="btn btn-secondary" onclick="exportToCSV('reportTable', 'laporan_kehadiran')">
                <i data-lucide="file-spreadsheet" width="18" height="18"></i>
                Export Excel
            </button>
        </form>
    </div>
</div>

<div id="reportContent">
<!-- Report Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 20px;">
    <!-- Kehadiran Report Card -->
    <div class="card" style="cursor: pointer; transition: all 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='var(--shadow-lg)';" onmouseout="this.style.transform='';this.style.boxShadow='var(--shadow-sm)';">
        <div class="card-body">
            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 20px;">
                <div style="width: 56px; height: 56px; border-radius: 12px; background: var(--success-light); display: flex; align-items: center; justify-content: center;">
                    <i data-lucide="clipboard-check" width="28" height="28" style="color: var(--success);"></i>
                </div>
                <div>
                    <h3 style="margin-bottom: 4px;">Laporan Kehadiran</h3>
                    <p class="text-muted text-sm"><?php echo $bulanList[$selectedBulan] . ' ' . $selectedTahun; ?></p>
                </div>
            </div>
            
            <!-- Mini Chart -->
            <div style="display: flex; gap: 8px; margin-bottom: 16px;">
                <div style="flex: <?php echo max($statsKehadiran['H'], 1); ?>; height: 8px; background: var(--success); border-radius: 99px;"></div>
                <div style="flex: <?php echo max($statsKehadiran['S'], 0.1); ?>; height: 8px; background: var(--warning); border-radius: 99px;"></div>
                <div style="flex: <?php echo max($statsKehadiran['I'], 0.1); ?>; height: 8px; background: var(--info); border-radius: 99px;"></div>
                <div style="flex: <?php echo max($statsKehadiran['A'], 0.1); ?>; height: 8px; background: var(--danger); border-radius: 99px;"></div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; font-size: 12px;">
                <div style="text-align: center;">
                    <div style="color: var(--success); font-weight: 600;"><?php echo $statsKehadiran['H']; ?>%</div>
                    <div class="text-muted">Hadir</div>
                </div>
                <div style="text-align: center;">
                    <div style="color: var(--warning); font-weight: 600;"><?php echo $statsKehadiran['S']; ?>%</div>
                    <div class="text-muted">Sakit</div>
                </div>
                <div style="text-align: center;">
                    <div style="color: var(--info); font-weight: 600;"><?php echo $statsKehadiran['I']; ?>%</div>
                    <div class="text-muted">Izin</div>
                </div>
                <div style="text-align: center;">
                    <div style="color: var(--danger); font-weight: 600;"><?php echo $statsKehadiran['A']; ?>%</div>
                    <div class="text-muted">Alpha</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Poin Report Card -->
    <div class="card" style="cursor: pointer; transition: all 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='var(--shadow-lg)';" onmouseout="this.style.transform='';this.style.boxShadow='var(--shadow-sm)';">
        <div class="card-body">
            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 20px;">
                <div style="width: 56px; height: 56px; border-radius: 12px; background: var(--primary-light); display: flex; align-items: center; justify-content: center;">
                    <i data-lucide="award" width="28" height="28" style="color: var(--primary);"></i>
                </div>
                <div>
                    <h3 style="margin-bottom: 4px;">Laporan Poin Siswa</h3>
                    <p class="text-muted text-sm">Prestasi & Pelanggaran</p>
                </div>
            </div>
            
            <div style="display: flex; justify-content: space-around; margin-bottom: 16px;">
                <div style="text-align: center;">
                    <div style="font-size: 32px; font-weight: 700; color: var(--success);"><?php echo $poinSummary['total_prestasi'] ?? 0; ?></div>
                    <div class="text-muted text-sm">Prestasi</div>
                </div>
                <div style="width: 1px; background: var(--border);"></div>
                <div style="text-align: center;">
                    <div style="font-size: 32px; font-weight: 700; color: var(--danger);"><?php echo $poinSummary['total_pelanggaran'] ?? 0; ?></div>
                    <div class="text-muted text-sm">Pelanggaran</div>
                </div>
            </div>
            
            <div style="text-align: center; padding: 8px; background: var(--bg-main); border-radius: 8px;">
                <span class="text-muted text-sm">Total Poin Bulan Ini:</span>
                <?php $netPoin = ($poinSummary['poin_prestasi'] ?? 0) + ($poinSummary['poin_pelanggaran'] ?? 0); ?>
                <strong style="color: <?php echo $netPoin >= 0 ? 'var(--success)' : 'var(--danger)'; ?>; margin-left: 8px;">
                    <?php echo $netPoin >= 0 ? '+' . $netPoin : $netPoin; ?>
                </strong>
            </div>
        </div>
    </div>
    
    <!-- Top Students Card -->
    <div class="card">
        <div class="card-body">
            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 20px;">
                <div style="width: 56px; height: 56px; border-radius: 12px; background: var(--info-light); display: flex; align-items: center; justify-content: center;">
                    <i data-lucide="users" width="28" height="28" style="color: var(--info);"></i>
                </div>
                <div>
                    <h3 style="margin-bottom: 4px;">Top Siswa Berprestasi</h3>
                    <p class="text-muted text-sm">Poin tertinggi bulan ini</p>
                </div>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <?php if (empty($topStudents)): ?>
                <p class="text-muted text-center">Belum ada data prestasi</p>
                <?php else: ?>
                <?php foreach ($topStudents as $student): ?>
                <div style="display: flex; align-items: center; gap: 12px; padding: 8px; background: var(--bg-main); border-radius: 8px;">
                    <div class="user-avatar" style="width: 32px; height: 32px; font-size: 11px;">
                        <?php echo strtoupper(substr($student['siswa_nama'] ?? '', 0, 2)); ?>
                    </div>
                    <div style="flex: 1;">
                        <div style="font-weight: 500; font-size: 13px;"><?php echo e($student['siswa_nama'] ?? '-'); ?></div>
                        <div class="text-muted text-sm"><?php echo e($student['kelas_nama'] ?? '-'); ?></div>
                    </div>
                    <span class="badge badge-success">+<?php echo abs($student['total_poin'] ?? 0); ?> poin</span>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Kehadiran Summary Table -->
<div class="card" id="reportTable" style="margin-bottom: 20px;">
    <div class="card-header">
        <h3 class="card-title">
            <i data-lucide="clipboard-list" width="18" height="18" style="margin-right: 8px;"></i>
            Ringkasan Kehadiran - <?php echo $bulanList[$selectedBulan] . ' ' . $selectedTahun; ?>
        </h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead>
                <tr>
                    <th>Status</th>
                    <th style="text-align: center;">Jumlah</th>
                    <th style="text-align: center;">Persentase</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="badge badge-success">Hadir</span></td>
                    <td style="text-align: center;"><?php echo $absensiStats[0]['total'] ?? 0; ?></td>
                    <td style="text-align: center;"><?php echo $statsKehadiran['H']; ?>%</td>
                </tr>
                <tr>
                    <td><span class="badge badge-warning">Sakit</span></td>
                    <td style="text-align: center;"><?php echo $absensiStats[1]['total'] ?? 0; ?></td>
                    <td style="text-align: center;"><?php echo $statsKehadiran['S']; ?>%</td>
                </tr>
                <tr>
                    <td><span class="badge badge-info">Izin</span></td>
                    <td style="text-align: center;"><?php echo $absensiStats[2]['total'] ?? 0; ?></td>
                    <td style="text-align: center;"><?php echo $statsKehadiran['I']; ?>%</td>
                </tr>
                <tr>
                    <td><span class="badge badge-danger">Alpha</span></td>
                    <td style="text-align: center;"><?php echo $absensiStats[3]['total'] ?? 0; ?></td>
                    <td style="text-align: center;"><?php echo $statsKehadiran['A']; ?>%</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
</div>

<!-- Charts Row -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <!-- Trend Kehadiran -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i data-lucide="trending-up" width="18" height="18" style="margin-right: 8px;"></i>
                Tren Kehadiran 6 Bulan Terakhir
            </h3>
        </div>
        <div class="card-body">
            <canvas id="trendChart" height="200"></canvas>
        </div>
    </div>
    
    <!-- Distribusi Pelanggaran -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i data-lucide="pie-chart" width="18" height="18" style="margin-right: 8px;"></i>
                Distribusi Status Kehadiran
            </h3>
        </div>
        <div class="card-body">
            <canvas id="absensiChart" height="200"></canvas>
        </div>
    </div>
</div>

<script src="<?php echo asset('js/modals.js'); ?>"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Trend Chart
    new Chart(document.getElementById('trendChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: ['Aug', 'Sep', 'Okt', 'Nov', 'Des', 'Jan'],
            datasets: [{
                label: 'Kehadiran %',
                data: [91, 93, 92, 94, 90, <?php echo $statsKehadiran['H']; ?>],
                borderColor: '#22C55E',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 4,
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
                    min: 80,
                    max: 100,
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
    
    // Absensi Distribution Chart
    new Chart(document.getElementById('absensiChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Hadir', 'Sakit', 'Izin', 'Alpha'],
            datasets: [{
                data: [<?php echo $statsKehadiran['H']; ?>, <?php echo $statsKehadiran['S']; ?>, <?php echo $statsKehadiran['I']; ?>, <?php echo $statsKehadiran['A']; ?>],
                backgroundColor: ['#22C55E', '#F59E0B', '#3B82F6', '#EF4444'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        boxWidth: 12,
                        padding: 16
                    }
                }
            },
            cutout: '65%'
        }
    });
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

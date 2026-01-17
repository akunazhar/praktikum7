<?php
/**
 * Laporan Kehadiran Siswa
 */
$pageTitle = 'Laporan Kehadiran';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Absensi.php';
require_once __DIR__ . '/../../models/Kelas.php';
require_once __DIR__ . '/../../models/Siswa.php';

// Initialize models
$absensiModel = new Absensi();
$kelasModel = new Kelas();
$siswaModel = new Siswa();

// Get filter params
$selectedKelas = $_GET['kelas_id'] ?? '';
$selectedBulan = $_GET['bulan'] ?? date('m');
$selectedTahun = $_GET['tahun'] ?? date('Y');

// Get data
$kelasList = $kelasModel->getList();
$bulanList = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

// Get statistics
$statsData = $absensiModel->getMonthlyStats($selectedTahun, $selectedBulan, $selectedKelas);
?>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Laporan</span>
        <span class="separator">/</span>
        <span>Kehadiran</span>
    </div>
    <div class="page-title">
        <h1>📊 Laporan Kehadiran Siswa</h1>
        <button class="btn btn-primary" onclick="window.print()">
            <i data-lucide="printer" width="18" height="18"></i>
            <span>Cetak Laporan</span>
        </button>
    </div>
</div>

<!-- Filter -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" style="display: flex; gap: 16px; flex-wrap: wrap; align-items: end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Kelas</label>
                <select name="kelas_id" class="form-control form-select" style="width: 200px;">
                    <option value="">Semua Kelas</option>
                    <?php foreach ($kelasList as $kelas): ?>
                        <option value="<?php echo $kelas['id']; ?>" <?php echo $selectedKelas == $kelas['id'] ? 'selected' : ''; ?>>
                            <?php echo e($kelas['nama']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Periode</label>
                <div style="display: flex; gap: 8px;">
                    <select name="bulan" class="form-control form-select" style="width: 140px;">
                        <?php foreach ($bulanList as $key => $nama): ?>
                            <option value="<?php echo $key; ?>" <?php echo $key == $selectedBulan ? 'selected' : ''; ?>><?php echo $nama; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="tahun" class="form-control form-select" style="width: 100px;">
                        <?php for ($y = date('Y'); $y >= date('Y') - 2; $y--): ?>
                            <option value="<?php echo $y; ?>" <?php echo $y == $selectedTahun ? 'selected' : ''; ?>><?php echo $y; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i data-lucide="filter" width="18" height="18"></i>
                Terapkan
            </button>
        </form>
    </div>
</div>

<!-- Statistics Cards -->
<div class="stat-cards">
    <?php 
    $totalKehadiran = 0;
    foreach ($statsData as $stat) {
        $totalKehadiran += $stat['total'];
    }
    $statusConfig = [
        'H' => ['label' => 'Hadir', 'icon' => 'check-circle', 'class' => 'success'],
        'S' => ['label' => 'Sakit', 'icon' => 'thermometer', 'class' => 'warning'],
        'I' => ['label' => 'Izin', 'icon' => 'file-text', 'class' => 'info'],
        'A' => ['label' => 'Alpha', 'icon' => 'x-circle', 'class' => 'danger']
    ];
    foreach ($statusConfig as $status => $config):
        $count = 0;
        $percentage = 0;
        foreach ($statsData as $stat) {
            if ($stat['status'] == $status) {
                $count = $stat['total'];
                $percentage = $totalKehadiran > 0 ? round(($count / $totalKehadiran) * 100, 1) : 0;
                break;
            }
        }
    ?>
    <div class="stat-card">
        <div class="stat-icon <?php echo $config['class']; ?>">
            <i data-lucide="<?php echo $config['icon']; ?>" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $count; ?></div>
            <div class="stat-label"><?php echo $config['label']; ?></div>
            <div class="stat-trend positive"><?php echo $percentage; ?>%</div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Detail Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Kehadiran - <?php echo $bulanList[$selectedBulan] . ' ' . $selectedTahun; ?></h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead>
                <tr>
                    <th>Status</th>
                    <th style="text-align: center;">Jumlah</th>
                    <th style="text-align: center;">Persentase</th>
                    <th>Grafik</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($statusConfig as $status => $config): 
                    $count = 0;
                    $percentage = 0;
                    foreach ($statsData as $stat) {
                        if ($stat['status'] == $status) {
                            $count = $stat['total'];
                            $percentage = $totalKehadiran > 0 ? round(($count / $totalKehadiran) * 100, 1) : 0;
                            break;
                        }
                    }
                ?>
                <tr>
                    <td><span class="badge badge-<?php echo $config['class']; ?>"><?php echo $config['label']; ?></span></td>
                    <td style="text-align: center;"><strong><?php echo $count; ?></strong></td>
                    <td style="text-align: center;"><?php echo $percentage; ?>%</td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="flex: 1; height: 8px; background: var(--bg-main); border-radius: 4px; overflow: hidden;">
                                <div style="width: <?php echo $percentage; ?>%; height: 100%; background: var(--<?php echo $config['class']; ?>); border-radius: 4px;"></div>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background: var(--bg-main); font-weight: 600;">
                    <td>TOTAL</td>
                    <td style="text-align: center;"><?php echo $totalKehadiran; ?></td>
                    <td style="text-align: center;">100%</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<script>
lucide.createIcons();
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

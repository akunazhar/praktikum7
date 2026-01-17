<?php
/**
 * Laporan Prestasi Siswa
 */
$pageTitle = 'Laporan Prestasi';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Poin.php';
require_once __DIR__ . '/../../models/Kelas.php';

$poinModel = new Poin();
$kelasModel = new Kelas();

$selectedBulan = $_GET['bulan'] ?? date('m');
$selectedTahun = $_GET['tahun'] ?? date('Y');
$selectedTingkat = $_GET['tingkat'] ?? '';

$bulanList = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

$tingkatList = ['Sekolah', 'Kabupaten', 'Provinsi', 'Nasional', 'Internasional'];

// Build date range
$startDate = "$selectedTahun-$selectedBulan-01";
$endDate = date('Y-m-t', strtotime($startDate));

$prestasiList = $poinModel->getByDateRange($startDate, $endDate, 'Prestasi');

// Filter by tingkat if selected
if ($selectedTingkat) {
    $prestasiList = array_filter($prestasiList, function($p) use ($selectedTingkat) {
        return isset($p['kategori']) && $p['kategori'] == $selectedTingkat;
    });
}
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Laporan</span>
        <span class="separator">/</span>
        <span>Prestasi</span>
    </div>
    <div class="page-title">
        <h1>🏆 Laporan Prestasi Siswa</h1>
        <button class="btn btn-primary" onclick="window.print()">
            <i data-lucide="printer" width="18" height="18"></i>
            Cetak
        </button>
    </div>
</div>

<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" style="display: flex; gap: 16px; flex-wrap: wrap; align-items: end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Tingkat</label>
                <select name="tingkat" class="form-control form-select" style="width: 160px;">
                    <option value="">Semua Tingkat</option>
                    <?php foreach ($tingkatList as $tingkat): ?>
                        <option value="<?php echo $tingkat; ?>" <?php echo $selectedTingkat == $tingkat ? 'selected' : ''; ?>>
                            <?php echo $tingkat; ?>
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

<div class="stat-cards">
    <?php
    $totalPrestasi = is_array($prestasiList) ? count($prestasiList) : 0;
    $totalPoin = is_array($prestasiList) && !empty($prestasiList) ? array_sum(array_column($prestasiList, 'poin')) : 0;
    $jenisCount = ['Akademik' => 0, 'Non-Akademik' => 0];
    if (is_array($prestasiList)) {
        foreach ($prestasiList as $p) {
            if (isset($p['jenis']) && isset($jenisCount[$p['jenis']])) {
                $jenisCount[$p['jenis']]++;
            }
        }
    }
    ?>
    <div class="stat-card">
        <div class="stat-icon success">
            <i data-lucide="trophy" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $totalPrestasi; ?></div>
            <div class="stat-label">Total Prestasi</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon primary">
            <i data-lucide="award" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value">+<?php echo $totalPoin; ?></div>
            <div class="stat-label">Total Poin</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon info">
            <i data-lucide="book-open" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $jenisCount['Akademik']; ?></div>
            <div class="stat-label">Akademik</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning">
            <i data-lucide="star" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $jenisCount['Non-Akademik']; ?></div>
            <div class="stat-label">Non-Akademik</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Prestasi - <?php echo $bulanList[$selectedBulan] . ' ' . $selectedTahun; ?></h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Jenis</th>
                    <th>Tingkat</th>
                    <th>Deskripsi</th>
                    <th style="text-align: center;">Poin</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($prestasiList)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px;">
                        <p class="text-muted">Tidak ada data prestasi</p>
                    </td>
                </tr>
                <?php else: ?>
                <?php $no = 1; foreach ($prestasiList as $prestasi): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($prestasi['tanggal'])); ?></td>
                    <td><?php echo e($prestasi['siswa_nama']); ?></td>
                    <td><?php echo e($prestasi['kelas_nama'] ?? '-'); ?></td>
                    <td><span class="badge badge-info"><?php echo e($prestasi['jenis']); ?></span></td>
                    <td><span class="badge badge-success"><?php echo e($prestasi['kategori']); ?></span></td>
                    <td><?php echo e($prestasi['deskripsi']); ?></td>
                    <td style="text-align: center;"><strong>+<?php echo $prestasi['poin']; ?></strong></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>lucide.createIcons();</script>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

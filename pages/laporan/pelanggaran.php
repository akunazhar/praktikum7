<?php
/**
 * Laporan Pelanggaran Siswa
 */
$pageTitle = 'Laporan Pelanggaran';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Poin.php';

$poinModel = new Poin();

$selectedBulan = $_GET['bulan'] ?? date('m');
$selectedTahun = $_GET['tahun'] ?? date('Y');
$selectedKategori = $_GET['kategori'] ?? '';

$bulanList = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

$kategoriList = ['Ringan', 'Sedang', 'Berat'];

$startDate = "$selectedTahun-$selectedBulan-01";
$endDate = date('Y-m-t', strtotime($startDate));

$pelanggaranList = $poinModel->getByDateRange($startDate, $endDate, 'Pelanggaran');

if ($selectedKategori) {
    $pelanggaranList = array_filter($pelanggaranList, function($p) use ($selectedKategori) {
        return isset($p['kategori']) && $p['kategori'] == $selectedKategori;
    });
}
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Laporan</span>
        <span class="separator">/</span>
        <span>Pelanggaran</span>
    </div>
    <div class="page-title">
        <h1>⚠️ Laporan Pelanggaran Siswa</h1>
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
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-control form-select" style="width: 160px;">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($kategoriList as $kategori): ?>
                        <option value="<?php echo $kategori; ?>" <?php echo $selectedKategori == $kategori ? 'selected' : ''; ?>>
                            <?php echo $kategori; ?>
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
    $totalPelanggaran = is_array($pelanggaranList) ? count($pelanggaranList) : 0;
    $totalPoin = is_array($pelanggaranList) && !empty($pelanggaranList) ? abs(array_sum(array_column($pelanggaranList, 'poin'))) : 0;
    $kategoriCount = ['Ringan' => 0, 'Sedang' => 0, 'Berat' => 0];
    if (is_array($pelanggaranList)) {
        foreach ($pelanggaranList as $p) {
            if (isset($p['kategori']) && isset($kategoriCount[$p['kategori']])) {
                $kategoriCount[$p['kategori']]++;
            }
        }
    }
    ?>
    <div class="stat-card">
        <div class="stat-icon danger">
            <i data-lucide="alert-triangle" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $totalPelanggaran; ?></div>
            <div class="stat-label">Total Pelanggaran</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning">
            <i data-lucide="minus-circle" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value">-<?php echo $totalPoin; ?></div>
            <div class="stat-label">Total Poin</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon info">
            <i data-lucide="info" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $kategoriCount['Ringan']; ?></div>
            <div class="stat-label">Ringan</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon danger">
            <i data-lucide="alert-octagon" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $kategoriCount['Sedang'] + $kategoriCount['Berat']; ?></div>
            <div class="stat-label">Sedang & Berat</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Pelanggaran - <?php echo $bulanList[$selectedBulan] . ' ' . $selectedTahun; ?></h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th style="text-align: center;">Poin</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pelanggaranList)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px;">
                        <p class="text-muted">Tidak ada data pelanggaran</p>
                    </td>
                </tr>
                <?php else: ?>
                <?php $no = 1; foreach ($pelanggaranList as $pelanggaran): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($pelanggaran['tanggal'])); ?></td>
                    <td><?php echo e($pelanggaran['siswa_nama']); ?></td>
                    <td><?php echo e($pelanggaran['kelas_nama'] ?? '-'); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $pelanggaran['kategori'] == 'Ringan' ? 'warning' : 'danger'; ?>">
                            <?php echo e($pelanggaran['kategori']); ?>
                        </span>
                    </td>
                    <td><?php echo e($pelanggaran['deskripsi']); ?></td>
                    <td style="text-align: center;"><strong><?php echo $pelanggaran['poin']; ?></strong></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>lucide.createIcons();</script>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

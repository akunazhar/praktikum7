<?php
/**
 * Laporan Rekap Absensi Per Siswa
 */
$pageTitle = 'Laporan Rekap Absensi';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Absensi.php';
require_once __DIR__ . '/../../models/Kelas.php';
require_once __DIR__ . '/../../models/Siswa.php';

$absensiModel = new Absensi();
$kelasModel = new Kelas();
$siswaModel = new Siswa();

$selectedKelas = $_GET['kelas_id'] ?? '';
$selectedBulan = $_GET['bulan'] ?? date('m');
$selectedTahun = $_GET['tahun'] ?? date('Y');

$kelasList = $kelasModel->getList();
$bulanList = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

// Get siswa list
if ($selectedKelas) {
    $siswaList = $siswaModel->allWithKelas(['siswa.kelas_id' => $selectedKelas, 'siswa.status' => 'Aktif']);
} else {
    $siswaList = $siswaModel->allWithKelas(['siswa.status' => 'Aktif']);
}

// Get absensi for each student
foreach ($siswaList as &$siswa) {
    $absensiData = $absensiModel->getMonthlySummary($selectedTahun, $selectedBulan, $siswa['id']);
    $siswa['hadir'] = 0;
    $siswa['sakit'] = 0;
    $siswa['izin'] = 0;
    $siswa['alpha'] = 0;
    
    foreach ($absensiData as $abs) {
        switch ($abs['status']) {
            case 'H': $siswa['hadir']++; break;
            case 'S': $siswa['sakit']++; break;
            case 'I': $siswa['izin']++; break;
            case 'A': $siswa['alpha']++; break;
        }
    }
    $siswa['total'] = $siswa['hadir'] + $siswa['sakit'] + $siswa['izin'] + $siswa['alpha'];
    $siswa['persentase'] = $siswa['total'] > 0 ? round(($siswa['hadir'] / $siswa['total']) * 100, 1) : 0;
}
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Laporan</span>
        <span class="separator">/</span>
        <span>Rekap Absensi</span>
    </div>
    <div class="page-title">
        <h1>📋 Laporan Rekap Absensi Per Siswa</h1>
        <button class="btn btn-primary" onclick="exportToExcel('tabelRekap', 'Rekap_Absensi_<?php echo $selectedBulan . '_' . $selectedTahun; ?>')">
            <i data-lucide="download" width="18" height="18"></i>
            <span>Export Excel</span>
        </button>
    </div>
</div>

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
                        <?php endforeach; ?>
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

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Rekap Absensi - <?php echo $bulanList[$selectedBulan] . ' ' . $selectedTahun; ?></h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table" id="tabelRekap">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th style="text-align: center;">Hadir</th>
                    <th style="text-align: center;">Sakit</th>
                    <th style="text-align: center;">Izin</th>
                    <th style="text-align: center;">Alpha</th>
                    <th style="text-align: center;">Total</th>
                    <th style="text-align: center;">% Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($siswaList)): ?>
                <tr>
                    <td colspan="10" style="text-align: center; padding: 40px;">
                        <p class="text-muted">Tidak ada data siswa</p>
                    </td>
                </tr>
                <?php else: ?>
                <?php $no = 1; foreach ($siswaList as $siswa): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo e($siswa['nis']); ?></td>
                    <td><?php echo e($siswa['nama']); ?></td>
                    <td><?php echo e($siswa['kelas_nama'] ?? '-'); ?></td>
                    <td style="text-align: center;"><?php echo $siswa['hadir']; ?></td>
                    <td style="text-align: center;"><?php echo $siswa['sakit']; ?></td>
                    <td style="text-align: center;"><?php echo $siswa['izin']; ?></td>
                    <td style="text-align: center;"><?php echo $siswa['alpha']; ?></td>
                    <td style="text-align: center;"><strong><?php echo $siswa['total']; ?></strong></td>
                    <td style="text-align: center;">
                        <span class="badge badge-<?php echo $siswa['persentase'] >= 80 ? 'success' : ($siswa['persentase'] >= 60 ? 'warning' : 'danger'); ?>">
                            <?php echo $siswa['persentase']; ?>%
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
lucide.createIcons();
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

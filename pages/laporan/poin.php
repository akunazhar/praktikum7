<?php
/**
 * Laporan Poin Siswa (Gabungan Prestasi & Pelanggaran)
 */
$pageTitle = 'Laporan Poin Siswa';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Poin.php';
require_once __DIR__ . '/../../models/Siswa.php';
require_once __DIR__ . '/../../models/Kelas.php';

$poinModel = new Poin();
$siswaModel = new Siswa();
$kelasModel = new Kelas();

$selectedKelas = $_GET['kelas_id'] ?? '';
$kelasList = $kelasModel->getList();

// Get all active students
if ($selectedKelas) {
    $siswaList = $siswaModel->allWithKelas(['siswa.kelas_id' => $selectedKelas, 'siswa.status' => 'Aktif']);
} else {
    $siswaList = $siswaModel->allWithKelas(['siswa.status' => 'Aktif']);
}

// Calculate total points for each student
foreach ($siswaList as &$siswa) {
    $siswa['total_poin'] = $poinModel->getSiswaTotal($siswa['id']);
}

// Sort by total points descending
usort($siswaList, function($a, $b) {
    return $b['total_poin'] - $a['total_poin'];
});
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Laporan</span>
        <span class="separator">/</span>
        <span>Poin Siswa</span>
    </div>
    <div class="page-title">
        <h1>📊 Laporan Poin Siswa</h1>
        <button class="btn btn-primary" onclick="exportToExcel('tabelPoin', 'Laporan_Poin_Siswa')">
            <i data-lucide="download" width="18" height="18"></i>
            Export Excel
        </button>
    </div>
</div>

<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" style="display: flex; gap: 16px; align-items: end;">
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
            <button type="submit" class="btn btn-primary">
                <i data-lucide="filter" width="18" height="18"></i>
                Terapkan
            </button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Ranking Poin Siswa</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table" id="tabelPoin">
            <thead>
                <tr>
                    <th>Ranking</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th style="text-align: center;">Total Poin</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($siswaList)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px;">
                        <p class="text-muted">Tidak ada data siswa</p>
                    </td>
                </tr>
                <?php else: ?>
                <?php $rank = 1; foreach ($siswaList as $siswa): ?>
                <tr>
                    <td>
                        <?php if ($rank == 1): ?>
                            <span style="font-size: 24px;">🥇</span>
                        <?php elseif ($rank == 2): ?>
                            <span style="font-size: 24px;">🥈</span>
                        <?php elseif ($rank == 3): ?>
                            <span style="font-size: 24px;">🥉</span>
                        <?php else: ?>
                            <strong><?php echo $rank; ?></strong>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($siswa['nis']); ?></td>
                    <td><?php echo e($siswa['nama']); ?></td>
                    <td><?php echo e($siswa['kelas_nama'] ?? '-'); ?></td>
                    <td style="text-align: center;">
                        <strong style="color: <?php echo $siswa['total_poin'] >= 0 ? 'var(--success)' : 'var(--danger)'; ?>">
                            <?php echo $siswa['total_poin'] >= 0 ? '+' : ''; ?><?php echo $siswa['total_poin']; ?>
                        </strong>
                    </td>
                    <td>
                        <?php if ($siswa['total_poin'] >= 100): ?>
                            <span class="badge badge-success">Sangat Baik</span>
                        <?php elseif ($siswa['total_poin'] >= 50): ?>
                            <span class="badge badge-primary">Baik</span>
                        <?php elseif ($siswa['total_poin'] >= 0): ?>
                            <span class="badge badge-info">Cukup</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Perlu Pembinaan</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php $rank++; endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>lucide.createIcons();</script>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

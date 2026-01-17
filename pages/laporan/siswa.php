<?php
/**
 * Laporan Data Siswa
 */
$pageTitle = 'Laporan Data Siswa';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Siswa.php';
require_once __DIR__ . '/../../models/Kelas.php';

$siswaModel = new Siswa();
$kelasModel = new Kelas();

// Get filter params
$filterKelas = $_GET['kelas_id'] ?? '';
$filterStatus = $_GET['status'] ?? '';

// Build conditions
$conditions = [];
if ($filterKelas) {
    $conditions['siswa.kelas_id'] = $filterKelas;
}
if ($filterStatus) {
    $conditions['siswa.status'] = $filterStatus;
}

// Get data
$siswaList = $siswaModel->allWithKelas($conditions);
$kelasList = $kelasModel->getList();

// Statistics
$totalSiswa = count($siswaList);
$lakiLaki = count(array_filter($siswaList, fn($s) => $s['jenis_kelamin'] === 'L'));
$perempuan = count(array_filter($siswaList, fn($s) => $s['jenis_kelamin'] === 'P'));
?>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <a href="<?php echo url('pages/laporan/'); ?>">Laporan</a>
        <span class="separator">/</span>
        <span>Laporan Siswa</span>
    </div>
    <div class="page-title">
        <h1>📊 Laporan Data Siswa</h1>
        <button class="btn btn-primary" onclick="window.print()">
            <i data-lucide="printer" width="18" height="18"></i>
            Cetak Laporan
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
                        <option value="<?php echo $kelas['id']; ?>" <?php echo $filterKelas == $kelas['id'] ? 'selected' : ''; ?>>
                            <?php echo e($kelas['nama']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Status</label>
                <select name="status" class="form-control form-select" style="width: 150px;">
                    <option value="">Semua Status</option>
                    <option value="Aktif" <?php echo $filterStatus === 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                    <option value="Lulus" <?php echo $filterStatus === 'Lulus' ? 'selected' : ''; ?>>Lulus</option>
                    <option value="Non-Aktif" <?php echo $filterStatus === 'Non-Aktif' ? 'selected' : ''; ?>>Non-Aktif</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">
                <i data-lucide="filter" width="18" height="18"></i>
                Filter
            </button>
            <button type="button" class="btn btn-secondary" onclick="exportToExcel('tableSiswa', 'laporan-siswa')">
                <i data-lucide="download" width="18" height="18"></i>
                Export Excel
            </button>
        </form>
    </div>
</div>

<!-- Statistics -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px;">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i data-lucide="users" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $totalSiswa; ?></div>
            <div class="stat-label">Total Siswa</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon info">
            <i data-lucide="user" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $lakiLaki; ?></div>
            <div class="stat-label">Laki-laki</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon danger">
            <i data-lucide="user" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $perempuan; ?></div>
            <div class="stat-label">Perempuan</div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="card" id="tableSiswa">
    <div class="card-header">
        <h3 class="card-title">Daftar Siswa</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>NISN</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas</th>
                        <th>JK</th>
                        <th>Tempat Lahir</th>
                        <th>Tanggal Lahir</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($siswaList)): ?>
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 40px;">
                                <i data-lucide="inbox" width="48" height="48" style="opacity: 0.3;"></i>
                                <p style="margin-top: 16px; color: var(--text-muted);">Tidak ada data siswa</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($siswaList as $index => $siswa): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo e($siswa['nis']); ?></td>
                                <td><?php echo e($siswa['nisn']); ?></td>
                                <td><?php echo e($siswa['nama']); ?></td>
                                <td><?php echo e($siswa['kelas_nama'] ?? '-'); ?></td>
                                <td><?php echo e($siswa['jenis_kelamin']); ?></td>
                                <td><?php echo e($siswa['tempat_lahir']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($siswa['tanggal_lahir'])); ?></td>
                                <td>
                                    <?php
                                    $badgeClass = [
                                        'Aktif' => 'success',
                                        'Lulus' => 'info',
                                        'Non-Aktif' => 'danger'
                                    ];
                                    ?>
                                    <span class="badge badge-<?php echo $badgeClass[$siswa['status']] ?? 'secondary'; ?>">
                                        <?php echo e($siswa['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="<?php echo asset('js/app.js'); ?>"></script>
<script>
    lucide.createIcons();
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

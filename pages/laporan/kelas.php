<?php
/**
 * Laporan Data Kelas
 */
$pageTitle = 'Laporan Kelas';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Kelas.php';
require_once __DIR__ . '/../../models/Siswa.php';

$kelasModel = new Kelas();
$siswaModel = new Siswa();

$kelasList = $kelasModel->getList();

// Get student count per class
foreach ($kelasList as &$kelas) {
    $siswaKelas = $siswaModel->all(['kelas_id' => $kelas['id'], 'status' => 'Aktif']);
    $kelas['jumlah_siswa'] = count($siswaKelas);
}
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Laporan</span>
        <span class="separator">/</span>
        <span>Data Kelas</span>
    </div>
    <div class="page-title">
        <h1>🏫 Laporan Data Kelas</h1>
        <button class="btn btn-primary" onclick="exportToExcel('tabelKelas', 'Data_Kelas')">
            <i data-lucide="download" width="18" height="18"></i>
            Export Excel
        </button>
    </div>
</div>

<div class="stat-cards">
    <?php
    $totalKelas = count($kelasList);
    $totalSiswa = array_sum(array_column($kelasList, 'jumlah_siswa'));
    $rataRata = $totalKelas > 0 ? round($totalSiswa / $totalKelas) : 0;
    ?>
    <div class="stat-card">
        <div class="stat-icon primary">
            <i data-lucide="school" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $totalKelas; ?></div>
            <div class="stat-label">Total Kelas</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon success">
            <i data-lucide="users" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $totalSiswa; ?></div>
            <div class="stat-label">Total Siswa</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon info">
            <i data-lucide="user-check" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $rataRata; ?></div>
            <div class="stat-label">Rata-rata Per Kelas</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Kelas</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table" id="tabelKelas">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kelas</th>
                    <th>Tingkat</th>
                    <th>Jurusan</th>
                    <th style="text-align: center;">Jumlah Siswa</th>
                    <th style="text-align: center;">Kapasitas</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($kelasList as $kelas): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><strong><?php echo e($kelas['nama']); ?></strong></td>
                    <td><?php echo e($kelas['tingkat']); ?></td>
                    <td><?php echo e($kelas['jurusan'] ?? '-'); ?></td>
                    <td style="text-align: center;"><strong><?php echo $kelas['jumlah_siswa']; ?></strong></td>
                    <td style="text-align: center;"><?php echo $kelas['kapasitas'] ?? '-'; ?></td>
                    <td>
                        <?php
                        $kapasitas = $kelas['kapasitas'] ?? 40;
                        $percentage = ($kelas['jumlah_siswa'] / $kapasitas) * 100;
                        if ($percentage >= 90) {
                            echo '<span class="badge badge-danger">Penuh</span>';
                        } elseif ($percentage >= 70) {
                            echo '<span class="badge badge-warning">Hampir Penuh</span>';
                        } else {
                            echo '<span class="badge badge-success">Tersedia</span>';
                        }
                        ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>lucide.createIcons();</script>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

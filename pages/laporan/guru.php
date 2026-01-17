<?php
/**
 * Laporan Data Guru
 */
$pageTitle = 'Laporan Guru';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Guru.php';

$guruModel = new Guru();
$guruList = $guruModel->all();
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Laporan</span>
        <span class="separator">/</span>
        <span>Data Guru</span>
    </div>
    <div class="page-title">
        <h1>👨‍🏫 Laporan Data Guru</h1>
        <button class="btn btn-primary" onclick="exportToExcel('tabelGuru', 'Data_Guru')">
            <i data-lucide="download" width="18" height="18"></i>
            Export Excel
        </button>
    </div>
</div>

<div class="stat-cards">
    <?php
    $totalGuru = count($guruList);
    $guruAktif = count(array_filter($guruList, function($g) { return $g['status'] == 'Aktif'; }));
    $guruNonAktif = $totalGuru - $guruAktif;
    $pria = count(array_filter($guruList, function($g) { return $g['jenis_kelamin'] == 'L'; }));
    $wanita = $totalGuru - $pria;
    ?>
    <div class="stat-card">
        <div class="stat-icon primary">
            <i data-lucide="users" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $totalGuru; ?></div>
            <div class="stat-label">Total Guru</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon success">
            <i data-lucide="user-check" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $guruAktif; ?></div>
            <div class="stat-label">Guru Aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon info">
            <i data-lucide="user" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $pria; ?></div>
            <div class="stat-label">Laki-laki</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning">
            <i data-lucide="user" width="24" height="24"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $wanita; ?></div>
            <div class="stat-label">Perempuan</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Guru</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table" id="tabelGuru">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIP</th>
                    <th>Nama Guru</th>
                    <th>Jenis Kelamin</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($guruList as $guru): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo e($guru['nip']); ?></td>
                    <td><?php echo e($guru['nama']); ?></td>
                    <td><?php echo $guru['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                    <td><?php echo e($guru['telepon'] ?? '-'); ?></td>
                    <td><?php echo e($guru['email'] ?? '-'); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $guru['status'] == 'Aktif' ? 'success' : 'secondary'; ?>">
                            <?php echo e($guru['status']); ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>lucide.createIcons();</script>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

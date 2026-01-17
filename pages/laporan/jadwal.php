<?php
/**
 * Laporan Jadwal Pelajaran
 */
$pageTitle = 'Laporan Jadwal';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Jadwal.php';
require_once __DIR__ . '/../../models/Kelas.php';

$jadwalModel = new Jadwal();
$kelasModel = new Kelas();

$selectedKelas = $_GET['kelas_id'] ?? '';
$kelasList = $kelasModel->getList();

$jadwalList = [];
if ($selectedKelas) {
    $jadwalList = $jadwalModel->getByKelas($selectedKelas);
}

$hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Laporan</span>
        <span class="separator">/</span>
        <span>Jadwal</span>
    </div>
    <div class="page-title">
        <h1>📅 Laporan Jadwal Pelajaran</h1>
        <button class="btn btn-primary" onclick="window.print()">
            <i data-lucide="printer" width="18" height="18"></i>
            Cetak Jadwal
        </button>
    </div>
</div>

<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" style="display: flex; gap: 16px; align-items: end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Pilih Kelas</label>
                <select name="kelas_id" class="form-control form-select" style="width: 200px;" required>
                    <option value="">-- Pilih Kelas --</option>
                    <?php foreach ($kelasList as $kelas): ?>
                        <option value="<?php echo $kelas['id']; ?>" <?php echo $selectedKelas == $kelas['id'] ? 'selected' : ''; ?>>
                            <?php echo e($kelas['nama']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">
                <i data-lucide="search" width="18" height="18"></i>
                Tampilkan
            </button>
        </form>
    </div>
</div>

<?php if ($selectedKelas && !empty($jadwalList)): ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            Jadwal Pelajaran - 
            <?php 
            $kelasData = array_filter($kelasList, function($k) use ($selectedKelas) { return $k['id'] == $selectedKelas; });
            echo e(reset($kelasData)['nama']);
            ?>
        </h3>
    </div>
    <div class="card-body" style="padding: 0; overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th style="min-width: 100px;">Jam</th>
                    <?php foreach ($hariList as $hari): ?>
                        <th style="min-width: 150px;"><?php echo $hari; ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $jamList = [];
                foreach ($jadwalList as $jadwal) {
                    if (!in_array($jadwal['jam'], $jamList)) {
                        $jamList[] = $jadwal['jam'];
                    }
                }
                sort($jamList);
                
                foreach ($jamList as $jam):
                ?>
                <tr>
                    <td><strong>Jam <?php echo $jam; ?></strong></td>
                    <?php foreach ($hariList as $hari): 
                        $jadwalHariJam = array_filter($jadwalList, function($j) use ($hari, $jam) {
                            return $j['hari'] == $hari && $j['jam'] == $jam;
                        });
                        $jadwal = reset($jadwalHariJam);
                    ?>
                        <td>
                            <?php if ($jadwal): ?>
                                <div style="font-weight: 600; color: var(--primary);">
                                    <?php echo e($jadwal['mapel_nama'] ?? '-'); ?>
                                </div>
                                <div style="font-size: 12px; color: var(--text-muted);">
                                    <?php echo e($jadwal['guru_nama'] ?? '-'); ?>
                                </div>
                            <?php else: ?>
                                <span style="color: var(--text-muted);">-</span>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php elseif ($selectedKelas): ?>
<div class="card">
    <div class="card-body" style="text-align: center; padding: 60px;">
        <i data-lucide="calendar-x" width="64" height="64" style="color: var(--text-muted); margin-bottom: 16px;"></i>
        <p class="text-muted">Belum ada jadwal untuk kelas ini</p>
    </div>
</div>
<?php else: ?>
<div class="card">
    <div class="card-body" style="text-align: center; padding: 60px;">
        <i data-lucide="calendar" width="64" height="64" style="color: var(--text-muted); margin-bottom: 16px;"></i>
        <p class="text-muted">Silakan pilih kelas untuk melihat jadwal</p>
    </div>
</div>
<?php endif; ?>

<script>lucide.createIcons();</script>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

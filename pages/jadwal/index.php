<?php
/**
 * Jadwal Kelas
 */
$pageTitle = 'Jadwal Kelas';
require_once __DIR__ . '/../../includes/header.php';

$hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$kelasList = ['X-A', 'X-B', 'X-C', 'XI-A', 'XI-B', 'XI-C', 'XII-A', 'XII-B', 'XII-C'];
$selectedKelas = $_GET['kelas'] ?? 'XII-A';

// Demo jadwal
$jadwal = [
    'Senin' => [
        ['jam' => '07:00 - 07:45', 'mapel' => 'Upacara', 'guru' => '-', 'ruang' => 'Lapangan'],
        ['jam' => '07:45 - 08:30', 'mapel' => 'Matematika', 'guru' => 'Dr. Ahmad S.', 'ruang' => 'R. 201'],
        ['jam' => '08:30 - 09:15', 'mapel' => 'Matematika', 'guru' => 'Dr. Ahmad S.', 'ruang' => 'R. 201'],
        ['jam' => '09:15 - 09:30', 'mapel' => 'Istirahat', 'guru' => '-', 'ruang' => '-'],
        ['jam' => '09:30 - 10:15', 'mapel' => 'Fisika', 'guru' => 'Budi S., S.Si', 'ruang' => 'Lab Fisika'],
        ['jam' => '10:15 - 11:00', 'mapel' => 'Fisika', 'guru' => 'Budi S., S.Si', 'ruang' => 'Lab Fisika'],
    ],
    'Selasa' => [
        ['jam' => '07:00 - 07:45', 'mapel' => 'B. Indonesia', 'guru' => 'Siti N., S.Pd', 'ruang' => 'R. 201'],
        ['jam' => '07:45 - 08:30', 'mapel' => 'B. Indonesia', 'guru' => 'Siti N., S.Pd', 'ruang' => 'R. 201'],
        ['jam' => '08:30 - 09:15', 'mapel' => 'B. Inggris', 'guru' => 'Dewi L., M.Hum', 'ruang' => 'R. 201'],
        ['jam' => '09:15 - 09:30', 'mapel' => 'Istirahat', 'guru' => '-', 'ruang' => '-'],
        ['jam' => '09:30 - 10:15', 'mapel' => 'B. Inggris', 'guru' => 'Dewi L., M.Hum', 'ruang' => 'R. 201'],
        ['jam' => '10:15 - 11:00', 'mapel' => 'Kimia', 'guru' => 'Ani W., S.Pd', 'ruang' => 'Lab Kimia'],
    ],
    'Rabu' => [
        ['jam' => '07:00 - 07:45', 'mapel' => 'Matematika', 'guru' => 'Dr. Ahmad S.', 'ruang' => 'R. 201'],
        ['jam' => '07:45 - 08:30', 'mapel' => 'Matematika', 'guru' => 'Dr. Ahmad S.', 'ruang' => 'R. 201'],
        ['jam' => '08:30 - 09:15', 'mapel' => 'Biologi', 'guru' => 'Nina S., S.Si', 'ruang' => 'Lab Bio'],
        ['jam' => '09:15 - 09:30', 'mapel' => 'Istirahat', 'guru' => '-', 'ruang' => '-'],
        ['jam' => '09:30 - 10:15', 'mapel' => 'Biologi', 'guru' => 'Nina S., S.Si', 'ruang' => 'Lab Bio'],
        ['jam' => '10:15 - 11:00', 'mapel' => 'TIK', 'guru' => 'Rizki P., S.Kom', 'ruang' => 'Lab Komp'],
    ],
];

$mapelColors = [
    'Matematika' => '#6366F1',
    'Fisika' => '#22C55E',
    'Kimia' => '#F59E0B',
    'Biologi' => '#EC4899',
    'B. Indonesia' => '#3B82F6',
    'B. Inggris' => '#8B5CF6',
    'TIK' => '#14B8A6',
    'Upacara' => '#64748B',
    'Istirahat' => '#94A3B8',
];
?>

<!-- Page Header -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="<?php echo url('pages/dashboard.php'); ?>">Dashboard</a>
        <span class="separator">/</span>
        <span>Penjadwalan</span>
        <span class="separator">/</span>
        <span>Jadwal Kelas</span>
    </div>
    <div class="page-title">
        <h1>📅 Jadwal Kelas</h1>
        <div style="display: flex; gap: 8px;">
            <button class="btn btn-secondary">
                <i data-lucide="printer" width="18" height="18"></i>
                Cetak
            </button>
            <button class="btn btn-primary">
                <i data-lucide="plus" width="18" height="18"></i>
                <span>Tambah Jadwal</span>
            </button>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="padding: 16px;">
        <div style="display: flex; gap: 16px; align-items: center;">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" style="margin-bottom: 4px;">Pilih Kelas</label>
                <select class="form-control form-select" id="selectKelas" style="width: 150px;" onchange="location.href='?kelas='+this.value">
                    <?php foreach ($kelasList as $kelas): ?>
                        <option value="<?php echo e($kelas); ?>" <?php echo $kelas === $selectedKelas ? 'selected' : ''; ?>>
                            <?php echo e($kelas); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div style="flex: 1;"></div>
            
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <?php foreach (array_slice($mapelColors, 0, 6) as $mapel => $color): ?>
                <div style="display: flex; align-items: center; gap: 4px; font-size: 12px;">
                    <span style="width: 12px; height: 12px; border-radius: 3px; background: <?php echo $color; ?>;"></span>
                    <?php echo $mapel; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Schedule Grid -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i data-lucide="calendar" width="18" height="18" style="margin-right: 8px;"></i>
            Kelas <?php echo e($selectedKelas); ?> - Semester Ganjil 2025/2026
        </h3>
    </div>
    <div class="card-body" style="padding: 0; overflow-x: auto;">
        <table class="table" style="min-width: 1000px;">
            <thead>
                <tr>
                    <th style="width: 120px; text-align: center;">Jam</th>
                    <?php foreach (array_slice($hariList, 0, 3) as $hari): ?>
                        <th style="text-align: center;"><?php echo $hari; ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php 
                $maxSlots = 6;
                for ($i = 0; $i < $maxSlots; $i++): 
                ?>
                <tr>
                    <td style="text-align: center; font-size: 12px; color: var(--text-muted);">
                        <?php 
                        $times = ['07:00 - 07:45', '07:45 - 08:30', '08:30 - 09:15', '09:15 - 09:30', '09:30 - 10:15', '10:15 - 11:00'];
                        echo $times[$i] ?? '-';
                        ?>
                    </td>
                    <?php foreach (array_slice($hariList, 0, 3) as $hari): 
                        $slot = $jadwal[$hari][$i] ?? null;
                        $isIstirahat = $slot && $slot['mapel'] === 'Istirahat';
                        $color = $mapelColors[$slot['mapel'] ?? ''] ?? '#E2E8F0';
                    ?>
                    <td style="padding: 8px;">
                        <?php if ($slot): ?>
                        <div style="padding: 12px; border-radius: 8px; background: <?php echo $isIstirahat ? 'var(--bg-main)' : $color . '15'; ?>; border-left: 3px solid <?php echo $color; ?>;">
                            <div style="font-weight: 600; font-size: 14px; color: <?php echo $isIstirahat ? 'var(--text-muted)' : 'var(--text-primary)'; ?>;">
                                <?php echo e($slot['mapel']); ?>
                            </div>
                            <?php if (!$isIstirahat): ?>
                            <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;">
                                <i data-lucide="user" width="12" height="12" style="vertical-align: middle;"></i>
                                <?php echo e($slot['guru']); ?>
                            </div>
                            <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">
                                <i data-lucide="map-pin" width="11" height="11" style="vertical-align: middle;"></i>
                                <?php echo e($slot['ruang']); ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <div style="padding: 12px; text-align: center; color: var(--text-muted); font-size: 12px;">
                            <i data-lucide="plus" width="16" height="16"></i>
                        </div>
                        <?php endif; ?>
                    </td>
                    <?php endforeach; ?>
                </tr>
                <?php endfor; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

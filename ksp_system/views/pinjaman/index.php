<?php
$title = 'Data Pinjaman';
$icon = 'credit-card';
include __DIR__ . '/../layouts/header.php';

// Hitung statistik dari data yang sudah ada
$totalDiajukan = 0;
$totalDisetujui = 0;
$totalLunas = 0;
$totalDitolak = 0;

foreach($pinjaman as $p) {
    if($p['status'] == 'diajukan') $totalDiajukan++;
    elseif($p['status'] == 'disetujui') $totalDisetujui++;
    elseif($p['status'] == 'lunas') $totalLunas++;
    elseif($p['status'] == 'ditolak') $totalDitolak++;
}
?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Data Pinjaman</h2>
    <?php if(!isAdmin()): ?>
    <a href="index.php?r=pinjaman&action=ajukan" class="gradient-bg text-white px-4 py-2 rounded-lg hover:opacity-90 transition">
        <i class="fas fa-plus mr-2"></i>Ajukan Pinjaman
    </a>
    <?php endif; ?>
</div>

<?php if(isset($_SESSION['success'])): ?>
<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded alert">
    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
</div>
<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded alert">
    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
</div>
<?php endif; ?>

<!-- Statistik untuk Admin -->
<?php if(isAdmin()): ?>
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-lg p-6 card-hover" data-aos="fade-up">
        <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-full">
                <i class="fas fa-clock text-2xl text-yellow-600"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Pengajuan Baru</p>
                <p class="text-2xl font-bold text-gray-800"><?= $totalDiajukan ?></p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 card-hover" data-aos="fade-up" data-aos-delay="100">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-full">
                <i class="fas fa-check-circle text-2xl text-green-600"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Disetujui</p>
                <p class="text-2xl font-bold text-gray-800"><?= $totalDisetujui ?></p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 card-hover" data-aos="fade-up" data-aos-delay="200">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-full">
                <i class="fas fa-check-double text-2xl text-blue-600"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Lunas</p>
                <p class="text-2xl font-bold text-gray-800"><?= $totalLunas ?></p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 card-hover" data-aos="fade-up" data-aos-delay="300">
        <div class="flex items-center">
            <div class="p-3 bg-red-100 rounded-full">
                <i class="fas fa-times-circle text-2xl text-red-600"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Ditolak</p>
                <p class="text-2xl font-bold text-gray-800"><?= $totalDitolak ?></p>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No Pinjaman</th>
                    <?php if(isAdmin()): ?>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Anggota</th>
                    <?php endif; ?>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach($pinjaman as $p): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm font-medium text-indigo-600"><?= $p['no_pinjaman'] ?></td>
                    <?php if(isAdmin()): ?>
                    <td class="px-6 py-4 text-sm"><?= $p['nama_lengkap'] ?></td>
                    <?php endif; ?>
                    <td class="px-6 py-4 text-sm"><?= date('d/m/Y', strtotime($p['tanggal_pengajuan'])) ?></td>
                    <td class="px-6 py-4 text-sm font-bold"><?= rupiah($p['jumlah_pinjaman']) ?></td>
                    <td class="px-6 py-4">
                        <?php
                        $statusClass = [
                            'diajukan' => 'bg-yellow-100 text-yellow-800',
                            'disetujui' => 'bg-green-100 text-green-800',
                            'ditolak' => 'bg-red-100 text-red-800',
                            'lunas' => 'bg-blue-100 text-blue-800'
                        ];
                        $statusIcon = [
                            'diajukan' => 'fa-clock',
                            'disetujui' => 'fa-check-circle',
                            'ditolak' => 'fa-times-circle',
                            'lunas' => 'fa-check-double'
                        ];
                        ?>
                        <span class="px-2 py-1 text-xs rounded-full <?= $statusClass[$p['status']] ?>">
                            <i class="fas <?= $statusIcon[$p['status']] ?> mr-1"></i>
                            <?= ucfirst($p['status']) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-2">
                            <a href="index.php?r=pinjaman&action=detail&id=<?= $p['id'] ?>" class="text-blue-600 hover:text-blue-800" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <?php if(isAdmin() && $p['status'] == 'diajukan'): ?>
                            <a href="index.php?r=pinjaman&action=verifikasi&id=<?= $p['id'] ?>" class="text-green-600 hover:text-green-800" title="Verifikasi">
                                <i class="fas fa-check-circle"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($pinjaman)): ?>
                <tr>
                    <td colspan="<?= isAdmin() ? 6 : 5 ?>" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-credit-card text-5xl mb-4 opacity-25"></i>
                        <p>Belum ada data pinjaman</p>
                        <?php if(!isAdmin()): ?>
                        <a href="index.php?r=pinjaman&action=ajukan" class="text-indigo-600 hover:underline mt-2 inline-block">
                            Ajukan pinjaman sekarang
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
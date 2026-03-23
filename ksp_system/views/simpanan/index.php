<?php
$title = 'Data Simpanan';
$icon = 'piggy-bank';
include __DIR__ . '/../layouts/header.php';

$total = array_sum(array_column($simpanan, 'jumlah'));
?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Data Simpanan</h2>
    <?php if(isAdmin()): ?>
    <a href="index.php?r=simpanan&action=tambah" class="gradient-bg text-white px-4 py-2 rounded-lg hover:opacity-90 transition">
        <i class="fas fa-plus mr-2"></i>Tambah Simpanan
    </a>
    <?php endif; ?>
</div>

<?php if(isset($_SESSION['success'])): ?>
<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded alert">
    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
</div>
<?php endif; ?>

<div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl shadow-lg p-6 mb-6 text-white">
    <div class="flex justify-between items-center">
        <div>
            <p class="text-green-100">Total Seluruh Simpanan</p>
            <p class="text-3xl font-bold"><?= rupiah($total) ?></p>
        </div>
        <i class="fas fa-chart-line text-5xl opacity-50"></i>
    </div>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                 <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <?php if(isAdmin()): ?>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Anggota</th>
                    <?php endif; ?>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                    <?php if(isAdmin()): ?>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach($simpanan as $s): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm"><?= date('d/m/Y', strtotime($s['tanggal_setor'])) ?></td>
                    <?php if(isAdmin()): ?>
                    <td class="px-6 py-4 text-sm"><?= $s['nama_lengkap'] ?? '-' ?></td>
                    <?php endif; ?>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                            <?= ucfirst($s['jenis_simpanan']) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm font-bold"><?= rupiah($s['jumlah']) ?></td>
                    <td class="px-6 py-4 text-sm text-gray-500"><?= $s['keterangan'] ?: '-' ?></td>
                    <?php if(isAdmin()): ?>
                    <td class="px-6 py-4">
                        <a href="index.php?r=simpanan&action=hapus&id=<?= $s['id'] ?>" class="text-red-600 hover:text-red-800 btn-delete" onclick="return confirm('Hapus data simpanan ini?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($simpanan)): ?>
                <tr>
                    <td colspan="<?= isAdmin() ? 6 : 4 ?>" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-piggy-bank text-5xl mb-4 opacity-25"></i>
                        <p>Belum ada data simpanan</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
<?php
$title = 'Riwayat Simpanan';
$icon = 'history';
include __DIR__ . '/../layouts/header.php';
?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Riwayat Simpanan</h2>
        <p class="text-gray-500"><?= $anggota['nama_lengkap'] ?> (<?= $anggota['no_anggota'] ?>)</p>
    </div>
    <a href="index.php?r=simpanan" class="text-indigo-600 hover:text-indigo-800 transition">
        <i class="fas fa-arrow-left mr-1"></i>Kembali
    </a>
</div>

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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Simpanan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach($simpanan as $s): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm"><?= date('d/m/Y', strtotime($s['tanggal_setor'])) ?></td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                            <?= ucfirst($s['jenis_simpanan']) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm font-bold"><?= rupiah($s['jumlah']) ?></td>
                    <td class="px-6 py-4 text-sm text-gray-500"><?= $s['keterangan'] ?: '-' ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($simpanan)): ?>
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-piggy-bank text-5xl mb-4 opacity-25"></i>
                        <p>Belum ada riwayat simpanan</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
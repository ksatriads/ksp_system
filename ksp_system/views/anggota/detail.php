<?php
$title = 'Detail Anggota';
$icon = 'user';
include __DIR__ . '/../layouts/header.php';

// Pastikan variabel $anggota tersedia
if (!isset($anggota) || !$anggota) {
    echo '<div class="bg-red-100 p-4 rounded">Data anggota tidak ditemukan.</div>';
    include __DIR__ . '/../layouts/footer.php';
    exit;
}
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
            <div class="text-center mb-6">
                <div class="w-32 h-32 mx-auto gradient-bg rounded-full flex items-center justify-center text-white text-5xl font-bold shadow-lg">
                    <?= strtoupper(substr($anggota['nama_lengkap'] ?? 'A', 0, 1)) ?>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mt-4"><?= htmlspecialchars($anggota['nama_lengkap'] ?? '') ?></h3>
                <p class="text-gray-500">No Anggota: <?= htmlspecialchars($anggota['no_anggota'] ?? '') ?></p>
            </div>
            
            <div class="border-t pt-4 space-y-3">
                <div class="flex items-center">
                    <i class="fas fa-id-card w-8 text-indigo-500"></i>
                    <div><p class="text-xs text-gray-500">NIK</p><p class="font-medium"><?= htmlspecialchars($anggota['nik'] ?? '-') ?></p></div>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-user w-8 text-indigo-500"></i>
                    <div><p class="text-xs text-gray-500">Username</p><p class="font-medium"><?= htmlspecialchars($anggota['username'] ?? '-') ?></p></div>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-phone w-8 text-indigo-500"></i>
                    <div><p class="text-xs text-gray-500">No Telepon</p><p class="font-medium"><?= htmlspecialchars($anggota['no_telepon'] ?? '-') ?></p></div>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-envelope w-8 text-indigo-500"></i>
                    <div><p class="text-xs text-gray-500">Email</p><p class="font-medium"><?= htmlspecialchars($anggota['email'] ?? '-') ?></p></div>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-briefcase w-8 text-indigo-500"></i>
                    <div><p class="text-xs text-gray-500">Pekerjaan</p><p class="font-medium"><?= htmlspecialchars($anggota['pekerjaan'] ?? '-') ?></p></div>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-map-marker-alt w-8 text-indigo-500 mt-1"></i>
                    <div><p class="text-xs text-gray-500">Alamat</p><p class="font-medium text-sm"><?= htmlspecialchars($anggota['alamat'] ?? '-') ?></p></div>
                </div>
            </div>
            
            <div class="flex space-x-2 mt-6 pt-4 border-t">
                <a href="index.php?r=anggota&action=edit&id=<?= $anggota['id'] ?? 0 ?>" class="flex-1 text-center bg-yellow-500 text-white py-2 rounded-lg hover:bg-yellow-600 transition">
                    <i class="fas fa-edit mr-1"></i> Edit
                </a>
                <a href="index.php?r=anggota&action=resetpassword&id=<?= $anggota['id'] ?? 0 ?>" 
                   class="flex-1 text-center bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700 transition"
                   onclick="return confirm('Reset password menjadi 123456?')">
                    <i class="fas fa-key mr-1"></i> Reset Password
                </a>
                <a href="index.php?r=anggota" class="flex-1 text-center bg-gray-500 text-white py-2 rounded-lg hover:bg-gray-600 transition">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>
    
    <div class="lg:col-span-2">
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl shadow-lg p-6 mb-6 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-green-100">Total Simpanan</p>
                    <p class="text-3xl font-bold"><?= rupiah(array_sum(array_column($simpanan ?? [], 'jumlah'))) ?></p>
                </div>
                <i class="fas fa-piggy-bank text-5xl opacity-50"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <h3 class="text-lg font-semibold"><i class="fas fa-history text-indigo-600 mr-2"></i>Riwayat Simpanan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if(isset($simpanan) && !empty($simpanan)): ?>
                            <?php foreach($simpanan as $s): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm"><?= date('d/m/Y', strtotime($s['tanggal_setor'])) ?></td>
                                <td class="px-6 py-4"><span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full"><?= ucfirst($s['jenis_simpanan']) ?></span></td>
                                <td class="px-6 py-4 text-sm font-bold"><?= rupiah($s['jumlah']) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-500"><?= $s['keterangan'] ?: '-' ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="px-6 py-12 text-center text-gray-500">Belum ada riwayat simpanan</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <h3 class="text-lg font-semibold"><i class="fas fa-credit-card text-indigo-600 mr-2"></i>Riwayat Pinjaman</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No Pinjaman</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if(isset($pinjaman) && !empty($pinjaman)): ?>
                            <?php foreach($pinjaman as $p): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-indigo-600"><?= $p['no_pinjaman'] ?></td>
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
                                    ?>
                                    <span class="px-2 py-1 text-xs rounded-full <?= $statusClass[$p['status']] ?>"><?= ucfirst($p['status']) ?></span>
                                </td>
                                <td class="px-6 py-4"><a href="index.php?r=pinjaman&action=detail&id=<?= $p['id'] ?>" class="text-blue-600"><i class="fas fa-eye"></i></a></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">Belum ada riwayat pinjaman</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
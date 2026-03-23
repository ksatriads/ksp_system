<?php
$title = 'Laporan Keuangan';
$icon = 'chart-bar';
include __DIR__ . '/../layouts/header.php';
?>

<div class="bg-white rounded-xl shadow-lg p-6 mb-6" data-aos="fade-down">
    <form method="GET" class="flex flex-wrap gap-4 items-end">
        <input type="hidden" name="r" value="laporan">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Awal</label>
            <input type="date" name="tanggal_awal" value="<?= $tanggal_awal ?>" class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" value="<?= $tanggal_akhir ?>" class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <button type="submit" class="gradient-bg text-white px-6 py-2 rounded-lg hover:opacity-90 transition">
                <i class="fas fa-search mr-2"></i>Tampilkan
            </button>
        </div>
        <div>
            <button type="button" onclick="window.print()" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition">
                <i class="fas fa-print mr-2"></i>Cetak
            </button>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl shadow-lg p-6 text-white" data-aos="fade-up">
        <div class="flex items-center">
            <div class="p-3 bg-white/20 rounded-full">
                <i class="fas fa-piggy-bank text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-green-100">Total Simpanan</p>
                <p class="text-2xl font-bold"><?= rupiah($totalSimpanan) ?></p>
                <p class="text-xs text-green-200"><?= count($simpanan) ?> transaksi</p>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-yellow-500 to-orange-600 rounded-xl shadow-lg p-6 text-white" data-aos="fade-up" data-aos-delay="100">
        <div class="flex items-center">
            <div class="p-3 bg-white/20 rounded-full">
                <i class="fas fa-credit-card text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-yellow-100">Total Pinjaman Dicairkan</p>
                <p class="text-2xl font-bold"><?= rupiah($totalPinjaman) ?></p>
                <p class="text-xs text-yellow-200"><?= count($pinjaman) ?> pinjaman</p>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-blue-500 to-cyan-600 rounded-xl shadow-lg p-6 text-white" data-aos="fade-up" data-aos-delay="200">
        <div class="flex items-center">
            <div class="p-3 bg-white/20 rounded-full">
                <i class="fas fa-hand-holding-usd text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-blue-100">Total Angsuran Masuk</p>
                <p class="text-2xl font-bold"><?= rupiah($totalAngsuran) ?></p>
                <p class="text-xs text-blue-200"><?= count($angsuran) ?> pembayaran</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6" data-aos="fade-right">
    <div class="px-6 py-4 bg-gray-50 border-b">
        <h3 class="text-lg font-semibold text-gray-800">
            <i class="fas fa-list text-indigo-600 mr-2"></i>Detail Simpanan
        </h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No Anggota</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach($simpanan as $s): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm"><?= date('d/m/Y', strtotime($s['tanggal_setor'])) ?></td>
                    <td class="px-6 py-4 text-sm font-medium text-indigo-600"><?= $s['no_anggota'] ?></td>
                    <td class="px-6 py-4 text-sm"><?= $s['nama_lengkap'] ?></td>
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
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">Tidak ada data simpanan</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6" data-aos="fade-left">
    <div class="px-6 py-4 bg-gray-50 border-b">
        <h3 class="text-lg font-semibold text-gray-800">
            <i class="fas fa-credit-card text-indigo-600 mr-2"></i>Detail Pinjaman Dicairkan
        </h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No Pinjaman</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tenor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bunga</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach($pinjaman as $p): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm"><?= date('d/m/Y', strtotime($p['tanggal_pengajuan'])) ?></td>
                    <td class="px-6 py-4 text-sm font-medium text-indigo-600"><?= $p['no_pinjaman'] ?></td>
                    <td class="px-6 py-4 text-sm"><?= $p['nama_lengkap'] ?></td>
                    <td class="px-6 py-4 text-sm font-bold"><?= rupiah($p['jumlah_pinjaman']) ?></td>
                    <td class="px-6 py-4 text-sm"><?= $p['lama_angsuran'] ?> bulan</td>
                    <td class="px-6 py-4 text-sm"><?= $p['bunga_persen'] ?>%</td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($pinjaman)): ?>
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">Tidak ada data pinjaman</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden" data-aos="fade-up">
    <div class="px-6 py-4 bg-gray-50 border-b">
        <h3 class="text-lg font-semibold text-gray-800">
            <i class="fas fa-hand-holding-usd text-indigo-600 mr-2"></i>Detail Angsuran Masuk
        </h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Bayar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No Pinjaman</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Angsuran Ke</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jatuh Tempo</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach($angsuran as $a): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm"><?= date('d/m/Y', strtotime($a['tanggal_bayar'])) ?></td>
                    <td class="px-6 py-4 text-sm font-medium text-indigo-600"><?= $a['no_pinjaman'] ?></td>
                    <td class="px-6 py-4 text-sm"><?= $a['nama_lengkap'] ?></td>
                    <td class="px-6 py-4 text-sm"><?= $a['angsuran_ke'] ?></td>
                    <td class="px-6 py-4 text-sm font-bold"><?= rupiah($a['jumlah_bayar']) ?></td>
                    <td class="px-6 py-4 text-sm"><?= date('d/m/Y', strtotime($a['jatuh_tempo'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($angsuran)): ?>
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">Tidak ada data angsuran</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
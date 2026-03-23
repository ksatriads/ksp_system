<?php
$title = 'Detail Pinjaman';
$icon = 'file-invoice';
include __DIR__ . '/../layouts/header.php';
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-info-circle text-indigo-600 mr-2"></i>
                Informasi Pinjaman #<?= $pinjaman['no_pinjaman'] ?>
            </h3>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Nama Anggota</p>
                    <p class="font-semibold"><?= $pinjaman['nama_lengkap'] ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Tanggal Pengajuan</p>
                    <p class="font-semibold"><?= date('d F Y', strtotime($pinjaman['tanggal_pengajuan'])) ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Jumlah Pinjaman</p>
                    <p class="text-xl font-bold text-indigo-600"><?= rupiah($pinjaman['jumlah_pinjaman']) ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total + Bunga</p>
                    <p class="text-xl font-bold text-purple-600"><?= rupiah($pinjaman['total_pinjaman']) ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Bunga</p>
                    <p class="font-semibold"><?= $pinjaman['bunga_persen'] ?>%</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Lama Angsuran</p>
                    <p class="font-semibold"><?= $pinjaman['lama_angsuran'] ?> Bulan</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <?php
                    $statusClass = [
                        'diajukan' => 'bg-yellow-100 text-yellow-800',
                        'disetujui' => 'bg-green-100 text-green-800',
                        'ditolak' => 'bg-red-100 text-red-800',
                        'lunas' => 'bg-blue-100 text-blue-800'
                    ];
                    ?>
                    <span class="px-3 py-1 text-sm font-semibold rounded-full <?= $statusClass[$pinjaman['status']] ?>">
                        <?= ucfirst($pinjaman['status']) ?>
                    </span>
                </div>
                <div class="col-span-2">
                    <p class="text-sm text-gray-500">Keterangan</p>
                    <p class="text-gray-700"><?= $pinjaman['keterangan'] ?: '-' ?></p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6 mt-6 card-hover">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-timeline text-indigo-600 mr-2"></i>
                Timeline Angsuran
            </h3>
            
            <div class="space-y-4">
                <?php foreach($angsuran as $a): ?>
                <div class="flex items-start">
                    <div class="flex-shrink-0 relative">
                        <div class="w-8 h-8 rounded-full <?= $a['status_bayar'] == 'lunas' ? 'bg-green-500' : 'bg-gray-300' ?> flex items-center justify-center text-white">
                            <i class="fas <?= $a['status_bayar'] == 'lunas' ? 'fa-check' : 'fa-clock' ?>"></i>
                        </div>
                        <?php if($a['angsuran_ke'] < count($angsuran)): ?>
                        <div class="absolute top-8 left-4 w-0.5 h-12 <?= $a['status_bayar'] == 'lunas' ? 'bg-green-500' : 'bg-gray-300' ?> -ml-0.5"></div>
                        <?php endif; ?>
                    </div>
                    <div class="ml-4 flex-1 pb-8">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold">Angsuran ke-<?= $a['angsuran_ke'] ?></p>
                                <p class="text-sm text-gray-500">Jatuh tempo: <?= date('d/m/Y', strtotime($a['jatuh_tempo'])) ?></p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold <?= $a['status_bayar'] == 'lunas' ? 'text-green-600' : 'text-red-600' ?>">
                                    <?= rupiah($a['jumlah_bayar']) ?>
                                </p>
                                <?php if($a['status_bayar'] == 'lunas'): ?>
                                <p class="text-xs text-green-600">
                                    Lunas <?= date('d/m/Y', strtotime($a['tanggal_bayar'])) ?>
                                </p>
                                <?php else: ?>
                                <?php if(isAdmin() || $pinjaman['status'] == 'disetujui'): ?>
                                <a href="index.php?r=pinjaman&action=bayar&id=<?= $a['id'] ?>" 
                                   class="text-sm text-indigo-600 hover:underline mt-1 inline-block"
                                   onclick="return confirm('Bayar angsuran ini?')">
                                    <i class="fas fa-hand-holding-usd mr-1"></i>Bayar
                                </a>
                                <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <div class="lg:col-span-1">
        <div class="bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl shadow-lg p-6 text-white card-hover">
            <h3 class="text-lg font-semibold mb-4 flex items-center">
                <i class="fas fa-chart-pie mr-2"></i>
                Ringkasan
            </h3>
            <?php
            $totalBayar = 0;
            $sisaBayar = 0;
            foreach($angsuran as $a) {
                if($a['status_bayar'] == 'lunas') {
                    $totalBayar += $a['jumlah_bayar'];
                } else {
                    $sisaBayar += $a['jumlah_bayar'];
                }
            }
            $progress = ($totalBayar / $pinjaman['total_pinjaman']) * 100;
            ?>
            <div class="space-y-4">
                <div>
                    <p class="text-indigo-200 text-sm">Total Dibayar</p>
                    <p class="text-2xl font-bold"><?= rupiah($totalBayar) ?></p>
                </div>
                <div>
                    <p class="text-indigo-200 text-sm">Sisa Tagihan</p>
                    <p class="text-2xl font-bold"><?= rupiah($sisaBayar) ?></p>
                </div>
                <div>
                    <p class="text-indigo-200 text-sm mb-2">Progress Pembayaran</p>
                    <div class="w-full bg-indigo-800 rounded-full h-4">
                        <div class="bg-white rounded-full h-4" style="width: <?= $progress ?>%"></div>
                    </div>
                    <p class="text-right text-sm mt-1"><?= round($progress, 1) ?>%</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6 mt-6 card-hover">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-user text-indigo-600 mr-2"></i>
                Data Anggota
            </h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500">Nama</p>
                    <p class="font-medium"><?= $pinjaman['nama_lengkap'] ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">No Anggota</p>
                    <p class="font-medium"><?= $pinjaman['no_anggota'] ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Alamat</p>
                    <p class="text-sm"><?= $pinjaman['alamat'] ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">No Telepon</p>
                    <p class="font-medium"><?= $pinjaman['no_telepon'] ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
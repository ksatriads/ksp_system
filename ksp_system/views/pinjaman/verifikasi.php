<?php
$title = 'Verifikasi Pinjaman';
$icon = 'check-double';
include __DIR__ . '/../layouts/header.php';
?>

<div class="max-w-2xl mx-auto" data-aos="fade-up">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-yellow-600 to-orange-600">
            <h3 class="text-xl font-bold text-white">
                <i class="fas fa-clipboard-list mr-2"></i>Verifikasi Pengajuan Pinjaman
            </h3>
        </div>
        
        <div class="p-6">
            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Nama Anggota</p>
                        <p class="font-semibold"><?= $pinjaman['nama_lengkap'] ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">No Pinjaman</p>
                        <p class="font-semibold"><?= $pinjaman['no_pinjaman'] ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Tanggal Pengajuan</p>
                        <p class="font-semibold"><?= date('d F Y', strtotime($pinjaman['tanggal_pengajuan'])) ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                            Menunggu Verifikasi
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="border rounded-lg p-4 mb-6">
                <h4 class="font-semibold text-gray-800 mb-3">Detail Pinjaman</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Jumlah Pinjaman</p>
                        <p class="font-bold text-indigo-600"><?= rupiah($pinjaman['jumlah_pinjaman']) ?></p>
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
                        <p class="text-sm text-gray-500">Total + Bunga</p>
                        <p class="font-bold text-purple-600"><?= rupiah($pinjaman['total_pinjaman']) ?></p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-gray-500">Keterangan</p>
                        <p class="text-gray-700"><?= $pinjaman['keterangan'] ?: '-' ?></p>
                    </div>
                </div>
            </div>
            
            <form method="POST">
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keputusan Verifikasi *</label>
                    <div class="flex space-x-4">
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="status" value="disetujui" required class="mr-2 w-4 h-4 text-green-600">
                            <span class="text-green-700 font-semibold">Setujui</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="status" value="ditolak" required class="mr-2 w-4 h-4 text-red-600">
                            <span class="text-red-700 font-semibold">Tolak</span>
                        </label>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4 border-t">
                    <a href="index.php?r=pinjaman" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                    <button type="submit" class="px-6 py-2 gradient-bg text-white rounded-lg hover:opacity-90 transition">
                        <i class="fas fa-check-circle mr-2"></i>Proses Verifikasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
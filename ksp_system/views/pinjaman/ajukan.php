<?php
$title = 'Ajukan Pinjaman';
$icon = 'hand-holding-usd';
include __DIR__ . '/../layouts/header.php';
?>

<div class="max-w-2xl mx-auto" data-aos="fade-up">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <h3 class="text-xl font-bold mb-6 flex items-center">
            <i class="fas fa-file-invoice-dollar mr-2 text-indigo-600"></i>
            Formulir Pengajuan Pinjaman
        </h3>
        
        <form method="POST" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Pinjaman *</label>
                <div class="relative">
                    <span class="absolute left-3 top-3 text-gray-500">Rp</span>
                    <input type="number" name="jumlah_pinjaman" id="jumlah" required min="500000" step="50000"
                           class="w-full pl-10 pr-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
                           placeholder="0" onchange="hitung()" onkeyup="hitung()">
                </div>
                <p class="text-xs text-gray-500 mt-1">Minimal Rp 500.000</p>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bunga (%) *</label>
                    <select name="bunga_persen" id="bunga" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500" onchange="hitung()">
                        <option value="8">8%</option>
                        <option value="10" selected>10% (Standar)</option>
                        <option value="12">12%</option>
                        <option value="15">15%</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Lama Angsuran (Bulan) *</label>
                    <select name="lama_angsuran" id="lama" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500" onchange="hitung()">
                        <option value="3">3 Bulan</option>
                        <option value="6">6 Bulan</option>
                        <option value="12" selected>12 Bulan</option>
                        <option value="24">24 Bulan</option>
                        <option value="36">36 Bulan</option>
                    </select>
                </div>
            </div>
            
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="font-semibold text-gray-700 mb-3">Rincian Pinjaman</h4>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span>Jumlah Pinjaman:</span>
                        <span id="display_jumlah" class="font-semibold">Rp 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Bunga (10%):</span>
                        <span id="display_bunga" class="font-semibold">Rp 0</span>
                    </div>
                    <div class="border-t pt-2 flex justify-between font-bold">
                        <span>Total yang Harus Dibayar:</span>
                        <span id="display_total" class="text-indigo-600 text-lg">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-xs text-gray-500">
                        <span>Angsuran per Bulan:</span>
                        <span id="display_angsuran">Rp 0</span>
                    </div>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                <textarea name="keterangan" rows="3" 
                          class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
                          placeholder="Tujuan pinjaman, jaminan, dll..."></textarea>
            </div>
            
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <p class="text-sm text-yellow-800">
                    <i class="fas fa-info-circle mr-2"></i>
                    Setelah mengajukan pinjaman, akan dilakukan verifikasi oleh admin. Proses verifikasi membutuhkan waktu 1-3 hari kerja.
                </p>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="index.php?r=pinjaman" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
                <button type="submit" class="px-6 py-2 gradient-bg text-white rounded-lg hover:opacity-90 transition">
                    <i class="fas fa-paper-plane mr-2"></i>Ajukan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function hitung() {
    let jumlah = parseFloat(document.getElementById('jumlah').value) || 0;
    let bungaPersen = parseFloat(document.getElementById('bunga').value) || 0;
    let lama = parseFloat(document.getElementById('lama').value) || 1;
    
    let bunga = jumlah * (bungaPersen / 100);
    let total = jumlah + bunga;
    let angsuran = total / lama;
    
    document.getElementById('display_jumlah').innerText = 'Rp ' + jumlah.toLocaleString('id-ID');
    document.getElementById('display_bunga').innerText = 'Rp ' + bunga.toLocaleString('id-ID');
    document.getElementById('display_total').innerText = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('display_angsuran').innerText = 'Rp ' + angsuran.toLocaleString('id-ID');
}

// Panggil saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    hitung();
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
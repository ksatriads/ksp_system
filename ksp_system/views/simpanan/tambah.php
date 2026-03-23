<?php
$title = 'Tambah Simpanan';
$icon = 'plus-circle';
include __DIR__ . '/../layouts/header.php';
?>

<div class="max-w-lg mx-auto" data-aos="fade-up">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <h3 class="text-xl font-bold mb-6 flex items-center">
            <i class="fas fa-piggy-bank mr-2 text-indigo-600"></i>
            Formulir Tambah Simpanan
        </h3>
        
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Anggota *</label>
                <select name="anggota_id" required class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Pilih Anggota --</option>
                    <?php foreach($anggota as $a): ?>
                    <option value="<?= $a['id'] ?>"><?= $a['nama_lengkap'] ?> (<?= $a['no_anggota'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Simpanan *</label>
                <select name="jenis_simpanan" required class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                    <option value="pokok">Simpanan Pokok</option>
                    <option value="wajib">Simpanan Wajib</option>
                    <option value="sukarela">Simpanan Sukarela</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah (Rp) *</label>
                <input type="number" name="jumlah" required min="0" step="1000" 
                       class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
                       placeholder="Masukkan jumlah simpanan">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Setor *</label>
                <input type="date" name="tanggal_setor" required value="<?= date('Y-m-d') ?>"
                       class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                <textarea name="keterangan" rows="3" 
                          class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
                          placeholder="Keterangan tambahan..."></textarea>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="index.php?r=simpanan" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
                <button type="submit" class="px-6 py-2 gradient-bg text-white rounded-lg hover:opacity-90 transition">
                    <i class="fas fa-save mr-2"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
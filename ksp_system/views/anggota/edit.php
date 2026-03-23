<?php
$title = 'Edit Anggota';
$icon = 'user-edit';
include __DIR__ . '/../layouts/header.php';

// Pastikan variabel $anggota tersedia
if (!isset($anggota) || !$anggota) {
    echo '<div class="bg-red-100 p-4 rounded">Data anggota tidak ditemukan.</div>';
    include __DIR__ . '/../layouts/footer.php';
    exit;
}
?>

<div class="max-w-2xl mx-auto" data-aos="fade-up">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <h3 class="text-xl font-bold mb-6 flex items-center">
            <i class="fas fa-edit mr-2 text-yellow-600"></i>
            Edit Data Anggota
        </h3>
        
        <?php if(isset($error)): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
            <?= $error ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">NIK *</label>
                    <input type="text" name="nik" value="<?= htmlspecialchars($anggota['nik'] ?? '') ?>" required 
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($anggota['nama_lengkap'] ?? '') ?>" required 
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                    <textarea name="alamat" rows="3" 
                              class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"><?= htmlspecialchars($anggota['alamat'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">No Telepon</label>
                    <input type="tel" name="no_telepon" value="<?= htmlspecialchars($anggota['no_telepon'] ?? '') ?>" 
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($anggota['email'] ?? '') ?>" 
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pekerjaan</label>
                    <input type="text" name="pekerjaan" value="<?= htmlspecialchars($anggota['pekerjaan'] ?? '') ?>" 
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Username *</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($anggota['username'] ?? '') ?>" required 
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                    <p class="text-xs text-gray-500 mt-1">Username untuk login anggota</p>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="index.php?r=anggota&action=resetpassword&id=<?= $anggota['id'] ?? 0 ?>" 
                   class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition"
                   onclick="return confirm('Reset password menjadi 123456?')">
                    <i class="fas fa-key mr-2"></i>Reset Password
                </a>
                <a href="index.php?r=anggota" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
                <button type="submit" class="px-6 py-2 gradient-bg text-white rounded-lg hover:opacity-90 transition">
                    <i class="fas fa-save mr-2"></i>Update
                </button>
            </div>
        </form>
        
        <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
            <p class="text-sm text-blue-800">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>Informasi:</strong> Reset password akan mengubah password anggota menjadi <strong>123456</strong>. 
                Anggota dapat mengganti password setelah login.
            </p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
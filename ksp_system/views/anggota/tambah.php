<?php
$title = 'Tambah User';
$icon = 'user-plus';
include __DIR__ . '/../layouts/header.php';
?>

<div class="max-w-2xl mx-auto" data-aos="fade-up">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <h3 class="text-xl font-bold mb-6 flex items-center">
            <i class="fas fa-user-plus mr-2 text-indigo-600"></i>
            Formulir Tambah User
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
                    <input type="text" name="nik" placeholder="16 digit NIK" required maxlength="16" 
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" placeholder="Nama lengkap" required 
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                    <textarea name="alamat" placeholder="Alamat lengkap" rows="3" 
                              class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">No Telepon</label>
                    <input type="tel" name="no_telepon" placeholder="No telepon" 
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" placeholder="Email" 
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pekerjaan</label>
                    <input type="text" name="pekerjaan" placeholder="Pekerjaan" 
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Username *</label>
                    <input type="text" name="username" placeholder="Username untuk login" required 
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
                    <input type="password" name="password" placeholder="Password" required 
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Level / Role *</label>
                    <select name="level" required class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <option value="anggota">Anggota</option>
                        <option value="staff">Staff</option>
                        <?php if(isSuperAdmin()): ?>
                        <option value="admin">Admin</option>
                        <?php endif; ?>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">
                        <?php if(isSuperAdmin()): ?>
                        - Admin: Akses penuh (lihat semua data, kelola user)<br>
                        - Staff: Akses simpanan, pinjaman, laporan (tidak bisa lihat data anggota)<br>
                        - Anggota: Hanya akses sendiri (simpanan & pinjaman sendiri)
                        <?php else: ?>
                        - Staff: Akses simpanan, pinjaman, laporan (tidak bisa lihat data anggota)<br>
                        - Anggota: Hanya akses sendiri (simpanan & pinjaman sendiri)
                        <?php endif; ?>
                    </p>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="index.php?r=anggota" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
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
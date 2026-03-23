<?php
$title = 'Data User';
$icon = 'users';
include __DIR__ . '/../layouts/header.php';
?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Data User</h2>
    <?php if(canManageAnggota()): ?>
    <a href="index.php?r=anggota&action=tambah" class="gradient-bg text-white px-4 py-2 rounded-lg hover:opacity-90 transition flex items-center">
        <i class="fas fa-plus mr-2"></i>Tambah User
    </a>
    <?php endif; ?>
</div>

<?php if(isset($_SESSION['success'])): ?>
<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded alert">
    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
</div>
<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded alert">
    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
</div>
<?php endif; ?>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No Anggota</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIK</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Telepon</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Username</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Level</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if(isset($anggota) && !empty($anggota)): ?>
                    <?php foreach($anggota as $a): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm font-medium text-indigo-600"><?= htmlspecialchars($a['no_anggota'] ?? '') ?></td>
                        <td class="px-6 py-4 text-sm"><?= htmlspecialchars($a['nama_lengkap'] ?? '') ?></td>
                        <td class="px-6 py-4 text-sm"><?= htmlspecialchars($a['nik'] ?? '') ?></td>
                        <td class="px-6 py-4 text-sm"><?= htmlspecialchars($a['no_telepon'] ?? '-') ?></td>
                        <td class="px-6 py-4 text-sm"><?= htmlspecialchars($a['username'] ?? '-') ?></td>
                        <td class="px-6 py-4">
                            <?php
                            $levelClass = [
                                'admin' => 'bg-purple-100 text-purple-800',
                                'staff' => 'bg-blue-100 text-blue-800',
                                'anggota' => 'bg-green-100 text-green-800'
                            ];
                            $levelName = [
                                'admin' => 'Admin',
                                'staff' => 'Staff',
                                'anggota' => 'Anggota'
                            ];
                            $level = $a['level'] ?? 'anggota';
                            ?>
                            <span class="px-2 py-1 text-xs rounded-full <?= $levelClass[$level] ?? 'bg-gray-100' ?>">
                                <?= $levelName[$level] ?? ucfirst($level) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <?php if(isset($a['is_active']) && $a['is_active'] == 1): ?>
                                <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">Aktif</span>
                            <?php else: ?>
                                <span class="px-2 py-1 text-xs bg-red-100 text-red-800 rounded-full">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                <a href="index.php?r=anggota&action=detail&id=<?= $a['id'] ?? 0 ?>" class="text-blue-600 hover:text-blue-800" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php if(canManageAnggota() && ($_SESSION['level'] == 'superadmin' || $a['level'] != 'admin')): ?>
                                <a href="index.php?r=anggota&action=edit&id=<?= $a['id'] ?? 0 ?>" class="text-yellow-600 hover:text-yellow-800" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="index.php?r=anggota&action=resetpassword&id=<?= $a['id'] ?? 0 ?>" 
                                   class="text-purple-600 hover:text-purple-800" 
                                   title="Reset Password (menjadi 123456)"
                                   onclick="return confirm('Reset password user ini menjadi 123456?')">
                                    <i class="fas fa-key"></i>
                                </a>
                                <?php if($a['is_active'] == 1): ?>
                                <a href="index.php?r=anggota&action=aktivasi&id=<?= $a['id'] ?? 0 ?>&status=0" class="text-orange-600 hover:text-orange-800" title="Nonaktifkan">
                                    <i class="fas fa-ban"></i>
                                </a>
                                <?php else: ?>
                                <a href="index.php?r=anggota&action=aktivasi&id=<?= $a['id'] ?? 0 ?>&status=1" class="text-green-600 hover:text-green-800" title="Aktifkan">
                                    <i class="fas fa-check-circle"></i>
                                </a>
                                <?php endif; ?>
                                <a href="index.php?r=anggota&action=hapus&id=<?= $a['id'] ?? 0 ?>" class="text-red-600 hover:text-red-800 btn-delete" title="Hapus" onclick="return confirm('Hapus user ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-users text-5xl mb-4 opacity-25"></i>
                            <p>Belum ada data user</p>
                            <?php if(canManageAnggota()): ?>
                            <a href="index.php?r=anggota&action=tambah" class="text-indigo-600 hover:underline mt-2 inline-block">
                                Tambah user sekarang
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
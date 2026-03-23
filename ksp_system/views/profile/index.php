<?php
$title = 'Ubah Password';
$icon = 'key';
include __DIR__ . '/../layouts/header.php';
?>

<div class="max-w-md mx-auto" data-aos="fade-up">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <h3 class="text-xl font-bold mb-6 flex items-center">
            <i class="fas fa-key mr-2 text-indigo-600"></i>
            Ubah Password
        </h3>
        
        <?php if(isset($error)): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
            <i class="fas fa-exclamation-circle mr-2"></i> <?= $error ?>
        </div>
        <?php endif; ?>
        
        <?php if(isset($success)): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
            <i class="fas fa-check-circle mr-2"></i> <?= $success ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Password Saat Ini *</label>
                <input type="password" name="current_password" required 
                       class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru *</label>
                <input type="password" name="new_password" required minlength="6"
                       class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                <p class="text-xs text-gray-500 mt-1">Minimal 6 karakter</p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru *</label>
                <input type="password" name="confirm_password" required
                       class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
            </div>
            
            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="index.php?r=dashboard" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
                <button type="submit" class="px-6 py-2 gradient-bg text-white rounded-lg hover:opacity-90 transition">
                    <i class="fas fa-save mr-2"></i>Ubah Password
                </button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
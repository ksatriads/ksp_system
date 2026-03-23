<?php
$title = 'Login';
include __DIR__ . '/../layouts/header.php';
?>

<div class="min-h-screen gradient-bg flex items-center justify-center relative overflow-hidden">
    <div class="absolute w-64 h-64 bg-white/10 rounded-full top-20 -left-32 animate-pulse"></div>
    <div class="absolute w-96 h-96 bg-white/10 rounded-full bottom-20 -right-48 animate-pulse" style="animation-delay: 2s;"></div>
    
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 mx-4 animate-fade-in-up relative z-10">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 gradient-bg rounded-2xl shadow-lg mb-4">
                <i class="fas fa-hand-holding-usd text-3xl text-white"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-800">KSP Mandiri</h2>
            <p class="text-gray-500 mt-2">Koperasi Simpan Pinjam</p>
        </div>
        
        <?php if(isset($error)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg flex items-center">
            <i class="fas fa-exclamation-circle mr-3"></i><?= $error ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="index.php?r=login" class="space-y-5">
            <div>
                <label class="block text-gray-700 text-sm font-semibold mb-2">
                    <i class="fas fa-user text-indigo-500 mr-2"></i>Username
                </label>
                <input type="text" name="username" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                       placeholder="Masukkan username">
            </div>
            
            <div>
                <label class="block text-gray-700 text-sm font-semibold mb-2">
                    <i class="fas fa-lock text-indigo-500 mr-2"></i>Password
                </label>
                <input type="password" name="password" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                       placeholder="Masukkan password">
            </div>
            
            <div class="flex items-center justify-between">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded">
                    <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                </label>
                <a href="#" class="text-sm text-indigo-600 hover:text-indigo-800">Lupa password?</a>
            </div>
            
            <button type="submit" 
                    class="w-full gradient-bg text-white font-bold py-3 rounded-lg hover:opacity-90 transition transform hover:scale-105">
                <i class="fas fa-sign-in-alt mr-2"></i>Login
            </button>
        </form>
        
        <div class="mt-6 pt-6 border-t text-center">
            <p class="text-gray-600 text-sm">
                Belum punya akun? 
                <a href="index.php?r=register" class="text-indigo-600 hover:text-indigo-800 font-semibold">Daftar sebagai anggota</a>
            </p>
        </div>
        
        <p class="text-center text-gray-400 text-xs mt-6">
            &copy; <?= date('Y') ?> KSP Mandiri. All rights reserved.
        </p>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
<?php
$title = 'Daftar Anggota';
include __DIR__ . '/../layouts/header.php';
?>

<div class="min-h-screen gradient-bg flex items-center justify-center py-12">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl p-8 mx-4 animate-fade-in-up">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 gradient-bg rounded-xl shadow-lg mb-4">
                <i class="fas fa-user-plus text-2xl text-white"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Daftar Anggota</h2>
            <p class="text-gray-500">Bergabunglah dengan KSP Mandiri</p>
        </div>
        
        <?php if(isset($error)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if(isset($success)): ?>
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg"><?= $success ?></div>
        <?php endif; ?>
        
        <form method="POST" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <input type="text" name="nik" placeholder="NIK *" required class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="md:col-span-2">
                    <input type="text" name="nama_lengkap" placeholder="Nama Lengkap *" required class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="md:col-span-2">
                    <textarea name="alamat" placeholder="Alamat" rows="2" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>
                <div>
                    <input type="tel" name="no_telepon" placeholder="No Telepon" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <input type="email" name="email" placeholder="Email" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <input type="text" name="pekerjaan" placeholder="Pekerjaan" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <input type="text" name="username" placeholder="Username *" required class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <input type="password" name="password" placeholder="Password *" required class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="md:col-span-2">
                    <input type="password" name="confirm_password" placeholder="Konfirmasi Password *" required class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
            
            <button type="submit" class="w-full gradient-bg text-white font-bold py-3 rounded-lg hover:opacity-90 transition">
                <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
            </button>
        </form>
        
        <p class="text-center text-gray-600 text-sm mt-6">
            Sudah punya akun? <a href="index.php?r=login" class="text-indigo-600 font-semibold">Login di sini</a>
        </p>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
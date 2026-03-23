<?php
$title = 'Dashboard';
$icon = 'home';
include __DIR__ . '/../layouts/header.php';
?>

<div data-aos="fade-up">
    <div class="gradient-bg rounded-2xl shadow-xl p-8 mb-8 text-white">
        <h1 class="text-3xl font-bold">Selamat Datang, <?= $_SESSION['username'] ?>!</h1>
        <p class="text-indigo-100 mt-2">
            <?php 
            if($_SESSION['level'] == 'superadmin') echo "Anda login sebagai Super Administrator.";
            elseif($_SESSION['level'] == 'admin') echo "Anda login sebagai Administrator.";
            elseif($_SESSION['level'] == 'staff') echo "Anda login sebagai Staff.";
            else echo "Sistem Koperasi Simpan Pinjam siap membantu Anda.";
            ?>
        </p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <?php if($_SESSION['level'] == 'superadmin' || $_SESSION['level'] == 'admin' || $_SESSION['level'] == 'staff'): ?>
    <div class="bg-white rounded-xl shadow-lg p-6 card-hover" data-aos="fade-up">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-full">
                <i class="fas fa-users text-3xl text-blue-600"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-500">Total Anggota</p>
                <p class="text-3xl font-bold"><?= $totalAnggota ?? 0 ?></p>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="bg-white rounded-xl shadow-lg p-6 card-hover" data-aos="fade-up" data-aos-delay="100">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-full">
                <i class="fas fa-piggy-bank text-3xl text-green-600"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-500">Total Simpanan</p>
                <p class="text-3xl font-bold"><?= rupiah($totalSimpanan ?? 0) ?></p>
            </div>
        </div>
    </div>
    
    <?php if($_SESSION['level'] == 'superadmin' || $_SESSION['level'] == 'admin' || $_SESSION['level'] == 'staff'): ?>
    <div class="bg-white rounded-xl shadow-lg p-6 card-hover" data-aos="fade-up" data-aos-delay="200">
        <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-full">
                <i class="fas fa-credit-card text-3xl text-yellow-600"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-500">Total Pinjaman</p>
                <p class="text-3xl font-bold"><?= rupiah($totalPinjaman ?? 0) ?></p>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="bg-white rounded-xl shadow-lg p-6 card-hover" data-aos="fade-up" data-aos-delay="200">
        <div class="flex items-center">
            <div class="p-3 bg-purple-100 rounded-full">
                <i class="fas fa-hand-holding-usd text-3xl text-purple-600"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-500">Sisa Angsuran</p>
                <p class="text-3xl font-bold"><?= rupiah($sisaAngsuran ?? 0) ?></p>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
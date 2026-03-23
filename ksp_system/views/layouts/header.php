<?php
$title = $title ?? 'KSP Mandiri';
$icon = $icon ?? 'home';
$request = $_GET['r'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - KSP Mandiri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .sidebar-item { transition: all 0.3s ease; border-left: 3px solid transparent; }
        .sidebar-item:hover { background: rgba(255,255,255,0.1); border-left-color: white; padding-left: 1.75rem; }
        .sidebar-item.active { background: rgba(255,255,255,0.15); border-left-color: white; }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }
        .animate-fade-in-up { animation: fadeInUp 0.6s ease-out; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-gray-100">
<?php if(isset($_SESSION['user_id']) && isset($_SESSION['level'])): ?>
<div class="flex h-screen">
    <div class="w-72 gradient-bg text-white shadow-2xl fixed h-full overflow-y-auto z-20">
        <div class="p-6">
            <h1 class="text-2xl font-bold"><i class="fas fa-hand-holding-usd mr-2"></i>KSP Mandiri</h1>
            <p class="text-indigo-200 text-sm mt-1">Koperasi Simpan Pinjam</p>
            <div class="bg-white/20 rounded-xl p-4 mt-6 backdrop-blur-sm">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-indigo-800 font-bold text-xl">
                        <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
                    </div>
                    <div class="ml-3">
                        <p class="font-semibold"><?= htmlspecialchars($_SESSION['username']) ?></p>
                        <p class="text-xs text-indigo-200">
                            <?php 
                            $levelName = [
                                'superadmin' => 'Super Admin',
                                'admin' => 'Admin',
                                'staff' => 'Staff',
                                'anggota' => 'Anggota'
                            ];
                            echo $levelName[$_SESSION['level']] ?? ucfirst($_SESSION['level']);
                            ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="mt-4">
            <a href="index.php?r=dashboard" class="sidebar-item flex items-center py-3 px-6 <?= $request == 'dashboard' ? 'active' : '' ?>">
                <i class="fas fa-home w-6"></i><span class="ml-3">Dashboard</span>
            </a>
            <a href="index.php?r=profile" class="sidebar-item flex items-center py-3 px-6 <?= $request == 'profile' ? 'active' : '' ?>">
                <i class="fas fa-key w-6"></i><span class="ml-3">Ubah Password</span>
            </a>
            <?php if(isset($_SESSION['level']) && ($_SESSION['level'] == 'superadmin' || $_SESSION['level'] == 'admin')): ?>
            <a href="index.php?r=anggota" class="sidebar-item flex items-center py-3 px-6 <?= $request == 'anggota' ? 'active' : '' ?>">
                <i class="fas fa-users w-6"></i><span class="ml-3">Data Anggota</span>
            </a>
            <?php endif; ?>
            <a href="index.php?r=simpanan" class="sidebar-item flex items-center py-3 px-6 <?= $request == 'simpanan' ? 'active' : '' ?>">
                <i class="fas fa-piggy-bank w-6"></i><span class="ml-3">Simpanan</span>
            </a>
            <a href="index.php?r=pinjaman" class="sidebar-item flex items-center py-3 px-6 <?= $request == 'pinjaman' ? 'active' : '' ?>">
                <i class="fas fa-credit-card w-6"></i><span class="ml-3">Pinjaman</span>
            </a>
            <?php if(isset($_SESSION['level']) && ($_SESSION['level'] == 'superadmin' || $_SESSION['level'] == 'admin' || $_SESSION['level'] == 'staff')): ?>
            <a href="index.php?r=laporan" class="sidebar-item flex items-center py-3 px-6 <?= $request == 'laporan' ? 'active' : '' ?>">
                <i class="fas fa-chart-bar w-6"></i><span class="ml-3">Laporan</span>
            </a>
            <?php endif; ?>
            <div class="border-t border-white/20 my-4"></div>
            <a href="index.php?r=logout" class="sidebar-item flex items-center py-3 px-6 text-red-200 hover:text-white">
                <i class="fas fa-sign-out-alt w-6"></i><span class="ml-3">Logout</span>
            </a>
        </nav>
    </div>
    <div class="flex-1 ml-72 overflow-y-auto">
        <div class="bg-white shadow-md sticky top-0 z-10">
            <div class="flex justify-between items-center px-8 py-4">
                <h2 class="text-xl font-semibold text-gray-800">
                    <i class="fas fa-<?= $icon ?> mr-2 text-indigo-600"></i><?= $title ?>
                </h2>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-500"><i class="far fa-calendar-alt mr-2"></i><?= date('d F Y') ?></span>
                </div>
            </div>
        </div>
        <div class="p-8">
<?php else: ?>
<div class="min-h-screen">
<?php endif; ?>